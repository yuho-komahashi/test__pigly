@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/update.css') }}">
@endsection

@section('title','Weight_Log UPDATE')

@section('content')
<div class="content">
    <div class="update-log">
        <div class="update-log__inner">
            <div class="update-form__header">
                <h2 class="update-form__header--title">Weight Log</h2>
            </div>
            <form class="update-form" action="" method="post">
                @csrf
                <div class="update-form__group">
                    <div class="update-form__title">
                        <label class="update-form__label" for="date">日付</label>
                    </div>
                    <input class="update-form__input" type="date" name="date" id="date" value="年/月/日">
                        <p class="form__error--message">
                            日付を入力してください
                        </p>
                    </div>
                    <div class="update-form__group">
                        <div class="update-form__title">
                            <label class="update-form__label" for="weight">体重</label>
                        </div>
                        <input class="update-form__input--short" type="number" step="0.1" name="weight" id="weight" value="50.0">
                        <span class="update-form__input--kg">kg</span>
                        <p class="form__error--message">
                            体重を入力してください
                        </p>
                        <p class="form__error--message">
                            4桁までの数字で入力してください
                        </p>
                        <p class="form__error--message">
                            小数点は1桁で入力してください
                        </p>
                    </div>
                    <div class="update-form__group">
                        <div class="update-form__title">
                            <label class="update-form__label" for="calories">摂取カロリー</label>
                        </div>
                        <input class="update-form__input--short" type="number" step="1" name="calories" id="calories" value="1200">
                        <span class="update-form__input--calorie">cal</span>
                        <p class="form__error--message">
                            摂取カロリーを入力してください
                        </p>
                        <p class="form__error--message">
                            数字で入力してください
                        </p>
                        </div>
                        <div class="update-form__group">
                            <div class="update-form__title">
                                <label class="update-form__label" for="exercise_time">運動時間</label>
                            </div>
                            <input class="update-form__input" type="time" name="exercise_time" id="exercise_time" value="00:00">
                            <p class="form__error--message">
                                運動時間を入力してください
                            </p>
                        </div>
                        <div class="update-form__group">
                            <div class="update-form__title">
                                <label class="update-form__label" for="exercise_time">運動内容</label>
                            </div>
                            <textarea class="update-form__textarea" name="exercise_time" id="exercise_time" placeholder="運動内容を追加"></textarea>
                            <p class="form__error--message">
                                120文字以内で入力してください
                            </p>
                        </div>
                        <div class="update-button__wrapper">
                            <div class="update-button">
                                <button class="update-button__back" type="submit" name="back">戻る</button>
                                <button class="update-button__update" type="submit">更新</button>
                                <a class="update-button__delete" href="">
                                    <img src="{{asset('/images/icon_trash_can.png')}}" alt="削除">
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection