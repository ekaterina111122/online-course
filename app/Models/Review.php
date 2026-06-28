<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'course_id', 'rating', 'comment', 'status'
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public static function getCourseAverageRating($courseId)
    {
        return self::where('course_id', $courseId)
            ->where('status', self::STATUS_APPROVED)
            ->avg('rating') ?? 0;
    }

    public static function getCourseReviewsCount($courseId)
    {
        return self::where('course_id', $courseId)
            ->where('status', self::STATUS_APPROVED)
            ->count();
    }
}