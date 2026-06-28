<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Домашняя школа'))</title>
    <link rel="stylesheet" href="{{ asset('style/index.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
</head>
<body>
    <div class="content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-light fixed-top">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                    <img class="logo" src="{{ asset('foto/logo.png') }}" alt="Logo">
                    Просто Курс
                </a>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                                href="{{ route('home') }}">
                                Главная
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                                href="{{ route('courses.index') }}">
                                Курсы
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('prices') ? 'active' : '' }}" href="#"
                                data-bs-toggle="modal" data-bs-target="#subscriptionOfferModal">Цены
                            </a>
                        </li>
                        <li class="nav-item">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                                href="{{ route('home') }}#advantages">
                                О нас
                            </a>
                        </li>
                        </li>
                        @guest
                            <li>
                                <a class="btn btn-outline-purple rounded-pill px-4" href="{{ route('login') }}">
                                    Вход
                                </a>
                            </li>

                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i>
                                {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li>
                                    @php
                                        $profileRoute = match (Auth::user()->role) {
                                            'admin' => route('admin.panel'),
                                            'tutor' => route('tutor.profile'),
                                            default => route('profile'),
                                        };
                                    @endphp
                                    <a class="dropdown-item" href="{{ $profileRoute }}">
                                        <i class="bi bi-person-badge me-2"></i>Мой профиль
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Выйти
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
    <div style="height: 50px;"></div>

    <main>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                <strong>Ошибка!</strong> Пожалуйста, исправьте следующие ошибки:
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <p>Образовательная платформа №1 для домашнего обучения.</p>
                </div>
                <div class="col-md-2 mb-4">
                    <ul class="list-unstyled">
                        <li><a href="" class="text-decoration-none text-secondary">Курсы</a></li>
                        <li><a href="" class="text-decoration-none text-secondary">Тарифы</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <ul class="list-unstyled">
                        <li><a href="" class="text-decoration-none text-secondary">Обратная связь</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <ul class="list-unstyled">
                        <li><i class="bi bi-envelope me-2"></i> info@homeschool.ru</li>
                        <li><i class="bi bi-telephone me-2"></i> 8 (800) 123-45-67</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="text-center">
                <small>&copy; 2026 Просто Курс. Все права защищены.</small>
            </div>
        </div>
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
@stack('scripts')
@include('modals.subscription_offer', [
    'trialTariff' => $trialTariff ?? null,
    'monthlyTariff' => $monthlyTariff ?? null,
    'yearlyTariff' => $yearlyTariff ?? null,
])
</body>


</html>
