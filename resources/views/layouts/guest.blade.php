<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'ShelfWise') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <main class="guest-shell">
            <section class="guest-card">
                <a class="guest-brand" href="{{ route('login') }}">
                    <x-application-logo />
                    <span>ShelfWise</span>
                </a>
                {{ $slot }}
            </section>
            <p class="guest-footnote">A thoughtful home for your library.</p>
        </main>
    </body>
</html>
