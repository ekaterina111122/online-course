@extends('layouts.app')

@section('title', 'Чат с ' . $student->first_name)

@section('content')
<div class="container-fluid py-4">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-lg mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-graduation-cap text-primary me-2"></i>Курсы студента
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if($studentCourses->count() > 0)
                        @foreach($studentCourses as $course)
                            @php
                                // Прогресс по видео
                                $totalVideos = $course->videoLessons()->count();
                                $watchedVideos = \App\Models\VideoView::where('user_id', $student->id)
                                    ->whereHas('videoLesson', fn($q) => $q->where('course_id', $course->id))
                                    ->count();
                                $totalHomeworks = \App\Models\HomeworkTemplate::where('course_id', $course->id)->count();
                                $completedHomeworks = \App\Models\HomeworkSubmission::where('student_id', $student->id)
                                    ->whereHas('template', fn($q) => $q->where('course_id', $course->id))
                                    ->where('status', 'checked')
                                    ->count();
                                
                                // Прогресс по видеозвонкам
                                $totalCalls = (int)($course->total_call_minutes / 60);
                                $completedCalls = \App\Models\Appointment::where('course_id', $course->id)
                                    ->where('student_id', $student->id)
                                    ->where('status', 'completed')
                                    ->count();
                                
                                $totalItems = $totalVideos + $totalHomeworks + $totalCalls;
                                $completedItems = $watchedVideos + $completedHomeworks + $completedCalls;
                                $progressPercent = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;
                                $isCompleted = ($totalItems > 0 && $completedItems >= $totalItems);
                                
                                $certificateIssued = \App\Models\Certificate::where('user_id', $student->id)
                                    ->where('course_id', $course->id)
                                    ->exists();
                            @endphp
                            
                            <div class="course-item mb-3 p-2 rounded-3 border">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $course->title }}</strong>
                                        @if($isCompleted)
                                            <span class="badge bg-success ms-2">✅ Пройден</span>
                                        @endif
                                    </div>
                                    <div class="btn-group">
                                        @if($isCompleted && !$certificateIssued)
                                            <form action="{{ route('certificate.issue', [$student->id, $course->id]) }}" 
                                                  method="POST" class="d-inline ms-2">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success rounded-pill">
                                                    <i class="fas fa-award me-1"></i>Выдать сертификат
                                                </button>
                                            </form>
                                        @elseif($certificateIssued)
                                            @php
                                                $certificate = \App\Models\Certificate::where('user_id', $student->id)
                                                    ->where('course_id', $course->id)
                                                    ->first();
                                            @endphp
                                            <a href="{{ route('certificate.download', $certificate->id) }}" 
                                               class="btn btn-sm btn-outline-success rounded-pill ms-2">
                                                <i class="fas fa-download me-1"></i>Скачать сертификат
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="mt-2">
                                    <div class="progress" style="height: 4px;">
                                        <div class="progress-bar bg-success" style="width: {{ $progressPercent }}%"></div>
                                    </div>
                                    <small class="text-muted">
                                        Прогресс: {{ $progressPercent }}% 
                                        ({{ $watchedVideos }}/{{ $totalVideos }} видео, 
                                        {{ $completedHomeworks }}/{{ $totalHomeworks }} ДЗ, 
                                        {{ $completedCalls }}/{{ $totalCalls }} созвонов)
                                    </small>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-folder-open text-muted fa-2x mb-2 d-block"></i>
                            <p class="text-muted small mb-0">У студента нет активных курсов</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-tasks me-2" style="color: #9b59b6;"></i>Домашние задания
                    </h6>
                </div>
                <div class="card-body p-4" style="max-height: 500px; overflow-y: auto;">
                @if($homeworks->count() > 0)
    @foreach($homeworks as $homework)
        @php $submission = $homework->submission; @endphp
        <div class="homework-item">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <strong class="small">{{ $homework->title }}</strong>
                @if($submission)
                    @if($submission->status == 'checked')
                        <span class="badge bg-success">Выполнено</span>
                    @elseif($submission->status == 'submitted')
                        <span class="badge bg-warning">⏳ На проверке</span>
                    @else
                        <span class="badge bg-secondary">📝 Ожидает выполнения</span>
                    @endif
                @else
                    <span class="badge bg-secondary">📝 Ожидает выполнения</span>
                @endif
            </div>
            @if($homework->tasks)
                <a href="{{ route('homework.download-task', $homework->id) }}" class="btn btn-sm btn-outline-primary w-100 mb-2">
                    <i class="fas fa-download me-1"></i>Скачать задание
                </a>
            @endif
            @if($submission && $submission->student_file)
                <a href="{{ route('homework.download-solution', $submission->id) }}" class="btn btn-sm btn-outline-success w-100 mb-2">
                    <i class="fas fa-download me-1"></i>Скачать решение
                </a>
            @endif
            @if($submission && $submission->status == 'submitted')
                <form action="{{ route('tutor.homeworks.check', $submission->id) }}" method="POST" class="mt-2">
                    @csrf
                    <textarea name="feedback" class="form-control form-control-sm mb-2" rows="2" placeholder="Комментарий (обязателен при незачёте)"></textarea>
                    <div class="d-flex gap-2">
                        <button type="submit" name="status" value="checked" class="btn btn-sm btn-success flex-grow-1">
                            <i class="fas fa-check me-1"></i>Принять
                        </button>
                        <button type="submit" name="status" value="pending" class="btn btn-sm btn-danger flex-grow-1">
                            <i class="fas fa-times me-1"></i>Отклонить
                        </button>
                    </div>
                </form>
            @endif
            @if($submission && $submission->feedback)
                <div class="alert alert-info mt-2 mb-0 small p-2">
                    <i class="fas fa-comment me-1"></i> <strong>Комментарий:</strong> {{ $submission->feedback }}
                </div>
            @endif
        </div>
    @endforeach
@endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex align-items-center">
                        <div class="avatar rounded-circle d-flex align-items-center justify-content-center me-3" 
                             style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; font-size: 20px; font-weight: bold;">
                            {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">{{ $student->first_name }} {{ $student->last_name }}</h5>
                            <small class="text-muted">
                                <i class="fas fa-envelope me-1"></i>{{ $student->email }}
                            </small>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-0">
                    <div class="chat-messages p-4" id="chatMessages" style="height: 500px; overflow-y: auto; background: #f8f9fa;">
                        @if($messages->count() > 0)
                            @foreach($messages as $message)
                                <div class="message mb-3 {{ $message->user_id == Auth::id() ? 'text-end' : '' }}">
                                    <div class="d-inline-block max-width-75">
                                        <div class="message-bubble p-3 rounded-3 {{ $message->user_id == Auth::id() ? 'bg-primary text-white' : 'bg-white shadow-sm' }}">
                                            <p class="mb-0">{{ nl2br(e($message->content)) }}</p>
                                        </div>
                                        <small class="text-muted ms-2">
                                            {{ $message->created_at->format('H:i') }}
                                            @if($message->user_id == Auth::id())
                                                @if($message->is_read)
                                                    <i class="fas fa-check-double text-primary ms-1" title="Прочитано"></i>
                                                @else
                                                    <i class="fas fa-check text-muted ms-1" title="Отправлено"></i>
                                                @endif
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">Сообщений нет</p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="border-top p-3 bg-white">
                        <form id="messageForm" class="d-flex gap-2">
                            @csrf
                            <div class="flex-grow-1">
                                <textarea 
                                    class="form-control rounded-pill" 
                                    id="messageInput" 
                                    rows="1"
                                    placeholder="Введите сообщение" 
                                    autocomplete="off"
                                    style="resize: none;"
                                ></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-pill px-4" id="sendBtn">
                                <i class="fas fa-paper-plane"></i> Отправить
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.chat-messages::-webkit-scrollbar {
    width: 6px;
}
.chat-messages::-webkit-scrollbar-track {
    background: #f1f1f1;
}
.chat-messages::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}
.max-width-75 {
    max-width: 75%;
}
@media (max-width: 768px) {
    .max-width-75 {
        max-width: 90%;
    }
}
.message {
    animation: fadeIn 0.3s ease;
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
textarea {
    overflow: hidden;
    min-height: 38px;
    max-height: 100px;
}
.homework-item {
    transition: all 0.2s ease;
}
.homework-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.course-item {
    transition: all 0.2s ease;
    background: #f8f9fa;
}
.course-item:hover {
    background: #e9ecef;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Анимация прогресс-баров при загрузке
    $('.progress-bar').each(function() {
        var width = $(this).data('width');
        $(this).css('width', width);
    });
    
    function showNotification(message, type) {
        const bgColor = type === 'success' ? '#28a745' : '#dc3545';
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
        const bsToast = new bootstrap.Toast(toast[0], { delay: 3000 });
        bsToast.show();
        
        toast.on('hidden.bs.toast', function() {
            toast.remove();
        });
    }
});

