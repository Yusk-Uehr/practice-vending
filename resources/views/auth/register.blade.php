@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endpush

@section('content')

    <div class="register">

        <h2 class="register__title">ユーザー新規登録画面</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- 名前 -->
            <input
                id="name"
                type="text"
                name="name"
                class="register__input"
                placeholder="名前"
                value="{{ old('name') }}"
                required
                autocomplete="name"
            >

            @error('name')
                <div class="register__error">{{ $message }}</div>
            @enderror

            <!-- パスワード -->
            <input
                id="password"
                type="password"
                name="password"
                class="register__input"
                placeholder="パスワード"
                required
                autocomplete="new-password"
            >

            @error('password')
                <div class="register__error">{{ $message }}</div>
            @enderror

            <!-- パスワード確認 -->
            <input
                id="passwordConfirm"
                type="password"
                name="password_confirmation"
                class="register__input"
                placeholder="パスワード確認"
                required
                autocomplete="new-password"
            >

            <!-- メールアドレス -->
            <input
                id="email"
                type="email"
                name="email"
                class="register__input"
                placeholder="メールアドレス"
                value="{{ old('email') }}"
                required
                autocomplete="email"
            >

            @error('email')
                <div class="register__error">{{ $message }}</div>
            @enderror

            <div class="register__buttons">

                <!-- 新規登録 -->
                <button
                    type="submit"
                    class="register__button register__button--submit"
                >
                    新規登録
                </button>

                <!-- ログイン画面へ戻る -->
                <a
                    href="{{ route('login') }}"
                    class="register__button register__button--back"
                >
                    戻る
                </a>

            </div>
        </form>

    </div>

@endsection
