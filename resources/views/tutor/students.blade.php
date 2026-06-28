@extends('layouts.app')

@section('title', 'Мои ученики')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">Мои ученики</h1>
        <a href="{{ route('tutor.profile') }}" class="btn btn-outline-secondary rounded-pill">
            <i class="fas fa-arrow-left me-1"></i>Вернуться в профиль
        </a>
    </div>
    
    @if($studentsList->count() > 0)
        @foreach($studentsList as $student)
            <div class="card shadow-sm mb-3 border-0 rounded-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                @if($student->ava)
                                    <img src="{{ Storage::url($student->ava) }}" class="rounded-circle me-3" width="60" height="60" style="object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-gradient-primary d-flex align-items-center justify-content-center me-3" 
                                         style="width: 60px; height: 60px; background: linear-gradient(135deg, #9b59b6, #6c3483); color: white; font-weight: bold; font-size: 24px;">
                                        {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <h5 class="mb-0">{{ $student->first_name }} {{ $student->last_name }}</h5>
                                    <small class="text-muted">{{ $student->email }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            @if(isset($student->courses_data) && count($student->courses_data) > 0)
                                @foreach($student->courses_data as $course)
                                    <div class="mb-2">
                                        <div class="d-flex justify-content-between small">
                                            <span>{{ $course['title'] }}</span>
                                            <span>{{ round($course['progress_percent']) }}%</span>
                                        </div>
                                        <div class="progress" style="height: 6px; border-radius: 10px;">
                                            <div class="progress-bar" style="width: {{ $course['progress_percent'] }}%; background-color: #9b59b6; border-radius: 10px;"></div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted small mb-0">Нет активных курсов</p>
                            @endif
                        </div>
                        <div class="col-md-3 text-md-end mt-3 mt-md-0">

                            <a href="{{ route('tutor.messages.show', $student->id) }}" class="btn btn-purple btn-sm rounded-pill">
                                <i class="fas fa-comment"></i> Чат
                            </a>
                            <a href="{{ route('tutor.appointments.create', $student->id) }}" class="btn btn-purple btn-sm rounded-pill">
                                <i class="fas fa-video"></i> Созвон
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        
        <div class="d-flex justify-content-center mt-4">
            {{ $studentsList->links() }}
        </div>
    @else
        <div class="alert alert-info rounded-4">У вас пока нет учеников</div>
    @endif
</div>

<style>
    .btn-purple {
        background-color: #9b59b6 !important;
        color: white;
        border: none;
    }
    .btn-outline-purple {
        border: 1px solid #9b59b6;
        color: #9b59b6;
        background: transparent;
    }
    .btn-outline-purple:hover {
        background-color: #9b59b6;
        color: white;
    }
    .btn-success {
        background-color: #27ae60;
        border: none;
    }
    .btn-success:hover {
        background-color: #219a52;
    }
    .rounded-4 {
        border-radius: 1rem !important;
    }
    .pagination {
        gap: 0.25rem;
    }
    .pagination .page-link {
        border-radius: 2rem !important;
        color: #9b59b6;
    }
    .pagination .active .page-link {
        background-color: #9b59b6;
        border-color: #9b59b6;
        color: white;
    }
</style>
@endsection