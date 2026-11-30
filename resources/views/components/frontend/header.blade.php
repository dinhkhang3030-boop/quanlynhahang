<header x-data="{ scrolled: false, mobileMenuOpen: false }" 
        @scroll.window="scrolled = (window.pageYOffset > 50)"
        :class="{'bg-[#0D0D0D]/95 backdrop-blur-md shadow-lg py-2': scrolled, 'bg-[#0D0D0D] py-4': !scrolled}"
        class="fixed top-0 w-full z-50 transition-all duration-300 border-b border-[#333]">
    

    <!-- Flying Dragon Animation -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0 flex items-center opacity-60">
        <img src="{{ asset('images/dragon.png') }}" alt="Dragon" class="h-10 md:h-12 w-auto object-contain" style="animation: navbarDragonFly 35s ease-in-out infinite;">
    </div>

    <style>
        @keyframes navbarDragonFly {
            0% { transform: translateX(-20vw) scaleX(1); opacity: 0; }
            5% { opacity: 1; }
            45% { transform: translateX(100vw) scaleX(1); opacity: 1; }
            50% { transform: translateX(100vw) scaleX(-1); opacity: 0; }
            55% { opacity: 1; }
            95% { transform: translateX(-20vw) scaleX(-1); opacity: 1; }
            100% { transform: translateX(-20vw) scaleX(1); opacity: 0; }
        }
    </style>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex items-center justify-between">
            
            <!-- Logo (Left) -->
            <div class="flex-shrink-0 flex items-center ">
                <a href="{{ url('/') }}" class="flex items-center gap-2 group">
                    <div class="w-10 h-10 bg-[#A61919] rounded-full flex items-center justify-center border-2 border-[#D4AF37] group-hover:scale-105 transition-transform duration-300">
                        <span class="text-[#D4AF37] font-serif font-bold text-xl" style="line-height: 1; transform: translateY(-1px);">清</span>
                    </div>
                    <span class="font-serif text-[#F7F2E8] text-xl font-bold tracking-widest hidden sm:block">TAM THANH</span>
                </a>
            </div>

            <!-- Desktop Navigation (Center) -->
            <div class="hidden md:flex items-center justify-center flex-shrink-0">
                <nav class="flex items-center gap-6 lg:gap-12">
                    <a href="{{ url('/') }}" class="px-2 text-[#F7F2E8] hover:text-[#D4AF37] font-medium text-sm tracking-wide uppercase transition-colors whitespace-nowrap">Trang chủ</a>
                    <a href="{{ route('customer.menu.index') }}" class="px-2 text-[#F7F2E8] hover:text-[#D4AF37] font-medium text-sm tracking-wide uppercase transition-colors whitespace-nowrap">Thực đơn</a>
                    <a href="{{ url('/#about') }}" class="px-2 text-[#F7F2E8] hover:text-[#D4AF37] font-medium text-sm tracking-wide uppercase transition-colors whitespace-nowrap">Giới thiệu</a>
                    <a href="{{ url('/#gallery') }}" class="px-2 text-[#F7F2E8] hover:text-[#D4AF37] font-medium text-sm tracking-wide uppercase transition-colors whitespace-nowrap">Không gian</a>
                </nav>
            </div>
                
            <!-- Action Buttons (Booking & Profile) (Right) -->
            <div class="hidden md:flex items-center justify-end flex-shrink-0">
                <div class="flex items-center gap-2 lg:gap-4 border-l border-[#333] pl-4 lg:pl-6">
                    <a href="{{ route('customer.menu.index') . '?type=takeaway' }}" class="px-4 py-2 bg-transparent text-[#D4AF37] border border-[#D4AF37] hover:bg-[#D4AF37] hover:text-[#0D0D0D] font-bold text-sm tracking-wide uppercase rounded transition-all duration-300 whitespace-nowrap">
                        Mua Đem Về
                    </a>
                    
                    <a href="{{ route('customer.reservations.create') }}" class="px-6 py-2 bg-[#A61919] hover:bg-[#7A0F0F] text-[#F7F2E8] font-bold text-sm tracking-wide uppercase rounded transition-all duration-300 border border-[#D4AF37]/30 hover:border-[#D4AF37] whitespace-nowrap">
                        Đặt Bàn
                    </a>
                    
                    @auth
                        <div class="relative flex-shrink-0" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" class="text-[#D4AF37] hover:text-white transition-colors focus:outline-none flex items-center gap-2 p-2 rounded-full hover:bg-[#1a1a1a]" title="Tài khoản">
                                <span class="text-sm font-medium hidden lg:block whitespace-nowrap truncate max-w-[150px]">{{ auth()->user()->display_name ?: auth()->user()->name }}</span>
                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </button>
                            
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-48 bg-[#0D0D0D] border border-[#D4AF37]/30 rounded-md shadow-lg py-1 z-50"
                                 style="display: none;">
                                 
                                <!-- Role specific link -->
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-[#F7F2E8] hover:bg-[#A61919] hover:text-white transition-colors">Bảng điều khiển</a>
                                @elseif(auth()->user()->role === 'chef')
                                    <a href="{{ route('chef.kitchen.index') }}" class="block px-4 py-2 text-sm text-[#F7F2E8] hover:bg-[#A61919] hover:text-white transition-colors">Màn hình Bếp</a>
                                @elseif(auth()->user()->role === 'staff')
                                    <a href="{{ route('staff.reservations.index') }}" class="block px-4 py-2 text-sm text-[#F7F2E8] hover:bg-[#A61919] hover:text-white transition-colors">Lịch đặt bàn</a>
                                @else
                                    <a href="{{ route('customer.reservations.index') }}" class="block px-4 py-2 text-sm text-[#F7F2E8] hover:bg-[#A61919] hover:text-white transition-colors">Lịch sử đặt bàn</a>
                                @endif
                                
                                <!-- Profile -->
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-[#F7F2E8] hover:bg-[#A61919] hover:text-white transition-colors">Hồ sơ cá nhân</a>
                                
                                <div class="border-t border-[#333] my-1"></div>
                                
                                <!-- Logout -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-[#F7F2E8] hover:bg-[#A61919] hover:text-white transition-colors">
                                        Đăng xuất
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth
                    @guest
                        <a href="{{ route('login') }}" class="text-[#D4AF37] hover:text-white transition-colors focus:outline-none flex items-center gap-2 p-2 rounded-full hover:bg-[#1a1a1a]" title="Đăng nhập">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        </a>
                    @endguest
                </div>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="text-[#F7F2E8] hover:text-[#D4AF37] focus:outline-none">
                    <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden absolute top-full left-0 w-full bg-[#0D0D0D] border-t border-[#333] shadow-xl" style="display: none;">
        <div class="px-4 pt-2 pb-6 space-y-1">
            <a href="{{ url('/') }}" class="block px-3 py-3 text-[#F7F2E8] hover:text-[#D4AF37] hover:bg-[#1a1a1a] rounded-md font-medium text-base uppercase border-b border-[#222]">Trang chủ</a>
            <a href="{{ route('customer.menu.index') }}" class="block px-3 py-3 text-[#F7F2E8] hover:text-[#D4AF37] hover:bg-[#1a1a1a] rounded-md font-medium text-base uppercase border-b border-[#222]">Thực đơn</a>
            <a href="{{ url('/#about') }}" class="block px-3 py-3 text-[#F7F2E8] hover:text-[#D4AF37] hover:bg-[#1a1a1a] rounded-md font-medium text-base uppercase border-b border-[#222]">Giới thiệu</a>
            <a href="{{ url('/#gallery') }}" class="block px-3 py-3 text-[#F7F2E8] hover:text-[#D4AF37] hover:bg-[#1a1a1a] rounded-md font-medium text-base uppercase border-b border-[#222]">Không gian</a>
            
            <div class="mt-4 flex flex-col gap-3">
                <a href="{{ route('customer.menu.index') . '?type=takeaway' }}" class="block text-center px-4 py-3 bg-transparent text-[#D4AF37] font-bold text-base uppercase rounded-md border border-[#D4AF37]">
                    Mua Đem Về
                </a>
                <a href="{{ route('customer.reservations.create') }}" class="block text-center px-4 py-3 bg-[#A61919] text-[#F7F2E8] font-bold text-base uppercase rounded-md border border-[#D4AF37]/30">
                    Đặt Bàn Ngay
                </a>
            </div>
            
            @auth
                <div class="border-t border-[#222] mt-2 pt-2">
                    <div class="px-4 py-2 text-sm text-gray-400">
                        {{ auth()->user()->name }}
                    </div>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-[#F7F2E8] hover:text-[#D4AF37] text-base uppercase">
                            Bảng điều khiển
                        </a>
                    @elseif(auth()->user()->role === 'chef')
                                    <a href="{{ route('chef.kitchen.index') }}" class="block px-4 py-2 text-sm text-[#F7F2E8] hover:bg-[#A61919] hover:text-white transition-colors">Màn hình Bếp</a>
                                @elseif(auth()->user()->role === 'staff')
                        <a href="{{ route('staff.reservations.index') }}" class="block px-4 py-2 text-[#F7F2E8] hover:text-[#D4AF37] text-base uppercase">
                            Lịch đặt bàn
                        </a>
                    @else
                        <a href="{{ route('customer.reservations.index') }}" class="block px-4 py-2 text-[#F7F2E8] hover:text-[#D4AF37] text-base uppercase">
                            Lịch sử đặt bàn
                        </a>
                    @endif
                    
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-[#F7F2E8] hover:text-[#D4AF37] text-base uppercase">
                        Hồ sơ cá nhân
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-2 text-[#F7F2E8] hover:text-[#D4AF37] text-base uppercase">
                            Đăng xuất
                        </button>
                    </form>
                </div>
            @endauth
            @guest
                <div class="border-t border-[#222] mt-4 pt-4">
                    <a href="{{ route('login') }}" class="block text-center px-4 py-3 bg-[#1a1a1a] text-[#F7F2E8] font-bold text-base uppercase rounded-md border border-[#333]">
                        Đăng nhập
                    </a>
                </div>
            @endguest
        </div>
    </div>
</header>

