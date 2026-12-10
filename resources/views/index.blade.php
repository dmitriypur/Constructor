<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Конструктор</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <script>window.Laravel = {csrfToken: '{{ csrf_token() }}'}</script>
</head>
<body>
    <header class="header">
        <div class="header__container">
            @include('partials.constructor-brand')
            <a href="/" class="btn-link btn-green">На сайт</a>
        </div>
    </header>
    <div id="app">
        <app configuration-url="{{ route('constructor.configuration') }}"></app>
    </div>
    <footer class="footer">
        <div class="footer__container">
            @include('partials.constructor-brand')
            <a href="/" class="btn-link btn-green">На сайт</a>
        </div>
    </footer>
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>

</body>
</html>
