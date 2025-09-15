
    <div class="modal__inner">
        <div class="modal-form__header">
            <h2 class="modal-form__title">Weight Logを追加</h2>
        </div>
        
        <form class="modal-form" action="{{ route('weight_logs.store') }}" method="post">
            @csrf
            <div class="modal-form__group">
                <div class="modal-form__title">
                    <label class="modal-form__label" for="date">日付</label>
                    <span class="modal-form__label--required">必須</span>
                </div>
                <input class="modal-form__input" type="date" name="date" id="date" placeholder="年/月/日" value="{{ old('date')}}">
                <p class="form__error--message">
                    @error('date')
                    {{ $message }}
                    @enderror
                </p>
            </div>
            <div class="modal-form__group">
                <div class="modal-form__title">
                    <label class="modal-form__label" for="weight">体重</label>
                    <span class="modal-form__label--required">必須</span>
                </div>
                <input class="modal-form__input--short" type="number" step="0.1" name="weight" id="weight" placeholder="50.0" value="{{ old('weight') }}">
                <span class="update-form__input--kg">kg</span>
                <p class="form__error--message">
                    @error('weight')
                    {{ $message }}
                    @enderror
                </p>
            </div>
            <div class="modal-form__group">
                <div class="modal-form__title">
                    <label class="modal-form__label" for="calories">摂取カロリー</label>
                    <span class="modal-form__label--required">必須</span>
                </div>
                <input class="modal-form__input--short" type="number" step="1" name="calories" id="calories" placeholder="1200" value="{{ old('calories') }}">
                <span class="update-form__input--calorie">cal</span>
                <p class="form__error--message">
                    @error('calories')
                    {{ $message }}
                    @enderror
                </p>
            </div>
            <div class="modal-form__group">
                <div class="modal-form__title">
                    <label class="modal-form__label" for="exercise_time">運動時間</label>
                    <span class="modal-form__label--required">必須</span>
                </div>
                <input class="modal-form__input" type="time" name="exercise_time" id="exercise_time" placeholder="00:00" value="{{ old('exercise_time') }}">
                <p class="form__error--message">
                    @error('exercise_time')
                    {{ $message }}
                    @enderror
                </p>
            </div>
            <div class="modal-form__group">
                <div class="modal-form__title">
                    <label class="modal-form__label" for="exercise_content">運動内容</label>
                    <span class="modal-form__label--required">必須</span>
                </div>
                <textarea class="modal-form__textarea" name="exercise_content" id="exercise_content" placeholder="運動内容を追加" cols="50" rows="4">{{ old('exercise_content') }}</textarea>
                <p class="form__error--message">
                    @error('exercise_content')
                    {{ $message }}
                    @enderror
                </p>
            </div>
            <div class="modal-button__wrapper">
                <button class="modal-button__back" type="button" onclick="location.href='{{ route('weight_logs.index') }}'">戻る</button>
                <button class="modal-button__register" type="submit">登録</button>
            </div>
        </form>
    </div>