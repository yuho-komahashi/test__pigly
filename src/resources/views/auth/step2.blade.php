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
                <h3 class="form__step">STEP2 体重データの入力</h3>
            </div>
        </div>
        <form class="register-form" action="" method="post">
            @csrf
            <div class="register-form__group">
                <div class="register-form__title">
                    <label class="register-form__label" for="weight">現在の体重</label>
                </div>
                <input class="register2-form__input" type="number" step="0.1" name="weight" id="weight" placeholder="現在の体重を入力">
                <span class="register2-kg">kg</span>
                <p class="form__error--message">
                    現在の体重を入力してください
                </p>
                <p class="form__error--message">
                    4桁までの数字で入力してください
                </p>
                <p class="form__error--message">
                    小数点は1桁で入力してください
                </p>
            </div>
            <div class="register-form__group">
                <div class="register-form__title">
                    <label class="register-form__label" for="target_weight">目標の体重</label>
                </div>
                <input class="register2-form__input" type="number" step="0.1" name="target_weight" id="target_weight" placeholder="目標の体重を入力">
                <span class="register2-kg">kg</span>
                <p class="form__error--message">
                    目標の体重を入力してください
                </p>
                <p class="form__error--message">
                    4桁までの数字で入力してください
                </p>
                <p class="form__error--message">
                    小数点は1桁で入力してください
                </p>
            </div>
            <div class="button-area">
                <button class="button__make-account" type="submit">アカウント作成</button>
            </div>
        </form>
    </div>
</div>
@endsection
