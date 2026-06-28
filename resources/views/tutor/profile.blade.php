@extends('layouts.app')

@section('title', 'Личный кабинет репетитора')

@section('content')
    <div class="container-fluid py-4">
        <div class="row g-4">
            <div class="col-lg-4 col-xl-3">
                <div class="card border-0 shadow-lg mb-4 overflow-hidden">
                    <div class="bg-gradient-primary text-white p-4 text-center position-relative"
                        style="background: linear-gradient(135deg, #9b59b6, #6c3483);">
                        <div class="position-relative d-inline-block mb-3">
                            <div class="position-relative d-inline-block mb-3">
                                @if ($user->ava)
                                    <img src="{{ Storage::url($user->ava) }}" alt="Avatar" class="rounded-circle"
                                        width="100" height="100" style="object-fit: cover; border: 3px solid white;">
                                @else
                                    <div class="avatar-circle bg-white text-primary shadow-lg"
                                        style="color: #9b59b6 !important; width: 100px; height: 100px; font-size: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                        {{ strtoupper(substr($user->first_name, 0, 1)) }}{{ strtoupper(substr($user->last_name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <h5 class="mb-1 text-white">{{ $user->first_name }} {{ $user->last_name }}</h5>
                        <p class="text-white-50 small mb-2">{{ $user->email }}</p>

                        @if ($user->subject)
                            <div class="mt-2">
                                <span class="badge" style="background: rgba(255,255,255,0.2); padding: 8px 12px;">
                                    <i class="fas fa-chalkboard-teacher me-1"></i>
                                    Предмет: {{ $user->subject->name }}
                                </span>
                            </div>
                        @endif

                        @if ($totalReviews > 0)
                            <div class="rating mt-2">
                                <div class="stars mb-1">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i
                                            class="fas fa-star {{ $i <= round($averageRating) ? 'text-warning' : 'text-white-50' }}"></i>
                                    @endfor
                                </div>
                                <div>
                                    <span class="fw-bold">{{ number_format($averageRating, 1) }}</span>
                                    <span class="text-white-50">({{ $totalReviews }}
                                        {{ trans_choice('отзыв|отзыва|отзывов', $totalReviews) }})</span>
                                </div>
                            </div>
                        @else
                            <div class="mt-2">
                                <span class="badge bg-light text-dark">Нет отзывов</span>
                            </div>
                        @endif
                    </div>
                    <div class="card-body p-4">
                        <div class="d-grid gap-2">
                            <a href="{{ url('/') }}" class="btn btn-purple btn-sm rounded-pill">
                                <i class="fas fa-star me-2"></i>Все отзывы ({{ $totalReviews }})
                            </a>
                            <button class="btn btn-purple btn-sm rounded-pill" data-bs-toggle="modal"
                                data-bs-target="#editProfileModal">
                                <i class="fas fa-edit me-2"></i>Редактировать профиль
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-lg mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-chart-line text-purple me-2"></i>Статистика
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="stat-card p-3 rounded-3 bg-light text-center">
                                    <i class="fas fa-book-open fa-2x text-purple mb-2"></i>
                                    <h3 class="mb-0 fw-bold">{{ $courses->count() }}</h3>
                                    <small class="text-muted">Курсов</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-card p-3 rounded-3 bg-light text-center">
                                    <i class="fas fa-users fa-2x text-purple mb-2"></i>
                                    <h3 class="mb-0 fw-bold">{{ $studentsCount }}</h3>
                                    <small class="text-muted">Учеников</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-card p-3 rounded-3 bg-light text-center">
                                    <i class="fas fa-calendar-check fa-2x text-purple mb-2"></i>
                                    <h3 class="mb-0 fw-bold">{{ $totalAppointments ?? 0 }}</h3>
                                    <small class="text-muted">Занятий</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($totalReviews > 0)
                    <div class="card border-0 shadow-lg">
                        <div class="card-header bg-white border-0 pt-4 pb-0">
                            <h6 class="mb-0 fw-bold">
                                <i class="fas fa-chart-bar text-purple me-2"></i>Распределение оценок
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            @for ($i = 5; $i >= 1; $i--)
                                @php
                                    $count = $ratingDistribution[$i] ?? 0;
                                    $percentage = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                                @endphp
                                <div class="mb-3 rating-bar">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="fw-bold">{{ $i }} <i
                                                class="fas fa-star text-warning"></i></span>
                                        <span class="text-muted">{{ $count }} ({{ round($percentage) }}%)</span>
                                    </div>
                                    <div class="progress"
                                        style="height: 8px; border-radius: 10px; background-color: #e9ecef;">
                                        <div class="progress-bar"
                                            style="width: {{ $percentage }}%; background-color: #9b59b6; border-radius: 10px;">
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-lg-8 col-xl-9">
                <div class="card border-0 shadow-lg mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-calendar-day text-purple me-2"></i>Созвоны на сегодня
                            ({{ now()->translatedFormat('d.m.Y') }})
                        </h5>
                        <a href="{{ route('tutor.students') }}" class="btn btn-purple btn-sm rounded-pill">
                            <i class="fas fa-users me-1"></i>Все ученики
                        </a>
                    </div>
                    <div class="card-body p-4">
                        @if ($todayAppointments->count() > 0)
                            <div class="row g-3">
                                @foreach ($todayAppointments as $appointment)
                                    <div class="col-md-6">
                                        <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #9b59b6;">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    @php
                                                        $statusText = match ($appointment->status) {
                                                            'confirmed' => 'Подтверждён',
                                                            'pending' => 'Ожидает',
                                                            'completed' => 'Завершён',
                                                            'cancelled' => 'Отменён',
                                                            default => $appointment->status,
                                                        };
                                                        $statusClass = match ($appointment->status) {
                                                            'confirmed' => 'bg-success',
                                                            'pending' => 'bg-warning',
                                                            'completed' => 'bg-secondary',
                                                            'cancelled' => 'bg-danger',
                                                            default => 'bg-secondary',
                                                        };
                                                    @endphp
                                                    <div>
                                                        <h6 class="fw-bold mb-1">{{ $appointment->student->first_name }}
                                                            {{ $appointment->student->last_name }}</h6>
                                                        <p class="small text-muted mb-1">
                                                            <i
                                                                class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::parse($appointment->time)->format('H:i') }}
                                                        </p>
                                                        <p class="small text-muted">
                                                            <i class="fas fa-video me-1"></i>Курс:
                                                            {{ $appointment->course->title ?? '—' }}
                                                        </p>
                                                    </div>
                                                    @if ($appointment->status == 'confirmed')
                                                        <span class="badge bg-success">Подтверждён</span>
                                                    @elseif($appointment->status == 'pending')
                                                        <span class="badge bg-warning">Ожидает</span>
                                                    @else
                                                        <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                                                    @endif
                                                </div>
                                                <div class="mt-2">
                                                    <a href="{{ route('tutor.messages.show', $appointment->student_id) }}"
                                                        class="btn btn-purple btn-sm rounded-pill">
                                                        <i class="fas fa-comment"></i> Написать
                                                    </a>
                                                    @if ($appointment->status != 'completed' && $appointment->status != 'cancelled')
                                                        <a href="{{ route('video-call.show', $appointment->id) }}"
                                                            class="btn btn-purple btn-sm rounded-pill">
                                                            <i class="fas fa-video"></i> Подключиться
                                                        </a>
                                                    @endif
                                                    @if ($appointment->status == 'confirmed')
                                                        <form
                                                            action="{{ route('tutor.appointments.complete', $appointment->id) }}"
                                                            method="POST" style="display: inline;">
                                                            @csrf
                                                            <button type="submit"
                                                                class="btn btn-sm btn-success rounded-pill" <i
                                                                class="fas fa-check-double"></i> Проведён
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">На сегодня нет запланированных созвонов</p>
                            </div>
                        @endif
                    </div>
                </div>
                {{-- Блок "Мои курсы" --}}
                <div class="card border-0 shadow-lg mb-4">
                    <div
                        class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center flex-wrap">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-graduation-cap text-purple me-2"></i>Мои курсы
                        </h5>
                        <a href="{{ route('tutor.courses.create') }}" class="btn btn-purple btn-sm rounded-pill">
                            <i class="fas fa-plus me-2"></i>Создать курс
                        </a>
                    </div>
                    <div class="card-body p-4">
                        @if ($courses->count() > 0)
                            <div class="row g-3">
                                @foreach ($courses as $course)
                                    <div class="col-md-6">
                                        <div class="course-card h-100 border rounded-3 p-3 hover-shadow transition">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="mb-0 fw-bold">{{ $course->title }}</h6>
                                                <span class="badge"
                                                    style="background-color: #9b59b6; color: white; border-radius: 20px;">Активен</span>
                                            </div>
                                            <p class="small text-muted mb-3">{{ Str::limit($course->description, 80) }}
                                            </p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="dropdown">
                                                    <button class="btn btn-purple btn-sm rounded-pill dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-v me-1"></i>Действия
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a href="{{ route('tutor.courses.edit', $course) }}"
                                                                class="dropdown-item">
                                                                <i class="fas fa-edit me-2"></i>Редактировать
                                                            </a></li>
                                                        <li>
                                                            <hr class="dropdown-divider">
                                                        </li>
                                                        <li><a class="dropdown-item text-danger" href="#"
                                                                onclick="if(confirm('Удалить курс?')) document.getElementById('delete-course-{{ $course->id }}').submit();">
                                                                <i class="fas fa-trash me-2"></i>Удалить
                                                            </a>
                                                            <form id="delete-course-{{ $course->id }}"
                                                                action="{{ route('tutor.courses.destroy', $course) }}"
                                                                method="POST" class="d-none">
                                                                @csrf @method('DELETE')
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">У вас пока нет курсов</p>
                                <a href="{{ route('tutor.courses.create') }}"
                                    class="btn btn-purple mt-2 rounded-pill">Создать первый курс</a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Блок "Расписание на неделю" (пн-пт) --}}
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-calendar-alt text-purple me-2"></i>Расписание на неделю (пн-пт)
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0" style="width: 80px;">Время</th>
                                        @foreach ($weekDays as $dayData)
                                            @if (!in_array($dayData['date']->dayOfWeek, [0, 6]))
                                                <th class="text-center border-0">
                                                    <div class="fw-bold">{{ $dayData['date']->translatedFormat('l') }}
                                                    </div>
                                                    <div class="small text-muted">{{ $dayData['date']->format('d.m') }}
                                                    </div>
                                                </th>
                                            @endif
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($timeSlots as $slot)
                                        <tr>
                                            <td class="bg-light fw-bold text-center">{{ $slot }}</td>
                                            @foreach ($weekDays as $dayData)
                                                @if (!in_array($dayData['date']->dayOfWeek, [0, 6]))
                                                    <td class="p-2" style="min-height: 90px;">
                                                        @php
                                                            $appointment = $dayData['appointments']->first(function (
                                                                $a,
                                                            ) use ($slot) {
                                                                return date('H:i', strtotime($a->time)) == $slot;
                                                            });
                                                        @endphp
                                                        @if ($appointment)
                                                            <div
                                                                class="appointment-card p-2 rounded-3 
                                                {{ $appointment->status == 'confirmed'
                                                    ? 'bg-success bg-gradient text-white'
                                                    : ($appointment->status == 'pending'
                                                        ? 'bg-warning bg-gradient'
                                                        : 'bg-secondary bg-gradient') }}
                                                shadow-sm">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-start">
                                                                    <div>
                                                                        <strong
                                                                            class="small">{{ $appointment->student->first_name }}</strong>
                                                                        <div class="small">
                                                                            <i
                                                                                class="fas fa-hourglass-half me-1"></i>{{ $appointment->duration_minutes }}
                                                                            мин
                                                                        </div>
                                                                    </div>
                                                                    @if ($appointment->status == 'pending')
                                                                        <button
                                                                            class="btn btn-sm btn-purple rounded-circle confirm-appointment"
                                                                            data-id="{{ $appointment->id }}"
                                                                            title="Подтвердить"
                                                                            style="width: 28px; height: 28px; padding: 0;">
                                                                            <i class="fas fa-check"></i>
                                                                        </button>
                                                                    @elseif($appointment->status == 'confirmed')
                                                                        <i class="fas fa-check-circle text-white"></i>
                                                                    @endif
                                                                </div>
                                                                @if ($appointment->status == 'pending')
                                                                    <div class="mt-1">
                                                                        <span
                                                                            class="badge bg-light text-dark">Ожидает</span>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @else
                                                            <div class="text-center text-muted py-3">
                                                                <i class="far fa-calendar-times"></i>
                                                                <div class="small">Свободно</div>
                                                            </div>
                                                        @endif
                                                    </td>
                                                @endif
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header" style="background-color: #9b59b6; color: white;">
                            <h5 class="modal-title" id="editProfileModalLabel">
                                <i class="fas fa-edit me-2"></i>Редактирование профиля
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form id="editProfileForm" enctype="multipart/form-data"
                            action="{{ route('tutor.profile.update') }}" method="POST"> @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="first_name" class="form-label">Имя</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name"
                                            value="{{ $user->first_name }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label">Фамилия</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name"
                                            value="{{ $user->last_name }}" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ $user->email }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label">Телефон</label>
                                    <input type="text" class="form-control" id="phone" name="phone"
                                        value="{{ $user->phone }}">
                                </div>

                                <div class="mb-3">
                                    <label for="avatar" class="form-label">Аватар</label>
                                    <input type="file" class="form-control" id="avatar" name="avatar"
                                        accept="image/*">
                                    @if ($user->ava)
                                        <div class="mt-2">
                                            <img src="{{ Storage::url($user->ava) }}" alt="Current avatar"
                                                style="max-width: 100px;" class="img-thumbnail">
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" name="remove_avatar"
                                                    id="remove_avatar">
                                                <label class="form-check-label" for="remove_avatar">Удалить текущий
                                                    аватар</label>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary rounded-pill"
                                    data-bs-dismiss="modal">Отмена</button>
                                <button type="submit" class="btn btn-purple rounded-pill">
                                    <i class="fas fa-save me-2"></i>Сохранить изменения
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script>
                $(document).ready(function() {
                    // Анимация
                    $('.progress-bar').each(function() {
                        var width = $(this).data('width');
                        if (width) {
                            $(this).css('width', width);
                        }
                    });

                    $('.confirm-appointment').click(function(e) {
                        e.stopPropagation();
                        let id = $(this).data('id');
                        let button = $(this);

                        if (confirm('Подтвердить эту запись?')) {
                            $.ajax({
                                url: '/tutor/appointments/' + id + '/status',
                                method: 'PUT',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    status: 'confirmed'
                                },
                                success: function(response) {
                                    button.closest('.appointment-card')
                                        .removeClass('bg-warning bg-gradient')
                                        .addClass('bg-success bg-gradient text-white');
                                    button.closest('.appointment-card').find('.badge').remove();
                                    button.replaceWith(
                                        '<i class="fas fa-check-circle text-white"></i>');

                                    showNotification('Запись подтверждена', 'success');
                                },
                                error: function() {
                                    showNotification('Ошибка при подтверждении', 'error');
                                }
                            });
                        }
                    });

                    function showNotification(message, type) {
                        const bgColor = type === 'success' ? '#27ae60' : '#e74c3c';
                        const toast = $(`
            <div class="toast align-items-center text-white border-0 position-fixed bottom-0 end-0 m-3" 
                 role="alert" 
                 style="background-color: ${bgColor}; z-index: 1050;">
                <div class="d-flex">
                    <div class="toast-body">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `);

                        $('body').append(toast);
                        const bsToast = new bootstrap.Toast(toast[0], {
                            delay: 3000
                        });
                        bsToast.show();

                        toast.on('hidden.bs.toast', function() {
                            toast.remove();
                        });
                    }
                });

                document.getElementById('editProfileForm').addEventListener('submit', function(e) {
                    e.preventDefault();

                    let formData = new FormData(this);

                    fetch(this.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                let modal = bootstrap.Modal.getInstance(document.getElementById('editProfileModal'));
                                modal.hide();
                                location.reload();
                            } else {
                                alert('Ошибка: ' + (data.message || 'Не удалось обновить профиль'));
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Произошла ошибка');
                        });
                });
            </script>

        @endsection
