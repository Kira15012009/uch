@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<div class="form-box">
    <h1>Вход в систему</h1>

    @if($errors->any())
        <div class="alert alert-error">
            <ul class="errors">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <div class="form-group">
            <label for="identifier">Логин, телефон или email</label>
            <input type="text" id="identifier" name="identifier" value="{{ old('identifier') }}" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label><input type="checkbox" name="remember"> Запомнить меня</label>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Войти</button>
        </div>
    </form>
</div>
@endsection