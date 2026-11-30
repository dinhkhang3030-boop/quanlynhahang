<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Nhà Hàng Trung Hoa Cao Cấp') - {{ config('app.name', 'Restaurant') }}</title>
    <meta name="description" content="Trải nghiệm tinh hoa ẩm thực Trung Hoa tại không gian sang trọng và hiện đại bậc nhất.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@300;400;500;700&family=Noto+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <!-- Vite Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --color-primary-red: #A61919;
            --color-deep-red: #7A0F0F;
            --color-gold: #D4AF37;
            --color-dark-gold: #B88A20;
            --color-black: #0D0D0D;
            --color-soft-black: #171717;
            --color-warm-white: #F7F2E8;
        }

        body {
            font-family: 'Playfair Display', serif;
            background-color: var(--color-warm-white);
            color: var(--color-soft-black);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        h1, h2, h3, h4, h5, h6, .font-serif {
            font-family: 'Playfair Display', serif;
        }

        /* Utility classes for our custom colors to use alongside Tailwind if needed */
        .text-primary-red { color: var(--color-primary-red); }
        .text-gold { color: var(--color-gold); }
        .bg-primary-red { background-color: var(--color-primary-red); }
        .bg-black-base { background-color: var(--color-black); }
        
        /* Smooth Dragon Animation */
        @keyframes dragon-fly {
            0% { transform: translateX(-100%) translateY(0); opacity: 0; }
            10% { opacity: 0.8; }
            45% { transform: translateX(50vw) translateY(-10px); }
            90% { opacity: 0.8; }
            100% { transform: translateX(110vw) translateY(0); opacity: 0; }
        }
        .dragon-animate {
            animation: dragon-fly 20s linear infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            .dragon-animate {
                animation: none;
                display: none;
            }
            html {
                scroll-behavior: auto;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="flex flex-col min-h-screen">
    
    <!-- HEADER COMPONENT -->
    <x-frontend.header />

    <!-- MAIN CONTENT -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- FOOTER COMPONENT -->
    <x-frontend.footer />

    <!-- FLOATING CHATBOT WIDGET -->
    @include('components.chatbot-widget')

    @stack('scripts')
</body>
</html>
