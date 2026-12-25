<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@hasSection('title')@yield('title') · @endif{{ $site['site_name'] }}</title>
    <meta name="description" content="@yield('description', $site['hero_text'])">
    <meta property="og:title" content="@yield('title', $site['site_name'])">
    <meta property="og:description" content="@yield('description', $site['hero_text'])">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('images/logoresmimtn.png') }}">
    <meta name="theme-color" content="#0B3D2C">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ \App\Support\Huruf::url($font = \App\Support\Huruf::atur($site)) }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>{!! \App\Support\Huruf::css($font) !!}</style>
    @stack('head')
</head>
<body class="min-h-screen bg-krem font-sans text-tinta antialiased">
    <a href="#isi" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2">Lewati ke isi</a>

    @if (filled($site['announcement']))
        <div class="bg-emas-muda px-4 py-2 text-center text-sm font-semibold text-tinta">{{ $site['announcement'] }}</div>
    @endif

    @include('partials.header')

    <main id="isi" class="@yield('main_class', 'pb-24 lg:pb-0')">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.bottom-nav')

    @stack('scripts')
    @if (!app()->environment('local'))
    @vite('resources/js/app.js')
    @endif
    <script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').then((reg) => {
                console.log('SW registered:', reg.scope);
            }).catch((err) => console.error('SW registration failed:', err));
        });
    }
    </script>
</body>
</html>
