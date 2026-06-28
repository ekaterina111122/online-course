@extends('layouts.app')

@section('title', 'Мои курсы')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0" style="color: #9b59b6;">
                <i class="fas fa-graduation-cap me-2"></i>Мои курсы
            </h1>
            @if($totalReviews > 0)
                <div class="mt-2">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star {{ $i <= round($averageRating) ? 'text-warning' : 'text-muted' }}"></i>
                    @endfor
                    <span class="ms-2 text-muted">{{ number_format($averageRating, 1) }} ({{ $totalReviews }} {{ trans_choice('отзыв|отзыва|отзывов', $totalReviews) }})</span>
                </div>
            @endif
        </div>
        <a href="{{ route('tutor.courses.create') }}" class="btn rounded-pill" style="background: #9b59b6; color: white;">
            <i class="fas fa-plus me-2"></i>Создать курс
        </a>
    </div>
    
    @if($courses->count() > 0)
        <div class="row g-4">
            @foreach($courses as $course)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold mb-0">{{ $course->title }}</h5>
                                <span class="badge rounded-pill" style="background: #9b59b6;">Активен</span>
                            </div>
                            <p class="card-text text-muted small mt-2">{{ Str::limit($course->description, 100) }}</p>
                            <div class="mb-2">
                                <span class="badge bg-light text-dark rounded-pill">
                                    <i class="fas fa-tag me-1"></i>{{ $course->subject->name ?? 'Без предмета' }}
                                </span>
                                <span class="badge bg-light text-dark rounded-pill ms-1">
                                    <i class="fas fa-users me-1"></i>{{ $course->students_count ?? 0 }} учеников
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top-0">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('tutor.courses.edit', $course) }}" class="btn btn-sm rounded-pill" style="background: #9b59b6; color: white;">
                                    <i class="fas fa-edit me-1"></i>Редактировать
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill" 
                                        onclick="if(confirm('Удалить курс?')) document.getElementById('delete-form-{{ $course->id }}').submit();">
                                    <i class="fas fa-trash me-1"></i>Удалить
                                </button>
                                <form id="delete-form-{{ $course->id }}" action="{{ route('tutor.courses.destroy', $course) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-4">
            {{ $courses->links() }}
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-3">У вас пока нет курсов</p>
                <a href="{{ route('tutor.courses.create') }}" class="btn rounded-pill" style="background: #9b59b6; color: white;">
                    <i class="fas fa-plus me-2"></i>Создать первый курс
                </a>
            </div>
        </div>
    @endif
</div>
@endsection