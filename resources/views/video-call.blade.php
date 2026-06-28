@extends('layouts.app')

@section('title', 'Видеозвонок')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-gradient-primary text-white py-3" style="background: linear-gradient(135deg, #9b59b6, #6c3483);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-video me-2"></i>
                            Видеозвонок
                            @if(Auth::id() == $appointment->tutor_id)
                                с {{ $appointment->student->first_name }} {{ $appointment->student->last_name }}
                            @else
                                с {{ $appointment->tutor->first_name }} {{ $appointment->tutor->last_name }}
                            @endif
                        </h4>
                        <a href="{{ url()->previous() }}" class="btn btn-light rounded-pill">
                            <i class="fas fa-times me-1"></i>Выйти
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div id="jitsi-container" style="height: 70vh; min-height: 500px;"></div>
                </div>
                <div class="card-footer bg-light text-muted d-flex justify-content-between">
                    <span><i class="fas fa-info-circle me-1"></i> Комната: <strong>{{ $roomName }}</strong></span>
                    <span><i class="fas fa-book me-1"></i> Курс: {{ $appointment->course->title ?? 'Не указан' }}</span>
                    <span><i class="fas fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($appointment->date)->format('d.m.Y') }} {{ $appointment->time }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://meet.jit.si/external_api.js"></script>
<script>
    const domain = '{{ $jitsiDomain }}';
    const options = {
        roomName: '{{ $roomName }}',
        parentNode: document.getElementById('jitsi-container'),
        userInfo: {
            displayName: '{{ $displayName }}',
            email: '{{ Auth::user()->email }}'
        },
        configOverwrite: {
            startWithAudioMuted: false,
            startWithVideoMuted: false,
            prejoinPageEnabled: false,
            enableClosePage: true,
            disableDeepLinking: true
        },
        interfaceConfigOverwrite: {
            SHOW_JITSI_WATERMARK: false,
            SHOW_WATERMARK_FOR_GUESTS: false,
            TOOLBAR_BUTTONS: [
                'microphone', 'camera', 'closedcaptions', 'desktop', 'fullscreen',
                'fodeviceselection', 'hangup', 'profile', 'chat', 'settings',
                'raisehand', 'videoquality', 'filmstrip', 'tileview'
            ]
        }
    };
    
    const api = new JitsiMeetExternalAPI(domain, options);
    
    // Слушаем событие выхода из конференции
    api.addEventListener('videoConferenceLeft', () => {
        // Отправляем AJAX-запрос, чтобы отметить звонок как проведённый (только для репетитора)
        @if(Auth::id() == $appointment->tutor_id && $appointment->status != 'completed')
            fetch('{{ route("tutor.appointments.complete", $appointment->id) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({})
            }).then(() => {
                window.location.href = '{{ route("tutor.profile") }}';
            }).catch(() => {
                window.location.href = '{{ route("tutor.profile") }}';
            });
        @else
            window.history.back();
        @endif
    });
</script>

<style>
    #jitsi-container iframe {
        width: 100%;
        height: 100%;
        border: none;
    }
</style>
@endsection