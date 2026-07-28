<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BAROMTIC') }} — @yield('title', 'Baromètre des télécommunications mobiles')</title>

    {{--
        INTÉGRATION DU THÈME THEMEFOREST
        --------------------------------
        Placez les fichiers CSS/JS de votre thème dans public/assets/theme/
        puis décommentez et adaptez les lignes ci-dessous :

        <link rel="stylesheet" href="{{ asset('assets/theme/css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/theme/css/vendor.css') }}">
    --}}

    {{-- Assets Laravel (Vite / Tailwind) — à conserver ou retirer selon le thème --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="antialiased">
    {{-- En-tête : à remplacer par le header du thème --}}
    @include('layouts.partials.header')

    <main>
        @yield('content')
    </main>

    {{-- Pied de page : à remplacer par le footer du thème --}}
    @include('layouts.partials.footer')

    {{--
        Scripts du thème ThemeForest — à placer dans public/assets/theme/js/ :
        <script src="{{ asset('assets/theme/js/vendor.js') }}"></script>
        <script src="{{ asset('assets/theme/js/main.js') }}"></script>
    --}}

    @stack('scripts')
</body>
</html>
