@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<div class="d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center py-5">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4 fw-bold">Вход</h3>
                        
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label text-muted">Email</label>
                                <input type="text" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" required autofocus
                                       placeholder="your@email.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label text-muted">Пароль</label>
                                <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                       id="password" name="password" required
                                       placeholder="••••••••">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-purple btn-lg py-2 fw-semibold bth-purple" 
                                        style="background-color: #9b59b6; border-color: #9b59b6;">
                                    Войти
                                </button>
                            </div>

                            <div class="text-center mb-3">
                                <a href="#" class="text-decoration-none text-muted small">Напомнить пароль</a>
                            </div>

                            <div class="text-center">
                                <span class="text-muted">Нет аккаунта? </span>
                                <a href="{{ route('register') }}" class="text-decoration-none fw-semibold" 
                                   style="color: #9b59b6;">Зарегистрироваться</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection