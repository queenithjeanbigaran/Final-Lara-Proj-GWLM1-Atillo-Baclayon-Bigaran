<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'ShelfWise') }}</title>
        @include('layouts.theme-init')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="app-shell">
            @include('layouts.navigation')

            <main class="main-content">
                <header class="topbar">
                    <button class="mobile-nav-toggle" type="button" data-nav-toggle aria-controls="app-navigation" aria-expanded="false" aria-label="Open navigation">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
                    </button>
                    <a class="brand-lockup" href="{{ route('dashboard') }}">
                        <x-application-logo />
                        <span>
                            <strong>ShelfWise</strong>
                            <small>Library management</small>
                        </span>
                    </a>
                    <div class="page-account">
                        <div>
                            <span class="account-name">{{ Auth::user()->name }}</span>
                            <span class="account-role">{{ ucfirst(Auth::user()->role) }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="logout-button" type="submit">Sign out</button>
                        </form>
                    </div>
                </header>

                @isset($header)
                    <div class="page-heading">{{ $header }}</div>
                @endisset

                <div class="page-body">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
