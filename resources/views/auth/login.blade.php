
@extends('layouts.app')

@section('content')

<style>
    .login-container {
        width: 340px;
        max-width: 90%;
        margin: 60px auto;
        text-align: center;
    }

    .login-title {
        font-size: 22px;
        font-weight: normal;
        margin-bottom: 35px;
    }

    .login-input {
        width: 100%;
        height: 30px;
        padding: 5px 15px;
        margin-bottom: 35px;
        border: 1px solid #ccc;
        border-radius: 0;
        box-sizing: border-box;
    }

    .login-buttons {
        display: flex;
        justify-content: space-around;
        margin-top: 5px;
    }

    .login-button {
        width: 100px;
        height: 25px;
        border: none;
        border-radius: 20px;
        color: black;
        cursor: pointer;
        font-size: 14px;
        line-height: 25px;
        padding: 0;
        text-decoration: none;
        display: inline-block;
    }

    .register-button {
        background-color: #ff9000;
    }

    .submit-button {
        background-color: #00e5ee;
    }

    .login-error {
        color: red;
        font-size: 13px;
        text-align: left;
        margin-top: -30px;
        margin-bottom: 20px;
    }
</style>

<div class="login-container">

    <h2 class="login-title">ユーザーログイン画面</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- パスワード -->
        <input
            id="password"
            type="password"
            name="password"
            class="login-input"
            placeholder="パスワード"
            required
            autocomplete="current-password"
        >

        @error('password')
            <div class="login-error">{{ $message }}</div>
        @enderror

        <!-- メールアドレス -->
        <input
            id="email"
            type="email"
            name="email"
            class="login-input"
            placeholder="アドレス"
            value="{{ old('email') }}"
            required
            autocomplete="email"
        >

        @error('email')
            <div class="login-error">{{ $message }}</div>
        @enderror

        <div class="login-buttons">

            <!-- 新規登録画面へ -->
            <a href="{{ route('register') }}"
               class="login-button register-button">
                新規登録
            </a>

            <!-- ログイン -->
            <button type="submit"
                    class="login-button submit-button">
                ログイン
            </button>

        </div>
    </form>

</div>

@endsection
