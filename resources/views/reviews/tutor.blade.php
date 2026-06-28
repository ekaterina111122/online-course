@extends('layouts.app')

@section('title', 'Отзывы о репетиторе ' . $tutor->first_name . ' ' . $tutor->last_name)

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1">{{ $tutor->first_name }} {{ $tutor->last_name }}</h3>
                            <p class="text-muted mb-0">Преподаватель</p>
                        </div>
                        <div class="text-center">
                            <div class="display-4 fw-bold" style="color: #9b59b6;">{{ number_format($averageRating, 1) }}</div>
                            <div class="stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= round($averageRating) ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                            </div>
                            <small class="text-muted">{{ $totalReviews }} {{ trans_choice('оценк|оценки|оценок', $totalReviews) }}</small>
                        </div>
                    </div>
                </div>
            </div>
            
            @if($canReviewTutor)
            <div class="card shadow-sm mb-4" style="border-color: #9b59b6; border-width: 2px;">
                <div class="card-header" style="background: #9b59b6; color: white;">
                    <h5 class="mb-0"><i class="fas fa-star me-2"></i>Оценить преподавателя</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('reviews.tutor.store', $tutor->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Ваша оценка</label>
                            <div class="rating-input">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" required>
                                    <label for="star{{ $i }}">★</label>
                                @endfor
                            </div>
                        </div>
                        <button type="submit" class="btn" style="background: #9b59b6; color: white; border: none;">
                            <i class="fas fa-paper-plane me-2"></i>Отправить оценку
                        </button>
                    </form>
                </div>
            </div>
            @endif
            
            @if($userRating)
            <div class="card shadow-sm mb-4" style="border-color: #27ae60; border-width: 2px;">
                <div class="card-header" style="background: #27ae60; color: white;">
                    <h5 class="mb-0"><i class="fas fa-check me-2"></i>Ваша оценка</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $userRating->rating ? 'text-warning' : 'text-muted' }}"></i>
                        @endfor
                    </div>
                    <small class="text-muted">{{ $userRating->created_at->format('d.m.Y') }}</small>
                </div>
            </div>
            @endif
            
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0" style="color: #9b59b6;">Все оценки ({{ $ratings->total() }})</h5>
                </div>
                <div class="card-body">
                    @forelse($ratings as $rating)
                        <div class="review-item border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="mb-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $rating->rating ? 'text-warning' : 'text-muted' }}"></i>
                                        @endfor
                                    </div>
                                    <strong style="color: #9b59b6;">{{ $rating->student->first_name ?? 'Пользователь' }} {{ $rating->student->last_name ?? '' }}</strong>
                                    <small class="text-muted ms-2">{{ $rating->created_at->format('d.m.Y') }}</small>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-comment-dots fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Пока нет оценок. Будьте первым!</p>
                        </div>
                    @endforelse
                    
                    {{ $ratings->links() }}
                </div>
            </div>
            
            @if($totalReviews > 0)
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0" style="color: #9b59b6;">Распределение оценок</h5>
                </div>
                <div class="card-body">
                    @for($i = 5; $i >= 1; $i--)
                        @php
                            $count = $ratingDistribution[$i] ?? 0;
                            $percentage = $totalReviews > 0 ? ($count / $totalReviews * 100) : 0;
                        @endphp
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>{{ $i }} <i class="fas fa-star text-warning"></i></span>
                                <span>{{ $count }} ({{ round($percentage) }}%)</span>
                            </div>
                            <div class="progress" style="height: 6px; border-radius: 10px;">
                                <div class="progress-bar bg-warning" style="width: {{ $percentage }}%; border-radius: 10px;"></div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.rating-input {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 5px;
}
.rating-input input {
    display: none;
}
.rating-input label {
    font-size: 30px;
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s;
}
.rating-input input:checked ~ label,
.rating-input label:hover,
.rating-input label:hover ~ label {
    color: #9b59b6;
}
.btn:hover {
    opacity: 0.9;
    transform: translateY(-1px);
    transition: all 0.3s ease;
}
.btn:active {
    transform: translateY(1px);
}
.review-item:last-child {
    border-bottom: none !important;
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
}
</style>
@endsection