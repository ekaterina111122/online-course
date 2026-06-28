@php
    // Приведение к объекту, если пришёл массив
    if (isset($course) && is_array($course)) {
        $course = (object) $course;
    }
    if (isset($trialTariff) && is_array($trialTariff)) {
        $trialTariff = (object) $trialTariff;
    }
    if (isset($monthlyTariff) && is_array($monthlyTariff)) {
        $monthlyTariff = (object) $monthlyTariff;
    }
    if (isset($yearlyTariff) && is_array($yearlyTariff)) {
        $yearlyTariff = (object) $yearlyTariff;
    }

    // Безопасное получение slug и title
    $courseSlug = null;
    $courseTitle = null;
    if (isset($course)) {
        if (property_exists($course, 'slug')) {
            $courseSlug = $course->slug;
        }
        if (property_exists($course, 'title')) {
            $courseTitle = $course->title;
        }
    }
@endphp

<div class="modal fade" id="subscriptionOfferModal" tabindex="-1" aria-labelledby="subscriptionOfferModalLabel"
    aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
            <div class="modal-header"
                style="background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%); border: none; padding: 1.5rem;">
                <h5 class="modal-title text-white fw-bold" id="subscriptionOfferModalLabel">
                    @if ($courseTitle)
                        Начать курс "{{ $courseTitle }}"
                    @else
                        Выберите тариф
                    @endif
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                {{-- Пробный тариф --}}
                @if (isset($trialTariff) && $trialTariff)
                    <div class="trial-section mb-5 p-4 rounded-4"
                        style="background: linear-gradient(120deg, #f8f9ff 0%, #f0eef9 100%); border-left: 5px solid #9b59b6;">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h3 class="fw-bold mb-2" style="color: #9b59b6;">{{ $trialTariff->name }}</h3>
                                <p class="text-muted mb-3">{{ $trialTariff->description }}</p>
                                @if ($trialTariff->features)
                                    <ul class="list-unstyled mb-3">
                                        @foreach (is_array($trialTariff->features) ? $trialTariff->features : json_decode($trialTariff->features, true) as $feature)
                                            <li class="mb-2"><i class="bi bi-check-circle-fill"
                                                    style="color: #9b59b6; margin-right: 8px;"></i> {{ $feature }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                                <div class="d-flex align-items-center gap-3 mt-3">
                                    <span class="h4 fw-bold mb-0"
                                        style="color: #2c3e50;">{{ number_format($trialTariff->price, 0, '.', '') }}
                                        ₽</span>
                                    @if ($trialTariff->discount_price)
                                        <span
                                            class="text-decoration-line-through text-muted">{{ number_format($trialTariff->discount_price, 0, '.', '') }}
                                            ₽</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <form action="{{ route('subscription.create', $trialTariff) }}" method="POST">
                                    @csrf
                                    @if (isset($course) && $course)
                                        @if ($courseSlug)
                                            <input type="hidden" name="course_slug" value="{{ $courseSlug }}">
                                        @endif
                                    @endif
                                    <input type="hidden" name="return_url" value="{{ url()->current() }}">
                                    <button type="submit" class="btn btn-lg rounded-pill px-4 py-2 fw-bold shadow-sm"
                                        style="background: #9b59b6; color: white; border: none; transition: transform 0.2s;"
                                        onmouseover="this.style.transform='scale(1.05)'"
                                        onmouseout="this.style.transform='scale(1)'">Попробовать бесплатно</button>
                                </form>
                                <small class="text-muted d-block mt-2">Без обязательств</small>
                            </div>
                        </div>
                    </div>
                @endif

                <h4 class="fw-bold mb-3 text-center">
                    @if (isset($course) && $course)
                        Выберите тариф для полного доступа
                    @else
                        Доступ ко всем курсам
                    @endif
                </h4>
                <div class="row g-4">
                    {{-- Месячный тариф --}}
                    @if (isset($monthlyTariff) && $monthlyTariff)
                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm rounded-4 hover-card">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title fw-bold fs-4">{{ $monthlyTariff->name }}</h5>
                                        <span
                                            class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">Популярный</span>
                                    </div>
                                    <div class="mb-3"><span class="display-6 fw-bold"
                                            style="color: #9b59b6;">{{ number_format($monthlyTariff->price, 0, '.', '') }}</span>
                                        <span class="text-muted">₽ / месяц</span></div>
                                    <p class="text-muted mb-4">{{ $monthlyTariff->description }}</p>
                                    @if ($monthlyTariff->features)
                                        <ul class="list-unstyled mb-4">
                                            @foreach (is_array($monthlyTariff->features) ? $monthlyTariff->features : json_decode($monthlyTariff->features, true) as $feature)
                                                <li class="mb-2"><i class="bi bi-check-lg"
                                                        style="color: #9b59b6;"></i> {{ $feature }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    <form action="{{ route('subscription.create', $monthlyTariff) }}" method="POST">
                                        @csrf
                                        @if (isset($course) && $course)
                                            @if ($courseSlug)
                                                <input type="hidden" name="course_slug" value="{{ $courseSlug }}">
                                            @endif
                                        @endif
                                        <button type="submit" class="btn w-100 py-2 rounded-pill fw-semibold"
                                            style="background: #9b59b6; color: white; border: none;">Оформить
                                            подписку</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Годовой тариф --}}
                    @if (isset($yearlyTariff) && $yearlyTariff)
                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm rounded-4 hover-card">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title fw-bold fs-4">{{ $yearlyTariff->name }}</h5>
                                        <span
                                            class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Экономия
                                            30%</span>
                                    </div>
                                    <div class="mb-3"><span class="display-6 fw-bold"
                                            style="color: #9b59b6;">{{ number_format($yearlyTariff->price, 0, '.', '') }}</span>
                                        <span class="text-muted">₽ / год</span>
                                        @if ($yearlyTariff->discount_price)
                                            <div class="small text-success">Вместо
                                                {{ number_format($yearlyTariff->discount_price, 0, '.', '') }} ₽</div>
                                        @endif
                                    </div>
                                    <p class="text-muted mb-4">{{ $yearlyTariff->description }}</p>
                                    @if ($yearlyTariff->features)
                                        <ul class="list-unstyled mb-4">
                                            @foreach (is_array($yearlyTariff->features) ? $yearlyTariff->features : json_decode($yearlyTariff->features, true) as $feature)
                                                <li class="mb-2"><i class="bi bi-check-lg"
                                                        style="color: #9b59b6;"></i> {{ $feature }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    <form action="{{ route('subscription.create', $yearlyTariff) }}" method="POST">
                                        @csrf
                                        @if (isset($course) && $course)
                                            @if ($courseSlug)
                                                <input type="hidden" name="course_slug" value="{{ $courseSlug }}">
                                            @endif
                                        @endif
                                        <button type="submit" class="btn w-100 py-2 rounded-pill fw-semibold"
                                            style="background: #9b59b6; color: white; border: none;">Оформить
                                            подписку</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1) !important;
    }

    .btn:active {
        transform: scale(0.98);
    }
</style>
