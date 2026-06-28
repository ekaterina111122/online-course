<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;
    protected $table = 'appointments';
    protected $fillable = [
        'student_id',
        'tutor_id',
        'course_id',
        'date',
        'time',
        'duration_minutes',
        'status'
    ];
    protected $casts = [
        'date' => 'date',
        'time' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    public static function getBookedSlots($tutorId, $date)
    {
        return self::where('tutor_id', $tutorId)
            ->where('date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('time')
            ->toArray();
    }
    public static function getAvailableSlots($tutorId, $date)
    {
        $bookedSlots = self::getBookedSlots($tutorId, $date);

        $allSlots = [
            '10:00' => '10:00',
            '11:00' => '11:00',
            '12:00' => '12:00',
            '13:00' => '13:00',
            '14:00' => '14:00',
            '15:00' => '15:00',
            '16:00' => '16:00',
            '17:00' => '17:00',
        ];

        return array_diff_key($allSlots, array_flip($bookedSlots));
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'confirmed'])
                     ->where('date', '>=', now()->toDateString());
    }
}