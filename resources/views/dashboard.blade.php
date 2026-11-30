<x-app-layout>


    <!-- Toast Notification -->
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" 
         x-show="show" 
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100 transform translate-x-0"
         x-transition:leave-end="opacity-0 transform translate-x-full"
         class="fixed top-20 right-6 bg-white text-green-700 px-6 py-3 rounded shadow-xl border-l-4 border-green-500 z-50 flex items-center gap-3"
         style="display: none;">
        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span class="font-medium font-serif tracking-wider">Đăng nhập thành công!</span>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Phân quyền Customer/User -->
            @if(auth()->check() && auth()->user()->role === 'user')
            <div class="bg-white overflow-hidden shadow-xl border border-[#D4AF37]/30 rounded-lg mb-6 flex flex-col md:flex-row">
                <div class="md:w-1/3 relative min-h-[250px]">
                    <img src="https://images.unsplash.com/photo-1563245372-f21724e3856d?q=80&w=1000&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover" alt="Dim Sum">
                    <div class="absolute inset-0 bg-gradient-to-t md:bg-gradient-to-r from-[#0D0D0D]/80 to-transparent"></div>
                </div>
                <div class="md:w-2/3 p-10 flex flex-col justify-center bg-white relative">
                    <!-- Subtle corner decoration -->
                    <div class="absolute top-0 right-0 w-16 h-16 border-t border-r border-[#D4AF37] m-4 opacity-30 pointer-events-none"></div>
                    <div class="absolute bottom-0 left-0 w-16 h-16 border-b border-l border-[#D4AF37] m-4 opacity-30 pointer-events-none"></div>

                    <h3 class="font-serif text-3xl font-bold mb-4 text-[#A61919]">Xin chào, {{ auth()->user()->name }}!</h3>
                    <p class="text-gray-700 text-lg mb-8 leading-relaxed font-light">Chào mừng quý khách quay trở lại với <span class="font-serif font-bold text-[#D4AF37]">Tam Thanh</span>. Chúng tôi rất hân hạnh được tiếp tục đồng hành cùng quý khách trong hành trình khám phá tinh hoa ẩm thực Trung Hoa. Thực đơn hôm nay đã sẵn sàng những món ăn tuyệt hảo nhất.</p>
                    <div>
                        <a href="{{ route('customer.menu.index') }}" class="inline-flex items-center justify-center px-8 py-3 bg-[#A61919] border border-[#A61919] text-[#F7F2E8] font-bold text-sm tracking-widest hover:bg-[#7A0F0F] rounded shadow-lg transition-colors duration-300 uppercase">
                            Khám Phá Thực Đơn
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Phân quyền Admin -->
            @if(auth()->check() && auth()->user()->role === 'admin')
            
            <!-- Thống kê tổng quan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm flex items-center gap-4">
                    <div class="p-4 bg-gray-50 text-[#A61919] rounded-full">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold uppercase tracking-wider text-gray-500">Đơn đặt bàn hôm nay</p>
                        <p class="font-serif text-3xl font-bold text-[#0D0D0D]">{{ $todayReservations }}</p>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm flex items-center gap-4">
                    <div class="p-4 bg-gray-50 text-[#A61919] rounded-full">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold uppercase tracking-wider text-gray-500">Món ăn phục vụ</p>
                        <p class="font-serif text-3xl font-bold text-[#0D0D0D]">{{ $activeProducts }}</p>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm flex items-center gap-4">
                    <div class="p-4 bg-gray-50 text-[#A61919] rounded-full">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold uppercase tracking-wider text-gray-500">Doanh thu thực tế</p>
                        <p class="font-serif text-2xl font-bold text-[#0D0D0D]">{{ number_format($estimatedRevenue, 0, ',', '.') }} ₫</p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm border border-gray-200 rounded-lg">
                <div class="p-8 text-[#0D0D0D]">
                    <h3 class="font-serif text-2xl font-bold mb-6 text-[#A61919]">Lối tắt Quản lý</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <a href="{{ route('products.index') }}" class="group block p-6 bg-gray-50 border border-gray-200 rounded-lg hover:bg-white hover:border-[#A61919]/30 hover:shadow-md active:border-[#A61919] transition duration-200">
                            <h5 class="mb-2 font-serif text-xl font-bold tracking-tight text-[#0D0D0D] group-hover:text-[#A61919] group-active:text-[#A61919] group-focus:text-[#A61919] transition-colors duration-200">Quản lý Thực đơn</h5>
                            <p class="font-normal text-gray-500 text-sm">Xem danh sách, sửa và xóa món ăn.</p>
                        </a>
                        <a href="{{ route('products.create') }}" class="group block p-6 bg-gray-50 border border-gray-200 rounded-lg hover:bg-white hover:border-[#A61919]/30 hover:shadow-md active:border-[#A61919] transition duration-200">
                            <h5 class="mb-2 font-serif text-xl font-bold tracking-tight text-[#0D0D0D] group-hover:text-[#A61919] group-active:text-[#A61919] group-focus:text-[#A61919] transition-colors duration-200">Thêm Món ăn</h5>
                            <p class="font-normal text-gray-500 text-sm">Thêm một món ăn mới vào nhà hàng.</p>
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="group block p-6 bg-gray-50 border border-gray-200 rounded-lg hover:bg-white hover:border-[#A61919]/30 hover:shadow-md active:border-[#A61919] transition duration-200">
                            <h5 class="mb-2 font-serif text-xl font-bold tracking-tight text-[#0D0D0D] group-hover:text-[#A61919] group-active:text-[#A61919] group-focus:text-[#A61919] transition-colors duration-200">Quản lý Hoá đơn</h5>
                            <p class="font-normal text-gray-500 text-sm">Xem danh sách, in hóa đơn và thống kê doanh thu.</p>
                        </a>
                        <a href="{{ route('admin.reports.monthly') }}" class="group block p-6 bg-gray-50 border border-gray-200 rounded-lg hover:bg-white hover:border-[#A61919]/30 hover:shadow-md active:border-[#A61919] transition duration-200">
                            <h5 class="mb-2 font-serif text-xl font-bold tracking-tight text-[#0D0D0D] group-hover:text-[#A61919] group-active:text-[#A61919] group-focus:text-[#A61919] transition-colors duration-200">Báo cáo Tháng</h5>
                            <p class="font-normal text-gray-500 text-sm">Tổng hợp bàn hoàn thành, đơn bếp nấu & xuất file Excel.</p>
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Phân quyền Staff -->
            @if(auth()->check() && auth()->user()->role === 'staff')
            
            <div class="bg-white p-8 rounded-lg border border-gray-200 shadow-sm mb-6">
                <h3 class="font-serif text-2xl font-bold text-[#A61919] mb-2">Xin chào, {{ auth()->user()->name }}!</h3>
                <p class="text-gray-600 mb-8">Chúc bạn một ngày làm việc hiệu quả. Tổng quan ca làm việc hôm nay:</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 flex items-center gap-4">
                        <div class="p-4 bg-white text-[#A61919] shadow-sm rounded-full">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold uppercase tracking-wider text-gray-500">Bàn có khách hôm nay</p>
                            <p class="font-serif text-3xl font-extrabold text-[#0D0D0D]">{{ $activeReservationsStaff }}</p>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 flex items-center gap-4">
                        <div class="p-4 bg-white text-[#A61919] shadow-sm rounded-full">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold uppercase tracking-wider text-gray-500">Món ăn cần chuẩn bị</p>
                            <p class="font-serif text-3xl font-extrabold text-[#0D0D0D]">{{ $dishesToPrepare }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8">
                    <a href="{{ route('staff.reservations.index') }}" class="inline-flex items-center px-6 py-2 bg-[#A61919] text-[#F7F2E8] font-bold text-sm tracking-widest hover:bg-[#7A0F0F] rounded transition-colors duration-300">
                        Quản lý lịch đặt bàn
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
