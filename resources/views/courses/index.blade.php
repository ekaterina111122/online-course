@extends('layouts.app')

@section('title', 'Главная - Домашняя школа онлайн')

@section('content')
    <div class="container courses-catalog">
        <div class="row g-4">
            <!-- Боковая панель с фильтрами -->
            <div class="col-lg-3 col-md-4">
               <div class="sidebar">
    <!-- Блок Предметы -->
    <div class="filter-group">
        <div class="filter-header d-flex justify-content-between align-items-center" data-filter-toggle="subjects">
            <h3 class="mb-0">Предметы</h3>
            <i class="bi bi-chevron-down toggle-icon"></i>
        </div>
        <div class="filter-content" id="filter-subjects">
            <ul class="subjects-list">
                <li>
                    <a href="{{ route('courses.index', request()->except('subject')) }}" 
                       class="{{ is_null($selectedSubject) ? 'active' : '' }}">
                        Все курсы
                    </a>
                </li>
                @foreach($subjects as $subject)
                    <li>
                        <a href="{{ route('courses.index', array_merge(request()->except('subject'), ['subject' => $subject->slug])) }}" 
                           class="{{ $selectedSubject && $selectedSubject->id == $subject->id ? 'active' : '' }}">
                            {{ $subject->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="filter-group mt-4">
        <div class="filter-header d-flex justify-content-between align-items-center" data-filter-toggle="tutors">
            <h3 class="mb-0">Репетиторы</h3>
            <i class="bi bi-chevron-down toggle-icon"></i>
        </div>
        <div class="filter-content" id="filter-tutors">
            <ul class="subjects-list">
                <li>
                    <a href="{{ route('courses.index', request()->except('tutor')) }}" 
                       class="{{ is_null($selectedTutor) ? 'active' : '' }}">
                        Все репетиторы
                    </a>
                </li>
                @foreach($tutors as $tutor)
                    <li>
                        <a href="{{ route('courses.index', array_merge(request()->except('tutor'), ['tutor' => $tutor->id])) }}" 
                           class="{{ $selectedTutor && $selectedTutor->id == $tutor->id ? 'active' : '' }}">
                            {{ $tutor->first_name }} {{ $tutor->last_name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
            </div>

            <!-- Основная область с курсами -->
            <div class="col-lg-9 col-md-8">
                <h1 class="page-title">
                    @if($selectedSubject)
                        {{ $selectedSubject->name }}
                    @elseif($selectedTutor)
                        Курсы преподавателя {{ $selectedTutor->first_name }} {{ $selectedTutor->last_name }}
                    @else
                        Все курсы
                    @endif
                </h1>
                
                <div class="row g-4 courses-grid">
                    @forelse($courses as $course)
                        <div class="col-sm-6 col-xl-4 d-flex">
                            <div class="course-card w-100">
                                <div class="course-content d-flex flex-column h-100">
                                    <div class="course-title">{{ $course->title }}</div>
                                    @if($course->subject)
                                        <span class="course-subject">{{ $course->subject->name }}</span>
                                    @endif
                                    <div class="course-description flex-grow-1">
                                        {{ Str::limit($course->description, 100) }}
                                    </div>
                                    @if($course->tutor)
                                        <div class="course-tutor mt-2">
                                            Преподаватель: {{ $course->tutor->first_name }} {{ $course->tutor->last_name }}
                                        </div>
                                    @endif
                                    <div class="mt-3">
                                        <a href="{{ route('course.show', $course->slug) }}" class="btn-start w-100 text-center">
                                            Подробнее о курсе
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="empty-state">
                                <p>Курсы по выбранным критериям не найдены</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterHeaders = document.querySelectorAll('[data-filter-toggle]');
    
    filterHeaders.forEach(header => {
        header.addEventListener('click', function() {
            const targetId = this.getAttribute('data-filter-toggle');
            let content = null;
            if (targetId === 'subjects') {
                content = document.getElementById('filter-subjects');
            } else if (targetId === 'tutors') {
                content = document.getElementById('filter-tutors');
            }
            if (content) {
                content.classList.toggle('collapsed');
                const icon = this.querySelector('.toggle-icon');
                if (icon) {
                    icon.classList.toggle('bi-chevron-down');
                    icon.classList.toggle('bi-chevron-up');
                }
            }
        });
    });
});
</script>