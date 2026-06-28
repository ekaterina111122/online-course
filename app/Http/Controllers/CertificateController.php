<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use App\Models\HomeworkSubmission;
use App\Models\HomeworkTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{

    public function show($certificateId)
    {
        $certificate = Certificate::with(['user', 'course.tutor'])->findOrFail($certificateId);
        $this->authorizeAccess($certificate);

        $student = $certificate->user;
        $course = $certificate->course;
        $metadata = json_decode($certificate->metadata, true);

        return view('certificate.show', compact('certificate', 'student', 'course', 'metadata'));
    }

  
    public function download($certificateId)
    {
        $certificate = Certificate::with(['user', 'course.tutor'])->findOrFail($certificateId);
        $this->authorizeAccess($certificate);

        $fileName = $this->generateFileName($certificate);

        if ($certificate->file_url && Storage::disk('public')->exists($certificate->file_url)) {
            return Storage::disk('public')->download($certificate->file_url, $fileName);
        }

        $pdf = $this->generatePdf($certificate);
        $filePath = "certificates/{$fileName}";
        Storage::disk('public')->put($filePath, $pdf->output());
        $certificate->update(['file_url' => $filePath]);

        return $pdf->download($fileName);
    }


    public function issue(Request $request, $studentId, $courseId)
    {
        $tutor = Auth::user();
        $student = User::findOrFail($studentId);
        $course = Course::findOrFail($courseId);

        if ($course->tutor_id != $tutor->id) {
            abort(403, 'Вы не являетесь автором этого курса');
        }

        $progress = \App\Models\CourseProgress::where('user_id', $studentId)
            ->where('course_id', $courseId)
            ->first();

        $canIssue = $this->checkCompletionConditions($studentId, $courseId, $errors);

        if (!$canIssue) {
            $errorMsg = "Студент ещё не прошёл курс. " . implode(", ", $errors);
            return redirect()->back()->with('error', $errorMsg);
        }

        $existing = Certificate::where('user_id', $studentId)
            ->where('course_id', $courseId)
            ->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Сертификат уже был выдан этому студенту');
        }

        if ($progress && !$progress->is_completed) {
            $progress->is_completed = true;
            $progress->save();
        }

        $certificateNumber = strtoupper(uniqid()) . '-' . $courseId . '-' . $studentId;

        $certificate = Certificate::create([
            'user_id'              => $studentId,
            'course_id'            => $courseId,
            'course_progress_id'   => $progress ? $progress->id : null,
            'file_url'             => null,
            'is_verified'          => 1,
            'metadata'             => json_encode([
                'tutor_name'       => $tutor->first_name . ' ' . $tutor->last_name,
                'tutor_email'      => $tutor->email,
                'course_title'     => $course->title,
                'student_name'     => $student->first_name . ' ' . $student->last_name,
                'completed_at'     => now()->format('d.m.Y'),
                'completed_homeworks' => $this->getCompletedHomeworksCount($studentId, $courseId),
                'total_homeworks'  => $this->getTotalHomeworksCount($studentId, $courseId),
                'watched_videos'   => $this->getWatchedVideosCount($studentId, $courseId),
                'total_videos'     => $this->getTotalVideosCount($courseId),
            ])
        ]);
        $pdf = $this->generatePdf($certificate);
        $fileName = $this->generateFileName($certificate);
        $filePath = "certificates/{$fileName}";
        Storage::disk('public')->put($filePath, $pdf->output());
        $certificate->update(['file_url' => $filePath]);

        $conversation = \App\Models\Conversation::where('tutor_id', $tutor->id)
            ->where('student_id', $studentId)
            ->first();
        if ($conversation) {
            \App\Models\Message::create([
                'conversation_id' => $conversation->id,
                'user_id'         => $tutor->id,
                'content'         => "Поздравляю! Вам выдан сертификат о прохождении курса",
                'is_read'         => false,
            ]);
            $conversation->update(['last_message_at' => now()]);
        }

        return redirect()->back()->with('success', 'Сертификат успешно выдан и отправлен студенту!');
    }

    private function generateFileName(Certificate $certificate)
    {
        $student = $certificate->user;
        $course = $certificate->course;
        
        $studentName = preg_replace('/[^a-zA-Zа-яА-ЯёЁ]/u', '_', $student->first_name . '_' . $student->last_name);
        
        $courseTitle = preg_replace('/[^a-zA-Zа-яА-ЯёЁ0-9]/u', '_', $course->title);
        
        $date = $certificate->created_at ? $certificate->created_at->format('d_m_Y') : now()->format('d_m_Y');
        
        $fileName = "certificate_{$studentName}_{$courseTitle}_{$date}.pdf";
        
        if (strlen($fileName) > 200) {
            $fileName = substr($fileName, 0, 200);
        }
        
        return $fileName;
    }

    private function authorizeAccess(Certificate $certificate)
    {
        $user = Auth::user();
        if ($user->role === 'student' && $certificate->user_id != $user->id) {
            abort(403, 'У вас нет доступа к этому сертификату');
        }
        if ($user->role === 'tutor') {
            $course = $certificate->course;
            if ($course->tutor_id != $user->id) {
                abort(403, 'У вас нет доступа к этому сертификату');
            }
        }
    }
    private function generatePdf(Certificate $certificate)
    {
        $student = $certificate->user;
        $course = $certificate->course;
        $tutor = $course->tutor;
        $metadata = json_decode($certificate->metadata, true);

        $pdf = Pdf::loadView('pdf.certificate', [
            'certificate'       => $certificate,
            'student'           => $student,
            'course'            => $course,
            'tutor'             => $tutor,
            'date'              => now(),
            'metadata'          => $metadata,
        ]);
        
        $pdf->setOptions([
            'defaultFont' => 'dejavu sans',
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true,
        ]);
        
        return $pdf;
    }

    private function checkCompletionConditions($studentId, $courseId, &$errors)
    {
        $errors = [];
        $totalVideos = $this->getTotalVideosCount($courseId);
        $watchedVideos = $this->getWatchedVideosCount($studentId, $courseId);
        $totalHomeworks = $this->getTotalHomeworksCount($studentId, $courseId);
        $completedHomeworks = $this->getCompletedHomeworksCount($studentId, $courseId);

        $videoCondition = ($totalVideos == 0) || ($watchedVideos >= $totalVideos);
        $homeworkCondition = ($totalHomeworks == 0) || ($completedHomeworks >= $totalHomeworks);

        if (!$videoCondition) {
            $errors[] = "Не просмотрены видеоуроки: {$watchedVideos}/{$totalVideos}";
        }
        if (!$homeworkCondition) {
            $errors[] = "Не выполнены домашние задания: {$completedHomeworks}/{$totalHomeworks}";
        }
        if ($totalVideos == 0 && $totalHomeworks == 0) {
            $errors[] = "В курсе нет материалов для изучения";
        }

        return ($videoCondition && $homeworkCondition && ($totalVideos + $totalHomeworks > 0));
    }

    private function getTotalVideosCount($courseId)
    {
        return \App\Models\VideoLesson::where('course_id', $courseId)->count();
    }

    private function getWatchedVideosCount($studentId, $courseId)
    {
        return \App\Models\VideoView::where('user_id', $studentId)
            ->whereHas('videoLesson', fn($q) => $q->where('course_id', $courseId))
            ->count();
    }

    private function getTotalHomeworksCount($studentId, $courseId)
{
    return HomeworkTemplate::where('course_id', $courseId)->count();
}

private function getCompletedHomeworksCount($studentId, $courseId)
{
    return HomeworkSubmission::where('student_id', $studentId)
        ->whereHas('template', fn($q) => $q->where('course_id', $courseId))
        ->where('status', 'checked')
        ->count();
}
}