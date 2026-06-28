<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Course;
use App\Models\Tariff;
use App\Models\Subscription;
use App\Models\VideoLesson;
use App\Models\VideoView;
use App\Models\CourseProgress;
use App\Models\HomeworkSubmission;
use App\Models\HomeworkTemplate;
use App\Models\Conversation;
use App\Models\Appointment; 
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $subjects = Subject::orderBy('name')->get();
        $selectedSubject = null;
        $tutors = User::where('role', 'tutor')
                      ->has('courses')
                      ->orderBy('first_name')
                      ->get();
        $selectedTutor = null;

        $coursesQuery = Course::with(['subject', 'tutor']);

        // Фильтр по предмету
        $subjectSlug = $request->get('subject');
        if ($subjectSlug) {
            $selectedSubject = Subject::where('slug', $subjectSlug)->first();
            if ($selectedSubject) {
                $coursesQuery->where('subject_id', $selectedSubject->id);
            }
        }

        $tutorId = $request->get('tutor');
        if ($tutorId) {
            $selectedTutor = User::where('role', 'tutor')->find($tutorId);
            if ($selectedTutor) {
                $coursesQuery->where('tutor_id', $selectedTutor->id);
            }
        }

        // Сортировка
        if ($request->has('sort')) {
            $sort = $request->sort;
            if ($sort === 'price_asc') {
                $coursesQuery->orderBy('price', 'asc');
            } elseif ($sort === 'price_desc') {
                $coursesQuery->orderBy('price', 'desc');
            } else {
                $coursesQuery->orderBy('created_at', 'desc');
            }
        } else {
            $coursesQuery->orderBy('created_at', 'desc');
        }

        $courses = $coursesQuery->paginate(12)->appends($request->except('page'));
        $isAuthenticated = Auth::check();

        return view('courses.index', compact(
            'subjects',
            'courses',
            'selectedSubject',
            'isAuthenticated',
            'tutors',
            'selectedTutor'
        ));
    }

   public function show($slug)
{
    $course = Course::where('slug', $slug)
        ->with(['subject', 'tutor', 'videoLessons'])
        ->firstOrFail();

    $trialTariff   = Tariff::where('slug', 'trial')->where('is_active', true)->first();
    $monthlyTariff = Tariff::where('slug', 'monthly')->where('is_active', true)->first();
    $yearlyTariff  = Tariff::where('slug', 'yearly')->where('is_active', true)->first();

    $hasAccess = false;
    $courseStarted = session("course_started_{$course->id}", false);
    $submissions = collect();
    $courseProgress = null;
    $watchedVideoIds = [];
    $progressData = null;
    $conversation = null;
    $messages = collect();

    if (Auth::check()) {
        $user = Auth::user();

        if ($user->role === 'admin' || $user->role === 'tutor') {
            $hasAccess = true;
        } elseif ($user->role === 'student') {
            $activeSubscription = Subscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->where('expires_at', '>', now())
                ->first();
            $hasAccess = $activeSubscription !== null;

            // Автоматически устанавливаем флаг, если у студента уже есть прогресс
            if ($hasAccess) {
                $progressExists = CourseProgress::where('user_id', $user->id)
                    ->where('course_id', $course->id)
                    ->exists();
                if ($progressExists && !$courseStarted) {
                    session(["course_started_{$course->id}" => true]);
                    $courseStarted = true;
                }
            }
        }

        if ($hasAccess) {
            // Домашние задания (шаблоны с дополнительными полями)
            $submissions = HomeworkTemplate::where('course_id', $course->id)
                ->orderBy('created_at', 'asc')
                ->get();

            foreach ($submissions as $template) {
                $submission = HomeworkSubmission::where('template_id', $template->id)
                    ->where('student_id', $user->id)
                    ->first();
                if ($submission) {
                    $template->submission_status = $submission->status;
                    $template->student_file = $submission->student_file;
                    $template->feedback = $submission->feedback;
                    $template->submission_id = $submission->id;
                } else {
                    $template->submission_status = null;
                    $template->student_file = null;
                    $template->feedback = null;
                    $template->submission_id = null;
                }
            }

            // Чат (только для студентов, у которых есть доступ и курсу назначен репетитор)
            if ($user->role === 'student' && $course->tutor_id) {
                $conversation = Conversation::firstOrCreate(
                    ['student_id' => $user->id, 'tutor_id' => $course->tutor_id],
                    ['last_message_at' => now()]
                );

                $messages = Message::where('conversation_id', $conversation->id)
                    ->with('user')
                    ->orderBy('created_at', 'asc')
                    ->get();

              
            }

            // Прогресс
            $watchedVideoIds = VideoView::where('user_id', $user->id)
                ->whereHas('videoLesson', fn($q) => $q->where('course_id', $course->id))
                ->pluck('video_lesson_id')
                ->toArray();

            $totalVideos = $course->videoLessons()->count();
            $watchedVideos = count($watchedVideoIds);

            $totalHomeworks = $submissions->count();
            $completedHomeworks = 0;
            foreach ($submissions as $template) {
                if ($template->submission_status === 'checked') {
                    $completedHomeworks++;
                }
            }

            $totalCalls = (int)($course->total_call_minutes / 60);
            $completedCalls = Appointment::where('course_id', $course->id)
                ->where('student_id', $user->id)
                ->where('status', 'completed')
                ->count();

            $totalItems = $totalVideos + $totalHomeworks + $totalCalls;
            $completedItems = $watchedVideos + $completedHomeworks + $completedCalls;
            $percent = $totalItems ? round(($completedItems / $totalItems) * 100) : 0;

            // Сохраняем прогресс
            CourseProgress::updateOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                [
                    'total_lessons' => $totalVideos,
                    'completed_lessons' => $watchedVideos,
                    'completed_videos' => $watchedVideos,
                    'completed_tasks' => $completedHomeworks,
                    'total_calls' => $totalCalls,
                    'completed_calls' => $completedCalls,
                    'is_completed' => ($completedItems >= $totalItems && $totalItems > 0),
                ]
            );

            $progressData = [
                'total_videos' => $totalVideos,
                'watched_videos' => $watchedVideos,
                'total_homeworks' => $totalHomeworks,
                'completed_homeworks' => $completedHomeworks,
                'total_calls' => $totalCalls,
                'completed_calls' => $completedCalls,
                'total_items' => $totalItems,
                'completed_items' => $completedItems,
                'percent' => $percent,
                'watched_video_ids' => $watchedVideoIds,
            ];
        }
    }

    return view('courses.show', compact(
        'course',
        'trialTariff',
        'monthlyTariff',
        'yearlyTariff',
        'hasAccess',
        'courseStarted',
        'submissions',
        'courseProgress',
        'progressData',
        'conversation',
        'messages'
    ));
}

    public function sendMessage(Request $request, $conversationId)
    {
        $request->validate([
            'content' => 'required|string|max:1000'
        ]);
        
        $conversation = Conversation::findOrFail($conversationId);
        $user = Auth::user();
        
        if ($user->id != $conversation->student_id && $user->id != $conversation->tutor_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $message = Message::create([
        'conversation_id' => $conversation->id,
        'user_id' => $user->id,
        'content' => $request->content,
    ]);
            
        $conversation->update(['last_message_at' => now()]);
        
        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'content' => $message->content,
                'user_id' => $message->user_id,
                'created_at' => $message->created_at->format('H:i')
            ]
        ]);
    }

    public function startCourse(Course $course)
{
    $user = Auth::user();
    if (!$user || $user->role !== 'student') {
        abort(403, 'Только ученики могут начинать курс');
    }

    $progressExists = CourseProgress::where('user_id', $user->id)
        ->where('course_id', $course->id)
        ->exists();

    if (!$progressExists) {
        $templates = HomeworkTemplate::where('course_id', $course->id)->get();
        foreach ($templates as $template) {
            HomeworkSubmission::firstOrCreate(
                ['template_id' => $template->id, 'student_id' => $user->id],
                ['status' => 'pending']
            );
        }
        CourseProgress::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['total_lessons' => 0, 'completed_lessons' => 0]
        );
    }

    session(["course_started_{$course->id}" => true]);

    return redirect()->route('course.show', $course->slug);
}

    public function getNewMessages($conversationId, $lastMessageId)
    {
        $conversation = Conversation::findOrFail($conversationId);
        $user = Auth::user();
        
        if ($user->id != $conversation->student_id && $user->id != $conversation->tutor_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $messages = Message::where('conversation_id', $conversation->id)
            ->where('id', '>', $lastMessageId)
            ->get()
            ->map(function($message) {
                return [
                    'id' => $message->id,
                    'content' => $message->content,
                    'user_id' => $message->user_id,
                    'created_at' => $message->created_at->format('H:i')
                ];
            });
        
        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }
    
public function submitHomework(Request $request, $templateId)
{
    $request->validate([
        'student_file' => 'required|file|mimes:pdf,doc,docx,jpg,png,zip|max:20480',
    ]);

    $template = HomeworkTemplate::findOrFail($templateId);
    $student = Auth::user();

    // Проверка доступа к курсу
    $hasAccess = CourseProgress::where('user_id', $student->id)
        ->where('course_id', $template->course_id)
        ->exists();
    if (!$hasAccess) {
        abort(403, 'У вас нет доступа к этому заданию');
    }

    $submission = HomeworkSubmission::firstOrCreate(
        ['template_id' => $template->id, 'student_id' => $student->id],
        ['status' => 'pending']
    );

    if ($submission->status === 'checked') {
        return back()->with('error', 'Это задание уже проверено');
    }

    $file = $request->file('student_file');
    $filename = time() . '_' . $student->id . '_' . $file->getClientOriginalName();
    $path = $file->storeAs('homeworks/student', $filename, 'public');

    $submission->update([
        'student_file' => $path,
        'status' => 'submitted',
    ]);

    // Уведомление в чат
    $conversation = Conversation::where('student_id', $student->id)
        ->where('tutor_id', $template->course->tutor_id)
        ->first();
    if ($conversation) {
        Message::create([
    'conversation_id' => $conversation->id,
    'user_id' => $student->id,
    'content' => "Отправлено решение ДЗ: {$template->title}",
]);
        $conversation->update(['last_message_at' => now()]);
    }

    return redirect()->back()->with('success', 'Решение отправлено на проверку!');
}
    public function downloadTask($templateId)
    {
        $template = HomeworkTemplate::findOrFail($templateId);
        $user = Auth::user();

        // Проверка доступа для студента (может скачивать задания только своего курса, но фактически проверка необязательна, т.к. это публичная часть)
        if ($user->role === 'student') {
            $hasAccess = CourseProgress::where('user_id', $user->id)
                ->where('course_id', $template->course_id)
                ->exists();
            if (!$hasAccess) {
                abort(403, 'У вас нет доступа к этому заданию');
            }
        }

        $filePath = $template->tasks;
        $fullPath = storage_path('app/public/' . $filePath);

        if (!file_exists($fullPath)) {
            abort(404, 'Файл не найден');
        }

        return response()->download($fullPath, basename($filePath));
    }

    public function downloadSolution($submissionId)
    {
        $submission = HomeworkSubmission::with('template')->findOrFail($submissionId);
        $user = Auth::user();

        if ($user->role === 'student' && $submission->student_id != $user->id) {
            abort(403, 'У вас нет доступа к этому решению');
        }

        if ($user->role === 'tutor' && $submission->template->course->tutor_id != $user->id) {
            abort(403, 'У вас нет доступа к этому решению');
        }

        $filePath = $submission->student_file;
        if (!$filePath) {
            abort(404, 'Решение ещё не загружено');
        }

        $fullPath = storage_path('app/public/' . $filePath);

        if (!file_exists($fullPath)) {
            abort(404, 'Файл не найден');
        }

        return response()->download($fullPath, basename($filePath), [
            'Content-Type' => mime_content_type($fullPath),
        ]);
    }
}