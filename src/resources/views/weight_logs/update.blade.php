@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/update.css') }}">
@endsection

@section('title','Weight_Log Update')

@section('content')
<div class="content">
    <div class="update-log">
        <div class="update-log__inner">
            <div class="update-form__header">
                <h2 class="update-form__header--title">Weight Log</h2>
            </div>
            <form class="update-form" action="{{ route('weight_logs.update',$weight_log->id) }}" method="post">
                @method('PATCH')
                @csrf
                <div class="update-form__group">
                    <div class="update-form__title">
                        <label class="update-form__label" for="date">日付</label>
                    </div>
                    <input class="update-form__input" type="date" name="date" id="date" value="{{ old('date',$weight_log->date) }}">
                    <p class="form__error--message">
                        @error('date')
                        {{ $message }}
                        @enderror
                    </p>

                </div>
                <div class="update-form__group">
                    <div class="update-form__title">
                        <label class="update-form__label" for="weight">体重</label>
                    </div>
                    <input class="update-form__input--short" type="number" step="0.1" name="weight" id="weight" value="{{ old('weight', $weight_log->weight) }}">
                    <span class="update-form__input--kg">kg</span>
                    <p class="form__error--message">
                        @error('weight')
                        {{ $message }}
                        @enderror
                    </p>
                </div>
                <div class="update-form__group">
                    <div class="update-form__title">
                        <label class="update-form__label" for="calories">摂取カロリー</label>
                    </div>
                    <input class="update-form__input--short" type="number" step="1" name="calories" id="calories" value="{{ old('calories', $weight_log->calories) }}">
                    <span class="update-form__input--calorie">cal</span>
                    <p class="form__error--message">
                        @error('calories')
                        {{ $message }}
                        @enderror
                    </p>
                </div>
                <div class="update-form__group">
                    <div class="update-form__title">
                        <label class="update-form__label" for="exercise_time">運動時間</label>
                    </div>
                    <input class="update-form__input" type="time" name="exercise_time" id="exercise_time" value="{{ old('exercise_time', $weight_log->exercise_time) }}">
                    <p class="form__error--message">
                        @error('exercise_time')
                        {{ $message }}
                        @enderror
                    </p>
                </div>
                <div class="update-form__group">
                    <div class="update-form__title">
                        <label class="update-form__label" for="exercise_time">運動内容</label>
                    </div>
                    <textarea class="update-form__textarea" name="exercise_content" id="exercise_content" placeholder="運動内容を追加" cols="50" rows="4">{{ old('exercise_content',$weight_log->exercise_content) }}</textarea>
                    <p class="form__error--message">
                        @error('exercise_content')
                        {{ $message }}
                        @enderror
                    </p>
                </div>
                <div class="update-button__wrapper">
                    <button class="update-button__back" type="button" onclick="location.href='{{ route('weight_logs.index') }}'">戻る</button>
                    <button class="update-button__update" type="submit">更新</button>
                </form>
                <form class="delete-form" action="{{ route('weight_logs.destroy', $weight_log->id) }}" method="post">
                    @method('DELETE')
                    @csrf
                    <button class="delete-button" type="submit">
                        <img src="{{asset('/images/icon_trash_can.png')}}" alt="削除">
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection