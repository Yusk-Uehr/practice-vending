@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endpush

@section('content')

    <div class="login">

        <h2 class="login__title">ユーザーログイン画面</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- メールアドレス -->
            <input
                id="email"
                type="email"
                name="email"
                class="login__input"
                placeholder="メールアドレス"
                value="{{ old('email') }}"
                required
                autocomplete="email"
            >

            @error('email')
                <div class="login__error">{{ $message }}</div>
            @enderror

            <!-- パスワード -->
            <input
                id="password"
                type="password"
                name="password"
                class="login__input"
                placeholder="パスワード"
                required
                autocomplete="current-password"
            >

            @error('password')
                <div class="login__error">{{ $message }}</div>
            @enderror

            <div class="login__buttons">

                <!-- 新規登録画面へ -->
                <a
                    href="{{ route('register') }}"
                    class="login__button login__button--register"
                >
                    新規登録
                </a>

                <!-- ログイン -->
                <button
                    type="submit"
                    class="login__button login__button--submit"
                >
                    ログイン
                </button>

            </div>
        </form>

    </div>

@endsection
