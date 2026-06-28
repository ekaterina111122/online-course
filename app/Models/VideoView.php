<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoView extends Model
{
    public $timestamps = false;
    
    protected $fillable = [
        'user_id', 'video_lesson_id', 'watched_at'
    ];
    
    protected $casts = [
        'watched_at' => 'datetime'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function videoLesson()
    {
        return $this->belongsTo(VideoLesson::class);
    }
    
    public function course()
    {
        return $this->hasOneThrough(Course::class, VideoLesson::class, 'id', 'id', 'video_lesson_id', 'course_id');
    }
}