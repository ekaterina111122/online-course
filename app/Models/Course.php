<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'subject_id', 'tutor_id', 'title', 'slug', 'description', 
        'total_videos', 'total_homeworks', 'total_call_minutes'
    ];

    public function getTotalCallHoursAttribute()
    {
        return floor($this->total_call_minutes / 60);
    }

    public function getRemainingCallMinutesAttribute()
    {
        return $this->total_call_minutes - ($this->call_minutes_used ?? 0);
    }

    public function getRemainingCallHoursAttribute()
    {
        return floor($this->getRemainingCallMinutesAttribute() / 60);
    }

    public function hasRemainingCallTime()
    {
        return $this->getRemainingCallMinutesAttribute() > 0;
    }
public function homeworkTemplates()
{
    return $this->hasMany(HomeworkTemplate::class, 'course_id');
}


    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }



    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function videoLessons()
    {
        return $this->hasMany(VideoLesson::class);
    }

    public function courseProgress()
    {
        return $this->hasMany(CourseProgress::class);
    }

    
    public function hasAccess($userId)
    {
        $hasSubscription = Subscription::where('user_id', $userId)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->exists();
        
        $hasProgress = CourseProgress::where('user_id', $userId)
            ->where('course_id', $this->id)
            ->exists();
        
        return $hasSubscription || $hasProgress;
    }

    public function getStudentsCountAttribute()
    {
        return $this->courseProgress()->distinct('user_id')->count('user_id');
    }

    public function getAverageProgressAttribute()
    {
        $progresses = $this->courseProgress;
        
        if ($progresses->isEmpty()) {
            return 0;
        }
        
        $totalCompleted = $progresses->sum('completed_lessons');
        $totalLessons = $progresses->sum('total_lessons');
        
        return $totalLessons > 0 ? round(($totalCompleted / $totalLessons) * 100) : 0;
    }

public function reviews()
{
    return $this->hasMany(Review::class)->where('status', Review::STATUS_APPROVED);
}

public function allReviews()
{
    return $this->hasMany(Review::class);
}

public function getAverageRatingAttribute()
{
    return $this->reviews()->avg('rating') ?? 0;
}

public function getReviewsCountAttribute()
{
    return $this->reviews()->count();
}
}