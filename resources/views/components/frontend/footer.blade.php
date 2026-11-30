<footer class="bg-[#0D0D0D] text-[#F7F2E8] pt-16 pb-8 border-t-4 border-[#A61919]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            
            <!-- Brand -->
            <div>
                <a href="{{ url('/') }}" class="flex items-center gap-2 mb-6 group">
                    <div class="w-12 h-12 bg-[#A61919] rounded-full flex items-center justify-center border-2 border-[#D4AF37] group-hover:scale-105 transition-transform duration-300">
                        <span class="text-[#D4AF37] font-serif font-bold text-2xl" style="line-height: 1; transform: translateY(-1px);">清</span>
                    </div>
                    <span class="font-serif text-[#F7F2E8] text-2xl font-bold tracking-widest group-hover:text-[#D4AF37] transition-colors">TAM THANH</span>
                </a>
                <p class="text-sm text-gray-400 mb-6 leading-relaxed">
                    Trải nghiệm tinh hoa ẩm thực Trung Hoa đích thực trong không gian sang trọng, hiện đại. Chúng tôi mang đến những món ăn không chỉ là hương vị mà còn là tác phẩm nghệ thuật.
                </p>
                <!-- Social -->
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-[#1a1a1a] flex items-center justify-center text-[#D4AF37] hover:bg-[#A61919] hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-[#1a1a1a] flex items-center justify-center text-[#D4AF37] hover:bg-[#A61919] hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-[#1a1a1a] flex items-center justify-center text-[#D4AF37] hover:bg-[#A61919] hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Links -->
            <div>
                <h4 class="font-serif text-xl font-semibold mb-6 text-white">Khám phá</h4>
                <ul class="space-y-3">
                    <li><a href="{{ url('/') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors">Trang chủ</a></li>
                    <li><a href="{{ route('customer.menu.index') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors">Thực đơn</a></li>
                    <li><a href="{{ url('/#about') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors">Về chúng tôi</a></li>
                    <li><a href="{{ url('/#gallery') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors">Không gian</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="font-serif text-xl font-semibold mb-6 text-white">Liên hệ</h4>
                <ul class="space-y-4 text-gray-400 text-sm">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#D4AF37] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>123 Đường Nguyễn Du, Quận 1, TP. Hồ Chí Minh</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-[#D4AF37] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span>Hotline: (028) 3838 9999</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-[#D4AF37] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span>Email: contact@tamthanh.vn</span>
                    </li>
                </ul>
            </div>

            <!-- Hours -->
            <div>
                <h4 class="font-serif text-xl font-semibold mb-6 text-white">Giờ mở cửa</h4>
                <ul class="space-y-3 text-gray-400 text-sm">
                    <li class="flex justify-between border-b border-[#222] pb-2">
                        <span>Thứ 2 - Thứ 6</span>
                        <span class="text-[#D4AF37]">10:00 - 22:30</span>
                    </li>
                    <li class="flex justify-between border-b border-[#222] pb-2">
                        <span>Thứ 7 - Chủ nhật</span>
                        <span class="text-[#D4AF37]">09:00 - 23:00</span>
                    </li>
                    <li class="flex justify-between pb-2">
                        <span>Ngày Lễ</span>
                        <span class="text-[#D4AF37]">10:00 - 23:30</span>
                    </li>
                </ul>
                <div class="mt-6">
                    <a href="{{ route('customer.reservations.create') }}" class="inline-block w-full text-center px-4 py-2 bg-transparent border border-[#D4AF37] text-[#D4AF37] hover:bg-[#D4AF37] hover:text-black font-semibold rounded transition-colors duration-300">
                        ĐẶT BÀN NGAY
                    </a>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="border-t border-[#222] pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} Tam Thanh Restaurant. All rights reserved.</p>
            <div class="flex gap-4">
                <a href="#" class="hover:text-white transition-colors">Chính sách bảo mật</a>
                <span>|</span>
                <a href="#" class="hover:text-white transition-colors">Điều khoản dịch vụ</a>
            </div>
        </div>
    </div>
</footer>
