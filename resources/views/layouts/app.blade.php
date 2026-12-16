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
        <div class="app-shell">
            @include('layouts.navigation')

            <main class="main-content">
                <header class="page-header">
                    <div class="page-heading">
                        @isset($header)
                            {{ $header }}
                        @else
                            <h1>ShelfWise</h1>
                        @endisset
                    </div>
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

                <div class="page-body">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
