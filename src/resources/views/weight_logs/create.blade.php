@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/modal.css') }}">
@endsection

@section('title','Weight Logを追加')

@section('content')
    <div class="content">
        <x-weight_log_modal />
    </div>
@endsection
