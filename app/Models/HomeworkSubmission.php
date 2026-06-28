<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeworkSubmission extends Model
{
    use HasFactory;

    protected $table = 'homework_submissions';

    protected $fillable = [
        'template_id', 'student_id', 'status', 'student_file', 'feedback'
    ];

    public function template()
    {
        return $this->belongsTo(HomeworkTemplate::class, 'template_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}