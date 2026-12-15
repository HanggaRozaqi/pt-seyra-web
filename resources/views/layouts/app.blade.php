<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-seo-head :meta="$seo" />

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-slate-800 antialiased">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-seyra-navy focus:px-4 focus:py-3 focus:text-sm focus:font-semibold focus:text-white"
    >
        {{ __('nav.skip_to_content') }}
    </a>

    <x-navbar />

    <main id="main-content" tabindex="-1">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
