<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;

class VideoCallController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show($appointmentId)
    {
        $appointment = Appointment::with(['student', 'tutor', 'course'])
            ->findOrFail($appointmentId);
        
        $user = Auth::user();
        
        // Проверяем, что текущий пользователь – либо ученик, либо репетитор этого занятия
        if ($user->id != $appointment->student_id && $user->id != $appointment->tutor_id) {
            abort(403, 'У вас нет доступа к этому видеозвонку');
        }
        
        $roomName = 'appointment_' . $appointmentId;
        $jitsiDomain = 'meet.jit.si'; // можно заменить на свой домен
        
        // Определяем отображаемое имя для Jitsi
        if ($user->id == $appointment->tutor_id) {
            $displayName = $appointment->tutor->first_name . ' ' . $appointment->tutor->last_name . ' (Репетитор)';
        } else {
            $displayName = $appointment->student->first_name . ' ' . $appointment->student->last_name;
        }
        
        return view('video-call', compact('appointment', 'roomName', 'jitsiDomain', 'displayName'));
    }
}