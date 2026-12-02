<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller {
    public function showLogin() {
        if (Auth::check()) return redirect()->route('home');
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'identifier' => ['required', 'string', 'max:150'],
            'password'   => ['required', 'string'],
        ]);
        $identifier = trim($credentials['identifier']);
        $user = User::where('login', $identifier)->orWhere('email', $identifier)->orWhere('phone', $identifier)->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages(['identifier' => 'Неверный логин/телефон/email или пароль.']);
        }
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        return redirect()->intended(route('home'));
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}