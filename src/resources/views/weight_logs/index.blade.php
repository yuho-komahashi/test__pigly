@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('title','Weight_Logs')

@section('content')
<div class="content">
    <div class="logs__wrapper">
        <div class="header__target-weight">
            <div class="target-weight__data">
                <div class="target-weight__label">
                    <label class="target-weight__label--text" for="target_weight">目標体重</label>
                </div>
                <input class="target-weight__weight" type="number" step="0.1" name="target_weight" id="target_weight" value="{{$weight_target->target_weight}}" readonly>
                <span class="target-weight__weight--kg">kg</span>
            </div>
            <div class="target-weight__data">
                <div class="target-weight__label">
                    <label class="target-weight__label--text" for="difference">目標まで</label>
                </div>
                @php
                    if(isset($latest_weight,$weight_target)){
                        $raw_difference = $latest_weight->weight - $weight_target->target_weight;
                        $difference = ($raw_difference>0 ? '-':'').number_format($raw_difference,1);
                    }else{
                        $difference="";
                    }
                @endphp
                <input class="target-weight__weight" type="text" step="0.1" name="difference" id="difference" value="{{ $difference }}" readonly>
                <span class="target-weight__weight--kg">kg</span>
            </div>
            <div class="target-weight__data">
                <div class="target-weight__label">
                    <label class="target-weight__label--text" for="weight">最新の体重</label>
                </div>
                <input class="target-weight__weight" type="number" step="0.1" name="weight" id="weight" value="{{ $latest_weight->weight }}" readonly>
                <span class="target-weight__weight--kg">kg</span>
            </div>
        </div>
        <div class="weight-logs">
            <form class="weight-log__search" action="/weight_logs" method="get">
                <div class="log-search">
                    <div class="log-search__calender">
                        <input class="log-search__date" type="date" name="date">
                        <span class="log-search_date--text">～</span>
                        <input class="log-search__date" type="date" name="date">
                        <button class="button__log-search" type="submit">検索</button>
                    </div>
                    <div class="log-addition">
                        <button class="button__add-data" type="button">データを追加</button>
                    </div>
                </div>
                <div class="weight-logs__detail">
                    <table class="logs-table">
                        <tr class="logs-table__heading">
                            <th class="logs-label">日付</th>
                            <th class="logs-label">体重</th>
                            <th class="logs-label">食事摂取カロリー</th>
                            <th class="logs-label">運動時間</th>
                            <th class="logs-label"></th>
                        </tr>
                        @foreach($weight_logs as $weight_log)
                        <tr class="logs-table__row">
                            <td class="logs-data">{{$weight_log->date}}</td>
                            <td class="logs-data">{{$weight_log->weight}}kg</td>
                            <td class="logs-data">{{$weight_log->calories}}kcal</td>
                            <td class="logs-data">{{$weight_log->exercise_time}}</td>
                            <td class="logs-data">
                                <a class="pencil" href="#">
                                    <img src="{{asset('/images/icon_pen.png')}}" alt="編集">
                                </a>
                            </td>
                        </tr>

                        {{--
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
                        </div>--}}
                        @endforeach
                    </table>
                </div>
            </form>
        </div>
        <div class="paginate">
            {{$weight_logs->appends(request()->query())->links()}}
        </div>
    </div>
</div>
@endsection

@include('components.modal')
