<section class="py-24 bg-[#A61919] relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full border-[20px] border-[#D4AF37]"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full border-[20px] border-[#D4AF37]"></div>
    </div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-[#F7F2E8]">
        <h2 class="font-serif text-4xl md:text-5xl font-bold mb-6">Đặt Bàn Ngay Hôm Nay</h2>
        <p class="text-lg md:text-xl text-[#F7F2E8]/80 mb-10 max-w-2xl mx-auto">
            Đảm bảo một vị trí lý tưởng cho bữa tiệc của bạn cùng gia đình và đối tác tại Tam Thanh.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
            <a href="tel:02838389999" class="flex items-center gap-3 w-full sm:w-auto px-8 py-4 bg-transparent border-2 border-[#D4AF37] text-[#D4AF37] hover:bg-[#D4AF37] hover:text-[#A61919] font-bold uppercase tracking-wider rounded transition-all duration-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                (028) 3838 9999
            </a>
            
            <a href="{{ route('customer.reservations.create') }}" class="flex items-center gap-3 w-full sm:w-auto px-8 py-4 bg-[#D4AF37] border-2 border-[#D4AF37] text-[#A61919] hover:bg-white hover:border-white font-bold uppercase tracking-wider rounded shadow-xl transition-all duration-300">
                Đặt Bàn Trực Tuyến
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
        
        <p class="mt-8 text-sm text-[#F7F2E8]/60">
            * Vui lòng đặt bàn trước 2 giờ để chúng tôi có sự chuẩn bị tốt nhất.
        </p>
    </div>
</section>
