<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@300;400;500;700&family=Noto+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { font-family: 'Noto Sans', 'Noto Sans SC', sans-serif; }
            h1, h2, h3, h4, h5, h6, .font-serif { font-family: 'Playfair Display', serif; }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#F7F2E8]">
            <div>
                <a href="/">
                    <x-application-logo class="w-auto h-20" />
                </a>
            </div>

            <div class="w-full sm:max-w-lg mt-8 px-8 py-6 bg-white shadow-xl overflow-hidden sm:rounded-lg border border-[#D4AF37]/30">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
