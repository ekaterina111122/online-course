<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\SubController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\RatindController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\VideoCallController;
use App\Models\Tariff;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/course/{course:slug}', [CourseController::class, 'show'])->name('course.show');
Route::post('/course/{course}/check-subscription', [CourseController::class, 'checkSubscription'])->name('course.check-subscription');
Route::post('/course/{course:slug}/start', [CourseController::class, 'startCourse'])->name('course.start');
Route::post('/subscription/create/{tariff}', [SubController::class, 'create'])->name('subscription.create');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/homework/{homeworkId}/download-task', [CourseController::class, 'downloadTask'])
        ->name('homework.download-task');
    Route::get('/homework/{homeworkId}/download-solution', [CourseController::class, 'downloadSolution'])
        ->name('homework.download-solution');
    Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/add-balance', [ProfileController::class, 'addBalance'])->name('profile.add-balance');
    Route::post('/video/mark-watched', [CourseController::class, 'markVideoWatched'])->name('video.mark-watched');
    Route::post('/course/messages/send/{conversationId}', [CourseController::class, 'sendMessage'])->name('course.messages.send');
    Route::get('/course/messages/new/{conversationId}/{lastMessageId}', [CourseController::class, 'getNewMessages'])->name('course.messages.new');
Route::post('/homework/{template}/submit', [CourseController::class, 'submitHomework'])->name('homework.submit');
    Route::get('/homework/{submission}/download-task', [CourseController::class, 'downloadTask'])->name('homework.download-task');
Route::get('/homework/{submission}/download-solution', [CourseController::class, 'downloadSolution'])->name('homework.download-solution');    
Route::post('/reviews/{review}/generate-reply', [ReviewController::class, 'generateReply'])->name('reviews.generate-reply');

    Route::prefix('tutor')->name('tutor.')->middleware('role:tutor')->group(function () {
    Route::get('/pending', [TutorController::class, 'pending'])->name('pending');
    
    Route::middleware('tutor.verified')->group(function () {
        Route::get('/profile', [TutorController::class, 'profile'])->name('profile');
        Route::get('/courses', [TutorController::class, 'courses'])->name('courses');
        Route::get('/courses/create', [TutorController::class, 'createCourse'])->name('courses.create');
        Route::post('/courses', [TutorController::class, 'storeCourse'])->name('courses.store');
        Route::get('/courses/{course}/edit', [TutorController::class, 'editCourse'])->name('courses.edit');
        Route::put('/courses/{course}', [TutorController::class, 'updateCourse'])->name('courses.update');
        Route::delete('/courses/{course}', [TutorController::class, 'destroyCourse'])->name('courses.destroy');
        Route::delete('/courses/video/{videoId}', [TutorController::class, 'deleteVideo'])->name('courses.delete-video');
        Route::delete('/courses/homework/{homeworkId}', [TutorController::class, 'deleteHomework'])->name('courses.delete-homework');
        Route::get('/students', [TutorController::class, 'students'])->name('students');
        Route::put('/appointments/{id}/status', [TutorController::class, 'updateAppointmentStatus'])->name('appointments.update-status');
        Route::get('/ratings/{userId}', [TutorController::class, 'showRatings'])->name('ratings.show');
        Route::get('/messages/{studentId}', [TutorController::class, 'showConversation'])->name('messages.show');
        Route::post('/messages/send/{conversationId}', [TutorController::class, 'sendMessage'])->name('messages.send');
        Route::put('/profile/update', [TutorController::class, 'updateProfile'])->name('profile.update');
        Route::post('/homeworks/create/{studentId}', [TutorController::class, 'createHomework'])->name('homeworks.create');
        Route::post('/homeworks/{homeworkId}/check', [TutorController::class, 'checkHomework'])->name('homeworks.check');
        Route::get('/homeworks/student/{studentId}', [TutorController::class, 'getHomeworks'])->name('homeworks.get');
        Route::get('/homeworks/form/{studentId}/{courseId?}', [TutorController::class, 'showHomeworkForm'])->name('homeworks.form');
        Route::get('/appointments/create/{studentId}', [TutorController::class, 'showAppointmentForm'])->name('appointments.create');
        Route::post('/appointments/store', [TutorController::class, 'storeAppointment'])->name('appointments.store');
        Route::post('/appointments/slots', [TutorController::class, 'getAvailableTimeSlots'])->name('appointments.slots');
        Route::delete('/appointments/{id}', [TutorController::class, 'cancelAppointment'])->name('appointments.cancel');
        Route::post('/appointments/{id}/complete', [TutorController::class, 'completeAppointment'])->name('appointments.complete');
    });
});
    Route::middleware('auth')->group(function () {
    Route::get('/video-call/{appointmentId}', [VideoCallController::class, 'show'])->name('video-call.show');
});
    Route::middleware('auth')->prefix('certificate')->name('certificate.')->group(function () {
        Route::get('/{certificateId}/view', [CertificateController::class, 'show'])->name('view');
        Route::get('/{certificateId}/download', [CertificateController::class, 'download'])->name('download');
        Route::post('/issue/{studentId}/{courseId}', [CertificateController::class, 'issue'])->name('issue');
    });
   Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/panel', [AdminController::class, 'panel'])->name('panel');
    Route::get('/tutors/pending', [AdminController::class, 'pendingTutors'])->name('tutors.pending');
    Route::post('/tutors/{user}/verify', [AdminController::class, 'verifyTutor'])->name('tutors.verify');
});
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/subscription/{subscription}/cancel-auto-renew', [SubController::class, 'cancelAutoRenew'])->name('subscription.cancel-auto-renew');
});

Route::middleware('auth')->prefix('reviews')->name('reviews.')->group(function () {
    Route::get('/course/{courseId}', [ReviewController::class, 'courseReviews'])->name('course');
    Route::post('/course/{courseId}', [ReviewController::class, 'storeCourseReview'])->name('course.store');
    
    Route::get('/tutor/{tutorId}', [ReviewController::class, 'tutorReviews'])->name('tutor');
    Route::post('/tutor/{tutorId}', [ReviewController::class, 'storeTutorReview'])->name('tutor.store');
});

Route::get('/subscription-plans', function() {
    $tariffs = Tariff::where('is_active', true)->get();
    return view('subscription.plans', compact('tariffs'));
})->name('subscription.plans');