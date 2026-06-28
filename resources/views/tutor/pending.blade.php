@extends('layouts.app')

@section('title', 'Ожидание проверки')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">
                    <i class="fas fa-hourglass-half fa-4x text-warning mb-3"></i>
                    <h3 class="fw-bold">Аккаунт на проверке</h3>
                    <p class="text-muted mt-3">
                        Ваш диплом отправлен на проверку администратору.<br>
                        Обычно это занимает до 24 часов.<br>
                        Вы получите email-уведомление после подтверждения.
                    </p>
                    <hr>
                    <a href="{{ route('home') }}" class="btn btn-outline-purple rounded-pill">
                        <i class="fas fa-home me-2"></i>На главную
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection