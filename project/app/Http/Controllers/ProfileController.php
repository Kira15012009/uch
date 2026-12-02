<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller {
    public function edit(Request $request) { return view('profile.edit', ['user' => $request->user()]); }
    public function update(Request $request) {
        $user = $request->user();
        $data = $request->validate([
            'last_name'   => ['required', 'string', 'max:100'],
            'first_name'  => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'login'       => ['required', 'string', 'max:100', 'unique:users,login,' . $user->id],
            'phone'       => ['nullable', 'string', 'max:30', 'unique:users,phone,' . $user->id],
            'email'       => ['nullable', 'email', 'max:150', 'unique:users,email,' . $user->id],
        ]);
        $user->update($data);
        return back()->with('success', 'Профиль обновлён.');
    }
    public function password(Request $request) {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(6)],
        ]);
        $request->user()->update(['password' => Hash::make($data['password'])]);
        return back()->with('success', 'Пароль изменён.');
    }
}