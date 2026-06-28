<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Course;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Rating;
use App\Models\HomeworkSubmission;
use App\Models\HomeworkTemplate;
use App\Models\Subscription;
use App\Models\CourseProgress;
use App\Models\VideoLesson;
use Carbon\Carbon;
use App\Models\Subject;

class TutorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:tutor');
    }
public function pending()
{
    $user = Auth::user();
    
    if ($user->verif_status === 'approved') {
        return redirect()->route('tutor.profile');
    }
    
    if ($user->verif_status === 'rejected') {
        return view('tutor.rejected')->with('user', $user);
    }
    
    return view('tutor.pending')->with('user', $user);
}
    public function profile()
    {
        $user = Auth::user();
        $tutorId = $user->id;

        $courses = Course::where('tutor_id', $tutorId)->get();

        $averageRating = Rating::where('tutor_id', $tutorId)->avg('rating') ?: 0;
        $totalReviews = Rating::where('tutor_id', $tutorId)->count();
        $ratingDistribution = [];
        if ($totalReviews > 0) {
            for ($i = 5; $i >= 1; $i--) {
                $ratingDistribution[$i] = Rating::where('tutor_id', $tutorId)->where('rating', $i)->count();
            }
        }

        $tutorCourseIds = Course::where('tutor_id', $tutorId)->pluck('id')->toArray();

        $studentsList = User::where('role', 'student')
            ->whereHas('courseProgress', function ($q) use ($tutorCourseIds) {
                $q->whereIn('course_id', $tutorCourseIds);
            })
            ->whereHas('subscriptions', function ($q) {
                $q->where('status', 'active')
                    ->where('expires_at', '>', now())
                    ->whereHas('tariff', function ($tq) {
                        $tq->where('slug', '!=', 'trial');
                    });
            })
            ->with(['courseProgress' => function ($q) use ($tutorCourseIds) {
                $q->whereIn('course_id', $tutorCourseIds);
            }])
            ->get();

        $studentsCount = $studentsList->count();
        $totalAppointments = Appointment::where('tutor_id', $tutorId)->count();
        $todayAppointments = Appointment::where('tutor_id', $tutorId)
                ->whereDate('date', Carbon::today())
                ->with('student')
                ->orderBy('time', 'asc')
                ->get();

        foreach ($studentsList as $student) {
            $coursesData = []; // инициализируем массив

            $studentCourses = Course::where('tutor_id', $tutorId)
                ->whereHas('courseProgress', function ($q) use ($student) {
                    $q->where('user_id', $student->id);
                })
                ->get();

      foreach ($studentCourses as $course) {
    $totalVideos = $course->videoLessons()->count();
    $watchedVideos = CourseProgress::where('user_id', $student->id)
        ->where('course_id', $course->id)
        ->value('completed_videos') ?? 0;

    $totalHomeworks = HomeworkTemplate::where('course_id', $course->id)->count();
    $completedHomeworks = HomeworkSubmission::where('student_id', $student->id)
        ->whereHas('template', fn($q) => $q->where('course_id', $course->id))
        ->where('status', 'checked')
        ->count();

    // Вычисляем созвоны
    $totalCalls = (int)($course->total_call_minutes / 60);
    $completedCalls = Appointment::where('course_id', $course->id)
        ->where('student_id', $student->id)
        ->where('status', 'completed')
        ->count();

    $totalItems = $totalVideos + $totalHomeworks + $totalCalls;
    $completedItems = $watchedVideos + $completedHomeworks + $completedCalls;
    $percent = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;

    $coursesData[] = [
        'title' => $course->title,
        'total_lessons' => $totalVideos,
        'completed_lessons' => $watchedVideos,
        'total_homeworks' => $totalHomeworks,
        'completed_homeworks' => $completedHomeworks,
        'total_calls' => $totalCalls,
        'completed_calls' => $completedCalls,
        'progress_percent' => $percent,
        'is_completed' => ($totalItems > 0 && $completedItems >= $totalItems),
    ];
}
            $student->courses_data = $coursesData;
        }

        $weekDays = [];
        $startOfWeek = Carbon::now()->startOfWeek();
        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);
            $weekDays[$date->format('Y-m-d')] = [
                'date' => $date,
                'appointments' => Appointment::where('tutor_id', $tutorId)
                    ->where('date', $date->format('Y-m-d'))
                    ->with('student')
                    ->get()
            ];
        }

        $timeSlots = [];
        for ($hour = 10; $hour <= 17; $hour++) {
            $timeSlots[] = sprintf('%02d:00', $hour);
        }

        return view('tutor.profile', compact(
            'user',
            'courses',
            'studentsCount',
            'averageRating',
            'totalReviews',
            'ratingDistribution',
            'weekDays',
            'timeSlots',
            'studentsList',
            'totalAppointments',
            'todayAppointments'
        ));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'phone'      => 'nullable|string|max:20',
            'avatar' => 'nullable|file|max:5120'
        ]);

        $user->first_name = $request->first_name;
        $user->last_name  = $request->last_name;
        $user->phone      = $request->phone;

        if ($request->hasFile('avatar')) {
            if ($user->ava && Storage::disk('public')->exists($user->ava)) {
                Storage::disk('public')->delete($user->ava);
            }

            $file = $request->file('avatar');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $cleanName = preg_replace('/[^A-Za-z0-9\-_]/', '_', $originalName);
            $filename = time() . '_' . $cleanName . '.' . $extension;
            $path = $file->storeAs('avatars', $filename, 'public');
            $user->ava = $path;
        }

        if ($request->has('remove_avatar') && $request->remove_avatar) {
            if ($user->ava && Storage::disk('public')->exists($user->ava)) {
                Storage::disk('public')->delete($user->ava);
            }
            $user->ava = null;
        }

        $user->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Профиль обновлён']);
        }
        return redirect()->route('tutor.profile')->with('success', 'Профиль обновлён');
    }

   public function createHomework(Request $request, $studentId = null)
{
    $request->validate([
        'course_id' => 'required|exists:courses,id',
        'title'     => 'required|string|max:255',
        'tasks'     => 'required|file|mimes:pdf,doc,docx,jpg,png,zip|max:20480',
    ]);

    $tutor = Auth::user();
    $course = Course::where('id', $request->course_id)->where('tutor_id', $tutor->id)->firstOrFail();

    // Сохраняем файл задания
    $file = $request->file('tasks');
    $filename = time() . '_' . $file->getClientOriginalName();
    $path = $file->storeAs('homeworks/tutor', $filename, 'public');

    // Создаём шаблон
    $template = HomeworkTemplate::create([
        'course_id' => $request->course_id,
        'title'     => $request->title,
        'tasks'     => $path,
    ]);

    // Определяем, для каких студентов создаём записи выполнения
    if ($studentId) {
        $students = User::where('id', $studentId)->get();
    } else {
        $students = User::where('role', 'student')
            ->whereHas('courseProgress', fn($q) => $q->where('course_id', $course->id))
            ->get();
    }

    foreach ($students as $student) {
        HomeworkSubmission::create([
            'template_id' => $template->id,
            'student_id'  => $student->id,
            'status'      => 'pending',
        ]);

        // Отправляем уведомление в чат
        $conversation = Conversation::firstOrCreate(
            ['tutor_id' => $tutor->id, 'student_id' => $student->id],
            ['last_message_at' => now()]
        );
        Message::create([
            'conversation_id' => $conversation->id,
            'user_id'         => $tutor->id,
            'content'         => "Новое домашнее задание: {$request->title}",
        ]);
        $conversation->update(['last_message_at' => now()]);
    }

    if ($studentId) {
        return redirect()->route('tutor.messages.show', $studentId)
            ->with('success', 'Домашнее задание отправлено!');
    } else {
        return redirect()->route('tutor.courses')
            ->with('success', 'Домашние задания созданы для всех учеников курса!');
    }
}
    public function checkHomework(Request $request, $submissionId)
{
    $request->validate([
        'feedback' => 'nullable|string',
        'status'   => 'required|in:checked,pending',
    ]);

    $submission = HomeworkSubmission::with('template')->findOrFail($submissionId);
    $tutor = Auth::user();
    if ($request->status != 'checked' && empty($request->feedback)) {
        return redirect()->back()->with('error', 'При незачёте необходимо указать комментарий');
    }

    $submission->update([
        'feedback' => $request->feedback,
        'status'   => $request->status,
    ]);

    // Пересчитываем прогресс студента
    CourseProgress::recalc($submission->student_id, $submission->template->course_id);

    // Отправляем сообщение в чат
    $conversation = Conversation::where('tutor_id', $tutor->id)
        ->where('student_id', $submission->student_id)
        ->first();

    if ($conversation) {
        $statusText = $request->status == 'checked' ? '✅ ЗАЧТЕНО' : '❌ НЕ ЗАЧТЕНО';
        $feedbackText = $request->feedback ? " Комментарий: {$request->feedback}" : '';
        Message::create([
            'conversation_id' => $conversation->id,
            'user_id'         => $tutor->id,
            'content'         => "Домашнее задание \"{$submission->template->title}\" - {$statusText}.{$feedbackText}",
        ]);
        $conversation->update(['last_message_at' => now()]);
    }

    return redirect()->route('tutor.messages.show', $submission->student_id)
        ->with('success', $request->status == 'checked' ? 'Домашнее задание зачтено!' : 'Домашнее задание не зачтено');
}
  public function showConversation($studentId)
{
    $tutorId = Auth::id();
    $student = User::where('id', $studentId)->where('role', 'student')->firstOrFail();

    // Получаем курсы студента, где репетитор = текущий пользователь
    $studentCourses = Course::where('tutor_id', $tutorId)
        ->whereHas('courseProgress', fn($q) => $q->where('user_id', $studentId))
        ->get();

    // Чат
    $conversation = Conversation::firstOrCreate(
        ['tutor_id' => $tutorId, 'student_id' => $studentId],
        ['last_message_at' => now()]
    );

    $messages = Message::where('conversation_id', $conversation->id)
        ->with('user')
        ->orderBy('created_at', 'asc')
        ->get();

    Message::where('conversation_id', $conversation->id)
        ->where('user_id', $studentId);

    $homeworks = collect();
    foreach ($studentCourses as $course) {
        $templates = HomeworkTemplate::where('course_id', $course->id)
            ->orderBy('created_at', 'asc')
            ->get();
        foreach ($templates as $template) {
            $submission = HomeworkSubmission::where('template_id', $template->id)
                ->where('student_id', $studentId)
                ->first();
            $template->submission = $submission;
            $homeworks->push($template);
        }
    }

    return view('tutor.messages', compact(
        'conversation',
        'student',
        'messages',
        'studentCourses',
        'homeworks',
        'studentId'
    ));
}
    public function sendMessage(Request $request, $conversationId)
    {
        $request->validate(['content' => 'required|string|max:5000']);
        $conversation = Conversation::findOrFail($conversationId);
        $tutorId = Auth::id();
        if ($conversation->tutor_id != $tutorId) abort(403);

        $message = Message::create([
            'conversation_id' => $conversationId,
            'user_id'         => $tutorId,
            'content'         => $request->content,
        ]);
        $conversation->update(['last_message_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => [
                'id'         => $message->id,
                'content'    => $message->content,
                'created_at' => $message->created_at->format('H:i'),
                'user_id'    => $message->user_id,
            ]
        ]);
    }

    public function getNewMessages($conversationId, $lastMessageId)
    {
        $conversation = Conversation::findOrFail($conversationId);
        if ($conversation->tutor_id != Auth::id()) abort(403);

        $messages = Message::where('conversation_id', $conversationId)
            ->where('id', '>', $lastMessageId)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(fn($m) => [
                'id'         => $m->id,
                'content'    => $m->content,
                'created_at' => $m->created_at->format('H:i'),
                'user_id'    => $m->user_id,
            ]);

        Message::where('conversation_id', $conversationId)
            ->where('user_id', $conversation->student_id);

        return response()->json(['success' => true, 'messages' => $messages]);
    }

    public function typingStatus(Request $request, $conversationId)
    {
        $conversation = Conversation::findOrFail($conversationId);
        if ($conversation->tutor_id != Auth::id()) abort(403);

        if ($request->is_typing) {
            cache(['typing_' . $conversationId => $conversation->student_id], now()->addSeconds(3));
        } else {
            cache()->forget('typing_' . $conversationId);
        }
        return response()->json(['success' => true]);
    }

    public function courses()
    {
        $courses = Course::where('tutor_id', Auth::id())
            ->withCount(['courseProgress as students_count' => function ($q) {
                $q->selectRaw('COUNT(DISTINCT user_id)');
            }])
            ->latest()
            ->paginate(12);

        $averageRating = Rating::where('tutor_id', Auth::id())->avg('rating') ?: 0;
        $totalReviews = Rating::where('tutor_id', Auth::id())->count();

        return view('tutor.courses', compact('courses', 'averageRating', 'totalReviews'));
    }

    public function createCourse()
    {
        $user = Auth::user();
        if (!$user->subject_id) {
            return redirect()->route('tutor.profile')->with('error', 'Сначала укажите свой предмет в профиле!');
        }

        $subjects = Subject::orderBy('name')->get();
        return view('tutor.create-course', compact('subjects', 'user'));
    }

    public function storeCourse(Request $request)
    {
        $user = Auth::user();

        if ($request->subject_id != $user->subject_id) {
            return redirect()->back()->with('error', 'Вы можете создавать курсы только по своему предмету!');
        }

        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'required|string',
            'subject_id'       => 'required|exists:subjects,id',
            'total_videos'     => 'required|integer|min:0|max:20',
            'total_homeworks'  => 'required|integer|min:0|max:20',
            'total_call_minutes' => 'nullable|integer|min:0|max:1000',
            'video_titles'     => 'array|size:' . ($request->total_videos ?? 0),
            'video_urls'       => 'array|size:' . ($request->total_videos ?? 0),
            'homework_titles'  => 'array|size:' . ($request->total_homeworks ?? 0),
            'homework_files'   => 'array|size:' . ($request->total_homeworks ?? 0),
        ]);

        $slug = $this->generateUniqueSlug($validated['title']);

        $course = Course::create([
            'tutor_id'        => Auth::id(),
            'subject_id'      => $validated['subject_id'],
            'title'           => $validated['title'],
            'slug'            => $slug,
            'description'     => $validated['description'],
            'total_videos'    => $validated['total_videos'],
            'total_homeworks' => $validated['total_homeworks'],
            'total_call_minutes' => $request->total_call_minutes ?? 240,
        ]);

        if ($request->has('video_titles') && $request->total_videos > 0) {
            for ($i = 0; $i < $request->total_videos; $i++) {
                if (isset($request->video_titles[$i]) && isset($request->video_urls[$i])) {
                    VideoLesson::create([
                        'course_id'  => $course->id,
                        'title'      => $request->video_titles[$i],
                        'video_url'  => $request->video_urls[$i],
                    ]);
                }
            }
        }

        if ($request->has('homework_titles') && $request->total_homeworks > 0) {
    for ($i = 0; $i < $request->total_homeworks; $i++) {
        $filePath = null;
        if (isset($request->homework_files[$i]) && $request->homework_files[$i]->isValid()) {
            $file = $request->homework_files[$i];
            $filename = time() . '_' . $i . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('homeworks/tutor', $filename, 'public');
        }

        HomeworkTemplate::create([
            'course_id'   => $course->id,
            'tutor_id'    => Auth::id(),
            'title'       => $request->homework_titles[$i],
            'tasks'       => $filePath,
        ]);
    }
}

        return redirect()->route('tutor.courses')->with('success', 'Курс успешно создан!');
    }
    public function deleteVideo($videoId)
    {
        $video = VideoLesson::findOrFail($videoId);

        // Проверяем, что видео принадлежит курсу репетитора
        if ($video->course->tutor_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Нет доступа'], 403);
        }

        $video->delete();

        return response()->json(['success' => true]);
    }

    public function deleteHomework($templateId)
{
    $template = HomeworkTemplate::findOrFail($templateId);
    if ($template->course->tutor_id !== Auth::id()) abort(403);
    $template->delete();
    return response()->json(['success' => true]);
}

    private function generateUniqueSlug($title)
    {
        $translit = [
            'а' => 'a',
            'б' => 'b',
            'в' => 'v',
            'г' => 'g',
            'д' => 'd',
            'е' => 'e',
            'ё' => 'e',
            'ж' => 'zh',
            'з' => 'z',
            'и' => 'i',
            'й' => 'y',
            'к' => 'k',
            'л' => 'l',
            'м' => 'm',
            'н' => 'n',
            'о' => 'o',
            'п' => 'p',
            'р' => 'r',
            'с' => 's',
            'т' => 't',
            'у' => 'u',
            'ф' => 'f',
            'х' => 'h',
            'ц' => 'ts',
            'ч' => 'ch',
            'ш' => 'sh',
            'щ' => 'sch',
            'ъ' => '',
            'ы' => 'y',
            'ь' => '',
            'э' => 'e',
            'ю' => 'yu',
            'я' => 'ya'
        ];
        $slug = strtolower(strtr($title, $translit));
        $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
        $slug = trim($slug, '-');
        $slug = preg_replace('/-+/', '-', $slug);
        if (empty($slug)) $slug = 'course';
        $original = $slug;
        $counter = 1;
        while (Course::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $counter++;
        }
        return $slug;
    }

  public function editCourse(Course $course)
{
    if ($course->tutor_id !== Auth::id()) abort(403);
    $course->load(['videoLessons', 'homeworkTemplates']);
    return view('tutor.edit-course', compact('course'));
}
    public function updateCourse(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'subject_id'  => 'required|exists:subjects,id',
        ]);

        $course->update([
            'title'       => $validated['title'],
            'description' => $validated['description'],
        ]);


if ($request->has('existing_homework_ids')) {
    foreach ($request->existing_homework_ids as $index => $homeworkId) {
        $template = HomeworkTemplate::find($homeworkId);
        if ($template && $template->course_id == $course->id) {
            $data = ['title' => $request->existing_homework_titles[$index]];
            if ($request->hasFile('existing_homework_files') && isset($request->file('existing_homework_files')[$index])) {
                $file = $request->file('existing_homework_files')[$index];
                if ($file && $file->isValid()) {
                    $filename = time() . '_' . $index . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs('homeworks/tutor', $filename, 'public');
                    $data['tasks'] = $filePath;
                }
            }
            $template->update($data);
        }
    }
}

// Добавляем новые шаблоны
if ($request->has('new_homework_titles')) {
    for ($i = 0; $i < count($request->new_homework_titles); $i++) {
        if (!empty($request->new_homework_titles[$i]) && $request->hasFile('new_homework_files') && isset($request->file('new_homework_files')[$i])) {
            $file = $request->file('new_homework_files')[$i];
            if ($file && $file->isValid()) {
                $filename = time() . '_' . $i . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('homeworks/tutor', $filename, 'public');
                HomeworkTemplate::create([
                    'course_id' => $course->id,
                    'tutor_id'  => Auth::id(),
                    'title'     => $request->new_homework_titles[$i],
                    'tasks'     => $filePath,
                ]);
            }
        }
    }
}

        return redirect()->route('tutor.courses')->with('success', 'Курс успешно обновлен!');
    }

    public function destroyCourse(Course $course)
    {
        if ($course->tutor_id !== Auth::id()) abort(403);
        $course->delete();
        return redirect()->route('tutor.courses')->with('success', 'Курс удалён');
    }

    public function updateAppointmentStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        if ($appointment->tutor_id !== Auth::id()) abort(403);
        $appointment->status = $request->status;
        $appointment->save();
        return response()->json(['success' => true]);
    }

    public function studentDetails($userId)
    {
        $student = User::findOrFail($userId);
        $tutorId = Auth::id();

        $appointments = Appointment::where('tutor_id', $tutorId)
            ->where('student_id', $userId)
            ->with('course')
            ->orderBy('date', 'desc')
            ->paginate(10);

        $studentCourses = Course::where('tutor_id', $tutorId)
            ->whereHas('courseProgress', fn($q) => $q->where('user_id', $userId))
            ->get();

        foreach ($studentCourses as $course) {
            $totalVideos = $course->videoLessons()->count();
            $progress = CourseProgress::where('user_id', $userId)->where('course_id', $course->id)->first();
            $course->total_lessons = $totalVideos;
            $course->completed_lessons = $progress ? $progress->completed_videos : 0;
            $course->progress_percent = $totalVideos > 0 ? round(($course->completed_lessons / $totalVideos) * 100) : 0;
            $course->is_completed = $progress ? $progress->is_completed : false;
            $course->lessons = $course->videoLessons()->orderBy('created_at', 'asc')->get();
        }

        $studentRating = Rating::where('tutor_id', $tutorId)->where('student_id', $userId)->first();

        return view('tutor.student-details', compact('student', 'appointments', 'studentCourses', 'studentRating'));
    }

    public function showAppointmentForm($studentId)
    {
        $student = User::findOrFail($studentId);
        $tutorId = Auth::id();

        $studentCourses = Course::where('tutor_id', $tutorId)
            ->whereHas('courseProgress', fn($q) => $q->where('user_id', $studentId))
            ->get();

        if ($studentCourses->isEmpty()) {
            return redirect()->back()->with('error', 'У ученика нет активных курсов для записи на занятие.');
        }

        $availableDates = [];
        for ($i = 1; $i <= 30; $i++) {
            $date = Carbon::now()->addDays($i);
            if (!in_array($date->dayOfWeek, [6, 0])) {
                $availableDates[$date->format('Y-m-d')] = $date->translatedFormat('l, d.m.Y');
            }
        }
        $selectedDate = array_key_first($availableDates);
        $timeSlots = Appointment::getAvailableSlots($tutorId, $selectedDate);
        $appointments = Appointment::where('tutor_id', $tutorId)
            ->where('student_id', $studentId)
            ->where('date', '>=', now()->format('Y-m-d'))
            ->orderBy('date')->orderBy('time')->get();

        return view('tutor.appointment', compact(
            'student',
            'studentCourses',
            'availableDates',
            'timeSlots',
            'selectedDate',
            'appointments',
            'studentId'
        ));
    }

    public function getAvailableTimeSlots(Request $request)
    {
        $request->validate(['date' => 'required|date', 'student_id' => 'required|exists:users,id']);
        $timeSlots = Appointment::getAvailableSlots(Auth::id(), $request->date);
        return response()->json(['timeSlots' => $timeSlots]);
    }

    public function storeAppointment(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'course_id'  => 'required|exists:courses,id',
            'date'       => 'required|date|after_or_equal:today',
            'time'       => 'required|date_format:H:i',
        ]);

        $tutorId = Auth::id();
        $studentId = $request->student_id;
        $courseId = $request->course_id;

        $course = Course::where('id', $courseId)->where('tutor_id', $tutorId)->firstOrFail();
        $timeFormatted = $request->time;

        $existing = Appointment::where('tutor_id', $tutorId)
            ->where('date', $request->date)
            ->where('time', $timeFormatted)
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Это время уже занято');
        }

        $appointment = Appointment::create([
            'student_id'       => $studentId,
            'tutor_id'         => $tutorId,
            'course_id'        => $courseId,
            'date'             => $request->date,
            'time'             => $timeFormatted,
            'duration_minutes' => 60,
            'status'           => 'confirmed',
        ]);

        CourseProgress::recalc($studentId, $courseId);

        $conversation = Conversation::where('tutor_id', $tutorId)
            ->where('student_id', $studentId)
            ->first();

        if ($conversation) {
            $dateFormatted = Carbon::parse($request->date)->format('d.m.Y');
            Message::create([
                'conversation_id' => $conversation->id,
                'user_id'         => $tutorId,
                'content'         => "Видеосозвон назначен на {$dateFormatted} в {$request->time}",
            ]);
            $conversation->update(['last_message_at' => now()]);
        }

        return redirect()->route('tutor.appointments.create', $studentId)
            ->with('success', 'Видеосозвон запланирован!');
    }

    public function cancelAppointment($id)
    {
        $appointment = Appointment::findOrFail($id);
        if ($appointment->tutor_id != Auth::id()) abort(403);
        $appointment->status = 'cancelled'; 
        $appointment->save();

        if ($appointment->course_id) {
            CourseProgress::recalc($appointment->student_id, $appointment->course_id);
        }

        $conversation = Conversation::where('tutor_id', $appointment->tutor_id)
            ->where('student_id', $appointment->student_id)
            ->first();
        if ($conversation) {
            Message::create([
                'conversation_id' => $conversation->id,
                'user_id'         => Auth::id(),
                'content'         => "Занятие отменено",
            ]);
            $conversation->update(['last_message_at' => now()]);
        }
        return redirect()->back()->with('success', 'Запись отменена');
    }

   public function completeAppointment($id)
{
    $appointment = Appointment::findOrFail($id);
    if ($appointment->tutor_id != Auth::id()) abort(403);

    if ($appointment->status != 'completed') {
        $appointment->status = 'completed';
        $appointment->save();

        if ($appointment->course_id) {
            CourseProgress::recalc($appointment->student_id, $appointment->course_id);
        }
    }

    return redirect()->back()->with('success', 'Видеосозвон отмечен как проведённый');
}
    public function students()
{
    $tutorId = Auth::id();
    $tutorCourseIds = Course::where('tutor_id', $tutorId)->pluck('id')->toArray();

    $studentsList = User::where('role', 'student')
        ->whereHas('courseProgress', function ($q) use ($tutorCourseIds) {
            $q->whereIn('course_id', $tutorCourseIds);
        })
        ->whereHas('subscriptions', function ($q) {
            $q->where('status', 'active')
                ->where('expires_at', '>', now())
                ->whereHas('tariff', fn($tq) => $tq->where('slug', '!=', 'trial'));
        })
        ->with(['courseProgress' => function ($q) use ($tutorCourseIds) {
            $q->whereIn('course_id', $tutorCourseIds);
        }])
        ->paginate(10); 

    foreach ($studentsList as $student) {
        $coursesData = [];
        $studentCourses = Course::where('tutor_id', $tutorId)
            ->whereHas('courseProgress', fn($q) => $q->where('user_id', $student->id))
            ->get();
        foreach ($studentCourses as $course) {
            $totalVideos = $course->videoLessons()->count();
            $watchedVideos = CourseProgress::where('user_id', $student->id)
                ->where('course_id', $course->id)->value('completed_videos') ?? 0;

            $totalHomeworks = HomeworkTemplate::where('course_id', $course->id)->count();
        $completedHomeworks = HomeworkSubmission::where('student_id', $student->id)
            ->whereHas('template', fn($q) => $q->where('course_id', $course->id))
            ->where('status', 'checked')
            ->count();

            $totalCalls = (int)($course->total_call_minutes / 60);
            $completedCalls = Appointment::where('course_id', $course->id)
                ->where('student_id', $student->id)
                ->where('status', 'completed')
                ->count();
            $totalItems = $totalVideos + $totalHomeworks + $totalCalls;
            $completedItems = $watchedVideos + $completedHomeworks + $completedCalls;
            $percent = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;

            $coursesData[] = [
                'title' => $course->title,
                'total_lessons' => $totalVideos,
                'completed_lessons' => $watchedVideos,
                'total_homeworks' => $totalHomeworks,
                'completed_homeworks' => $completedHomeworks,
                'total_calls' => $totalCalls,
                'completed_calls' => $completedCalls,
                'progress_percent' => $percent,
                'is_completed' => ($totalItems > 0 && $completedItems >= $totalItems),
            ];
        }
        $student->courses_data = $coursesData;
    }

    return view('tutor.students', compact('studentsList'));
}
}
