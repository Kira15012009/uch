@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="form-box">
    <h1>Регистрация</h1>

    @if($errors->any())
        <div class="alert alert-error">
            <ul class="errors">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
            <label>Фамилия</label>
            <input type="text" name="last_name" value="{{ old('last_name') }}" required>
        </div>
        <div class="form-group">
            <label>Имя</label>
            <input type="text" name="first_name" value="{{ old('first_name') }}" required>
        </div>
        <div class="form-group">
            <label>Отчество (необязательно)</label>
            <input type="text" name="middle_name" value="{{ old('middle_name') }}">
        </div>
        <div class="form-group">
            <label>Логин</label>
            <input type="text" name="login" value="{{ old('login') }}" required>
        </div>
        <div class="form-group">
            <label>Email (необязательно)</label>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>
        <div class="form-group">
            <label>Телефон (необязательно)</label>
            <input type="text" name="phone" value="{{ old('phone') }}">
        </div>
        <div class="form-group">
            <label>Пароль (мин. 6 символов)</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Повтор пароля</label>
            <input type="password" name="password_confirmation" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
        </div>
    </form>
    
    <p style="margin-top:16px;">
        Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
    </p>
</div>
@endsection