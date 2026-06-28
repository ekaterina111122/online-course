<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeworkTemplate extends Model
{
    use HasFactory;

    protected $table = 'homework_templates';

    protected $fillable = [
        'course_id', 'title', 'tasks'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    public function submissions()
    {
        return $this->hasMany(HomeworkSubmission::class, 'template_id');
    }
}