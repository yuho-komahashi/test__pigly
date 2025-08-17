<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/auth_common.css')}}">
    <title>@yield('title')</title>
</head>

<body>
    <main>
        @yield('content')
    </main>
</body>
</html>