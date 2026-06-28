<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
    'first_name', 'last_name', 'email', 'phone', 'password', 
    'role', 'balance', 'ava', 'subject_id', 'diplom', 'verif_status', 'verif_at'
];


    protected $hidden = [
        'password',
        'remember_token',
    ];
protected $casts = [
    'verif_at' => 'datetime',
    'email_verified_at' => 'datetime',
    'balance' => 'decimal:2',
];
    
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
    
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->subscriptions()
                    ->where('status', 'active')
                    ->where('expires_at', '>', now())
                    ->first(); 
    }
    
    public function courses()
    {
        return $this->hasMany(Course::class, 'tutor_id');
    }

    public function isTutor()
    {
        return $this->role === 'tutor';
    }
    
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
    
    public function isStudent()
    {
        return $this->role === 'student';
    }
    
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
    public function canWorkAsTutor(): bool
{
    return $this->role === 'tutor' && $this->verif_status === 'approved';
}
    public function hasActiveSubscription()
    {
        return $this->activeSubscription()->exists();
    }
    
    public function tutorCourses()
    {
        return $this->hasMany(Course::class, 'tutor_id');
    }
    
    public function appointmentsAsTutor()
    {
        return $this->hasMany(Appointment::class, 'tutor_id');
    }
    
    public function receivedRatings()
    {
        return $this->hasMany(Rating::class, 'tutor_id');
    }
    
    public function givenRatings()
    {
        return $this->hasMany(Rating::class, 'student_id');
    }
    
    public function getAverageRatingAttribute()
    {
        if (!$this->isTutor()) {
            return null;
        }
        
        $avg = $this->receivedRatings()->avg('rating');
        return $avg ? round($avg, 2) : null;
    }
    
    public function getTotalReviewsAttribute()
    {
        if (!$this->isTutor()) {
            return null;
        }
        
        return $this->receivedRatings()->count();
    }
    
    public function getLatestReviewsAttribute()
    {
        if (!$this->isTutor()) {
            return collect();
        }
        
        return $this->receivedRatings()
            ->with('student')
            ->latest()
            ->limit(5)
            ->get();
    }
    
    public function getAvatarUrlAttribute()
    {
        if ($this->ava && Storage::disk('public')->exists($this->ava)) {
            return Storage::url($this->ava);
        }
        return null;
    }
    
    public function courseProgress()
    {
        return $this->hasMany(CourseProgress::class, 'user_id');
    }
    
    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'course_progress', 'user_id', 'course_id')
                    ->withPivot('total_lessons', 'completed_lessons', 'is_completed')
                    ->withTimestamps();
    }
    
    public function messages()
    {
        return $this->hasMany(Message::class);
    }
    
    public function conversationsAsStudent()
    {
        return $this->hasMany(Conversation::class, 'student_id');
    }
    
    public function conversationsAsTutor()
    {
        return $this->hasMany(Conversation::class, 'tutor_id');
    }
    
    public function appointmentsAsStudent()
    {
        return $this->hasMany(Appointment::class, 'student_id');
    }
    
    public function getCourseProgress($courseId)
    {
        return $this->courseProgress()->where('course_id', $courseId)->first();
    }
    
    public function getOverallProgressAttribute()
    {
        $progresses = $this->courseProgress;
        
        if ($progresses->isEmpty()) {
            return 0;
        }
        
        $totalCompleted = $progresses->sum('completed_lessons');
        $totalLessons = $progresses->sum('total_lessons');
        
        return $totalLessons > 0 ? round(($totalCompleted / $totalLessons) * 100) : 0;
    }
}