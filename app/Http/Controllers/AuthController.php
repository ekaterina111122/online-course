<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        $subjects = Subject::orderBy('name')->get();
        return view('auth.register', compact('subjects'));
    }

  public function register(Request $request)
{
    $rules = [
        'first_name' => 'required|string|min:2|max:255',
        'last_name' => 'required|string|min:2|max:255',
        'email' => 'required|string|email|unique:users',
        'phone' => 'nullable|string|max:20',
        'password' => 'required|string|min:6|confirmed',
        'role' => 'required|in:student,tutor',
        'subject_id' => 'required_if:role,tutor|exists:subjects,id|nullable',
    ];
    
    if ($request->role === 'tutor') {
        $rules['diplom'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
    }
    
    $validated = $request->validate($rules);
    
    $userData = [
        'first_name' => $validated['first_name'],
        'last_name' => $validated['last_name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'] ?? null,
        'password' => Hash::make($validated['password']),
        'role' => $validated['role'],
        'subject_id' => $validated['role'] === 'tutor' ? $validated['subject_id'] : null,
        'balance' => 0,
    ];
    
    if ($validated['role'] === 'tutor' && $request->hasFile('diplom')) {
        $file = $request->file('diplom');
        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-_]/', '_', $file->getClientOriginalName());
        $path = $file->storeAs('diplomas', $filename, 'public');
        $userData['diplom'] = $path;
        $userData['verif_status'] = 'pending'; // ваше поле
    }
    
    $user = User::create($userData);
    Auth::login($user);
    
if ($user->role === 'tutor') {
    return redirect()->route('tutor.pending')->with('warning', 'Ваша учётная запись репетитора ожидает проверки администратора.');
}
return redirect()->route('home')->with('success', 'Регистрация успешно завершена!');
    
    return redirect()->route('home')->with('success', 'Регистрация успешно завершена!');
}

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.panel'))->with('success', 'Добро пожаловать в админ-панель!');
            } elseif ($user->role === 'tutor') {
                return redirect()->intended(route('tutor.profile'))->with('success', 'Добро пожаловать в личный кабинет репетитора!');
            } else {
                return redirect()->intended(route('home'))->with('success', 'Добро пожаловать!');
            }
        }

        return back()->withErrors([
            'email' => 'Неверный логин или пароль.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }
}