@extends('layouts.auth_common')

@section('title','ログイン')

@section('content')
<div class="login">
    <div class="login__inner">
        <div class="login__header">
            <div class="login__header--title">
                <h1 class="form__title">PiGLy</h1>
            </div>
            <div class="login__header--sub-title">
                <h2 class="form__sub-title">ログイン</h2>
            </div>
        </div>
        <form class="login-form" action="{{ route('login.submit') }}" method="post">
            @csrf
            <div class="login-form__group">
                <div class="login-form__title">
                    <label class="login-form__label" for="email">メールアドレス</label>
                </div>
                <input class="login-form__input" type="email" name="email" id="email" placeholder="メールアドレスを入力" value="{{ old('email') }}">
                <p class="form__error--message">
                    @error('email')
                    {{ $message }}
                    @enderror
                </p>
            </div>
            <div class="login-form__group">
                <div class="login-form__title">
                    <label class="login-form__label" for="password">パスワード</label>
                </div>
                <input class="login-form__input" type="password" name="password" id="password" placeholder="パスワードを入力" value="{{ old('password') }}">
                <p class="form__error--message">
                    @error('password')
                    {{ $message }}
                    @enderror
                </p>
            </div>
            <div class="button-area">
                <button class="button__log-in" type="submit">ログイン</button>
            </div>
        </form>
        <div class="link__text">
            <a class="link__text--register" href="{{ route('register.step1') }}">アカウント作成はこちら</a>
        </div>
    </div>
</div>
@endsection
