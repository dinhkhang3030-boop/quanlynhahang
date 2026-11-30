<section class="relative h-screen min-h-[600px] flex items-center justify-center overflow-hidden bg-[#0D0D0D]">
    <!-- Background Image -->
    <div class="absolute inset-0 w-full h-full">
        <!-- Using a placeholder luxury restaurant image -->
        <img src="https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?q=80&w=2070&auto=format&fit=crop" 
             alt="Luxury Chinese Restaurant" 
             class="w-full h-full object-cover object-center opacity-40">
        <!-- Dark Overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#0D0D0D]/80 via-[#0D0D0D]/50 to-[#0D0D0D]"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto mt-16">
        
        <!-- Marquee / Animated Welcome Text -->
        <div class="overflow-hidden mb-6 relative w-full h-12 flex justify-center items-center">
            <h2 class="text-[#D4AF37] font-serif text-2xl md:text-3xl tracking-[0.2em] font-medium absolute whitespace-nowrap animate-[slide-right_10s_linear_infinite]"
                style="animation: welcomeSlide 15s linear infinite;">
                XIN CHÀO QUÝ KHÁCH • 欢迎光临 • WELCOME
            </h2>
        </div>
        
        <h1 class="font-serif text-5xl md:text-7xl font-bold text-[#F7F2E8] mb-6 drop-shadow-lg uppercase leading-tight">
            Tinh Hoa Ẩm Thực <br/> <span class="text-[#A61919]">Trung Hoa</span>
        </h1>
        
        <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto mb-10 font-light leading-relaxed">
            Hành trình khám phá hương vị đích thực trong một không gian đương đại sang trọng, nơi mỗi món ăn là một tác phẩm nghệ thuật.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="{{ route('customer.menu.index') }}" class="w-full sm:w-auto px-8 py-3.5 bg-transparent border-2 border-[#D4AF37] text-[#D4AF37] hover:bg-[#D4AF37] hover:text-black font-bold uppercase tracking-wider rounded transition-all duration-300">
                Xem Thực Đơn
            </a>
            <a href="{{ route('customer.reservations.create') }}" class="w-full sm:w-auto px-8 py-3.5 bg-[#A61919] border-2 border-[#A61919] text-[#F7F2E8] hover:bg-[#7A0F0F] hover:border-[#7A0F0F] font-bold uppercase tracking-wider rounded shadow-lg transition-all duration-300">
                Đặt Bàn Ngay
            </a>
        </div>
    </div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-10 animate-bounce hidden md:block">
        <a href="#bestseller" class="text-[#D4AF37] hover:text-white transition-colors">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
        </a>
    </div>

    <style>
        @keyframes welcomeSlide {
            0% { transform: translateX(-100%); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateX(100%); opacity: 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            h2[style*="animation"] {
                animation: none !important;
                position: relative !important;
                transform: none !important;
                opacity: 1 !important;
            }
        }
    </style>
</section>
