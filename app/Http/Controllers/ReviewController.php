<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Review;
use App\Models\User;
use App\Models\Rating;
use App\Models\CourseProgress;
use Illuminate\Http\Request;
use App\Services\ModerationService; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ReviewController extends Controller
{

     protected ModerationService $moderationService; 

    public function __construct(ModerationService $moderationService)
    {
        $this->moderationService = $moderationService;
    }
    public function courseReviews($courseId)
    {
        $course = Course::with(['tutor'])->findOrFail($courseId);
        
        $reviews = Review::where('course_id', $courseId)
            ->where('status', Review::STATUS_APPROVED)
            ->with('user')
            ->latest()
            ->paginate(10);
        
        $canReview = false;
        $userReview = null;
        $userPendingReview = null;
        
        if (Auth::check() && Auth::user()->role === 'student') {
            $isCourseCompleted = CourseProgress::where('user_id', Auth::id())
                ->where('course_id', $courseId)
                ->where('is_completed', 1)
                ->exists();
            
            $userReview = Review::where('user_id', Auth::id())
                ->where('course_id', $courseId)
                ->first();
            
            $userPendingReview = Review::where('user_id', Auth::id())
                ->where('course_id', $courseId)
                ->where('status', Review::STATUS_PENDING)
                ->first();
            
            $canReview = $isCourseCompleted && !$userReview;
        }
        
        $course->average_rating = Review::getCourseAverageRating($courseId);
        $course->reviews_count = Review::getCourseReviewsCount($courseId);
        
        return view('reviews.course', compact('course', 'reviews', 'canReview', 'userReview', 'userPendingReview'));
    }
    
    public function tutorReviews($tutorId)
    {
        $tutor = User::where('role', 'tutor')->findOrFail($tutorId);
        $ratings = Rating::where('tutor_id', $tutorId)
            ->with('student')
            ->latest()
            ->paginate(10);
        
        $averageRating = Rating::where('tutor_id', $tutorId)->avg('rating') ?? 0;
        $totalReviews = Rating::where('tutor_id', $tutorId)->count();
        
        $ratingDistribution = [];
        for ($i = 5; $i >= 1; $i--) {
            $ratingDistribution[$i] = Rating::where('tutor_id', $tutorId)
                ->where('rating', $i)
                ->count();
        }
        
        $userRating = null;
        $canReviewTutor = false;
        
        if (Auth::check() && Auth::user()->role === 'student') {
            $studentId = Auth::id();
            
            $userRating = Rating::where('tutor_id', $tutorId)
                ->where('student_id', $studentId)
                ->first();
            
            $hasCompletedCourse = CourseProgress::where('user_id', $studentId)
                ->where('is_completed', 1)
                ->whereHas('course', function($q) use ($tutorId) {
                    $q->where('tutor_id', $tutorId);
                })
                ->exists();
            
            $canReviewTutor = $hasCompletedCourse && !$userRating;
        }
        
        return view('reviews.tutor', compact(
            'tutor', 'ratings', 'averageRating', 'totalReviews', 
            'ratingDistribution', 'userRating', 'canReviewTutor'
        ));
    }
    
public function storeCourseReview(Request $request, $courseId)
{
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'nullable|string|max:1000',
    ]);

    $user = Auth::user();

    $isCourseCompleted = CourseProgress::where('user_id', $user->id)
        ->where('course_id', $courseId)
        ->where('is_completed', 1)
        ->exists();

    $existing = Review::where('user_id', $user->id)
        ->where('course_id', $courseId)
        ->exists();

    if (!empty($request->comment)) {
        $moderationResult = $this->moderationService->moderate($request->comment);
        if (!$moderationResult['is_clean']) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['comment' => $moderationResult['message']]);
        }
    }

    Review::create([
        'user_id' => $user->id,
        'course_id' => $courseId,
        'rating' => $request->rating,
        'comment' => $request->comment,
        'status' => Review::STATUS_APPROVED,
    ]);
 
    return redirect()->route('reviews.course', $courseId)
        ->with('success', 'Спасибо за отзыв! Он опубликован.');
}
public function storeTutorReview(Request $request, $tutorId)
{
    $request->validate([
        'rating' => 'required|integer',
    ]);
    
    $student = Auth::user();
    
    $hasCompletedCourse = CourseProgress::where('user_id', $student->id)
        ->where('is_completed', 1)
        ->whereHas('course', function($q) use ($tutorId) {
            $q->where('tutor_id', $tutorId);
        })
        ->exists();
    Rating::create([
        'tutor_id' => $tutorId,
        'student_id' => $student->id,
        'rating' => $request->rating,
    ]);
    
    return redirect()->route('reviews.tutor', $tutorId)
        ->with('success', 'Спасибо за вашу оценку!');
}
public function generateReply(Request $request, $reviewId)
{
    $review = Review::findOrFail($reviewId);
    
    $prompt = "Напиши короткий вежливый ответ на отзыв о курсе. Отзыв: \"{$review->comment}\". Оценка: {$review->rating} из 5. Ответ должен быть благодарственным, на русском языке, 1-2 предложения.";
    
    try {
        $response = Http::timeout(15)->post('http://127.0.0.1:11434/api/generate', [
            'model' => 'llama3.1',
            'prompt' => $prompt,
            'stream' => false,
            'options' => ['temperature' => 0.7, 'num_predict' => 100],
        ]);
        $reply = trim($response->json()['response'] ?? 'Спасибо за ваш отзыв!');
        
        return response()->json(['reply' => $reply]);
    } catch (\Exception $e) {
        return response()->json(['error' => 'AI недоступен'], 500);
    }
}
}