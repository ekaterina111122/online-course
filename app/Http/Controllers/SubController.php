<?php

namespace App\Http\Controllers;

use App\Models\Tariff;
use App\Models\Subscription;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SubController extends Controller
{
    /**
     * Оформление подписки на тариф.
     *
     * @param Request $request
     * @param Tariff $tariff
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
   public function create(Request $request, Tariff $tariff)
{
    $user = Auth::user();

    // Проверка авторизации
    if (!$user) {
        $error = 'Для оформления подписки необходимо войти в систему.';
        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'error' => $error, 'redirect' => route('login')], 401);
        }
        // Сохраняем intended URL, чтобы после входа вернуться обратно
        session()->put('url.intended', url()->previous());
        return redirect()->route('login')->with('error', $error);
    }

    // Проверка роли (теперь $user точно не null)
    if (in_array($user->role, ['tutor', 'admin'])) {
        $error = 'Вы ' . ($user->role === 'tutor' ? 'репетитор' : 'администратор') . ' и не можете оформлять подписку.';
        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'error' => $error], 403);
        }
        return redirect()->back()->with('error', $error);
    }
        $courseSlug = $request->input('course_slug');
        $course = $courseSlug ? Course::where('slug', $courseSlug)->first() : null;

        // Есть ли активная подписка?
        $existingSubscription = Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->first();

        if ($existingSubscription) {
            $message = 'У вас уже есть активная подписка.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'error' => $message]);
            }
            if ($course) {
                return redirect()->route('course.show', $course->slug)->with('info', $message);
            }
            return redirect()->back()->with('info', $message);
        }

        // Проверка для пробного тарифа (можно использовать только один раз)
        if ($tariff->slug === 'trial') {
            $hasUsedTrial = Subscription::where('user_id', $user->id)
                ->whereHas('tariff', function ($q) {
                    $q->where('slug', 'trial');
                })
                ->exists();

            if ($hasUsedTrial) {
                $error = 'Вы уже использовали пробный период.';
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'error' => $error]);
                }
                if ($course) {
                    return redirect()->route('course.show', $course->slug)->with('error', $error);
                }
                return redirect()->back()->with('error', $error);
            }
        }

        if ($tariff->slug !== 'trial' && $user->balance < $tariff->price) {
            $error = 'Недостаточно средств для оформления подписки "' . $tariff->name . '". Пожалуйста, пополните баланс.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'error' => $error]);
            }

            session()->flash('insufficient_balance', true);
            session()->flash('failed_tariff_id', $tariff->id);
            session()->flash('failed_course_slug', $courseSlug);

            if ($course) {
                return redirect()->route('profile')->with('error', $error);
            }
            return redirect()->back()->with('error', $error);
        }

        $startsAt = now();
        $durationType = $tariff->duration_type;

        switch ($durationType) {
            case 'monthly':
                $expiresAt = now()->addMonth();
                break;
            case 'yearly':
                $expiresAt = now()->addYear();
                break;
            case 'day':
            default:
                $expiresAt = now()->addDays(7); 
                break;
        }

        $status = 'active';
        DB::beginTransaction();
        try {
            if ($tariff->slug !== 'trial') {
                $user->balance -= $tariff->price;
                $user->save();
            }

            $subscription = Subscription::create([
                'user_id'    => $user->id,
                'tariff_id'  => $tariff->id,
                'starts_at'  => $startsAt,
                'expires_at' => $expiresAt,
                'status'     => $status,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $error = 'Ошибка при оформлении подписки: ' . $e->getMessage();
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'error' => $error], 500);
            }
            if ($course) {
                return redirect()->route('course.show', $course->slug)->with('error', $error);
            }
            return redirect()->back()->with('error', $error);
        }

        // Формирование сообщения об успехе
        if ($tariff->slug === 'trial') {
            $message = 'Пробный период активирован! Он действует 7 дней.';
        } else {
            $message = 'Подписка успешно оформлена! С баланса списано ' . number_format($tariff->price, 0, '.', '') . ' ₽';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'subscription' => [
                    'id'         => $subscription->id,
                    'expires_at' => $expiresAt->toDateTimeString(),
                ]
            ]);
        }

        if ($course) {
            return redirect()->route('course.show', $course->slug)->with('success', $message);
        }

        return redirect()->back()->with('success', $message);
    }

}