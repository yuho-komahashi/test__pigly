<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/common.css') }}" />
    @yield('css')
    <title>@yield('title')</title>
</head>

<body>
    <header class="header">
        <div class="header__inner">
            <div class="header__logo">
                <a class="logo" href="{{ route('weight_logs.index') }}">PiGLy</a>
            </div>
            <div class="header__button">
                <div class="header__button--button">
                    <button class="header__button--setting" type="button" onclick="location.href='{{ route('weight_logs.edit') }}'">目標体重設定</button>
                </div>
                <form class="form__logout" action="{{ route('logout') }}" method="post">
                    @csrf
                    <button class="header__button--logout" type="submit">ログアウト</button>
                </form>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>