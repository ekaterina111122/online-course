@extends('layouts.app')

@section('title', 'Создание курса')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h4 class="mb-0 fw-bold" style="color: #9b59b6;">
                        <i class="fas fa-plus-circle me-2"></i>Создание нового курса
                    </h4>
                    <p class="text-muted small mt-2">Заполните информацию о курсе, видеоуроках и домашних заданиях</p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('tutor.courses.store') }}" method="POST" enctype="multipart/form-data" id="courseForm">
                        @csrf

                        {{-- Основная информация --}}
                        <h5 class="mb-3" style="color: #9b59b6;">
                            <i class="fas fa-info-circle me-2"></i>Основная информация
                        </h5>
                        <hr class="mt-0 mb-4">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Название курса *</label>
                                <input type="text"
                                    class="form-control @error('title') is-invalid @enderror"
                                    id="title"
                                    name="title"
                                    value="{{ old('title') }}"
                                    required>
                                @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="subject_id" class="form-label">Предмет *</label>
                                {{-- Предмет автоматически подставляется из специализации репетитора --}}
                                <input type="text"
                                    class="form-control"
                                    value="{{ $user->subject->name ?? 'Не указан' }}"
                                    readonly
                                    disabled>
                                <input type="hidden" name="subject_id" value="{{ $user->subject_id }}">
                                <small class="text-muted">Вы преподаете предмет: <strong>{{ $user->subject->name ?? 'Не указан' }}</strong></small>
                                @error('subject_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Описание курса *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                id="description"
                                name="description"
                                rows="5"
                                required>{{ old('description') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Количество видео и ДЗ --}}
                        <h5 class="mb-3 mt-4" style="color: #9b59b6;">
                            <i class="fas fa-sliders-h me-2"></i>Настройка контента
                        </h5>
                        <hr class="mt-0 mb-4">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="total_videos" class="form-label">Количество видеоуроков *</label>
                                <input type="number"
                                    class="form-control @error('total_videos') is-invalid @enderror"
                                    id="total_videos"
                                    name="total_videos"
                                    value="{{ old('total_videos', 0) }}"
                                    min="0"
                                    max="20"
                                    required>
                                <small class="text-muted">От 0 до 20 видеоуроков</small>
                                @error('total_videos')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
<div class="col-md-6 mb-3">
    <label for="total_call_minutes" class="form-label">Общая длительность созвонов (минут) *</label>
    <input type="number" class="form-control" id="total_call_minutes" name="total_call_minutes" 
           value="{{ old('total_call_minutes', 240) }}" min="0" max="1000" step="30" required>
    <small class="text-muted">Каждый созвон = 60 минут. Количество плановых созвонов = минут / 60.</small>
</div>
                            <div class="col-md-6 mb-3">
                                <label for="total_homeworks" class="form-label">Количество домашних заданий *</label>
                                <input type="number"
                                    class="form-control @error('total_homeworks') is-invalid @enderror"
                                    id="total_homeworks"
                                    name="total_homeworks"
                                    value="{{ old('total_homeworks', 0) }}"
                                    min="0"
                                    max="20"
                                    required>
                                <small class="text-muted">От 0 до 20 домашних заданий</small>
                                @error('total_homeworks')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Динамические поля для видеоуроков --}}
                        <div id="videosSection" style="display: none;">
                            <h5 class="mb-3 mt-4" style="color: #9b59b6;">
                                <i class="fas fa-video me-2"></i>Видеоуроки
                            </h5>
                            <hr class="mt-0 mb-4">
                            <div id="videosContainer"></div>
                        </div>

                        {{-- Динамические поля для домашних заданий --}}
                        <div id="homeworksSection" style="display: none;">
                            <h5 class="mb-3 mt-4" style="color: #9b59b6;">
                                <i class="fas fa-tasks me-2"></i>Домашние задания
                            </h5>
                            <hr class="mt-0 mb-4">
                            <div id="homeworksContainer"></div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('tutor.courses') }}" class="btn btn-secondary rounded-pill px-4">
                                <i class="fas fa-times me-2"></i>Отмена
                            </a>
                            <button type="submit" class="btn rounded-pill px-4" style="background: #9b59b6; color: white;">
                                <i class="fas fa-save me-2"></i>Создать курс
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .video-card,
    .homework-card {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
        border-left: 4px solid #9b59b6;
        transition: all 0.3s ease;
    }

    .video-card:hover,
    .homework-card:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .remove-btn {
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .remove-btn:hover {
        transform: scale(1.1);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const totalVideosInput = document.getElementById('total_videos');
        const totalHomeworksInput = document.getElementById('total_homeworks');
        const videosSection = document.getElementById('videosSection');
        const homeworksSection = document.getElementById('homeworksSection');
        const videosContainer = document.getElementById('videosContainer');
        const homeworksContainer = document.getElementById('homeworksContainer');

        function generateVideoFields(count) {
            if (count <= 0) {
                videosSection.style.display = 'none';
                videosContainer.innerHTML = '';
                return;
            }

            videosSection.style.display = 'block';
            let html = '';

            for (let i = 1; i <= count; i++) {
                html += `
                <div class="video-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0 fw-bold" style="color: #9b59b6;">
                            <i class="fas fa-play-circle me-2"></i>Видеоурок ${i}
                        </h6>
                        <i class="fas fa-trash-alt text-danger remove-video" data-index="${i}" style="cursor: pointer;"></i>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label small fw-bold">Название видеоурока ${i}</label>
                            <input type="text" 
                                   class="form-control" 
                                   name="video_titles[]" 
                                   placeholder="Например: Введение в курс" 
                                   required>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label small fw-bold">Ссылка на видео ${i}</label>
                            <input type="url" 
                                   class="form-control" 
                                   name="video_urls[]" 
                                   placeholder="https://rutube.ru/play/embed/... или https://www.youtube.com/embed/..." 
                                   required>
                            <small class="text-muted">Поддерживаются Rutube, YouTube, Vimeo</small>
                        </div>
                    </div>
                </div>
            `;
            }

            videosContainer.innerHTML = html;

            document.querySelectorAll('.remove-video').forEach(btn => {
                btn.addEventListener('click', function() {
                    const newCount = parseInt(totalVideosInput.value) - 1;
                    totalVideosInput.value = newCount;
                    generateVideoFields(newCount);
                });
            });
        }

        function generateHomeworkFields(count) {
            if (count <= 0) {
                homeworksSection.style.display = 'none';
                homeworksContainer.innerHTML = '';
                return;
            }

            homeworksSection.style.display = 'block';
            let html = '';

            for (let i = 1; i <= count; i++) {
                html += `
                <div class="homework-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0 fw-bold" style="color: #9b59b6;">
                            <i class="fas fa-file-alt me-2"></i>Домашнее задание ${i}
                        </h6>
                        <i class="fas fa-trash-alt text-danger remove-homework" data-index="${i}" style="cursor: pointer;"></i>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label small fw-bold">Название задания ${i}</label>
                            <input type="text" 
                                   class="form-control" 
                                   name="homework_titles[]" 
                                   placeholder="Например: Домашнее задание к уроку 1" 
                                   required>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label small fw-bold">Файл с заданием ${i}</label>
                            <input type="file" 
                                   class="form-control" 
                                   name="homework_files[]" 
                                   accept=".pdf,.doc,.docx,.jpg,.png,.zip" 
                                   required>
                            <small class="text-muted">Поддерживаются: PDF, DOC, DOCX, JPG, PNG, ZIP (макс. 20MB)</small>
                        </div>
                    </div>
                </div>
            `;
            }

            homeworksContainer.innerHTML = html;

            document.querySelectorAll('.remove-homework').forEach(btn => {
                btn.addEventListener('click', function() {
                    const newCount = parseInt(totalHomeworksInput.value) - 1;
                    totalHomeworksInput.value = newCount;
                    generateHomeworkFields(newCount);
                });
            });
        }

        totalVideosInput.addEventListener('input', function() {
            let value = parseInt(this.value);
            if (isNaN(value)) value = 0;
            if (value > 20) value = 20;
            if (value < 0) value = 0;
            this.value = value;
            generateVideoFields(value);
        });

        totalHomeworksInput.addEventListener('input', function() {
            let value = parseInt(this.value);
            if (isNaN(value)) value = 0;
            if (value > 20) value = 20;
            if (value < 0) value = 0;
            this.value = value;
            generateHomeworkFields(value);
        });

        if (totalVideosInput.value > 0) {
            generateVideoFields(parseInt(totalVideosInput.value));
        }
        if (totalHomeworksInput.value > 0) {
            generateHomeworkFields(parseInt(totalHomeworksInput.value));
        }
    });
</script>
@endsection