
@extends('layouts.app')

@section('content')

<style>
    .register-container {
        width: 340px;
        max-width: 90%;
        margin: 60px auto;
        text-align: center;
    }

    .register-title {
        font-size: 22px;
        font-weight: normal;
        margin-bottom: 35px;
    }

    .register-input {
        width: 100%;
        height: 30px;
        padding: 5px 15px;
        margin-bottom: 25px;
        border: 1px solid #ccc;
        border-radius: 0;
        box-sizing: border-box;
    }

    .register-buttons {
        display: flex;
        justify-content: space-around;
        margin-top: 15px;
    }

    .register-button {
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

    .submit-button {
        background-color: #ff9000;
    }

    .back-button {
        background-color: #00e5ee;
    }

    .register-error {
        color: red;
        font-size: 13px;
        text-align: left;
        margin-top: -20px;
        margin-bottom: 15px;
    }
</style>

<div class="register-container">

    <h2 class="register-title">ユーザー新規登録画面</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- 名前 -->
        <input
            id="name"
            type="text"
            name="name"
            class="register-input"
            placeholder="名前"
            value="{{ old('name') }}"
            required
            autocomplete="name"
        >

        @error('name')
            <div class="register-error">{{ $message }}</div>
        @enderror

        <!-- パスワード -->
        <input
            id="password"
            type="password"
            name="password"
            class="register-input"
            placeholder="パスワード"
            required
            autocomplete="new-password"
        >

        @error('password')
            <div class="register-error">{{ $message }}</div>
        @enderror

        <!-- パスワード確認 -->
        <input
            id="password-confirm"
            type="password"
            name="password_confirmation"
            class="register-input"
            placeholder="パスワード確認"
            required
            autocomplete="new-password"
        >

        <!-- メールアドレス -->
        <input
            id="email"
            type="email"
            name="email"
            class="register-input"
            placeholder="アドレス"
            value="{{ old('email') }}"
            required
            autocomplete="email"
        >

        @error('email')
            <div class="register-error">{{ $message }}</div>
        @enderror

        <div class="register-buttons">

            <!-- 新規登録 -->
            <button type="submit"
                    class="register-button submit-button">
                新規登録
            </button>

            <!-- ログイン画面へ戻る -->
            <a href="{{ route('login') }}"
               class="register-button back-button">
                戻る
            </a>

        </div>
    </form>

</div>

@endsection
