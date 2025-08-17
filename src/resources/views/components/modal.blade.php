<div class="modal" id="">
    <a href="#!" class="modal-overlay"></a>
    <div class="modal__inner">
        <h2 class="modal-form__title">Weight Logを追加</h2>
        <form class="modal-form" action="" method="post">
            @csrf
            <div class="modal-form__group">
                <div class="modal-form__title">
                    <label class="modal-form__label" for="date">日付</label>
                    <span class="modal-form__label--required">必須</span>
                </div>
                <input class="modal-form__input" type="date" name="date" id="date" placeholder="年/月/日">
                <p class="form__error--message">
                    日付を入力してください
                </p>
            </div>
            <div class="modal-form__group">
                <div class="modal-form__title">
                    <label class="modal-form__label" for="weight">体重</label>
                    <span class="modal-form__label--required">必須</span>
                </div>
                <input class="modal-form__input" type="number" step="0.1" name="weight" id="weight" placeholder="50.0">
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
            <div class="modal-form__group">
                <div class="modal-form__title">
                    <label class="modal-form__label" for="calories">摂取カロリー</label>
                    <span class="modal-form__label--required">必須</span>
                </div>
                <input class="modal-form__input" type="number" step="1" name="calories" id="calories" placeholder="1200">
                <p class="form__error--message">
                    摂取カロリーを入力してください
                </p>
                <p class="form__error--message">
                    数字で入力してください
                </p>
            </div>
            <div class="modal-form__group">
                <div class="modal-form__title">
                    <label class="modal-form__label" for="exercise_time">運動時間</label>
                    <span class="modal-form__label--required">必須</span>
                </div>
                <input class="modal-form__input" type="time" name="exercise_time" id="exercise_time" placeholder="00:00">
                <p class="form__error--message">
                    運動時間を入力してください
                </p>
            </div>
            <div class="modal-form__group">
                <div class="modal-form__title">
                    <label class="modal-form__label" for="exercise_time">運動内容</label>
                    <span class="modal-form__label--required">必須</span>
                </div>
                <textarea class="modal-form__textarea" name="exercise_time" id="exercise_time" placeholder="運動内容を追加"></textarea>
                <p class="form__error--message">
                    120文字以内で入力してください
                </p>
            </div>
            <div class="modal-button__wrapper">
                <button class="button__back" type="submit" name="back">戻る</button>
                <button class="button__register" type="submit">登録</button>
            </div>
        </form>
    </div>
</div>