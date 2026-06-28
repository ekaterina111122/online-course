<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Tariff;
use App\Models\Review;
use App\Models\User;
use App\Models\Rating;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $subjects = Subject::all();
        $tariffs = Tariff::where('is_active', true)->get();
        
        $courseReviews = Review::where('status', 'approved')
            ->with(['user', 'course'])
            ->latest()
            ->get();
        
        $topTutors = User::where('role', 'tutor')
            ->withCount('courses')
            ->with(['receivedRatings'])
            ->get()
            ->map(function($tutor) {
                $tutor->average_rating = $tutor->receivedRatings()->avg('rating') ?? 0;
                $tutor->reviews_count = $tutor->receivedRatings()->count();
                return $tutor;
            })
            ->filter(function($tutor) {
                return $tutor->reviews_count > 0;
            })
            ->sortByDesc('average_rating')
            ->take(4)
            ->values();
        
        return view('index', compact('subjects', 'tariffs', 'courseReviews', 'topTutors'));
    }
}