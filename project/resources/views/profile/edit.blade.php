@extends('layouts.app')

@section('title', 'Профиль')

@section('content')
<h1 class="page-title">Мой профиль</h1>

@if($errors->any())
    <div class="alert alert-error">
        <ul class="errors">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-box" style="max-width:640px;">
    <h3>Личные данные</h3>
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Фамилия</label>
            <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
        </div>
        <div class="form-group">
            <label>Имя</label>
            <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
        </div>
        <div class="form-group">
            <label>Отчество</label>
            <input type="text" name="middle_name" value="{{ old('middle_name', $user->middle_name) }}">
        </div>
        <div class="form-group">
            <label>Логин</label>
            <input type="text" name="login" value="{{ old('login', $user->login) }}" required>
        </div>
        <div class="form-group">
            <label>Телефон</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Сохранить</button>
        </div>
    </form>
</div>

<div class="form-box" style="max-width:640px;">
    <h3>Смена пароля</h3>
    <form method="POST" action="{{ route('profile.password') }}">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Текущий пароль</label>
            <input type="password" name="current_password" required>
        </div>
        <div class="form-group">
            <label>Новый пароль</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Повтор нового пароля</label>
            <input type="password" name="password_confirmation" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Сменить пароль</button>
        </div>
    </form>
</div>
@endsection