<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>PoultryHub</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/poultryhub-logo.svg') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="guest-page bg-[#F7F5EE] font-sans text-[#1C241E] antialiased">
        <div>
            {{ $slot }}
        </div>

        <footer class="border-t border-[#E5E2D9] bg-[#F7F5EE] px-4 py-5 text-center text-xs text-[#5C665E]">
            <a href="{{ route('policy.show') }}" class="font-bold text-[#2E5329] hover:underline">Privacy Policy</a>
        </footer>

        @livewireScripts
    </body>
</html>
