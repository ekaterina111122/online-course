@extends('layouts.app')

@section('title', $course->title . ' - Домашняя школа онлайн')

@section('content')
    <div class="container-fluid py-4">
        <div class="row g-4">
            {{-- ЛЕВАЯ КОЛОНКА: домашние задания и чат (только после старта курса) --}}
            <div class="col-lg-4">
                @auth
                    @if ($hasAccess && $courseStarted)
                        {{-- Домашние задания --}}
                       <div class="card border-0 shadow-lg mb-4">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h6 class="mb-0 fw-bold">
            <i class="fas fa-tasks me-2" style="color: #9b59b6;"></i>Домашние задания
        </h6>
    </div>
    <div class="card-body p-4" style="max-height: 400px; overflow-y: auto;">
       @if($submissions->count() > 0)
    @foreach($submissions as $template)
        <div class="homework-item mb-3 p-3 rounded-3 border 
            {{ $template->submission_status == 'checked' ? 'bg-success bg-opacity-10' : '' }}
            {{ $template->submission_status == 'submitted' ? 'bg-info bg-opacity-10' : '' }}
            {{ (!$template->submission_status || $template->submission_status == 'pending') && !$template->student_file ? 'bg-light' : '' }}">
            
            <div class="d-flex justify-content-between align-items-start mb-2">
                <strong class="small">{{ $template->title }}</strong>
                @if($template->submission_status == 'checked')
                    <span class="badge bg-success">✅ Зачтено</span>
                @elseif($template->submission_status == 'submitted')
                    <span class="badge bg-warning">⏳ На проверке</span>
                @else
                    <span class="badge bg-secondary">📝 Ожидает</span>
                @endif
            </div>
            <div class="small text-muted mb-2">
                <i class="fas fa-calendar-alt me-1"></i>Создано: {{ \Carbon\Carbon::parse($template->created_at)->format('d.m.Y') }}
            </div>

            @if($template->tasks)
                <a href="{{ route('homework.download-task', $template->id) }}" class="btn btn-sm btn-outline-primary w-100 mb-2">
                    <i class="fas fa-download me-1"></i>Скачать задание
                </a>
            @endif

            @if(!$template->student_file && (!$template->submission_status || $template->submission_status != 'checked'))
                <form action="{{ route('homework.submit', $template->id) }}" method="POST" enctype="multipart/form-data" class="mt-2">
                    @csrf
                    <div class="mb-2">
                        <input type="file" name="student_file" class="form-control form-control-sm" required accept=".pdf,.doc,.docx,.jpg,.png,.zip">
                    </div>
                    <button type="submit" class="btn btn-sm btn-success w-100">
                        <i class="fas fa-upload me-1"></i>Отправить решение
                    </button>
                </form>
            @elseif($template->student_file && $template->submission_status != 'checked')
                <a href="{{ route('homework.download-solution', $template->submission_id) }}" class="btn btn-sm btn-outline-success w-100 mb-2">
                    <i class="fas fa-download me-1"></i>Скачать решение
                </a>
            @endif

            @if($template->feedback)
                <div class="alert alert-info mt-2 mb-0 small p-2">
                    <i class="fas fa-comment me-1"></i> {{ $template->feedback }}
                </div>
            @endif
        </div>
    @endforeach
@else
    <div class="text-center py-4">
        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
        <p class="text-muted small mb-0">Домашних заданий пока нет</p>
    </div>
@endif
    </div>
