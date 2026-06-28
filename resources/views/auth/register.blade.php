@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <div class="d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center py-5">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h3 class="text-center mb-4 fw-bold">Регистрация</h3>

                            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="first_name" class="form-label text-muted">Имя *</label>
                                        <input type="text"
                                            class="form-control form-control-lg @error('first_name') is-invalid @enderror"
                                            id="first_name" name="first_name" value="{{ old('first_name') }}" required
                                            placeholder="Иван">
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label text-muted">Фамилия *</label>
                                        <input type="text"
                                            class="form-control form-control-lg @error('last_name') is-invalid @enderror"
                                            id="last_name" name="last_name" value="{{ old('last_name') }}" required
                                            placeholder="Иванов">
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label text-muted">Email *</label>
                                    <input type="email"
                                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email') }}" required
                                        placeholder="your@email.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label text-muted">Телефон</label>
                                    <input type="tel"
                                        class="form-control form-control-lg @error('phone') is-invalid @enderror"
                                        id="phone" name="phone" value="{{ old('phone') }}"
                                        placeholder="+7 (999) 123-45-67">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Radio Buttons для выбора роли --}}
                                <div class="mb-3">
                                    <label class="form-label text-muted mb-2">Регистрация как *</label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="role" id="role_student"
                                                value="student" {{ old('role', 'student') == 'student' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="role_student">
                                                <i class="fas fa-user-graduate me-1" style="color: #9b59b6;"></i>
                                                Ученик
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="role" id="role_tutor"
                                                value="tutor" {{ old('role') == 'tutor' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="role_tutor">
                                                <i class="fas fa-chalkboard-teacher me-1" style="color: #9b59b6;"></i>
                                                Репетитор
                                            </label>
                                        </div>
                                    </div>
                                    @error('role')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Поле для выбора предмета (только для репетитора) --}}
                                <div class="mb-3" id="subjectField" style="display: none;">
                                    <label for="subject_id" class="form-label text-muted">Предмет (специализация) *</label>
                                    <select class="form-select form-select-lg @error('subject_id') is-invalid @enderror"
                                        id="subject_id" name="subject_id">
                                        <option value="">Выберите предмет</option>
                                        @foreach ($subjects as $subject)
                                            <option value="{{ $subject->id }}"
                                                {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                                {{ $subject->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Выберите предмет, который вы будете преподавать</small>
                                    @error('subject_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                {{-- Поле для диплома (только для репетитора) --}}
                                <div class="mb-3" id="diplomField" style="display: none;">
                                    <label for="diplom" class="form-label text-muted">Диплом об образовании *</label>
                                    <input type="file"
                                        class="form-control form-control-lg @error('diplom') is-invalid @enderror"
                                        id="diplom" name="diplom" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted">Загрузите скан диплома (PDF, JPG, PNG). Файл будет проверен
                                        администратором.</small>
                                    @error('diplom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label text-muted">Пароль *</label>
                                    <input type="password"
                                        class="form-control form-control-lg @error('password') is-invalid @enderror"
                                        id="password" name="password" required placeholder="••••••••">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="password_confirmation" class="form-label text-muted">Подтверждение пароля
                                        *</label>
                                    <input type="password" class="form-control form-control-lg"
                                        id="password_confirmation" name="password_confirmation" required
                                        placeholder="••••••••">
                                </div>

                                <div class="d-grid mb-3">
                                    <button type="submit" class="btn btn-purple btn-lg py-2 fw-semibold"
                                        style="background-color: #9b59b6; border-color: #9b59b6; color: white;">
                                        <i class="fas fa-user-plus me-2"></i>Зарегистрироваться
                                    </button>
                                </div>

                                <div class="text-center">
                                    <span class="text-muted">Уже есть аккаунт? </span>
                                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold"
                                        style="color: #9b59b6;">Войти</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleRadios = document.querySelectorAll('input[name="role"]');
        const subjectField = document.getElementById('subjectField');
        const subjectSelect = document.getElementById('subject_id');
        const diplomField = document.getElementById('diplomField');
        const diplomInput = document.getElementById('diplom');

        function toggleFields() {
            const selectedRole = document.querySelector('input[name="role"]:checked').value;
            if (selectedRole === 'tutor') {
                subjectField.style.display = 'block';
                diplomField.style.display = 'block';
                subjectSelect.required = true;
                diplomInput.required = true;
            } else {
                subjectField.style.display = 'none';
                diplomField.style.display = 'none';
                subjectSelect.required = false;
                diplomInput.required = false;
                subjectSelect.value = '';
                diplomInput.value = ''; // очищаем выбранный файл
            }
        }

        roleRadios.forEach(radio => {
            radio.addEventListener('change', toggleFields);
        });

        // Вызываем при загрузке (для случая, если уже выбрано tutor из old)
        toggleFields();
    });
</script>

    <style>
        .btn-purple:hover {
            background-color: #7d3c98 !important;
            border-color: #7d3c98 !important;
        }

        .form-check-input:checked {
            background-color: #9b59b6;
            border-color: #9b59b6;
        }

        .form-check-input:focus {
            border-color: #9b59b6;
            box-shadow: 0 0 0 0.2rem rgba(155, 89, 182, 0.25);
        }
    </style>
@endsection
