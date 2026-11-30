@extends('layouts.app')

@section('title', 'Báo cáo thống kê tháng ' . $month . '/' . $year . ' - Nhà hàng Tam Thanh')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    <!-- Header & Action Bar -->
    <div class="bg-white rounded-xl shadow-sm border border-[#D4AF37]/30 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-gray-500 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#A61919] transition">Bảng điều khiển</a>
                    <span>/</span>
                    <span class="text-gray-700 font-medium">Báo cáo tháng</span>
                </div>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#0D0D0D] flex items-center gap-3">
                    <span class="w-2.5 h-8 bg-[#A61919] rounded-full inline-block"></span>
                    Báo Cáo Tổng Hợp Tháng {{ sprintf('%02d', $month) }}/{{ $year }}
                </h1>
                <p class="text-sm text-gray-600 mt-1">
                    Tổng hợp chéo dữ liệu bàn nhân viên đã xác nhận hoàn thành và các đơn bếp đã nấu xong.
                </p>
            </div>

            <!-- Toolbar: Bộ lọc tháng/năm & Nút xuất Excel -->
            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" action="{{ route('admin.reports.monthly') }}" class="flex items-center gap-2">
                    <div class="relative">
                        <select name="period" onchange="this.form.submit()" class="text-sm rounded-lg border-gray-300 focus:border-[#A61919] focus:ring focus:ring-[#A61919]/20 shadow-sm pr-8 py-2 font-medium text-gray-800 bg-gray-50 hover:bg-white transition cursor-pointer">
                            @foreach($availableMonths as $m)
                                <option value="{{ $m['value'] }}" {{ ($m['month'] == $month && $m['year'] == $year) ? 'selected' : '' }}>
                                    {{ $m['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <noscript>
                        <button type="submit" class="px-3 py-2 bg-gray-800 text-white text-xs font-semibold rounded-lg hover:bg-gray-700">Lọc</button>
                    </noscript>
                </form>

                <!-- Nút xuất Excel -->
                <a href="{{ route('admin.reports.monthly.export', ['month' => $month, 'year' => $year]) }}" 
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#107C41] hover:bg-[#0b5c30] text-white font-medium text-sm rounded-lg shadow-sm hover:shadow transition duration-200">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2zM12.8 17.5l-1.5-2.6-1.5 2.6H8.2l2.3-3.6-2.2-3.4h1.7l1.3 2.4 1.3-2.4h1.7l-2.2 3.4 2.3 3.6h-1.8zM14 8V3.5L18.5 8H14z"/>
                    </svg>
                    <span>Xuất file Excel</span>
                </a>

                <!-- Nút In báo cáo -->
                <button type="button" onclick="window.print()" 
                        class="inline-flex items-center gap-1.5 px-3 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span class="hidden sm:inline">In</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 4 Khối KPI Thống Kê Tổng Quan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- KPI 1: Bàn hoàn thành (Nhân viên) -->
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm relative overflow-hidden group hover:border-[#A61919]/40 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Bàn NV Hoàn Thành</p>
                    <p class="font-serif text-3xl font-extrabold text-[#A61919] mt-1">{{ number_format($totalCompletedTables) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Phục vụ {{ number_format($totalGuestsServed) }} lượt khách</p>
                </div>
                <div class="w-12 h-12 bg-red-50 text-[#A61919] rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                <span>Bộ phận: <strong>Nhân viên</strong></span>
                <span class="text-green-600 font-semibold">Đã xác nhận</span>
            </div>
        </div>

        <!-- KPI 2: Đơn bếp đã nấu xong (Bếp) -->
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm relative overflow-hidden group hover:border-[#D4AF37] transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Đơn Bếp Đã Nấu</p>
                    <p class="font-serif text-3xl font-extrabold text-[#D4AF37] mt-1">{{ number_format($totalCompletedOrders) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Đơn hoàn thành chế biến</p>
                </div>
                <div class="w-12 h-12 bg-amber-50 text-[#D4AF37] rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                <span>Bộ phận: <strong>Bếp / KDS</strong></span>
                <span class="text-amber-600 font-semibold">Đã ra món</span>
            </div>
        </div>

        <!-- KPI 3: Tổng số món đã nấu -->
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm relative overflow-hidden group hover:border-blue-400 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Tổng Món Chế Biến</p>
                    <p class="font-serif text-3xl font-extrabold text-blue-600 mt-1">{{ number_format($totalDishesCooked) }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ count($cookedDishesSummary) }} loại món ăn khác nhau</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                <span>Sản lượng bếp nấu</span>
                <span class="text-blue-600 font-semibold">Chi tiết theo món</span>
            </div>
        </div>

        <!-- KPI 4: Tổng doanh thu hoàn tất -->
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm relative overflow-hidden group hover:border-green-400 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Tổng Tiền Hoàn Tất</p>
                    <p class="font-serif text-2xl lg:text-3xl font-extrabold text-emerald-700 mt-1">{{ number_format($totalKitchenRevenue, 0, ',', '.') }} <span class="text-base font-sans font-bold">₫</span></p>
                    <p class="text-xs text-gray-500 mt-1">Tính trên {{ $totalCompletedOrders }} đơn hoàn thành</p>
                </div>
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                <span>Giá trị thực thu</span>
                <span class="text-emerald-600 font-semibold">Doanh thu tháng</span>
            </div>
        </div>
    </div>

    <!-- BẢNG 1: THỐNG KÊ CÁC BÀN NHÂN VIÊN ĐÃ XÁC NHẬN HOÀN THÀNH -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-5 border-b border-gray-200 bg-gradient-to-r from-red-50/50 to-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-[#A61919] text-white">BẢNG 1</span>
                    <h2 class="font-serif text-lg sm:text-xl font-bold text-gray-900">
                        Danh Sách Bàn Nhân Viên Đã Xác Nhận Hoàn Thành
                    </h2>
                </div>
                <p class="text-xs text-gray-500 mt-1">
                    Dữ liệu các lượt đặt bàn có trạng thái <span class="font-semibold text-emerald-700">completed</span> trong tháng {{ sprintf('%02d', $month) }}/{{ $year }}
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-gray-600 bg-white px-3 py-1.5 rounded-lg border border-gray-200 shadow-2xs">
                <span>Tổng cộng:</span>
                <span class="text-[#A61919] font-bold text-sm">{{ $totalCompletedTables }}</span> bàn
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider w-12">STT</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Mã đặt bàn</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Vị trí bàn</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Khách hàng</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Số khách</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Thời gian đặt</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Ghi chú</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Đơn hàng đi kèm</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-sm">
                    @forelse($completedReservations as $index => $res)
                        <tr class="hover:bg-gray-50/80 transition duration-150">
                            <td class="px-4 py-3.5 whitespace-nowrap text-center text-xs font-semibold text-gray-400">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap font-semibold text-gray-900">
                                <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-800 text-xs font-mono">#RES-{{ $res->id }}</span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-[#A61919]/10 text-[#A61919] border border-[#A61919]/20">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    {{ $res->table ? $res->table->name : ('Bàn #' . $res->table_id) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="font-medium text-gray-900">{{ $res->user ? ($res->user->display_name ?: $res->user->name) : 'Khách vãng lai' }}</div>
                                <div class="text-xs text-gray-500">{{ $res->user->phone ?? ($res->user->email ?? '—') }}</div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ $res->guest_count }} người
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-gray-600 text-xs">
                                {{ $res->reservation_time ? $res->reservation_time->format('d/m/Y H:i') : '—' }}
                            </td>
                            <td class="px-4 py-3.5 text-xs text-gray-500 max-w-xs truncate" title="{{ $res->note }}">
                                {{ $res->note ?: '—' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    Đã hoàn thành
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                @if($res->order)
                                    <div class="text-xs font-bold text-gray-900">#ORD-{{ $res->order->id }}</div>
                                    <div class="text-xs text-emerald-600 font-semibold">{{ number_format($res->order->total_amount, 0, ',', '.') }} ₫</div>
                                @else
                                    <span class="text-xs text-gray-400">Không có đơn</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p class="text-sm font-medium text-gray-600">Không có dữ liệu bàn hoàn thành trong tháng {{ sprintf('%02d', $month) }}/{{ $year }}</p>
                                <p class="text-xs text-gray-400 mt-1">Hãy chọn tháng khác từ danh sách phía trên.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($completedReservations->isNotEmpty())
                    <tfoot class="bg-gray-50 font-semibold text-gray-900 text-xs border-t-2 border-gray-200">
                        <tr>
                            <td colspan="4" class="px-4 py-3 text-right uppercase tracking-wider text-gray-600">Tổng cộng:</td>
                            <td class="px-4 py-3 text-center text-[#A61919] font-bold">{{ $totalGuestsServed }} khách</td>
                            <td colspan="4" class="px-4 py-3 text-gray-600">{{ $totalCompletedTables }} lượt bàn nhân viên xác nhận hoàn thành</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    <!-- BẢNG 2: THỐNG KÊ ĐƠN BẾP ĐÃ NẤU HOÀN THÀNH -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-5 border-b border-gray-200 bg-gradient-to-r from-amber-50/50 to-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-[#D4AF37] text-gray-900">BẢNG 2</span>
                    <h2 class="font-serif text-lg sm:text-xl font-bold text-gray-900">
                        Danh Sách Đơn Hàng Bếp Đã Nấu Hoàn Thành
                    </h2>
                </div>
                <p class="text-xs text-gray-500 mt-1">
                    Dữ liệu các đơn bếp đã nấu xong (<span class="font-semibold text-amber-700">status = completed</span>) trong tháng {{ sprintf('%02d', $month) }}/{{ $year }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-xs font-semibold text-gray-600 bg-white px-3 py-1.5 rounded-lg border border-gray-200 shadow-2xs">
                    <span>Tổng đơn:</span>
                    <span class="text-[#D4AF37] font-bold text-sm">{{ $totalCompletedOrders }}</span>
                </div>
                <div class="text-xs font-semibold text-gray-600 bg-white px-3 py-1.5 rounded-lg border border-gray-200 shadow-2xs">
                    <span>Tổng món nấu:</span>
                    <span class="text-blue-600 font-bold text-sm">{{ $totalDishesCooked }}</span>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 border-collapse">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-3 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider w-12">STT</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-24 whitespace-nowrap">Mã đơn</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-44 whitespace-nowrap">Bàn / Khách</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-28 whitespace-nowrap">Thời gian</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Chi tiết món ăn đã nấu</th>
                        <th class="px-3 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider w-24 whitespace-nowrap">Số món</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider w-32 whitespace-nowrap">Tổng tiền</th>
                        <th class="px-3 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider w-32 whitespace-nowrap">Trạng thái bếp</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100 text-sm">
                    @forelse($completedKitchenOrders as $index => $order)
                        @php
                            $orderTotalQty = $order->items->sum('quantity');
                        @endphp
                        <tr class="even:bg-gray-50/50 hover:bg-amber-50/30 transition duration-150">
                            <td class="px-3 py-3.5 whitespace-nowrap text-center text-xs font-semibold text-gray-400 align-middle">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-3 py-3.5 whitespace-nowrap font-semibold text-gray-900 align-middle">
                                <a href="{{ route('admin.orders.show', $order) }}" class="px-2.5 py-1 rounded bg-gray-100 hover:bg-[#A61919] hover:text-white transition text-gray-800 text-xs font-mono font-bold inline-block border border-gray-200">
                                    #ORD-{{ $order->id }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap align-middle">
                                <div class="flex items-center gap-1.5">
                                    @if($order->reservation && $order->reservation->table)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                            {{ $order->reservation->table->name }}
                                        </span>
                                        @if($order->reservation->guest_count)
                                            <span class="text-xs text-gray-500">({{ $order->reservation->guest_count }} người)</span>
                                        @endif
                                    @elseif($order->reservation)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                            Bàn #{{ $order->reservation->table_id }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                            Mang về
                                        </span>
                                    @endif
                                </div>
                                <div class="text-xs text-gray-500 font-normal mt-1">{{ $order->user ? ($order->user->display_name ?: $order->user->name) : 'Khách vãng lai' }}</div>
                            </td>
                            <td class="px-3 py-3.5 whitespace-nowrap align-middle">
                                <div class="text-xs font-medium text-gray-900">{{ $order->created_at->format('d/m/Y') }}</div>
                                <div class="text-[11px] text-gray-400 font-mono">{{ $order->created_at->format('H:i') }}</div>
                            </td>
                            <td class="px-4 py-3.5 align-middle">
                                <div class="flex flex-wrap items-center gap-1.5 py-1">
                                    @foreach($order->items as $item)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-white border border-gray-200 text-xs shadow-2xs whitespace-nowrap hover:border-[#A61919]/40 transition">
                                            <span class="font-medium text-gray-800">{{ $item->product ? $item->product->name : ('Món #' . $item->menu_item_id) }}</span>
                                            <span class="px-1.5 py-0.2 rounded bg-red-50 text-[#A61919] font-bold text-[10px] border border-red-200/60 leading-none">x{{ $item->quantity }}</span>
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-3 py-3.5 whitespace-nowrap text-center align-middle">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-bold text-xs border border-blue-200">
                                    {{ $orderTotalQty }} món
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right align-middle">
                                <span class="font-bold text-emerald-700 text-sm">
                                    {{ number_format($order->total_amount, 0, ',', '.') }} <span class="text-xs font-normal">₫</span>
                                </span>
                            </td>
                            <td class="px-3 py-3.5 whitespace-nowrap text-center align-middle">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Đã nấu xong
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                <p class="text-sm font-medium text-gray-600">Không có đơn bếp nào hoàn thành trong tháng {{ sprintf('%02d', $month) }}/{{ $year }}</p>
                                <p class="text-xs text-gray-400 mt-1">Hãy chọn tháng khác từ danh sách phía trên.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($completedKitchenOrders->isNotEmpty())
                    <tfoot class="bg-gray-50 font-semibold text-gray-900 text-xs border-t-2 border-gray-200">
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-right uppercase tracking-wider text-gray-600">Tổng cộng ({{ $totalCompletedOrders }} đơn):</td>
                            <td class="px-4 py-3 text-center text-blue-700 font-bold">{{ $totalDishesCooked }} món</td>
                            <td class="px-4 py-3 text-right text-emerald-700 font-extrabold text-sm">{{ number_format($totalKitchenRevenue, 0, ',', '.') }} ₫</td>
                            <td class="px-4 py-3 text-center text-amber-700">Hoàn tất</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    <!-- BẢNG PHỤ: TỔNG HỢP SỐ LƯỢNG TỪNG MÓN ĂN BẾP ĐÃ NẤU TRONG THÁNG -->
    @if(!empty($cookedDishesSummary))
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-5 border-b border-gray-200 bg-gray-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="font-serif text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#A61919]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Tổng Hợp Chi Tiết Số Lượng Từng Món Bếp Đã Chế Biến
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">Xếp hạng các món ăn được bếp nấu nhiều nhất trong tháng {{ sprintf('%02d', $month) }}/{{ $year }}</p>
            </div>
            <span class="text-xs font-semibold text-gray-500 bg-white px-2.5 py-1 rounded border border-gray-200">
                {{ count($cookedDishesSummary) }} món thực đơn
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-100/70 text-xs font-semibold text-gray-600 uppercase">
                    <tr>
                        <th class="px-4 py-2.5 text-center w-12">Hạng</th>
                        <th class="px-4 py-2.5 text-left">Tên món ăn</th>
                        <th class="px-4 py-2.5 text-center">Số lượng đã nấu</th>
                        <th class="px-4 py-2.5 text-right">Đơn giá niêm yết</th>
                        <th class="px-4 py-2.5 text-right">Tổng thành tiền ước tính</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @php $rank = 1; @endphp
                    @foreach($cookedDishesSummary as $dish)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                @if($rank === 1)
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-400 text-white font-bold text-xs shadow-xs">1</span>
                                @elseif($rank === 2)
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-gray-400 text-white font-bold text-xs shadow-xs">2</span>
                                @elseif($rank === 3)
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-600 text-white font-bold text-xs shadow-xs">3</span>
                                @else
                                    <span class="text-xs text-gray-500 font-medium">{{ $rank }}</span>
                                @endif
                                @php $rank++; @endphp
                            </td>
                            <td class="px-4 py-3 font-semibold text-gray-900">
                                {{ $dish['name'] }}
                            </td>
                            <td class="px-4 py-3 text-center font-bold text-blue-600">
                                <span class="px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200">
                                    {{ $dish['total_quantity'] }} phần
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right text-gray-600">
                                {{ number_format($dish['price'], 0, ',', '.') }} ₫
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-emerald-700">
                                {{ number_format($dish['total_amount'], 0, ',', '.') }} ₫
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
@endsection
