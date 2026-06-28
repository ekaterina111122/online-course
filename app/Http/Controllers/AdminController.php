<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Subscription;
use App\Models\Course;
use App\Models\Review;
use App\Models\CourseProgress;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\TutorApprovedMail;
use App\Mail\TutorRejectedMail;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

  public function panel(Request $request)
{
    // Получаем даты из запроса (по умолчанию за всё время)
    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');
    
    // Валидация дат (если переданы)
    if ($startDate && !strtotime($startDate)) {
        $startDate = null;
    }
    if ($endDate && !strtotime($endDate)) {
        $endDate = null;
    }
    
    // Получаем параметры поиска
    $searchStudents = $request->input('search_students');
    $searchStaff = $request->input('search_staff');

    // ---- Запросы с учётом поиска (правильные) ----
    $students = User::where('role', 'student')
        ->when($searchStudents, function ($query, $search) {
            return $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        })
        ->orderBy('created_at', 'desc')
        ->paginate(15)
        ->appends(['search_students' => $searchStudents, 'search_staff' => $searchStaff]);

    $staff = User::whereIn('role', ['tutor', 'admin'])
        ->with('subject')
        ->when($searchStaff, function ($query, $search) {
            return $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        })
        ->orderBy('created_at', 'desc')
        ->paginate(15)
        ->appends(['search_students' => $searchStudents, 'search_staff' => $searchStaff]);

    // ---- Остальные запросы без поиска (общая статистика) ----
    $users = User::orderBy('created_at', 'desc')->paginate(15);
    $reviews = Review::with(['user', 'course'])->orderBy('created_at', 'desc')->paginate(15);
    $pendingTutors = User::where('role', 'tutor')
        ->where('verif_status', 'pending')
        ->with('subject')
        ->orderBy('created_at')
        ->paginate(20);
    
    // Общая статистика (без фильтра по датам)
    $stats = [
        'total_users' => User::count(),
        'total_students' => User::where('role', 'student')->count(),
        'total_tutors' => User::where('role', 'tutor')->count(),
        'total_admins' => User::where('role', 'admin')->count(),
        'total_courses' => Course::count(),
        'active_subscriptions' => Subscription::where('status', 'active')->count(),
        'total_balance' => User::sum('balance'),
    ];
    
    // --- Фильтруемая статистика за период ---
    $filteredStats = [];
    
    // Топ-5 курсов
    $topCoursesQuery = CourseProgress::select('course_id', DB::raw('count(*) as total_students'))
        ->with('course:id,title');
    if ($startDate) {
        $topCoursesQuery->where('created_at', '>=', $startDate);
    }
    if ($endDate) {
        $topCoursesQuery->where('created_at', '<=', $endDate . ' 23:59:59');
    }
    $topCourses = $topCoursesQuery->groupBy('course_id')
        ->orderBy('total_students', 'desc')
        ->limit(5)
        ->get();
    
    // Топ-5 репетиторов по рейтингу
    $topTutorsQuery = Rating::select('tutor_id', DB::raw('AVG(rating) as avg_rating'), DB::raw('COUNT(*) as total_ratings'))
        ->with('tutor:id,first_name,last_name,email')
        ->groupBy('tutor_id');
    if ($startDate) {
        $topTutorsQuery->where('created_at', '>=', $startDate);
    }
    if ($endDate) {
        $topTutorsQuery->where('created_at', '<=', $endDate . ' 23:59:59');
    }
    $topTutors = $topTutorsQuery->having('total_ratings', '>', 0)
        ->orderBy('avg_rating', 'desc')
        ->limit(5)
        ->get();
    
    // Подписки за период
    $subscriptionsQuery = Subscription::query();
    if ($startDate) {
        $subscriptionsQuery->where('created_at', '>=', $startDate);
    }
    if ($endDate) {
        $subscriptionsQuery->where('created_at', '<=', $endDate . ' 23:59:59');
    }
    $totalSubscriptions = $subscriptionsQuery->count();
    
    // Прибыль за период
    $revenueQuery = Subscription::join('tariffs', 'subscriptions.tariff_id', '=', 'tariffs.id')
        ->select(DB::raw('SUM(tariffs.price) as total_revenue'));
    if ($startDate) {
        $revenueQuery->where('subscriptions.created_at', '>=', $startDate);
    }
    if ($endDate) {
        $revenueQuery->where('subscriptions.created_at', '<=', $endDate . ' 23:59:59');
    }
    $revenue = $revenueQuery->first()->total_revenue ?? 0;
    
    $filteredStats = [
        'top_courses' => $topCourses,
        'top_tutors' => $topTutors,
        'total_subscriptions' => $totalSubscriptions,
        'total_revenue' => $revenue,
        'start_date' => $startDate,
        'end_date' => $endDate,
    ];
    
   $subscriptionsByDate = DB::table('subscriptions')
    ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
    ->when($startDate, fn($q) => $q->where('created_at', '>=', $startDate))
    ->when($endDate, fn($q) => $q->where('created_at', '<=', $endDate . ' 23:59:59'))
    ->groupBy('date')
    ->orderBy('date', 'asc')
    ->get();

$subscriptionLabels = $subscriptionsByDate->pluck('date')->map(fn($d) => date('d.m', strtotime($d)))->toArray();
$subscriptionCounts = $subscriptionsByDate->pluck('count')->toArray();

// 2. График прибыли по дням (сумма цен тарифов)
$revenueByDate = DB::table('subscriptions')
    ->join('tariffs', 'subscriptions.tariff_id', '=', 'tariffs.id')
    ->select(DB::raw('DATE(subscriptions.created_at) as date'), DB::raw('SUM(tariffs.price) as daily_revenue'))
    ->when($startDate, fn($q) => $q->where('subscriptions.created_at', '>=', $startDate))
    ->when($endDate, fn($q) => $q->where('subscriptions.created_at', '<=', $endDate . ' 23:59:59'))
    ->groupBy('date')
    ->orderBy('date', 'asc')
    ->get();

$revenueLabels = $revenueByDate->pluck('date')->map(fn($d) => date('d.m', strtotime($d)))->toArray();
$revenueValues = $revenueByDate->pluck('daily_revenue')->toArray();

// 3. Соотношение пользователей (круговая диаграмма – статика, без дат)
$userRoles = [
    'Студенты' => User::where('role', 'student')->count(),
    'Репетиторы' => User::where('role', 'tutor')->count(),
    'Админы' => User::where('role', 'admin')->count(),
];

// Передаём новые переменные в view
return view('admin.panel', compact(
    'users', 'students', 'staff', 'reviews', 'pendingTutors',
    'stats', 'filteredStats', 'searchStudents', 'searchStaff',
    'subscriptionLabels', 'subscriptionCounts',      // для графика подписок
    'revenueLabels', 'revenueValues',               // для графика прибыли
    'userRoles'                                      // для круговой диаграммы
));
}

    public function verifyTutor(Request $request, User $user)
{
    if ($user->role !== 'tutor') abort(404);

    $action = $request->action;

    if ($action === 'approve') {
        $user->verif_status = 'approved';
        $user->save();
        Mail::to($user->email)->send(new TutorApprovedMail($user));
        return back()->with('success', "Репетитор {$user->first_name} {$user->last_name} подтверждён.");
    }

    if ($action === 'reject') {
        $user->verif_status = 'rejected';
        $user->save();
        Mail::to($user->email)->send(new TutorRejectedMail($user));
        return back()->with('warning', "Репетитор {$user->first_name} {$user->last_name} отклонён.");
    }
}
}