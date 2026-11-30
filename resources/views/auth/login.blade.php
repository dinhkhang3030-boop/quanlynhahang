<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng nhập - {{ config('app.name', 'Tam Thanh') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://kit.fontawesome.com/your-code.js" crossorigin="anonymous"></script> <!-- Optional if they use FA -->

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#F7F2E8] text-[#0D0D0D] antialiased min-h-screen flex">

    <!-- Left Side: Image / Branding -->
    <div class="hidden lg:flex lg:w-1/2 relative bg-black items-center justify-center">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1514933651103-005eec06c04b?q=80&w=1934&auto=format&fit=crop" alt="Restaurant Interior" class="w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-transparent"></div>
        </div>
        <div class="relative z-10 text-center px-12">
            <a href="/" class="inline-block mb-6 group">
                <div class="flex flex-col items-center gap-4">
                    <div class="w-20 h-20 bg-[#A61919] rounded-full flex items-center justify-center border-4 border-[#D4AF37] group-hover:scale-105 transition-transform duration-300 shadow-[0_0_15px_rgba(212,175,55,0.4)]">
                        <span class="text-[#D4AF37] font-serif font-bold text-4xl" style="line-height: 1; transform: translateY(-2px);">清</span>
                    </div>
                    <h1 class="text-6xl font-serif font-bold text-[#D4AF37] tracking-wider group-hover:text-white transition-colors" style="text-shadow: 2px 4px 10px rgba(0,0,0,0.5);">Tam Thanh</h1>
                </div>
            </a>
            <p class="text-xl text-[#F7F2E8] font-serif italic mb-8 max-w-md mx-auto">"Nơi hương vị truyền thống thăng hoa trong không gian hiện đại, mang đến trải nghiệm ẩm thực đỉnh cao."</p>
            <div class="w-24 h-1 bg-[#A61919] mx-auto"></div>
        </div>
    </div>

    <!-- Right Side: Login Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-24 relative">
        <!-- Mobile back button -->
        <a href="/" class="absolute top-8 left-8 lg:hidden text-gray-500 hover:text-[#A61919] transition flex items-center gap-2 text-sm font-bold uppercase tracking-wider">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Về Trang Chủ
        </a>

        <div class="w-full max-w-md bg-white p-10 rounded-2xl shadow-2xl border border-[#D4AF37]/20 relative z-10">
            
            <div class="text-center mb-10">
                <h2 class="text-3xl font-serif font-bold text-[#0D0D0D] mb-2">Chào mừng trở lại</h2>
                <p class="text-gray-500 text-sm">Vui lòng đăng nhập để tiếp tục</p>
            </div>

            <!-- Session Status -->
            @if(session('status'))
                <div class="mb-4 text-sm font-medium text-green-600 bg-green-50 p-3 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                            class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[#0D0D0D] placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D4AF37] focus:border-transparent transition" 
                            placeholder="Nhập email của bạn" />
                    </div>
                    @if($errors->has('email'))
                        <p class="mt-2 text-sm text-[#A61919]">{{ $errors->first('email') }}</p>
                    @endif
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-widest">Mật khẩu</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-bold text-[#D4AF37] hover:text-[#B88A20] transition">Quên mật khẩu?</a>
                        @endif
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password" 
                            class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-[#0D0D0D] placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D4AF37] focus:border-transparent transition" 
                            placeholder="Nhập mật khẩu" />
                    </div>
                    @if($errors->has('password'))
                        <p class="mt-2 text-sm text-[#A61919]">{{ $errors->first('password') }}</p>
                    @endif
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 text-[#A61919] bg-gray-50 border-gray-300 rounded focus:ring-[#A61919] focus:ring-2 cursor-pointer">
                    <label for="remember_me" class="ml-2 text-sm font-medium text-gray-600 cursor-pointer">Duy trì đăng nhập</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg text-sm font-bold uppercase tracking-widest text-white bg-[#0D0D0D] hover:bg-[#A61919] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#A61919] transition-all duration-300 hover:shadow-xl hover:-translate-y-0.5">
                    Đăng Nhập
                </button>

                <!-- Register Link -->
                @if (Route::has('register'))
                <div class="text-center mt-8 pt-6 border-t border-gray-100">
                    <p class="text-sm text-gray-500">
                        Chưa có tài khoản? 
                        <a href="{{ route('register') }}" class="font-bold text-[#A61919] hover:text-[#7A0F0F] transition">Đăng ký ngay</a>
                    </p>
                </div>
                @endif
            </form>
        </div>
        
        <!-- Decoration element -->
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-[#D4AF37] opacity-5 rounded-full blur-3xl transform translate-x-1/2 translate-y-1/2 pointer-events-none"></div>
    </div>
</body>
</html>
