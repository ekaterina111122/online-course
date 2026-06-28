<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = ['tutor_id', 'student_id', 'last_message_at'];
    
    protected $dates = ['last_message_at'];
    
    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }
    
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
    
    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}