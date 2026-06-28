@extends('layouts.app')

@section('title', 'Редактирование курса')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h4 class="mb-0 fw-bold" style="color: #9b59b6;">
                        <i class="fas fa-edit me-2"></i>Редактирование курса
                    </h4>
                    <p class="text-muted small mt-2">Измените информацию о курсе, добавьте или удалите видеоуроки и домашние задания</p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('tutor.courses.update', $course) }}" method="POST" enctype="multipart/form-data" id="courseForm">
                        @csrf
                        @method('PUT')
                        
                        {{-- Основная информация --}}
                        <h5 class="mb-3" style="color: #9b59b6;">
                            <i class="fas fa-info-circle me-2"></i>Основная информация
                        </h5>
                        <hr class="mt-0 mb-4">
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="title" class="form-label">Название курса *</label>
                                <input type="text" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       id="title" 
                                       name="title" 
                                       value="{{ old('title', $course->title) }}" 
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label for="subject_id" class="form-label">Предмет *</label>
                                <input type="text" 
                                       class="form-control" 
                                       value="{{ $course->subject->name ?? 'Не указан' }}" 
                                       readonly 
                                       disabled>
                                <input type="hidden" name="subject_id" value="{{ $course->subject_id }}">
                                <small class="text-muted">Предмет курса нельзя изменить</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Описание курса *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="5" 
                                      required>{{ old('description', $course->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- Видеоуроки --}}
                        <h5 class="mb-3 mt-4" style="color: #9b59b6;">
                            <i class="fas fa-video me-2"></i>Видеоуроки
                        </h5>
                        <hr class="mt-0 mb-4">
                        
                        <div id="existingVideos">
                            @foreach($course->videoLessons as $index => $video)
                                <div class="video-card mb-3 p-3 border rounded-3" data-id="{{ $video->id }}">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0 fw-bold">Видеоурок {{ $loop->iteration }}</h6>
                                        <button type="button" class="btn btn-sm btn-danger rounded-pill delete-video" data-id="{{ $video->id }}">
                                            <i class="fas fa-trash me-1"></i>Удалить
                                        </button>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label small fw-bold">Название</label>
                                            <input type="text" class="form-control" name="existing_video_titles[]" value="{{ $video->title }}">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label small fw-bold">Ссылка на видео</label>
                                            <input type="url" class="form-control" name="existing_video_urls[]" value="{{ $video->video_url }}">
                                        </div>
                                    </div>
                                    <input type="hidden" name="existing_video_ids[]" value="{{ $video->id }}">
                                </div>
                            @endforeach
                        </div>
                        
                        <div id="newVideosContainer"></div>
                        
                        <div class="mt-2 mb-4">
                            <button type="button" class="btn btn-sm rounded-pill" style="background: #9b59b6; color: white;" id="addVideoBtn">
                                <i class="fas fa-plus me-1"></i>Добавить видеоурок
                            </button>
                        </div>
                        
                        {{-- Домашние задания --}}
                        <h5 class="mb-3 mt-4" style="color: #9b59b6;">
                            <i class="fas fa-tasks me-2"></i>Домашние задания
                        </h5>
                        <hr class="mt-0 mb-4">
                        
                       <div id="existingHomeworks">
    @forelse($course->homeworkTemplates as $index => $template)
        <div class="homework-card mb-3 p-3 border rounded-3" data-id="{{ $template->id }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0 fw-bold">Домашнее задание {{ $loop->iteration }}</h6>
                <button type="button" class="btn btn-sm btn-danger rounded-pill delete-homework" data-id="{{ $template->id }}">
                    <i class="fas fa-trash me-1"></i>Удалить
                </button>
            </div>
            <div class="row">
                <div class="col-md-12 mb-2">
                    <label class="form-label small fw-bold">Название задания</label>
                    <input type="text" class="form-control" name="existing_homework_titles[]" value="{{ $template->title }}">
                </div>
                <div class="col-md-12 mb-2">
                    <label class="form-label small fw-bold">Файл с заданием</label>
                    @if($template->tasks)
                        <div class="mb-2">
                            <a href="{{ Storage::url($template->tasks) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download me-1"></i>Скачать текущий файл
                            </a>
                        </div>
                    @endif
                    <input type="file" class="form-control" name="existing_homework_files[]" accept=".pdf,.doc,.docx,.jpg,.png,.zip">
                    <small class="text-muted">Оставьте пустым, чтобы не менять файл</small>
                </div>
            </div>
            <input type="hidden" name="existing_homework_ids[]" value="{{ $template->id }}">
        </div>
    @endforeach
</div>
                        
                        <div id="newHomeworksContainer"></div>
                        
                        <div class="mt-2 mb-4">
                            <button type="button" class="btn btn-sm rounded-pill" style="background: #9b59b6; color: white;" id="addHomeworkBtn">
                                <i class="fas fa-plus me-1"></i>Добавить домашнее задание
                            </button>
                        </div>
                        
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('tutor.courses') }}" class="btn btn-secondary rounded-pill px-4">
                                <i class="fas fa-times me-2"></i>Отмена
                            </a>
                            <button type="submit" class="btn rounded-pill px-4" style="background: #9b59b6; color: white;">
                                <i class="fas fa-save me-2"></i>Сохранить изменения
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .video-card, .homework-card {
        background: #f8f9fa;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    .video-card:hover, .homework-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .new-video-card, .new-homework-card {
        background: #e8f4fd;
        border-left: 4px solid #9b59b6;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let videoCounter = {{ $course->videoLessons->count() }};
    let homeworkCounter = {{ $course->homeworkTemplates->count() }};
    
    // Добавление нового видео
    document.getElementById('addVideoBtn').addEventListener('click', function() {
        videoCounter++;
        const html = `
            <div class="video-card new-video-card mb-3 p-3 border rounded-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0 fw-bold" style="color: #9b59b6;">Новый видеоурок</h6>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill remove-new-video">
                        <i class="fas fa-times me-1"></i>Удалить
                    </button>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-2">
                        <label class="form-label small fw-bold">Название видеоурока</label>
                        <input type="text" class="form-control" name="new_video_titles[]" placeholder="Например: Введение в курс" required>
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label small fw-bold">Ссылка на видео</label>
                        <input type="url" class="form-control" name="new_video_urls[]" placeholder="https://rutube.ru/play/embed/..." required>
                        <small class="text-muted">Поддерживаются Rutube, YouTube, Vimeo</small>
                    </div>
                </div>
            </div>
        `;
        document.getElementById('newVideosContainer').insertAdjacentHTML('beforeend', html);
        
        document.querySelectorAll('.remove-new-video').forEach(btn => {
            btn.removeEventListener('click', removeNewVideoHandler);
            btn.addEventListener('click', removeNewVideoHandler);
        });
    });
    
    function removeNewVideoHandler(e) {
        e.target.closest('.new-video-card').remove();
    }
    
    // Добавление нового ДЗ
    document.getElementById('addHomeworkBtn').addEventListener('click', function() {
        homeworkCounter++;
        const html = `
            <div class="homework-card new-homework-card mb-3 p-3 border rounded-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0 fw-bold" style="color: #9b59b6;">Новое домашнее задание</h6>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill remove-new-homework">
                        <i class="fas fa-times me-1"></i>Удалить
                    </button>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-2">
                        <label class="form-label small fw-bold">Название задания</label>
                        <input type="text" class="form-control" name="new_homework_titles[]" placeholder="Например: Домашнее задание к уроку 1" required>
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label small fw-bold">Файл с заданием</label>
                        <input type="file" class="form-control" name="new_homework_files[]" accept=".pdf,.doc,.docx,.jpg,.png,.zip" required>
                        <small class="text-muted">Поддерживаются: PDF, DOC, DOCX, JPG, PNG, ZIP (макс. 20MB)</small>
                    </div>
                </div>
            </div>
        `;
        document.getElementById('newHomeworksContainer').insertAdjacentHTML('beforeend', html);
        
        document.querySelectorAll('.remove-new-homework').forEach(btn => {
            btn.removeEventListener('click', removeNewHomeworkHandler);
            btn.addEventListener('click', removeNewHomeworkHandler);
        });
    });
    
    function removeNewHomeworkHandler(e) {
        e.target.closest('.new-homework-card').remove();
    }
    
    // Удаление существующего видео (через AJAX)
    document.querySelectorAll('.delete-video').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (confirm('Удалить этот видеоурок?')) {
                const videoId = this.dataset.id;
                const card = this.closest('.video-card');
                
                fetch(`/tutor/courses/video/${videoId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        card.remove();
                        showNotification('Видеоурок удален', 'success');
                    } else {
                        showNotification('Ошибка при удалении', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Ошибка при удалении', 'error');
                });
            }
        });
    });
    
    // Удаление существующего ДЗ (через AJAX)
    document.querySelectorAll('.delete-homework').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (confirm('Удалить это домашнее задание?')) {
                const homeworkId = this.dataset.id;
                const card = this.closest('.homework-card');
                
                fetch(`/tutor/courses/homework/${homeworkId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        card.remove();
                        showNotification('Домашнее задание удалено', 'success');
                    } else {
                        showNotification('Ошибка при удалении', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Ошибка при удалении', 'error');
                });
            }
        });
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
        const bsToast = new bootstrap.Toast(toast[0], { delay: 3000 });
        bsToast.show();
        
        toast.on('hidden.bs.toast', function() {
            toast.remove();
        });
    }
});
</script>
@endsection