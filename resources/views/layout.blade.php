<!doctype html>
<html lang="{{ $language ?? 'es' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aguas naturales · Lago Calafquén')</title>
    <link rel="stylesheet" href="{{ asset('campaign/styles.css') }}">
</head>
<body class="@yield('body-class')">
    <header class="site-header">
        <div class="wrap header-inner">
            <a class="brand" href="{{ route('campaign.show') }}">Junta de Vecinos · Licán Ray Comuna</a>
            @yield('header')
        </div>
    </header>
    @yield('content')
</body>
</html>
