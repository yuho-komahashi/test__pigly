@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
<link rel="stylesheet" href="{{ asset('css/modal.css') }}">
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
            <form class="weight-log__search" action="{{ route('weight_logs.index') }}" method="get">
                <div class="log-search">
                    <div class="log-search__calender">
                        <input class="log-search__date" type="date" name="start_date" value="{{ request('start_date') }}"><!--dateにそれぞれ名づけ-->
                        <span class="log-search_date--text">～</span>
                        <input class="log-search__date" type="date" name="end_date" value="{{ request('end_date') }}">
                        <div class="log-search__button">
                            <button class="button__log-search" type="submit">検索</button>
                            @if(request('start_date') || request('end_date')) <!--条件分岐 片方だけ検索があるので||（または）にする-->
                            <button class="button__reset" type="button" onclick="location.href='{{ route('weight_logs.index') }}'">リセット</button>
                            @endif
                        </div>
                    </div>
                    <div class="log-addition">
                        <a class="button__add-data" href="{{ route('weight_logs.index', ['show_form' => true]) }}">データ追加</a>
                    </div>
                </div>
                @if(request('start_date') || request('end_date'))
                    <div class="log-search__result">
                        <p class="log-search__summary">
                            @if(request('start_date'))
                            {{ \Carbon\Carbon::parse(request('start_date'))->format('Y年n月j日') }}～<!--フォーマットするのでcarbon使用-->
                            @endif
                            @if(request('end_date'))
                            @if(!request('start_date')) ～ @endif <!--終了日選択した場合にも「～」表示させる-->
                            {{ \Carbon\Carbon::parse(request('end_date'))->format('Y年n月j日') }}<!--n月j日にすると日付に0がつかない-->
                            @endif
                            の検索結果　{{ $weight_logs->total() }}件 <!--totalで件数取得-->
                        </p>
                    </div>
                @endif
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
                            <td class="logs-data">{{ \Carbon\Carbon::parse($weight_log->date)->format('Y/m/d')}}</td>
                            <td class="logs-data">{{ $weight_log->weight }}kg</td>
                            <td class="logs-data">{{ $weight_log->calories }}kcal</td>
                            <td class="logs-data">{{ \Carbon\Carbon::parse($weight_log->exercise_time)->format('H:i') }}</td><!--フォーマットするのでcarbon使用-->
                            <td class="logs-data">
                                <a class="pencil" href="{{ route('weight_logs.show', $weight_log->id) }}">
                                    <img src="{{asset('/images/icon_pen.png')}}" alt="編集">
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </form>
            @if(request('show_form') || $errors->any())
            <x-weight_log_modal />
            @endif
        </div>
        <div class="paginate">
            {{$weight_logs->appends(request()->query())->links()}}
        </div>
    </div>
</div>
@endsection