// Чат 
document.addEventListener('DOMContentLoaded', function() {
    const messageForm = document.getElementById('messageForm');
    const messageInput = document.getElementById('messageInput');
    const chatMessages = document.getElementById('chatMessages');
    
    if (messageForm) {
        messageForm.addEventListener('submit', function(e) {
            e.preventDefault();
            let content = messageInput.value.trim();
            if (!content) return;
            
            let conversationId = {{ $conversation->id ?? 0 }};
            if (!conversationId) {
                console.error('No conversation ID');
                alert('Чат не найден. Обновите страницу.');
                return;
            }
            
            fetch(`/tutor/messages/send/${conversationId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ content: content })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const messageDiv = document.createElement('div');
                    messageDiv.className = 'message mb-3 text-end';
                    messageDiv.innerHTML = `
                        <div class="d-inline-block max-width-75">
                            <div class="message-bubble p-3 rounded-3 bg-primary text-white">
                                <p class="mb-0">${escapeHtml(data.message.content)}</p>
                            </div>
                            <small class="text-muted ms-2">
                                ${data.message.created_at}
                                <i class="fas fa-check text-muted ms-1" title="Отправлено"></i>
                            </small>
                        </div>
                    `;
                    chatMessages.appendChild(messageDiv);
                    messageInput.value = '';
                    messageInput.style.height = 'auto';
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                    
                    lastMessageId = data.message.id;
                } else {
                    console.error('Error:', data);
                    showNotification('Не удалось отправить сообщение', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Ошибка при отправке сообщения', 'error');
            });
        });
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    function showNotification(message, type) {
        const alertClass = type === 'error' ? 'alert-danger' : 'alert-success';
        const notification = document.createElement('div');
        notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed bottom-0 end-0 m-3`;
        notification.style.zIndex = '9999';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 3000);
    }
    
    if (messageInput) {
        messageInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 100) + 'px';
        });
        
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                messageForm.dispatchEvent(new Event('submit'));
            }
        });
    }
        if (chatMessages) {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    let lastMessageId = {{ $messages->last()->id ?? 0 }};
    
    function checkNewMessages() {
        let conversationId = {{ $conversation->id ?? 0 }};
        if (!conversationId) return;
        
        fetch(`/tutor/messages/new/${conversationId}/${lastMessageId}`, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.messages && data.messages.length > 0) {
                data.messages.forEach(function(message) {
                    if (message.user_id !== {{ Auth::id() }}) {
                        const messageDiv = document.createElement('div');
                        messageDiv.className = 'message mb-3';
                        messageDiv.innerHTML = `
                            <div class="d-inline-block max-width-75">
                                <div class="message-bubble p-3 rounded-3 bg-white shadow-sm">
                                    <p class="mb-0">${escapeHtml(message.content)}</p>
                                </div>
                                <small class="text-muted ms-2">
                                    ${message.created_at}
                                    <i class="fas fa-check-double text-primary ms-1" title="Прочитано"></i>
                                </small>
                            </div>
                        `;
                        chatMessages.appendChild(messageDiv);
                    }
                    if (message.id > lastMessageId) {
                        lastMessageId = message.id;
                    }
                });
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        })
        .catch(error => console.error('Error checking messages:', error));
    }
    let interval = setInterval(checkNewMessages, 3000);
    
    window.addEventListener('beforeunload', function() {
        clearInterval(interval);
    });
});
</script>
@endsection