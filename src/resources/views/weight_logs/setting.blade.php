@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/update.css') }}">
@endsection

@section('title','TAEGET_Weight Setting')

@section('content')
<div class="content">
    <div class="target-setting">
        <div class="target-setting__outer">
            <div class="target-setting__inner">
                <div class="target-setting__header">
                    <h2 class="setting-form__header--title">目標体重設定</h2>
                </div>
                <form action="" class="setting-form">
                    <input class="setting-form__input" type="number" step="0.1" name="weight" id="weight" value="46.5">
                    <span class="setting-form__input--kg">kg</span>
                    <p class="form__error--message">
                        体重を入力してください
                    </p>
                    <div class="update-button">
                        <button class="update-button__back" type="submit" name="back">戻る</button>
                        <button class="update-button__update" type="submit">更新</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection