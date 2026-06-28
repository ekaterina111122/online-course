<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Appointment;
use App\Models\CourseProgress;
use App\Models\Subscription;
use App\Models\Course;
use App\Models\VideoLesson;
use App\Models\HomeworkSubmission;
use App\Models\HomeworkTemplate;
use App\Models\Certificate;

class ProfileController extends Controller
{
    
public function profile()
{
    $user = Auth::user();

    $activeSubscriptions = Subscription::where('user_id', $user->id)
        ->where('status', 'active')
        ->where('expires_at', '>', now())
        ->with('tariff')
        ->get();

    $expiredSubscriptions = Subscription::where('user_id', $user->id)
        ->where(function($q) {
            $q->where('status', 'expired')->orWhere('expires_at', '<=', now());
        })
        ->with('tariff')
        ->orderBy('expires_at', 'desc')
        ->get();

    // Получаем прогресс по курсам
    // Получаем прогресс по курсам
$coursesProgress = CourseProgress::where('user_id', $user->id)
    ->with('course')
    ->get();

$coursesWithProgress = collect();

foreach ($coursesProgress as $progress) {
    $course = $progress->course;

    // --- 1. Видео ---
    $totalVideos = VideoLesson::where('course_id', $course->id)->count();
    $watchedVideos = $progress->completed_videos ?? 0;   // из CourseProgress

    // --- 2. Домашние задания ---
    $totalHomeworks = HomeworkTemplate::where('course_id', $course->id)->count();
    $completedHomeworks = HomeworkSubmission::where('student_id', $user->id)
        ->whereHas('template', fn($q) => $q->where('course_id', $course->id))
        ->where('status', 'checked')
        ->count();

    // --- 3. Созвоны (как в show, а не по количеству записей в appointments) ---
    $expectedCalls = (int)($course->total_call_minutes / 60); // сколько занятий заложено в курсе
    $completedCalls = Appointment::where('course_id', $course->id)
        ->where('student_id', $user->id)
        ->where('status', 'completed')
        ->count();

    // --- 4. Итоговый прогресс ---
    $totalItems = $totalVideos + $totalHomeworks + $expectedCalls;
    $completedItems = $watchedVideos + $completedHomeworks + $completedCalls;
    $progressPercent = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;

    $isFullyCompleted = $progress->is_completed == 1;
    $certificate = Certificate::where('user_id', $user->id)
        ->where('course_id', $course->id)
        ->first();

    // Добавляем все поля в объект $progress для удобного вывода в шаблоне
    $progress->total_videos = $totalVideos;
    $progress->watched_videos = $watchedVideos;
    $progress->total_homeworks = $totalHomeworks;
    $progress->completed_homeworks = $completedHomeworks;
    $progress->total_calls = $expectedCalls;        // ← ключевое изменение
    $progress->completed_calls = $completedCalls;
    $progress->total_items = $totalItems;
    $progress->completed_items = $completedItems;
    $progress->progress_percent = $progressPercent;
    $progress->is_fully_completed = $isFullyCompleted;
    $progress->has_certificate = !is_null($certificate);
    $progress->certificate = $certificate;

    $coursesWithProgress->push($progress);
}
    // Записи на видеосозвоны
    $upcomingAppointments = Appointment::where('student_id', $user->id)
        ->where('status', 'confirmed')
        ->where('date', '>=', now()->format('Y-m-d'))
        ->with(['tutor' => function($q) {
            $q->select('id', 'first_name', 'last_name', 'ava');
        }])
        ->orderBy('date', 'asc')
        ->orderBy('time', 'asc')
        ->get();

    $pastAppointments = Appointment::where('student_id', $user->id)
        ->where(function($q) {
            $q->where('status', 'completed')
              ->orWhere('status', 'cancelled')
              ->orWhere('date', '<', now()->format('Y-m-d'));
        })
        ->with(['tutor' => function($q) {
            $q->select('id', 'first_name', 'last_name', 'ava');
        }])
        ->orderBy('date', 'desc')
        ->orderBy('time', 'desc')
        ->limit(5)
        ->get();

    $insufficientBalance = session('insufficient_balance', false);
    $pendingCourse = session('pending_course');
    $pendingTariff = session('pending_tariff');

    return view('profile.index', compact(
        'user',
        'activeSubscriptions',
        'expiredSubscriptions',
        'coursesWithProgress',
        'upcomingAppointments',
        'pastAppointments',
        'insufficientBalance',
        'pendingCourse',
        'pendingTariff'
    ));
} 

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'phone'      => 'nullable|string|max:20',
            'avatar'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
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
            
            // Очищаем только имя файла от недопустимых символов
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
    return response()->json(['success' => true]);
}

        return redirect()->route('profile')->with('success', 'Профиль успешно обновлен');
    }

    public function addBalance(Request $request)
    {
        $request->validate(['amount' => 'required|numeric|min:1']);
        $user = Auth::user();
        $user->balance += $request->amount;
        $user->save();

        if ($request->has('return_to_course') && $request->has('course_slug') && $request->has('tariff_id')) {
            return redirect()->route('course.show', $request->course_slug)
                ->with('success', 'Баланс пополнен! Теперь вы можете оформить подписку.')
                ->with('tariff_id', $request->tariff_id);
        }

        return redirect()->route('profile')->with('success', 'Баланс успешно пополнен!');
    }
}