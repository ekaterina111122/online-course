<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseProgress extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'course_id',
        'total_lessons',
        'completed_lessons',
        'completed_videos',
        'completed_tasks',
        'total_calls',
        'completed_calls',
        'is_completed',
    ];
    
    protected $casts = [
        'is_completed' => 'boolean',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function course()
    {
        return $this->belongsTo(Course::class);
    }


public static function recalc($userId, $courseId)
{
    $course = Course::find($courseId);
    if (!$course) return null;

    // Видео
    $totalVideos = VideoLesson::where('course_id', $courseId)->count();
    $watchedVideos = VideoView::where('user_id', $userId)
        ->whereHas('videoLesson', fn($q) => $q->where('course_id', $courseId))
        ->count();

    // Домашние задания (только для этого студента, если привязаны)
   $totalHomeworks = HomeworkTemplate::where('course_id', $courseId)->count();
$completedHomeworks = HomeworkSubmission::where('student_id', $userId)
    ->whereHas('template', fn($q) => $q->where('course_id', $courseId))
    ->where('status', 'checked')
    ->count();

    // Видеозвонки (только по этому курсу)
    $totalCalls = (int)($course->total_call_minutes / 60);
$completedCalls = Appointment::where('course_id', $courseId)
    ->where('student_id', $userId)
    ->where('status', 'completed')
    ->count();

    $totalItems = $totalVideos + $totalHomeworks + $totalCalls;
    $completedItems = $watchedVideos + $completedHomeworks + $completedCalls;
    $isCompleted = ($totalItems > 0 && $completedItems >= $totalItems);

    return self::updateOrCreate(
        ['user_id' => $userId, 'course_id' => $courseId],
        [
            'total_lessons'     => $totalVideos,
            'completed_lessons' => $watchedVideos,
            'completed_videos'  => $watchedVideos,
            'completed_tasks'   => $completedHomeworks,
            'total_calls'       => $totalCalls,
            'completed_calls'   => $completedCalls,
            'is_completed'      => $isCompleted,
        ]
    );
}
}