<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <header>
        <h2>MicroLedger</h2>
        @include('partials.nav')
    </header>

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>