</div>

                        {{-- Чат с преподавателем --}}
                        @if (isset($conversation))
                            <div class="card border-0 shadow-lg">
                                <div class="card-header bg-white border-0 pt-4 pb-0">
                                    <h6 class="mb-0 fw-bold">
                                        <i class="fas fa-comments me-2" style="color: #9b59b6;"></i>Чат с преподавателем
                                    </h6>
                                </div>
                                <div class="card-body p-0">
                                    <div class="chat-messages p-3" id="chatMessages"
                                        style="height: 350px; overflow-y: auto; background: #f8f9fa;">
                                        @if ($messages->count() > 0)
                                            @foreach ($messages as $message)
                                                <div
                                                    class="message mb-2 {{ $message->user_id == Auth::id() ? 'text-end' : '' }}">
                                                    <div class="d-inline-block max-width-85">
                                                        <div
                                                            class="message-bubble p-2 rounded-3 {{ $message->user_id == Auth::id() ? 'bg-primary text-white' : 'bg-white shadow-sm' }}">
                                                            <small class="mb-0">{{ nl2br(e($message->content)) }}</small>
                                                        </div>
                                                        <small class="text-muted ms-2" style="font-size: 10px;">
                                                            {{ $message->created_at->format('H:i') }}
                                                        </small>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="text-center py-4">
                                                <i class="fas fa-comment-dots fa-2x text-muted mb-2"></i>
                                                <p class="text-muted small mb-0">Напишите преподавателю</p>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="border-top p-2 bg-white">
                                        <form id="messageForm" class="d-flex gap-2" onsubmit="sendMessage(event)">
                                            @csrf
                                            <div class="flex-grow-1">
                                                <input type="text" class="form-control form-control-sm rounded-pill"
                                                    id="messageInput" placeholder="Введите сообщение..." autocomplete="off">
                                            </div>
                                            <button type="submit" class="btn btn-sm rounded-pill px-3"
                                                style="background: #9b59b6; color: white;" id="sendBtn">
                                                <i class="bi bi-send"></i> Отправить
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                @endauth
            </div>

            {{-- ПРАВАЯ КОЛОНКА: информация о курсе, содержание, кнопка старта --}}
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Курсы</a></li>
                        @if ($course->subject)
                            <li class="breadcrumb-item">
                                <a href="{{ route('courses.index', ['subject' => $course->subject->slug]) }}">
                                    {{ $course->subject->name }}
                                </a>
                            </li>
                        @endif
                        <li class="breadcrumb-item active" aria-current="page">{{ $course->title }}</li>
                    </ol>
                </nav>

                {{-- Основная карточка курса --}}
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
                    <div class="card-body p-4">
                        <h1 class="display-5 fw-bold mb-3">{{ $course->title }}</h1>
                        @if ($course->subject)
                            <span class="badge px-3 py-2 rounded-pill mb-4" style="background: #9b59b6; color: white;">
                                {{ $course->subject->name }}
                            </span>
                        @endif
                        <div class="course-description mb-4" style="font-size: 1rem; line-height: 1.6; color: #4a5568;">
                            {!! nl2br(e($course->description)) !!}
                        </div>
                        @if ($course->tutor)
                            <div class="d-flex align-items-center border-top pt-3 mt-3">
                                <div class="flex-shrink-0">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px; background: #9b59b6;">
                                        <i class="bi bi-person-fill text-white"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="mb-0 text-muted small">Преподаватель</p>
                                    <p class="fw-bold mb-0">{{ $course->tutor->first_name }}
                                        {{ $course->tutor->last_name }}</p>
                                </div>
                            </div>
                        @endif
                        <div class="row mt-4 pt-3 border-top">
                            <div class="col-4 text-center">
                                <i class="bi bi-camera-reels fs-2" style="color: #9b59b6;"></i>
                                <p class="mb-0 mt-1 fw-bold">{{ $course->videoLessons->count() }}</p>
                                <small class="text-muted">видеоуроков</small>
                            </div>
                            <div class="col-4 text-center">
                                <i class="bi bi-journal-bookmark-fill fs-2" style="color: #9b59b6;"></i>
                                <p class="mb-0 mt-1 fw-bold">
                                    {{ $course->homeworkTemplates->count() }}</p>
                                <small class="text-muted">заданий</small>
                            </div>
                            <div class="col-4 text-center">
                                <i class="bi bi-camera-video-fill fs-2" style="color: #9b59b6;"></i>
                                <p class="mb-0 mt-1 fw-bold">{{ floor(($course->total_call_minutes ?? 240) / 60) }}</p>
                                <small class="text-muted">часов созвонов</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Содержание курса (всегда видно) --}}
                <div id="course-content" class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                        <h3 class="fw-bold mb-0 fs-5">
                            <i class="bi bi-play-circle-fill me-2" style="color: #9b59b6;"></i>
                            Содержание курса
                        </h3>
                        @if (isset($progressData) && $hasAccess && $courseStarted)
                            <div class="mt-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>Прогресс курса</span>
                                    <span>{{ $progressData['percent'] }}%</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar"
                                        style="width: {{ $progressData['percent'] }}%; background: #9b59b6;"></div>
                                </div>
                                <div class="small text-muted mt-1">
                                    Выполнено: {{ $progressData['completed_items'] }} из
                                    {{ $progressData['total_items'] }}
                                    @if ($progressData['total_videos'] > 0)
                                        (📹 {{ $progressData['watched_videos'] }}/{{ $progressData['total_videos'] }}
                                    @endif
                                    @if ($progressData['total_homeworks'] > 0)
                                        @if ($progressData['total_videos'] > 0)
                                            ,
                                        @endif
                                        📝
                                        {{ $progressData['completed_homeworks'] }}/{{ $progressData['total_homeworks'] }}
                                    @endif
                                    @if ($progressData['total_videos'] > 0 || $progressData['total_homeworks'] > 0)
                                        )
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="card-body p-4">
                        @if ($course->videoLessons && $course->videoLessons->count())
                            <div class="list-group list-group-flush">
                                @foreach ($course->videoLessons as $index => $video)
                                    @php
                                        $isWatched =
                                            isset($progressData['watched_video_ids']) &&
                                            in_array($video->id, $progressData['watched_video_ids']);
                                    @endphp
                                    <div class="list-group-item px-0 py-3 border-0 border-bottom">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="flex-grow-1">
                                                <div class="d-flex align-items-center">
                                                    @if ($isWatched && $hasAccess && $courseStarted)
                                                        <i class="bi bi-check-circle-fill me-2"
                                                            style="color: #27ae60;"></i>
                                                    @else
                                                        <i class="bi bi-play-circle me-2" style="color: #9b59b6;"></i>
                                                    @endif
                                                    <span
                                                        class="badge bg-secondary bg-opacity-10 text-secondary me-2 px-2 py-1 rounded-pill">
                                                        Урок {{ $index + 1 }}
                                                    </span>
                                                    <span class="fw-semibold">{{ $video->title }}</span>
                                                </div>
                                            </div>
                                            <div class="ms-2">
                                                @auth
                                                    @if ($hasAccess && $courseStarted)
                                                        {{-- Доступ и старт есть – можно смотреть --}}
                                                        <button type="button"
                                                            class="btn btn-sm rounded-pill px-3 watch-video-btn {{ $isWatched ? 'btn-outline-success' : '' }}"
                                                            style="{{ !$isWatched ? 'background: #9b59b6; color: white;' : '' }}"
                                                            data-bs-toggle="modal" data-bs-target="#videoModal"
                                                            data-video-url="{{ $video->video_url }}"
                                                            data-video-title="{{ $video->title }}"
                                                            data-video-id="{{ $video->id }}"
                                                            data-course-id="{{ $course->id }}">
                                                            <i
                                                                class="bi {{ $isWatched ? 'bi-eye' : 'bi-play-fill' }} me-1"></i>
                                                            {{ $isWatched ? 'Повтор' : 'Смотреть' }}
                                                        </button>
                                                        <a href="{{ $video->video_url }}" target="_blank"
                                                            class="btn btn-sm btn-outline-secondary rounded-pill px-3 ms-2">
                                                            <i class="bi bi-box-arrow-up-right me-1"></i> На Rutube
                                                        </a>
                                                    @elseif($hasAccess && !$courseStarted)
                                                        {{-- Есть подписка, но курс не начат – предложить начать курс --}}
                                                        <button type="button"
                                                            class="btn btn-sm rounded-pill px-3 start-course-btn"
                                                            style="background: #9b59b6; color: white;">
                                                            <i class="bi bi-play-fill me-1"></i> Смотреть (начать курс)
                                                        </button>
                                                    @else
                                                        {{-- Нет подписки – предложить оформить --}}
                                                        <button type="button"
                                                            class="btn btn-sm rounded-pill px-3 start-course-guest"
                                                            style="background: #9b59b6; color: white;">
                                                            <i class="bi bi-play-fill me-1"></i> Смотреть (нужна подписка)
                                                        </button>
                                                    @endif
                                                @else
                                                    {{-- Гость – предложить войти --}}
                                                    <button type="button"
                                                        class="btn btn-sm rounded-pill px-3 start-course-guest"
                                                        style="background: #9b59b6; color: white;">
                                                        <i class="bi bi-play-fill me-1"></i> Смотреть (войдите)
                                                    </button>
                                                @endauth
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-camera-reels fs-1 text-muted"></i>
                                <h5 class="mt-3 mb-2">В этом курсе пока нет видео</h5>
                                <p class="text-muted mb-0">Материалы курса скоро появятся. Загляните позже!</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Основная кнопка "Начать курс" --}}
                @auth
                    @if ($hasAccess && !$courseStarted)
                        <div class="text-center mt-4">
                            <form method="POST" action="{{ route('course.start', $course->slug) }}" id="startCourseForm">
                                @csrf
                                <button type="submit" class="btn rounded-pill px-5 py-3 fs-5"
                                    style="background: #9b59b6; color: white;">
                                    <i class="bi bi-rocket-takeoff-fill me-2"></i>Начать курс
                                </button>
                            </form>
                        </div>
                    @elseif(!$hasAccess)
                        <div class="text-center mt-4">
                            <button type="button" class="btn rounded-pill px-5 py-3 fs-5"
                                style="background: #9b59b6; color: white;" data-bs-toggle="modal"
                                data-bs-target="#subscriptionOfferModal">
                                <i class="bi bi-rocket-takeoff-fill me-2"></i>Начать курс
                            </button>
                        </div>
                    @endif
                @else
                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}" class="btn rounded-pill px-5 py-3 fs-5"
                            style="background: #9b59b6; color: white; text-decoration: none;">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Войдите, чтобы начать обучение
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    {{-- Модальное окно видео --}}
    <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background: #9b59b6; color: white;">
                    <h5 class="modal-title" id="videoModalLabel">Видеоурок</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="ratio ratio-16x9">
                        <iframe id="videoFrame" src="" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('modals.subscription_offer', [
        'course' => $course,
        'trialTariff' => $trialTariff ?? null,
        'monthlyTariff' => $monthlyTariff ?? null,
        'yearlyTariff' => $yearlyTariff ?? null,
    ])

    <style>
        .chat-messages::-webkit-scrollbar {
            width: 4px;
        }

        .chat-messages::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .chat-messages::-webkit-scrollbar-thumb {
            background: #9b59b6;
            border-radius: 3px;
        }

        .max-width-85 {
            max-width: 85%;
        }

        .message {
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .homework-item {
            transition: all 0.2s ease;
        }

        .homework-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .btn:active {
            transform: scale(0.98);
        }

        .btn-purple {
            background: #9b59b6;
            color: white;
        }

        .btn-purple:hover {
            background: #7d3c98;
            color: white;
        }

        .progress-bar {
            background: #9b59b6 !important;
        }
    </style>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const videoModal = document.getElementById('videoModal');
                const videoFrame = document.getElementById('videoFrame');
                let currentVideoId = null;
                let currentCourseId = null;
                let isMarked = false;

                // Просмотр видео
                document.querySelectorAll('.watch-video-btn').forEach(button => {
                    button.addEventListener('click', function() {
                        const videoUrl = this.dataset.videoUrl;
                        const videoTitle = this.dataset.videoTitle;
                        currentVideoId = this.dataset.videoId;
                        currentCourseId = this.dataset.courseId;
                        isMarked = false;

                        document.getElementById('videoModalLabel').textContent = videoTitle;
                        videoFrame.src = '';

                        if (videoUrl) {
                            let embedUrl = videoUrl;
                            if (videoUrl.includes('rutube.ru')) {
                                embedUrl = videoUrl + (videoUrl.includes('?') ? '&' : '?') +
                                    'autoplay=1';
                            } else if (videoUrl.includes('youtube.com/watch?v=')) {
                                embedUrl = videoUrl.replace('watch?v=', 'embed/') + '?autoplay=1';
                            } else if (videoUrl.includes('youtu.be/')) {
                                const videoId = videoUrl.split('youtu.be/')[1];
                                embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
                            } else if (videoUrl.includes('vimeo.com/')) {
                                const videoId = videoUrl.split('vimeo.com/')[1];
                                embedUrl = `https://player.vimeo.com/video/${videoId}?autoplay=1`;
                            }
                            videoFrame.src = embedUrl;
                        }
                    });
                });

                // Обработка кнопки "Смотреть (начать курс)" – отправка формы старта
                document.querySelectorAll('.start-course-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = '{{ route('course.start', $course->slug) }}';
                        const csrf = document.createElement('input');
                        csrf.type = 'hidden';
                        csrf.name = '_token';
                        csrf.value = document.querySelector('meta[name="csrf-token"]').content;
                        form.appendChild(csrf);
                        document.body.appendChild(form);
                        form.submit();
                    });
                });

                // Обработка кнопки "Смотреть (нужна подписка)" для авторизованных и гостей
                document.querySelectorAll('.start-course-guest').forEach(btn => {
                        btn.addEventListener('click', function() {
                                @auth
                                const modal = new bootstrap.Modal(document.getElementById(
                                    'subscriptionOfferModal'));
                                modal.show();
                            @else
                                window.location.href = '{{ route('login') }}';
                            @endauth
                        });
                });

            // Отметка просмотра при закрытии видео
            videoModal.addEventListener('hidden.bs.modal', function() {
                if (currentVideoId && currentCourseId && !isMarked) {
                    isMarked = true;
                    fetch('{{ route('video.mark-watched') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                video_id: currentVideoId,
                                course_id: currentCourseId
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                const btn = document.querySelector(
                                    `.watch-video-btn[data-video-id="${currentVideoId}"]`);
                                if (btn) {
                                    btn.classList.remove('btn-purple');
                                    btn.classList.add('btn-outline-success');
                                    btn.style.background = '';
                                    btn.style.color = '';
                                    btn.innerHTML = '<i class="bi bi-eye me-1"></i> Повтор';

                                    const lessonItem = btn.closest('.list-group-item');
                                    const iconSpan = lessonItem.querySelector(
                                        '.d-flex.align-items-center i:first-child');
                                    if (iconSpan) {
                                        iconSpan.classList.remove('bi-play-circle');
                                        iconSpan.classList.add('bi-check-circle-fill');
                                        iconSpan.style.color = '#27ae60';
                                    }
                                }
                                location.reload();
                            }
                        })
                        .catch(error => console.error('Error:', error));
                }
                videoFrame.src = '';
                currentVideoId = null;
                currentCourseId = null;
            });

            @if (isset($conversation) && $hasAccess && $courseStarted)
                let conversationId = {{ $conversation->id }};
                let lastMessageId = {{ $messages->last()->id ?? 0 }};

                function scrollToBottom() {
                    const chatMessages = document.getElementById('chatMessages');
                    if (chatMessages) {
                        chatMessages.scrollTop = chatMessages.scrollHeight;
                    }
                }

                setTimeout(scrollToBottom, 100);

                window.sendMessage = function(event) {
                    event.preventDefault();

                    const messageInput = document.getElementById('messageInput');
                    const content = messageInput.value.trim();
                    const sendBtn = document.getElementById('sendBtn');

                    if (!content) return;

                    sendBtn.disabled = true;
                    sendBtn.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Отправка...';

                    fetch('{{ route('course.messages.send', $conversation->id) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                    'content'),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                content: content
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                addMessageToChat(data.message, true);
                                messageInput.value = '';
                                lastMessageId = data.message.id;
                                scrollToBottom();
                            } else {
                                alert('Ошибка при отправке сообщения');
                            }
                            sendBtn.disabled = false;
                            sendBtn.innerHTML = '<i class="bi bi-send"></i> Отправить';
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Ошибка при отправке сообщения');
                            sendBtn.disabled = false;
                            sendBtn.innerHTML = '<i class="bi bi-send"></i> Отправить';
                        });
                }

                function addMessageToChat(message, isOwn) {
                    const chatMessages = document.getElementById('chatMessages');
                    const messageDiv = document.createElement('div');
                    messageDiv.className = `message mb-2 ${isOwn ? 'text-end' : ''}`;
                    messageDiv.innerHTML = `
                <div class="d-inline-block max-width-85">
                    <div class="message-bubble p-2 rounded-3 ${isOwn ? 'bg-primary text-white' : 'bg-white shadow-sm'}">
                        <small class="mb-0">${escapeHtml(message.content)}</small>
                    </div>
                    <small class="text-muted ms-2" style="font-size: 10px;">${message.created_at || new Date().toLocaleTimeString('ru-RU', {hour: '2-digit', minute:'2-digit'})}</small>
                </div>
            `;
                    chatMessages.appendChild(messageDiv);
                }

                function escapeHtml(text) {
                    const div = document.createElement('div');
                    div.textContent = text;
                    return div.innerHTML;
                }

                function checkNewMessages() {
                    fetch('{{ route('course.messages.new', ['conversationId' => $conversation->id, 'lastMessageId' => ':lastMessageId']) }}'
                            .replace(':lastMessageId', lastMessageId), {
                                method: 'GET',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                        'content')
                                }
                            })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.messages && data.messages.length > 0) {
                                data.messages.forEach(function(message) {
                                    if (message.user_id !== {{ Auth::id() }}) {
                                        addMessageToChat(message, false);
                                    }
                                    if (message.id > lastMessageId) {
                                        lastMessageId = message.id;
                                    }
                                });
                                scrollToBottom();
                            }
                        })
                        .catch(error => console.error('Error checking messages:', error));
                }

                document.getElementById('messageInput')?.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        sendMessage(new Event('submit'));
                    }
                });

                let interval = setInterval(checkNewMessages, 3000);

                window.addEventListener('beforeunload', function() {
                    clearInterval(interval);
                });
            @endif
            });
        </script>
    @endpush
@endsection
