@extends('layouts.auth_common')

@section('title','新規会員登録')

@section('content')
<div class="new-register">
    <div class="register__inner">
        <div class="register__header">
            <div class="register__header--title">
                <h1 class="form__title">PiGLy</h1>
            </div>
            <div class="register__header--sub-title">
                <h2 class="form__sub-title">新規会員登録</h2>
            </div>
            <div class="register__header--heading">
                <h3 class="form__step">STEP1 アカウント情報の登録</h3>
            </div>
        </div>
        <form class="register-form" action="{{ route('register.step1.submit') }}" method="post">
            @csrf
            <div class="register-form__group">
                <div class="register-form__title">
                    <label class="register-form__label" for="name">お名前</label>
                </div>
                <input class="register-form__input" type="text" name="name" id="name" placeholder="名前を入力" value="{{ old('name') }}">
                <p class="form__error--message">
                    @error('name')
                    {{ $message }}
                    @enderror
                </p>
            </div>
            <div class="register-form__group">
                <div class="register-form__title">
                    <label class="register-form__label" for="email">メールアドレス</label>
                </div>
                <input class="register-form__input" type="email" name="email" id="email" placeholder="メールアドレスを入力" value="{{ old('email') }}">
                <p class="form__error--message">
                    @error('email')
                    {{ $message }}
                    @enderror
                </p>
            </div>
            <div class="register-form__group">
                <div class="register-form__title">
                    <label class="register-form__label" for="password">パスワード</label>
                </div>
                <input class="register-form__input" type="password" name="password" id="password" placeholder="パスワードを入力">
                <p class="form__error--message">
                    @error('password')
                    {{ $message }}
                    @enderror
                </p>
            </div>
            <div class="button-area">
                <button class="button__go-next" type="submit">次に進む</button>
            </div>
        </form>
        <div class="link__text">
            <a class="link__text--login" href="{{ route('login') }}">ログインはこちら</a>
        </div>
    </div>
</div>
@endsection
