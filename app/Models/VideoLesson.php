<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoLesson extends Model
{
    use HasFactory;
    protected $fillable = [
        'course_id',
        'title', 
        'video_url',        
    ];
      public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
