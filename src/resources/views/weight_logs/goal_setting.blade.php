@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/update.css') }}">
@endsection

@section('title','Target_Weight Setting')

@section('content')
<div class="content">
    <div class="target-setting">
        <div class="target-setting__outer">
            <div class="target-setting__inner">
                <div class="target-setting__header">
                    <h2 class="setting-form__header--title">目標体重設定</h2>
                </div>
                <form class="setting-form" action="{{ route('weight_logs.target_update') }}" method="post">
                    @method('PATCH')
                    @csrf
                    <input class="setting-form__input" type="number" step="0.1" name="target_weight" id="target_weight" value="{{ old('target_weight', $target->target_weight) }}">
                    <input type="hidden" name="id" value="{{ $target->id }}">
                    <span class="setting-form__input--kg">kg</span>
                    <p class="form__error--message">
                        @error('target_weight')
                        {{ $message }}
                        @enderror
                    </p>
                    <div class="setting-button">
                        <button class="setting-button__back" type="button" onclick="location.href='{{ route('weight_logs.index') }}'">戻る</button>
                        <button class="setting-button__update" type="submit">更新</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection