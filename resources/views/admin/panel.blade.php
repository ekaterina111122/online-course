@extends('layouts.app')

@section('title', 'Админ-панель')

@section('content')
    <style>
        :root {
            --purple-primary: #8e44ad;
            --purple-dark: #6c3483;
            --purple-light: #e8d5f5;
            --sidebar-width: 280px;
        }

        .navbar,
        .navbar+div[style*="height: 50px;"] {
            display: none !important;
        }

        main {
            margin-top: 0 !important;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #2c1e3a 0%, #1a1225 100%);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .admin-sidebar.collapsed {
            width: 80px;
        }

        .admin-sidebar.collapsed .nav-item span,
        .admin-sidebar.collapsed .nav-section-title {
            display: none;
        }

        .admin-sidebar.collapsed .nav-item {
            justify-content: center;
            padding: 0.75rem;
        }

        .admin-sidebar.collapsed .nav-item i {
            margin-right: 0;
            font-size: 1.25rem;
        }

        .sidebar-nav {
            padding: 1.5rem;
        }

        .nav-section {
            margin-bottom: 1.5rem;
        }

        .nav-section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.4);
            margin-bottom: 0.75rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 0.25rem;
            transition: all 0.3s;
            cursor: pointer;
        }

        .nav-item i {
            font-size: 1.2rem;
            width: 24px;
        }

        .nav-badge {
            margin-left: auto;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.2rem 0.5rem;
            border-radius: 20px;
            font-size: 0.7rem;
        }

        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s;
        }

        .admin-sidebar.collapsed~.admin-main {
            margin-left: 80px;
        }

        .main-header {
            background: white;
            padding: 0 2rem;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .page-title h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
            color: #2c3e50;
        }

        .page-title p {
            margin: 0;
            font-size: 0.8rem;
            color: #95a5a6;
        }

        .date-display {
            font-size: 0.85rem;
            color: #6c757d;
        }

        .date-display i {
            margin-right: 0.5rem;
        }

        .main-content {
            padding: 2rem;
        }

        .tab-content {
            display: none;
            animation: fadeIn 0.3s;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modern-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 16px;
            overflow: hidden;
        }

        .modern-table thead th {
            background: #f8f9fa;
            padding: 1rem;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #e9ecef;
        }

        .modern-table tbody td {
            padding: 1rem;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        .avatar-placeholder {
            width: 40px;
            height: 40px;
            background: var(--purple-light);
            color: var(--purple-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .bg-purple {
            background: var(--purple-primary) !important;
            color: white;
        }

        .bg-purple-light {
            background: var(--purple-light);
            color: var(--purple-primary);
        }

        .text-purple {
            color: var(--purple-primary);
        }

        .status-badge {
            display: inline-flex;
            padding: 0.35rem 0.85rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .status-badge.warning {
            background: #fff3cd;
            color: #856404;
        }

        .status-badge.success {
            background: #d4edda;
            color: #155724;
        }

        .status-badge.danger {
            background: #f8d7da;
            color: #721c24;
        }

        .rating-stars i {
            color: #f1c40f;
            font-size: 0.9rem;
        }

        .review-text {
            max-width: 250px;
            font-size: 0.85rem;
            color: #6c757d;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Управление</div>
                    <a href="#" class="nav-item active" data-tab="users">
                        <i class="bi bi-people"></i>
                        <span>Пользователи</span>
                        <span class="nav-badge">{{ $users->total() }}</span>
                    </a>
                    <a href="#" class="nav-item" data-tab="stats">
                        <i class="bi bi-graph-up"></i>
                        <span>Статистика</span>
                    </a>
                </div>
            </nav>
            <div class="sidebar-footer"
                style="padding: 1rem; margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1);">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        style="width: 100%; background: rgba(255,255,255,0.1); border: none; color: white; padding: 0.75rem; border-radius: 12px; cursor: pointer;">
                        <i class="bi bi-box-arrow-right me-2"></i> Выйти
                    </button>
                </form>
            </div>
        </aside>

        <main class="admin-main">
            <div class="main-header">
                <div class="header-left">
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>
                    <div class="page-title">
                        <h1 id="pageTitle">Пользователи</h1>
                        <p id="pageDescription">Управление пользователями платформы</p>
                    </div>
                </div>
                <div class="header-right">
                    <div class="date-display">
                        <i class="bi bi-calendar3"></i>
                        <span>{{ now()->translatedFormat('d F Y, l') }}</span>
                    </div>
                </div>
            </div>

            <div class="main-content">
                {{-- Вкладка: Пользователи --}}
                <div id="usersContent" class="tab-content active">
                    @if ($pendingTutors->count() > 0)
                        <div class="card mb-4 border-purple">
                            <div
                                class="card-header bg-purple-light text-purple d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Новые заявки от репетиторов
                                    ({{ $pendingTutors->count() }})</h5>
                                <span class="badge bg-purple">Ожидают проверки</span>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Имя</th>
                                                <th>Email</th>
                                                <th>Предмет</th>
                                                <th>Диплом</th>
                                                <th>Зарегистрирован</th>
                                                <th>Действия</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($pendingTutors as $tutor)
                                                <tr>
                                                    <td>#{{ $tutor->id }}</td>
                                                    <td>{{ $tutor->first_name }} {{ $tutor->last_name }}</td>
                                                    <td>{{ $tutor->email }}</td>
                                                    <td>{{ $tutor->subject->name ?? '—' }}</td>
                                                    <td>
                                                        @if ($tutor->diplom)
                                                            <a href="{{ Storage::url($tutor->diplom) }}" target="_blank"
                                                                class="btn btn-sm btn-outline-purple"><i
                                                                class="fas fa-file-pdf"></i> Скачать</a>@else<span
                                                                class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $tutor->created_at->format('d.m.Y') }}</td>
                                                    <td>
                                                        <form action="{{ route('admin.tutors.verify', $tutor->id) }}"
                                                            method="POST" style="display:inline-block;">@csrf<input
                                                                type="hidden" name="action" value="approve"><button
                                                                type="submit" class="btn btn-sm btn-success"
                                                                onclick="return confirm('Подтвердить репетитора?')"><i
                                                                    class="bi bi-check-lg"></i> Одобрить</button></form>
                                                        <form action="{{ route('admin.tutors.verify', $tutor->id) }}"
                                                            method="POST" style="display:inline-block;">@csrf<input
                                                                type="hidden" name="action" value="reject"><button
                                                                type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Отклонить репетитора?')"><i
                                                                    class="bi bi-x-lg"></i> Отклонить</button></form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="col-12 mb-4">
                        <div class="card">
                            <div
                                class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <h5 class="mb-0"><i class="bi bi-person-video3 me-2"></i>Ученики</h5>
                                <form method="GET" action="{{ route('admin.panel') }}" class="d-flex gap-2">
                                    <input type="text" name="search_students" class="form-control form-control-sm"
                                        placeholder="Имя или фамилия" value="{{ $searchStudents ?? '' }}"
                                        style="width: 200px;">
                                    <button type="submit" class="btn btn-sm btn-purple"><i
                                            class="bi bi-search"></i></button>
                                    @if ($searchStudents)
                                        <a href="{{ route('admin.panel', array_filter(request()->except('search_students'))) }}"
                                            class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
                                    @endif
                                    <input type="hidden" name="search_staff" value="{{ $searchStaff ?? '' }}">
                                    <input type="hidden" name="start_date"
                                        value="{{ $filteredStats['start_date'] ?? '' }}">
                                    <input type="hidden" name="end_date" value="{{ $filteredStats['end_date'] ?? '' }}">
                                </form>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table modern-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Аватар</th>
                                                <th>Имя</th>
                                                <th>Email</th>
                                                <th>Баланс</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($students as $student)
                                                <tr>
                                                    <td>#{{ $student->id }}</td>
                                                    <td>
                                                        @if ($student->ava)
                                                            <img src="{{ asset('storage/' . $student->ava) }}"
                                                                width="40" height="40" class="rounded-circle">
                                                        @else
                                                            <div class="avatar-placeholder">
                                                                {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold">{{ $student->first_name }}
                                                            {{ $student->last_name }}</div><small
                                                            class="text-muted">{{ $student->phone ?? '—' }}</small>
                                                    </td>
                                                    <td>{{ $student->email }}</td>
                                                    <td><span class="fw-bold text-purple">{{ $student->balance }} ₽</span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-5">Нет учеников</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-3">{{ $students->links() }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mb-4">
                        <div class="card">
                            <div
                                class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Преподаватели и администраторы
                                </h5>
                                <form method="GET" action="{{ route('admin.panel') }}" class="d-flex gap-2">
                                    <input type="text" name="search_staff" class="form-control form-control-sm"
                                        placeholder="Имя или фамилия" value="{{ $searchStaff ?? '' }}"
                                        style="width: 200px;">
                                    <button type="submit" class="btn btn-sm btn-purple"><i
                                            class="bi bi-search"></i></button>
                                    @if ($searchStaff)
                                        <a href="{{ route('admin.panel', array_filter(request()->except('search_staff'))) }}"
                                            class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
                                    @endif
                                    <input type="hidden" name="search_students" value="{{ $searchStudents ?? '' }}">
                                    <input type="hidden" name="start_date"
                                        value="{{ $filteredStats['start_date'] ?? '' }}">
                                    <input type="hidden" name="end_date"
                                        value="{{ $filteredStats['end_date'] ?? '' }}">
                                </form>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table modern-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Аватар</th>
                                                <th>Имя</th>
                                                <th>Email</th>
                                                <th>Роль</th>
                                                <th>Предмет</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($staff as $user)
                                                <tr>
                                                    <td>#{{ $user->id }}</td>
                                                    <td>
                                                        @if ($user->ava)
                                                            <img src="{{ asset('storage/' . $user->ava) }}"
                                                                width="40" height="40"
                                                            class="rounded-circle">@else<div
                                                                class="avatar-placeholder">
                                                                {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold">{{ $user->first_name }}
                                                            {{ $user->last_name }}</div><small
                                                            class="text-muted">{{ $user->phone ?? '—' }}</small>
                                                    </td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>
                                                        @if ($user->role == 'admin')
                                                        <span class="badge bg-danger">Админ</span>@else<span
                                                                class="badge bg-purple">Репетитор</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($user->role == 'tutor')
                                                            {{ $user->subject->name ?? '—' }}@else—
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center py-5">Нет преподавателей и
                                                        администраторов</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-3">{{ $staff->links() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="statsContent" class="tab-content">
                    <div class="card mt-5">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-calendar-range me-2"></i>Аналитика за период</h5>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('admin.panel') }}" class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label">Дата от</label>
                                    <input type="date" name="start_date" class="form-control"
                                        value="{{ $filteredStats['start_date'] ?? '' }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Дата до</label>
                                    <input type="date" name="end_date" class="form-control"
                                        value="{{ $filteredStats['end_date'] ?? '' }}">
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-purple w-100"><i class="bi bi-funnel"></i>
                                        Применить фильтр</button>
                                </div>
                            </form>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="alert alert-info">
                                        <i class="bi bi-tags"></i> <strong>Подписок за период:</strong>
                                        {{ $filteredStats['total_subscriptions'] ?? 0 }}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="alert alert-success">
                                        <i class="bi bi-currency-ruble"></i> <strong>Прибыль за период:</strong>
                                        {{ $filteredStats['total_revenue'] ?? 0 }} ₽
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="chart-card">
                                        <div class="chart-header">
                                            <div class="chart-title">НОВЫХ ПОДПИСОК ПО ДНЯМ</div>
                                            <div class="chart-current">{{ array_sum($subscriptionCounts) }} всего</div>
                                        </div>
                                        <div class="chart-body">
                                            <canvas id="subscriptionsChart" height="180"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="chart-card">
                                        <div class="chart-header">
                                            <div class="chart-title">ПРИБЫЛЬ ПО ДНЯМ</div>
                                            <div class="chart-current">{{ array_sum($revenueValues) }} ₽ всего</div>
                                        </div>
                                        <div class="chart-body">
                                            <canvas id="revenueChart" height="180"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header bg-purple-light text-purple">
                                            <i class="bi bi-trophy"></i> Топ-5 популярных курсов
                                        </div>
                                        <div class="card-body p-0">
                                            <table class="table table-sm mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Курс</th>
                                                        <th>Студентов начали</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($filteredStats['top_courses'] ?? [] as $index => $course)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{ $course->course->title ?? 'Курс удалён' }}</td>
                                                            <td>{{ $course->total_students }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center">Нет данных за выбранный
                                                                период</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header bg-purple-light text-purple">
                                            <i class="bi bi-star-fill"></i> Топ-5 лучших репетиторов
                                        </div>
                                        <div class="card-body p-0">
                                            <table class="table table-sm mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Репетитор</th>
                                                        <th>Ср. рейтинг</th>
                                                        <th>Кол-во оценок</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($filteredStats['top_tutors'] ?? [] as $index => $tutor)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{ $tutor->tutor->first_name ?? '?' }}
                                                                {{ $tutor->tutor->last_name ?? '' }}</td>
                                                            <td>
                                                                @for ($i = 1; $i <= 5; $i++)
                                                                    <i class="bi bi-star{{ $i <= round($tutor->avg_rating) ? '-fill' : '' }}"
                                                                        style="color: #f1c40f;"></i>
                                                                @endfor
                                                                ({{ number_format($tutor->avg_rating, 1) }})
                                                            </td>
                                                            <td>{{ $tutor->total_ratings }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="4" class="text-center">Нет рейтингов за
                                                                выбранный период</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

    </div>
    </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.querySelector('.admin-sidebar');
            const toggle = document.getElementById('sidebarToggle');
            if (toggle) {
                toggle.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                    localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
                });
            }
            if (localStorage.getItem('sidebarCollapsed') === 'true') {
                sidebar.classList.add('collapsed');
            }

            const navItems = document.querySelectorAll('.nav-item');
            const tabContents = document.querySelectorAll('.tab-content');
            const pageTitle = document.getElementById('pageTitle');
            const pageDesc = document.getElementById('pageDescription');

            function activateTab(tabId) {
                navItems.forEach(nav => nav.classList.remove('active'));
                const targetNav = document.querySelector(`.nav-item[data-tab="${tabId}"]`);
                if (targetNav) targetNav.classList.add('active');
                tabContents.forEach(content => content.classList.remove('active'));
                const activeContent = document.getElementById(tabId + 'Content');
                if (activeContent) activeContent.classList.add('active');
                if (tabId === 'users') {
                    pageTitle.innerText = 'Пользователи';
                    pageDesc.innerText = 'Управление пользователями платформы';
                } else if (tabId === 'stats') {
                    pageTitle.innerText = 'Статистика';
                    pageDesc.innerText = 'Общая статистика платформы';
                }
                localStorage.setItem('activeTab', tabId);
            }

            navItems.forEach(item => {
                item.addEventListener('click', (e) => {
                    e.preventDefault();
                    const tabId = item.dataset.tab;
                    activateTab(tabId);
                });
            });

            const savedTab = localStorage.getItem('activeTab');
            if (savedTab && ['users', 'stats', 'reviews'].includes(savedTab)) {
                activateTab(savedTab);
            } else {
                activateTab('users');
            }

            if (window.innerWidth <= 768) {
                toggle?.addEventListener('click', () => sidebar.classList.toggle('mobile-open'));
            }
        });
        document.addEventListener('DOMContentLoaded', function() {
            const subsCtx = document.getElementById('subscriptionsChart').getContext('2d');
            new Chart(subsCtx, {
                type: 'bar',
                data: {
                    labels: @json($subscriptionLabels),
                    datasets: [{
                        label: 'Количество подписок',
                        data: @json($subscriptionCounts),
                        backgroundColor: '#8e44ad',
                        borderColor: '#6c3483',
                        borderWidth: 1,
                        borderRadius: 6,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Кол-во подписок'
                            },
                            ticks: {
                                stepSize: 1, // шаг = 1
                                precision: 0 // без дробной части
                            }
                        },
                        x: {
                            ticks: {
                                maxRotation: 45,
                                minRotation: 45
                            }
                        }
                    }
                }
            });


            // 2. График прибыли (линейный)
            const revCtx = document.getElementById('revenueChart').getContext('2d');
            new Chart(revCtx, {
                type: 'line',
                data: {
                    labels: @json($revenueLabels),
                    datasets: [{
                        label: 'Прибыль (₽)',
                        data: @json($revenueValues),
                        borderColor: '#2ecc71',
                        backgroundColor: 'transparent',
                        borderWidth: 3,
                        tension: 0.3,
                        pointBackgroundColor: '#2ecc71',
                        pointBorderColor: '#fff',
                        pointRadius: 5,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Рубли'
                            }
                        },
                        x: {
                            ticks: {
                                maxRotation: 45,
                                minRotation: 45
                            }
                        }
                    }
                }
            });

            // 3. Круговая диаграмма пользователей
            const rolesCtx = document.getElementById('userRolesChart').getContext('2d');
            new Chart(rolesCtx, {
                type: 'pie',
                data: {
                    labels: @json(array_keys($userRoles)),
                    datasets: [{
                        data: @json(array_values($userRoles)),
                        backgroundColor: ['#8e44ad', '#3498db', '#e74c3c'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        });
    </script>
@endsection
