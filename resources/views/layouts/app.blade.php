<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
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
