@extends('layouts.app')

@section('title', 'Главная - Домашняя школа онлайн')

@section('content')
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-4">Учитесь дома с удовольствием</h1>
            <p class="lead mb-5">Интерактивные курсы для школьников<br>Доступно и интересно!</p>
            <a href="{{ route('courses.index') }}" class="btn btn-light btn-lg rounded-pill px-5 py-3 fw-bold shadow-sm"
                id="startLearningBtn">
                Начать обучение <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5" id="advantages">
                <h2 class="fw-bold">Преимущества обучения с нами</h2>
                <p class="text-muted">Всё, что нужно для успешной учёбы</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card card p-4 text-center">
                        <div class="icon-circle">
                            <i class="bi bi-play-circle"></i>
                        </div>
                        <h5>Видеоуроки</h5>
                        <p class="text-muted">Короткие и понятные видео по каждой теме</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card card p-4 text-center">
                        <div class="icon-circle">
                            <i class="bi bi-journal-bookmark-fill"></i>
                        </div>
                        <h5>Домашние задания</h5>
                        <p class="text-muted">Автоматическая проверка и разбор ошибок</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card card p-4 text-center">
                        <div class="icon-circle">
                            <i class="bi bi-camera-video"></i>
                        </div>
                        <h5>Видеосозвоны с репетитором</h5>
                        <p class="text-muted">Регулярные онлайн-встречи для разбора сложных тем</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="subjects-section">
                <h2 class="section-title">Предметы</h2>

                <div id="subjects-slider" class="splide">
                    <div class="splide__track">
                        <ul class="splide__list">
                            @forelse($subjects as $subject)
                                <li class="splide__slide">
                                    <a href="{{ route('courses.index', ['subject' => $subject->slug]) }}"
                                        class="subject-card">
                                        <div class="subject-content">
                                            @if ($subject->icon)
                                                <div class="subject-icon">
                                                    <img src="{{ Storage::url($subject->icon) }}" class="subject-icon-img"
                                                        alt="{{ $subject->name }}">
                                                </div>
                                            @else
                                                <div class="subject-icon">📚</div>
                                            @endif
                                            <div class="subject-name">{{ $subject->name }}</div>
                                            <div class="subject-desc">Перейти к курсам</div>
                                        </div>
                                    </a>
                                </li>
                            @empty
                                <div style="text-align: center; grid-column: 1/-1; padding: 40px;">
                                    <p>Предметы временно недоступны</p>
                                </div>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
            <div class="reviews-section py-5">
                <div class="text-center mb-5">
                    <h2 class="section-title">Отзывы наших учеников</h2>
                    <p class="text-muted">Что говорят о нас те, кто уже учится</p>
                </div>

                <div class="row g-4" id="reviewsContainer">
                    @forelse($courseReviews as $review)
                        <div class="col-md-4 review-item @if ($loop->index >= 3) d-none @endif">
                            <div class="review-card card shadow-sm border-0 h-100" style="border-radius: 20px;">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-start gap-3 mb-3">
                                        @php
                                            $avatarUrl = $review->user->avatar ?? null;
                                            $initials = strtoupper(
                                                substr($review->user->first_name, 0, 1) .
                                                    substr($review->user->last_name, 0, 1),
                                            );
                                        @endphp
                                        @if ($avatarUrl)
                                            <img src="{{ Storage::url($avatarUrl) }}" alt="{{ $review->user->first_name }}"
                                                class="rounded-circle" width="48" height="48"
                                                style="object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-gradient-primary text-white d-flex align-items-center justify-content-center"
                                                style="width: 48px; height: 48px; background: linear-gradient(135deg, #9b59b6, #6c3483); font-weight: bold; font-size: 18px;">
                                                {{ $initials }}
                                            </div>
                                        @endif
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0 fw-bold">{{ $review->user->first_name }}
                                                {{ $review->user->last_name }}</h6>
                                            <div class="stars mt-1">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-secondary' }}"
                                                        style="font-size: 13px;"></i>
                                                @endfor
                                                <span
                                                    class="ms-1 small text-muted">{{ number_format($review->rating, 1) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="review-text text-muted mb-3" style="line-height: 1.5; font-size: 0.9rem;">
                                        “{{ Str::limit($review->comment, 140) }}”
                                    </p>
                                    <div class="mt-auto pt-2 border-top">
                                        <div class="d-flex justify-content-between align-items-center gap-2">
                                            <span
                                                class="badge bg-purple-light text-purple px-3 py-2 rounded-pill text-truncate"
                                                style="background: #f3e8ff; font-size: 0.75rem; max-width: 70%;">
                                                {{ $review->course->title }}
                                            </span>
                                            <small
                                                class="text-muted flex-shrink-0">{{ $review->created_at ? $review->created_at->format('d.m.Y') : '—' }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">Пока нет отзывов</p>
                    @endforelse
                </div>
                <div class="text-center mt-5" id="showMoreReviewsBtn">
                    <button class="btn btn-outline-purple rounded-pill px-4 py-2" id="loadMoreReviews">
                        Ещё отзывы
                    </button>
                </div>
            </div>



            <div class="tutors-rating-section py-5">
                <div class="text-center mb-5">
                    <h2 class="section-title">Лучшие преподаватели</h2>
                    <p class="text-muted">Наши репетиторы, которых оценили ученики</p>
                </div>

                <div class="row g-4 justify-content-center">
    @forelse($topTutors as $tutor)
        <div class="col-md-3 col-sm-6">
            <div class="tutor-card card shadow-sm text-center p-3 h-100"
                style="border: 2px solid #9b59b6; border-radius: 20px;">
                                @if ($tutor->ava)
                                    <img src="{{ Storage::url($tutor->ava) }}" alt="{{ $tutor->first_name }}"
                                        class="rounded-circle mx-auto mb-3" width="80" height="80"
                                        style="object-fit: cover; border: 3px solid #9b59b6;">
                                @else
                                    <div class="tutor-avatar rounded-circle bg-gradient-primary text-white mx-auto mb-3 d-flex align-items-center justify-content-center"
                                        style="width: 80px; height: 80px; font-size: 28px; font-weight: bold; background: linear-gradient(135deg, #9b59b6, #6c3483);">
                                        {{ strtoupper(substr($tutor->first_name, 0, 1)) }}{{ strtoupper(substr($tutor->last_name, 0, 1)) }}
                                    </div>
                                @endif

                                <h6 class="mb-1 fw-bold" style="color: #333;">{{ $tutor->first_name }}
                                    {{ $tutor->last_name }}</h6>

                                <div class="rating mb-2">
                                    <div class="stars">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= round($tutor->average_rating) ? 'text-warning' : 'text-muted' }}"
                                                style="font-size: 14px;"></i>
                                        @endfor
                                    </div>
                                    <span class="fw-bold ms-1"
                                        style="color: #9b59b6;">{{ number_format($tutor->average_rating, 1) }}</span>
                                    <span class="text-muted small">({{ $tutor->reviews_count }})</span>
                                </div>

                                <p class="small text-muted mb-2">
                                    @if ($tutor->courses_count)
                                        Количество курсов: {{ $tutor->courses_count }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-chalkboard-user fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Пока нет оценок у преподавателей</p>
                        </div>
                    @endforelse
                </div>
            </div>
            <div class="tariffs-section py-5">
                <h2 class="section-title">Тарифы</h2>
                <div class="tariffs-grid">
                    @forelse($tariffs as $tariff)
                        <div class="tariff-card">
                            <div class="tariff-header">
                                <div class="tariff-name">{{ $tariff->name }}</div>
                                <div class="tariff-price">
                                    {{ number_format($tariff->discount_price ?? $tariff->price, 0, ',', ' ') }} ₽
                                    @if ($tariff->discount_price)
                                        <span class="old-price">{{ number_format($tariff->price, 0, ',', ' ') }}
                                            ₽</span>
                                    @endif
                                </div>
                            </div>
                            <div class="tariff-body">
                                @if ($tariff->duration_months)
                                    <div class="duration-badge">
                                        {{ $tariff->duration_months }} мес. обучения
                                    </div>
                                @endif

                                <div class="tariff-description">
                                    {{ $tariff->description }}
                                </div>

                                @if ($tariff->features && count($tariff->features))
                                    <ul class="tariff-features">
                                        @foreach ($tariff->features as $feature)
                                            <li>{{ $feature }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                                <a class="btn btn-purple btn-light btn-lg rounded-pill px-5 py-3 fw-bold shadow-sm nav-link {{ request()->routeIs('prices') ? 'active' : '' }}"
                                    href="#" data-bs-toggle="modal"
                                    data-bs-target="#subscriptionOfferModal">Перейти
                                </a>
                            </div>
                        </div>
                    @empty
                        <p>Тарифы временно недоступны</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-4">Начните обучение прямо сейчас!</h2>
            <p class="lead mb-5">Первые 7 дней бесплатно. Полный доступ ко всем курсам.</p>
            <a href="#" class="btn btn-light btn-lg rounded-pill px-5 py-3 fw-bold shadow">
                Попробовать бесплатно
            </a>
        </div>
    </section>
@endsection

<script>
    // Подгрузка отзывов по 3 штуки
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('reviewsContainer');
        if (!container) return;

        const allReviews = Array.from(container.querySelectorAll('.review-item'));
        const total = allReviews.length;
        const perPage = 3;
        let visibleCount = Math.min(perPage, total);
        const loadBtn = document.getElementById('loadMoreReviews');
        const btnWrapper = document.getElementById('showMoreReviewsBtn');

        function updateButton() {
            if (btnWrapper) {
                if (visibleCount >= total) {
                    btnWrapper.style.display = 'none';
                } else {
                    btnWrapper.style.display = 'block';
                }
            }
        }

        allReviews.forEach((review, idx) => {
            if (idx < visibleCount) {
                review.classList.remove('d-none');
                review.style.opacity = '1';
                review.style.transform = 'translateY(0)';
            } else {
                review.classList.add('d-none');
            }
        });

        if (loadBtn) {
            loadBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const newVisible = Math.min(visibleCount + perPage, total);
                if (newVisible > visibleCount) {
                    for (let i = visibleCount; i < newVisible; i++) {
                        const review = allReviews[i];
                        review.classList.remove('d-none');
                        // Плавное появление
                        review.style.opacity = '0';
                        review.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            review.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                            review.style.opacity = '1';
                            review.style.transform = 'translateY(0)';
                        }, 50);
                    }
                    visibleCount = newVisible;
                    updateButton();
                }
            });
        }

        updateButton();
    });
    document.addEventListener('DOMContentLoaded', function() {
        const sliderElement = document.getElementById('subjects-slider');
        if (sliderElement) {
            const splide = new Splide(sliderElement, {
                type: 'slide',
                perPage: 3,
                perMove: 1,
                gap: '1.5rem',
                padding: 0,
                arrows: true,
                pagination: true,
                drag: true,
                rewind: true,
                rewindByDrag: true,
                speed: 600,
                easing: 'cubic-bezier(0.4, 0, 0.2, 1)',
                breakpoints: {
                    1024: {
                        perPage: 2,
                        gap: '1rem',
                        arrows: true,
                    },
                    768: {
                        perPage: 1,
                        gap: '1rem',
                        arrows: false,
                        pagination: true,
                    },
                },
            });
            splide.mount();
            const slides = document.querySelectorAll('#subjects-slider .splide__slide');
            slides.forEach((slide, index) => {
                slide.style.animationDelay = `${index * 0.05}s`;
            });
            let touchStartX = 0;
            let touchEndX = 0;
            sliderElement.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            });

            sliderElement.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                const diff = touchEndX - touchStartX;

                if (Math.abs(diff) > 50) {
                    if (diff > 0) {
                        splide.go('<');
                    } else {
                        splide.go('>');
                    }
                }
            });
        }
    });
</script>
