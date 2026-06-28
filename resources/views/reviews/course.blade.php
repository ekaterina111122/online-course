@extends('layouts.app')

@section('title', 'Отзывы о курсе ' . $course->title)

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1">{{ $course->title }}</h3>
                                <p class="text-muted mb-0">Преподаватель: {{ $course->tutor->first_name ?? '' }}
                                    {{ $course->tutor->last_name ?? '' }}</p>
                            </div>
                            <div class="text-center">
                                <div class="display-4 fw-bold" style="color: #9b59b6;">
                                    {{ number_format($course->average_rating, 1) }}</div>
                                <div class="stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i
                                            class="fas fa-star {{ $i <= round($course->average_rating) ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                </div>
                                <small class="text-muted">{{ $course->reviews_count }}
                                    {{ trans_choice('отзыв|отзыва|отзывов', $course->reviews_count) }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($canReview)
                    <div class="card shadow-sm mb-4" style="border-color: #9b59b6; border-width: 2px;">
                        <div class="card-header" style="background: #9b59b6; color: white;">
                            <h5 class="mb-0"><i class="fas fa-star me-2"></i>Оставить отзыв</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('reviews.course.store', $course->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Ваша оценка</label>
                                    <div class="rating-input">
                                        @for ($i = 5; $i >= 1; $i--)
                                            <input type="radio" name="rating" value="{{ $i }}"
                                                id="star{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }}
                                                required>
                                            <label for="star{{ $i }}">★</label>
                                        @endfor
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="comment" class="form-label">Ваш комментарий</label>
                                    <textarea name="comment" id="comment" class="form-control @error('comment') is-invalid @enderror" rows="4"
                                        placeholder="Расскажите, что вам понравилось...">{{ old('comment') }}</textarea>
                                    @error('comment')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn"
                                    style="background: #9b59b6; color: white; border: none;">
                                    <i class="fas fa-paper-plane me-2"></i>Отправить отзыв
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                @if (isset($userPendingReview) && $userPendingReview)
                    <div class="card shadow-sm mb-4" style="border-color: #ffc107; border-width: 2px;">
                        <div class="card-header" style="background: #ffc107; color: #333;">
                            <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Ваш отзыв на модерации</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="fas fa-star {{ $i <= $userPendingReview->rating ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                            </div>
                            <p>{{ $userPendingReview->comment }}</p>
                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                Ваш отзыв отправлен на модерацию. После проверки администратором он появится на сайте.
                            </div>
                        </div>
                    </div>
                @endif

                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0" style="color: #9b59b6;">Все отзывы ({{ $reviews->total() }})</h5>
                    </div>
                    <div class="card-body">
                        @forelse($reviews as $review)
                            <div class="review-item border-bottom pb-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="w-100">
                                        <div class="mb-1">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i
                                                    class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                                            @endfor
                                        </div>
                                        <strong style="color: #9b59b6;">{{ $review->user->first_name ?? 'Пользователь' }}
                                            {{ $review->user->last_name ?? '' }}</strong>
                                        <small class="text-muted ms-2">{{ $review->created_at->format('d.m.Y') }}</small>
                                        @if ($review->comment)
                                            <p class="mt-2 mb-0">{{ $review->comment }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">Пока нет отзывов о курсе. Будьте первым!</p>
                            </div>
                        @endforelse
                        <div class="mt-3">
                            {{ $reviews->links() }}
                        </div>
                    </div>
                </div>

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

        .rating-input input:checked~label,
        .rating-input label:hover,
        .rating-input label:hover~label {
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
        }
    </style>
@endsection
