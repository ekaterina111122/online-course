@extends('layouts.app')

@section('title', 'Мой профиль')

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center">
                        @if ($user->ava)
                            <img src="{{ Storage::url($user->ava) }}" alt="Avatar" class="rounded-circle mb-3"
                                style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #9b59b6;">
                        @else
                            <div class="bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                style="width: 150px; height: 150px; border: 3px solid #9b59b6;">
                                <i class="bi bi-person fs-1" style="color: #9b59b6;"></i>
                            </div>
                        @endif

                        <h5 class="mt-2">{{ $user->first_name }} {{ $user->last_name }}</h5>
                        <p class="text-muted small">{{ $user->email }}</p>

                        <hr>

                        <div class="text-start">
                            <h6 class="mb-3"><i class="bi bi-pencil-square me-2"></i>Редактирование профиля</h6>
                            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
                                id="profileForm">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="first_name" class="form-label">Имя</label>
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                        id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}"
                                        required>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="last_name" class="form-label">Фамилия</label>
                                    <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                        id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}"
                                        required>
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label">Телефон</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                        id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="avatar" class="form-label">Аватар</label>
                                    <input type="file" class="form-control @error('avatar') is-invalid @enderror"
                                        id="avatar" name="avatar" accept="image/*">
                                    <small class="text-muted d-block mt-1">Макс. 5 МБ. Рек. 300x300px</small>
                                    <div id="avatarError" class="text-danger small mt-1" style="display: none;"></div>
                                    @error('avatar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn" style="background: #9b59b6; color: white;">
                                        <i class="bi bi-save me-2"></i>Сохранить изменения
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header" style="background: #9b59b6; color: white;">
                        <h6 class="mb-0"><i class="bi bi-person-badge me-2"></i>Мои оценки репетиторам</h6>
                    </div>
                    <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                        @php
                            $userRatings = \App\Models\Rating::where('student_id', Auth::id())
                                ->with('tutor')
                                ->orderBy('created_at', 'desc')
                                ->get();
                        @endphp

                        @if ($userRatings->count() > 0)
                            @foreach ($userRatings as $rating)
                                <div class="border-bottom pb-2 mb-2">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong class="small">{{ $rating->tutor->first_name ?? 'Репетитор' }}
                                                {{ $rating->tutor->last_name ?? '' }}</strong>
                                            <div class="mb-1">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= $rating->rating)
                                                        <i class="bi bi-star-fill text-warning"
                                                            style="font-size: 12px;"></i>
                                                    @else
                                                        <i class="bi bi-star text-muted" style="font-size: 12px;"></i>
                                                    @endif
                                                @endfor
                                                <span
                                                    class="ms-1 small fw-bold">{{ number_format($rating->rating, 1) }}</span>
                                            </div>
                                            @if ($rating->comment)
                                                <p class="small text-muted mb-1">{{ Str::limit($rating->comment, 80) }}</p>
                                            @endif
                                            <small class="text-muted">
                                                @if ($rating->created_at)
                                                    {{ $rating->created_at->format('d.m.Y') }}
                                                @else
                                                    Дата не указана
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-3">
                                <i class="bi bi-person-badge fs-1 text-muted"></i>
                                <p class="text-muted small mt-2 mb-0">Вы ещё не оценили репетиторов</p>
                            </div>
                        @endif
                    </div>
                </div>
                <hr>
                <div class="card shadow-sm">
                    <div class="card-header" style="background: #9b59b6; color: white;">
                        <h6 class="mb-0"><i class="bi bi-star me-2"></i>Мои отзывы на курсы</h6>
                    </div>
                    <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                        @php
                            $userReviews = \App\Models\Review::where('user_id', Auth::id())
                                ->with('course')
                                ->orderBy('created_at', 'desc')
                                ->get();
                        @endphp

                        @if ($userReviews->count() > 0)
                            @foreach ($userReviews as $review)
                                <div class="border-bottom pb-2 mb-2">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong class="small">{{ $review->course->title ?? 'Курс' }}</strong>
                                            <div class="mb-1">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"
                                                        style="font-size: 12px;"></i>
                                                @endfor
                                            </div>
                                            @if ($review->comment)
                                                <p class="small text-muted mb-1">{{ Str::limit($review->comment, 80) }}
                                                </p>
                                            @endif
                                            <small class="text-muted">
                                                @if ($review->created_at)
                                                    {{ $review->created_at->format('d.m.Y') }}
                                                @else
                                                    Дата не указана
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-3">
                                <i class="bi bi-star fs-1 text-muted"></i>
                                <p class="text-muted small mt-2 mb-0">Вы ещё не оставили отзывы на курсы</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-8">


                {{-- Блок с балансом и пополнением --}}
                <div class="card mb-4 shadow-sm">
                    <div class="card-header" style="background: #f8f9fa;">
                        <h5 class="mb-0">Мой баланс</h5>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="text-center mb-3 mb-md-0">
                                    <h2 class="display-4 fw-bold text-success">
                                        {{ number_format($user->balance, 0, '', ' ') }} ₽</h2>
                                    </h2>
                                    <p class="text-muted">Текущий баланс</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <form action="{{ route('profile.add-balance') }}" method="POST" id="balanceForm">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Сумма пополнения</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="amount" name="amount"
                                                step="0.01" min="1" required placeholder="Введите сумму">
                                            <span class="input-group-text">₽</span>
                                        </div>
                                        <div id="amountError" class="text-danger small mt-1" style="display: none;">
                                        </div>
                                    </div>

                                    @if (isset($pendingTariff) && isset($pendingCourse))
                                        <input type="hidden" name="return_to_course" value="1">
                                        <input type="hidden" name="course_slug" value="{{ $pendingCourse->slug }}">
                                        <input type="hidden" name="tariff_id" value="{{ $pendingTariff->id }}">
                                    @endif

                                    <button type="submit" class="btn w-100" style="background: #9b59b6; color: white;">
                                        <i class="bi bi-plus-circle"></i> Пополнить баланс
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Блок с видеосозвонами --}}
                <div class="card mb-4 shadow-sm">
                    <div class="card-header" style="background: #f8f9fa;">
                        <h5 class="mb-0">
                            <i class="bi bi-camera-video-fill me-2" style="color: #9b59b6;"></i>
                            Мои видеосозвоны
                        </h5>
                    </div>
                    <div class="card-body">
                        @if ($upcomingAppointments->count() > 0)
                            <h6 class="mb-3">
                                <i class="bi bi-calendar-check-fill text-success me-1"></i>
                                <span class="text-success">Предстоящие созвоны</span>
                            </h6>
                            <div class="row g-3 mb-4">
                                @foreach ($upcomingAppointments as $appointment)
                                    <div class="col-md-6">
                                        <div class="card h-100 border-0 shadow-sm"
                                            style="border-left: 4px solid #9b59b6 !important; border-radius: 12px;">
                                            <div class="card-body">
                                                <div class="d-flex align-items-start justify-content-between">
                                                    <div class="d-flex align-items-center">
                                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3"
                                                            style="width: 48px; height: 48px; background: linear-gradient(135deg, #9b59b6 0%, #7d3c98 100%) !important;">
                                                            @if ($appointment->tutor && $appointment->tutor->ava)
                                                                <img src="{{ Storage::url($appointment->tutor->ava) }}"
                                                                    alt="{{ $appointment->tutor->first_name }}"
                                                                    style="width: 44px; height: 44px; object-fit: cover; border-radius: 50%;">
                                                            @else
                                                                <i class="bi bi-person-fill text-white"
                                                                    style="font-size: 24px;"></i>
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-1 fw-bold">
                                                                Созвон с
                                                                {{ $appointment->tutor->first_name ?? 'Репетитором' }}
                                                                {{ $appointment->tutor->last_name ?? '' }}
                                                            </h6>
                                                            <p class="small text-muted mb-0">
                                                                <i class="bi bi-clock me-1"></i>
                                                                Длительность: {{ $appointment->duration_minutes }} мин
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <span class="badge" style="background: #27ae60;">Подтвержден</span>
                                                </div>
                                                <hr class="my-2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <div class="mb-1">
                                                            <i class="bi bi-calendar3 me-1" style="color: #9b59b6;"></i>
                                                            <strong>{{ \Carbon\Carbon::parse($appointment->date)->format('d.m.Y') }}</strong>
                                                        </div>
                                                        <div>
                                                            <i class="bi bi-clock-history me-1"
                                                                style="color: #9b59b6;"></i>
                                                            <span class="fw-bold"
                                                                style="color: #9b59b6;">{{ $appointment->time }}</span>
                                                        </div>
                                                    </div>
                                                    <a href="{{ route('video-call.show', $appointment->id) }}"
                                                        class="btn btn-purple btn-sm rounded-pill">
                                                        <i class="fas fa-video"></i> Подключиться
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-3">
                                <i class="bi bi-camera-video-off fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">Нет предстоящих видеосозвонов</p>
                            </div>
                        @endif

                        @if ($pastAppointments->count() > 0)
                            <h6 class="mb-3 mt-3">
                                <i class="bi bi-clock-history me-1 text-muted"></i>
                                <span class="text-muted">Прошедшие созвоны</span>
                            </h6>
                            <div class="list-group">
                                @foreach ($pastAppointments as $appointment)
                                    <div class="list-group-item list-group-item-action bg-light"
                                        style="border-radius: 10px; margin-bottom: 8px; border: none;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="d-flex align-items-center mb-1">
                                                    <i class="bi bi-person-circle me-2 text-muted"></i>
                                                    <span>
                                                        {{ $appointment->tutor->first_name ?? 'Репетитор' }}
                                                        {{ $appointment->tutor->last_name ?? '' }}
                                                    </span>
                                                    @if ($appointment->status == 'completed')
                                                        <span class="badge bg-success ms-2">Завершен</span>
                                                    @elseif($appointment->status == 'cancelled')
                                                        <span class="badge bg-danger ms-2">Отменен</span>
                                                    @else
                                                        <span
                                                            class="badge bg-secondary ms-2">{{ $appointment->status }}</span>
                                                    @endif
                                                </div>
                                                <div class="small text-muted">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    {{ \Carbon\Carbon::parse($appointment->date)->format('d.m.Y') }}
                                                    <i class="bi bi-clock ms-2 me-1"></i>
                                                    {{ $appointment->time }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
                <div class="card mb-4 shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center"
                        style="background: #f8f9fa;">
                        <h5 class="mb-0">Мои подписки</h5>
                        <a href="{{ route('courses.index') }}" class="btn btn-sm"
                            style="background: #9b59b6; color: white;">
                            <i class="bi bi-plus-circle"></i> Купить подписку
                        </a>
                    </div>
                    <div class="card-body">
                        @if ($activeSubscriptions->count() > 0 || $expiredSubscriptions->count() > 0)
                            @if ($activeSubscriptions->count() > 0)
                                <h6 class="text-success mb-3">
                                    <i class="bi bi-check-circle-fill"></i> Активные подписки
                                </h6>
                                <div class="list-group mb-4">
                                    @foreach ($activeSubscriptions as $subscription)
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1">
                                                        {{ $subscription->tariff->name ?? 'Подписка #' . $subscription->id }}
                                                    </h6>
                                                    <p class="mb-1 small">
                                                        <i class="bi bi-calendar-check"></i> Действует до:
                                                        <strong>
                                                            @if ($subscription->expires_at)
                                                                {{ $subscription->expires_at->format('d.m.Y') }}
                                                            @else
                                                                Не указано
                                                            @endif
                                                        </strong>
                                                    </p>
                                                </div>
                                                <span class="badge bg-success">Активна</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if ($expiredSubscriptions->count() > 0)
                                <h6 class="text-muted mb-3">
                                    <i class="bi bi-clock-history"></i> История подписок
                                </h6>
                                <div class="list-group">
                                    @foreach ($expiredSubscriptions as $subscription)
                                        <div class="list-group-item bg-light">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1 text-muted">
                                                        {{ $subscription->tariff->name ?? 'Подписка #' . $subscription->id }}
                                                    </h6>
                                                    <p class="mb-1 small text-muted">
                                                        <i class="bi bi-calendar-x"></i> Действовала до:
                                                        <strong>
                                                            @if ($subscription->expires_at)
                                                                {{ $subscription->expires_at->format('d.m.Y') }}
                                                            @else
                                                                Не указано
                                                            @endif
                                                        </strong>
                                                    </p>
                                                </div>
                                                <span class="badge bg-secondary">Истекла</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="text-center py-4">
                                <i class="bi bi-ticket-perforated fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-3">У вас нет подписок</p>
                                <a href="{{ route('courses.index') }}" class="btn"
                                    style="background: #9b59b6; color: white;">
                                    <i class="bi bi-plus-circle"></i> Приобрести подписку
                                </a>
                            </div>
                        @endif
                    </div>
                </div>


                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center"
                        style="background: #f8f9fa;">
                        <h5 class="mb-0">Мои курсы</h5>
                        <a href="{{ route('courses.index') }}" class="btn btn-sm"
                            style="background: #9b59b6; color: white;">Все курсы</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach ($coursesWithProgress as $progress)
                                @php
                                    $totalItems = $progress->total_items ?? 0;
                                    $completedItems = $progress->completed_items ?? 0;
                                    $percent = $progress->progress_percent ?? 0;
                                    $isCompleted = $progress->is_fully_completed ?? false;
                                    $hasCertificate = $progress->has_certificate ?? false;
                                    $certificate = $progress->certificate ?? null;
                                    $totalVideos = $progress->total_videos ?? 0;
                                    $watchedVideos = $progress->watched_videos ?? 0;
                                    $totalHomeworks = $progress->total_homeworks ?? 0;
                                    $completedHomeworks = $progress->completed_homeworks ?? 0;

                                    $reviewExists = \App\Models\Review::where('user_id', Auth::id())
                                        ->where('course_id', $progress->course->id)
                                        ->exists();

                                    $ratingExists = \App\Models\Rating::where('student_id', Auth::id())
                                        ->where('tutor_id', $progress->course->tutor_id)
                                        ->exists();
                                @endphp

                                <div class="col-md-6 mb-3">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold">{{ $progress->course->title }}</h6>
                                            <p class="card-text small text-muted">
                                                {{ Str::limit($progress->course->description, 100) }}</p>

                                            @if ($totalVideos > 0 || $totalHomeworks > 0)
                                                <div class="small text-muted mb-2">
                                                    @if ($totalVideos > 0)
                                                        <span class="me-3"><i class="bi bi-camera-reels"></i> Видео:
                                                            {{ $watchedVideos }}/{{ $totalVideos }}</span>
                                                    @endif
                                                    @if ($totalHomeworks > 0)
                                                        <span><i class="bi bi-journal-check"></i> ДЗ:
                                                            {{ $completedHomeworks }}/{{ $totalHomeworks }}</span>
                                                    @endif
                                                </div>
                                            @endif

                                            <div class="mb-3">
                                                <div class="d-flex justify-content-between small mb-1">
                                                    <span>Общий прогресс</span>
                                                    <span class="fw-bold"
                                                        style="color: #9b59b6;">{{ $percent }}%</span>
                                                </div>
                                                <div class="progress"
                                                    style="height: 8px; border-radius: 10px; background-color: #e9ecef;">
                                                    <div class="progress-bar"
                                                        style="width: {{ $percent }}%; background-color: #9b59b6; border-radius: 10px;">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex gap-2 flex-wrap">
                                                @if (!$isCompleted || $percent < 100)
                                                    <a href="{{ route('course.show', $progress->course->slug) }}"
                                                        class="btn btn-sm flex-grow-1"
                                                        style="background: #9b59b6; color: white; border-radius: 20px;">
                                                        @if ($completedItems > 0)
                                                            <i class="bi bi-play-circle"></i> Продолжить
                                                        @else
                                                            <i class="bi bi-play-circle"></i> Начать курс
                                                        @endif
                                                    </a>
                                                @endif

                                                @if ($isCompleted && $percent == 100)
                                                    @if ($hasCertificate && $certificate)
                                                        <a href="{{ route('certificate.download', $certificate->id) }}"
                                                            class="btn btn-sm"
                                                            style="background-color: #27ae60; color: white; border-radius: 20px;">
                                                            <i class="bi bi-file-pdf-fill"></i> Сертификат
                                                        </a>
                                                    @elseif(!$hasCertificate)
                                                        <button class="btn btn-sm" disabled
                                                            style="background-color: #6c757d; color: white; border-radius: 20px; cursor: not-allowed;">
                                                            <i class="bi bi-hourglass"></i> Ожидание проверки
                                                        </button>
                                                    @endif

                                                    {{-- Кнопки отзыва и оценки теперь вне условия $hasCertificate, но только при завершённом курсе --}}
                                                    @if (!$reviewExists)
                                                        <a href="{{ route('reviews.course', $progress->course->id) }}"
                                                            class="btn btn-sm"
                                                            style="background-color: #9b59b6; color: white; border-radius: 20px;">
                                                            <i class="bi bi-star-fill"></i> Отзыв о курсе
                                                        </a>
                                                    @endif

                                                    @if (!$ratingExists)
                                                        <a href="{{ route('reviews.tutor', $progress->course->tutor_id) }}"
                                                            class="btn btn-sm"
                                                            style="background-color: #ff9800; color: white; border-radius: 20px;">
                                                            <i class="bi bi-person-star-fill"></i> Оценить репетитора
                                                        </a>
                                                    @endif
                                                @endif
                                            </div>

                                            @if ($isCompleted && $percent == 100 && !$hasCertificate)
                                                <div class="alert alert-info mt-3 mb-0 py-2 px-3 small"
                                                    style="border-radius: 12px; background-color: #d1ecf1; border-color: #bee5eb;">
                                                    <i class="bi bi-info-circle-fill me-1"></i>
                                                    Сертификат будет доступен после проверки всех заданий преподавателем
                                                </div>
                                            @endif

                                            @if (!$isCompleted && $percent > 0 && $percent < 100)
                                                <div class="mt-2 small text-muted">
                                                    <i class="bi bi-arrow-right-circle-fill" style="color: #9b59b6;"></i>
                                                    Осталось пройти: {{ $totalItems - $completedItems }}
                                                    {{ trans_choice('элемент|элемента|элементов', $totalItems - $completedItems) }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <style>
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            transition: all 0.3s ease;
        }

        .btn:active {
            transform: translateY(1px);
        }

        .card {
            border-radius: 15px;
            overflow: hidden;
        }

        .card-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .alert {
            border-radius: 12px;
        }
    </style>

    @push('scripts')
        <script>
            document.getElementById('balanceForm')?.addEventListener('submit', function(e) {
                const amount = document.getElementById('amount').value;
                const amountError = document.getElementById('amountError');

                if (amount < 1 || amount === '') {
                    e.preventDefault();
                    amountError.textContent = 'Сумма пополнения должна быть больше 0';
                    amountError.style.display = 'block';
                } else {
                    amountError.style.display = 'none';
                }
            });

            document.getElementById('amount')?.addEventListener('input', function() {
                const amountError = document.getElementById('amountError');
                if (amountError) {
                    amountError.style.display = 'none';
                }
            });

            document.getElementById('avatar')?.addEventListener('change', function(e) {
                const file = e.target.files[0];
                const maxSize = 5 * 1024 * 1024;
                const avatarError = document.getElementById('avatarError');

                if (file) {
                    if (file.size > maxSize) {
                        avatarError.textContent = 'Файл слишком большой! Максимальный размер 5 МБ.';
                        avatarError.style.display = 'block';
                        this.value = '';
                    } else {
                        avatarError.style.display = 'none';
                    }
                }
            });
        </script>
    @endpush

    @if (isset($insufficientBalance) && $insufficientBalance && isset($pendingCourse) && isset($pendingTariff))
        <div class="modal fade" id="insufficientBalanceModal" tabindex="-1" aria-hidden="true"
            data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);">
                        <h5 class="modal-title text-white">Недостаточно средств</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center py-4">
                        <i class="bi bi-exclamation-triangle-fill fs-1" style="color: #e74c3c;"></i>
                        <h4 class="mt-3">Недостаточно средств на балансе</h4>
                        <p class="text-muted">
                            Для оформления подписки "<strong>{{ $pendingTariff->name }}</strong>"
                            необходимо <strong>{{ number_format($pendingTariff->price, 2) }} ₽</strong><br>
                            Ваш баланс: <strong>{{ number_format($user->balance, 2) }} ₽</strong>
                        </p>
                        <div class="alert alert-warning">
                            <i class="bi bi-info-circle"></i> Пополните баланс в форме ниже
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection
