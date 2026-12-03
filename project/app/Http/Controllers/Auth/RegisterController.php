<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'last_name'   => ['required', 'string', 'max:100'],
            'first_name'  => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'login'       => ['required', 'string', 'max:100', 'unique:users,login'],
            'email'       => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'phone'       => ['nullable', 'string', 'max:30', 'unique:users,phone'],
            'password'    => ['required', 'confirmed', Password::min(6)],
        ]);

        // Роль по умолчанию - "Авторизованный пользователь" (user)
        $userRole = Role::where('code', 'user')->first();

        $user = User::create([
            'role_id'     => $userRole->id,
            'last_name'   => $data['last_name'],
            'first_name'  => $data['first_name'],
            'middle_name' => $data['middle_name'] ?? null,
            'login'       => $data['login'],
            'email'       => $data['email'] ?? null,
            'phone'       => $data['phone'] ?? null,
            'password'    => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Вы успешно зарегистрировались!');
    }
}