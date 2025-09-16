<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/sass/app.scss'])
    <title>@yield('pagetitle')</title>
</head>

<body>
    @include('Partials.header')
    @include('Partials.jumbo')
    <main class="main">
        @yield('content')
    </main>
    @include('Partials.cta')
    @include('Partials.footer')
</body>

</html>