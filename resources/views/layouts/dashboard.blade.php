<!DOCTYPE html>
<html
    lang="{{ app()->getLocale() }}"
    class="{{ session('theme', 'light') === 'dark' ? 'dark' : '' }}"
    data-translations="{{ json_encode(['bn' => __('dashboard', [], 'bn'), 'en' => __('dashboard', [], 'en')]) }}"
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="{{ session('theme', 'light') }}">
    <title data-i18n-title="@yield('title-key', 'brand')">@yield('title', __('dashboard.brand')) · {{ __('dashboard.brand') }}</title>
    <script>
        try {
            const isDark = localStorage.getItem('microledger.theme') === 'dark';
            document.documentElement.classList.toggle('dark', isDark);
            document.querySelector('meta[name="color-scheme"]').content = isDark ? 'dark' : 'light';
            document.documentElement.classList.toggle('sidebar-collapsed', localStorage.getItem('microledger.sidebar-collapsed') === 'true');
        } catch (error) {
            // Keep the server-rendered theme when browser storage is unavailable.
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/dashboard.js'])
</head>
<body class="h-dvh overflow-hidden bg-slate-50 font-sans text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
    <div class="dashboard-shell h-dvh overflow-hidden lg:grid">
        <x-dashboard.sidebar />

        <div class="dashboard-content flex min-h-0 min-w-0 flex-col">
            <x-dashboard.topbar />

            <main class="mx-auto w-full max-w-screen-2xl min-h-0 flex-1 overflow-hidden px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                @yield('content')
            </main>

            <x-dashboard.footer />
        </div>
    </div>
</body>
</html>
