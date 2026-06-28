@extends('layouts.app')

@section('title', 'Запись на занятие - ' . $student->first_name)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-video text-primary me-2"></i>Запись на видеозвонок
                        </h5>
                        <a href="{{ route('tutor.messages.show', $student->id) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>В чат
                        </a>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="alert alert-info mb-4">
                        {{ $student->first_name }} {{ $student->last_name }}
                    </div>

                    <form action="{{ route('tutor.appointments.store') }}" method="POST" id="appointmentForm">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Курс</label>
                            <select name="course_id" class="form-select" required>
                                <option value="">Выберите курс</option>
                                @foreach($studentCourses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Дата занятия</label>
                            <select name="date" id="dateSelect" class="form-select" required>
                                @foreach($availableDates as $value => $label)
                                <option value="{{ $value }}" {{ $selectedDate == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Время занятия</label>
                            <select name="time" id="timeSelect" class="form-select" required>
                                @foreach($timeSlots as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            <div id="noSlotsWarning" class="alert alert-warning mt-2 d-none">
                                <i class="fas fa-exclamation-triangle me-2"></i>На выбранную дату нет свободных слотов
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2" id="submitBtn">
                            <i class="fas fa-calendar-check me-2"></i>Записать и подтвердить
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-lg">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-list text-primary me-2"></i>Запланированные занятия
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if($appointments->count() > 0)
                    @foreach($appointments as $appointment)
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-bold">
                                    <i class="fas fa-calendar-day text-primary me-2"></i>
                                    {{ Carbon\Carbon::parse($appointment->date)->translatedFormat('l, d.m.Y') }}
                                </div>
                                <div class="mt-1">
                                    <i class="fas fa-clock text-muted me-2"></i>{{ date('H:i', strtotime($appointment->time)) }}
                                </div>
                                <div class="mt-2">
                                    @if($appointment->status == 'confirmed')
                                    <span class="badge bg-success"> Подтверждено</span>
                                    @elseif($appointment->status == 'completed')
                                    <span class="badge bg-secondary"> Проведено</span>
                                    @elseif($appointment->status == 'canceled')
                                    <span class="badge bg-danger"> Отменено</span>
                                    @else
                                    <span class="badge bg-warning"> Ожидает</span>
                                    @endif
                                </div>
                            </div>

                            @if($appointment->status != 'canceled' && $appointment->status != 'completed')
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    @if($appointment->status == 'pending')
                                    <li>
                                        <form action="{{ route('tutor.appointments.confirm', $appointment->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="dropdown-item text-success">
                                                <i class="fas fa-check me-2"></i>Подтвердить
                                            </button>
                                        </form>
                                    </li>
                                    @endif
                                    <li>
                                        <form action="{{ route('tutor.appointments.complete', $appointment->id) }}" method="POST">
                                            @csrf
                                            @method('POST')
                                            <button type="submit" class="dropdown-item text-info">
                                                <i class="fas fa-check-double me-2"></i>Отметить проведенным
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <form action="{{ route('tutor.appointments.cancel', $appointment->id) }}" method="POST"
                                            onsubmit="return confirm('Отменить эту запись?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-times me-2"></i>Отменить
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3 d-block"></i>
                        <p class="text-muted mb-0">Нет запланированных занятий</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#dateSelect').change(function() {
            var date = $(this).val();
            var studentId = $('input[name="student_id"]').val();

            $.ajax({
                url: '{{ route("tutor.appointments.slots") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    date: date,
                    student_id: studentId
                },
                success: function(response) {
                    var timeSelect = $('#timeSelect');
                    timeSelect.empty();

                    if (Object.keys(response.timeSlots).length > 0) {
                        $('#noSlotsWarning').addClass('d-none');
                        $.each(response.timeSlots, function(value, label) {
                            timeSelect.append($('<option></option>').attr('value', value.substring(0, 5)).text(label));
                        });
                        $('#submitBtn').prop('disabled', false);
                    } else {
                        $('#noSlotsWarning').removeClass('d-none');
                        timeSelect.append($('<option></option>').attr('value', '').text('Нет свободных слотов'));
                        $('#submitBtn').prop('disabled', true);
                    }
                }
            });
        });
    });
</script>
@endsection