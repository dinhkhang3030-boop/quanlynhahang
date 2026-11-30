@extends('layouts.app')
@section('title', 'Quản lý Hoá đơn')
@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Quản lý Hoá đơn & Thanh toán</h1>
            <p class="text-sm text-gray-500 mt-1">Theo dõi lịch sử hóa đơn, đối soát chuyển khoản MoMo và nhân viên xác nhận</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded shadow-sm flex items-center gap-3">
            <i class="fas fa-check-circle text-xl text-green-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded shadow-sm flex items-center gap-3">
            <i class="fas fa-exclamation-circle text-xl text-red-600"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Tabs & Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            
            <!-- Status Tabs -->
            <div class="flex flex-wrap gap-2 w-full md:w-auto">
                <a href="{{ route('admin.orders.index', ['payment_status' => 'all', 'search' => $search]) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 {{ $status === 'all' ? 'bg-[#0D0D0D] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Tất cả
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'all' ? 'bg-gray-700 text-white' : 'bg-gray-200 text-gray-800' }}">{{ $counts['all'] }}</span>
                </a>

                <a href="{{ route('admin.orders.index', ['payment_status' => 'pending_confirmation', 'search' => $search]) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 {{ $status === 'pending_confirmation' ? 'bg-amber-600 text-white' : 'bg-amber-50 text-amber-900 border border-amber-200 hover:bg-amber-100' }}">
                    <i class="fas fa-clock text-xs"></i> Chờ xác nhận
                    @if($counts['pending_confirmation'] > 0)
                        <span class="px-2 py-0.5 rounded-full text-xs bg-red-600 text-white font-black animate-pulse">{{ $counts['pending_confirmation'] }}</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-xs bg-amber-200 text-amber-900">0</span>
                    @endif
                </a>

                <a href="{{ route('admin.orders.index', ['payment_status' => 'unpaid', 'search' => $search]) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 {{ $status === 'unpaid' ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Chưa thanh toán
                    <span class="px-2 py-0.5 rounded-full text-xs bg-gray-200 text-gray-800">{{ $counts['unpaid'] }}</span>
                </a>

                <a href="{{ route('admin.orders.index', ['payment_status' => 'paid', 'search' => $search]) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 {{ $status === 'paid' ? 'bg-green-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Đã thanh toán
                    <span class="px-2 py-0.5 rounded-full text-xs bg-gray-200 text-gray-800">{{ $counts['paid'] }}</span>
                </a>
            </div>

            <!-- Search -->
            <form method="GET" action="{{ route('admin.orders.index') }}" class="w-full md:w-72 flex items-center gap-2">
                <input type="hidden" name="payment_status" value="{{ $status }}">
                <div class="relative w-full">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Tìm mã HĐ, mã MoMo, khách..." 
                           class="w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-[#A61919] focus:border-[#A61919]">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-search text-xs"></i>
                    </div>
                </div>
                @if($search)
                    <a href="{{ route('admin.orders.index', ['payment_status' => $status]) }}" class="text-xs text-gray-500 hover:text-gray-700">Xóa</a>
                @endif
            </form>

        </div>
    </div>

    <!-- Table -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Mã HĐ</th>
                    <th class="px-6 py-3.5 text-left text-xs font-bold text-[#A61919] uppercase tracking-wider">Mã đối soát</th>
                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Khách hàng & Bàn</th>
                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tổng tiền</th>
                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Thanh toán</th>
                    <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nhân viên xác nhận</th>
                    <th class="px-6 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50 transition {{ $order->payment_status === 'pending_confirmation' ? 'bg-amber-50/40' : '' }}">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                        #HD{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                        <div class="text-[11px] text-gray-400 font-normal">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2.5 py-1 bg-red-50 text-[#A61919] border border-red-200 rounded font-mono font-black text-xs tracking-wider inline-flex items-center gap-1">
                            {{ $order->formatted_payment_code }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-bold text-gray-900">{{ $order->user->name ?? 'Khách vãng lai' }}</div>
                        <div class="text-xs text-gray-500">
                            @if($order->reservation && $order->reservation->table_id)
                                <span class="text-blue-700 font-medium">Bàn #{{ $order->reservation->table_id }}</span>
                            @else
                                <span class="text-orange-700 font-medium">Mua đem về</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-gray-900">
                        {{ number_format($order->total_amount, 0, ',', '.') }} đ
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($order->payment_status === 'paid')
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1 mt-0.5"></i> Đã thanh toán
                            </span>
                        @elseif($order->payment_status === 'pending_confirmation')
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-amber-100 text-amber-900 animate-pulse border border-amber-300">
                                <i class="fas fa-clock mr-1 mt-0.5"></i> Chờ xác nhận
                            </span>
                        @elseif($order->payment_status === 'rejected')
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800" title="{{ $order->payment_note }}">
                                <i class="fas fa-times-circle mr-1 mt-0.5"></i> Bị từ chối
                            </span>
                        @else
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-gray-100 text-gray-700">
                                Chưa thanh toán
                            </span>
                        @endif
                        <div class="text-[11px] text-gray-400 mt-0.5">
                            {{ $order->payment_method === 'cash' ? 'Tiền mặt' : 'Online (MoMo)' }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-600">
                        @if($order->confirmedByUser)
                            <div class="font-bold text-gray-900 flex items-center gap-1.5">
                                <i class="fas fa-user-check text-green-600"></i>
                                <span>{{ $order->confirmedByUser->display_name ?: $order->confirmedByUser->name }}</span>
                                <span class="text-[10px] text-gray-400 uppercase font-mono">({{ $order->confirmedByUser->role }})</span>
                            </div>
                            <div class="text-[11px] text-gray-400 mt-0.5">{{ $order->confirmed_at ? $order->confirmed_at->format('d/m H:i') : '' }}</div>
                        @else
                            <span class="text-gray-400 italic">Chưa xác nhận</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-1">
                        @if($order->payment_status !== 'paid')
                            <!-- Backup confirm by admin -->
                            <form action="{{ route('admin.orders.confirm-payment', $order->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Quản trị viên xác nhận dự phòng cho đơn #{{ $order->id }}?')">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1 bg-green-600 hover:bg-green-700 text-white px-2.5 py-1.5 rounded-lg text-xs font-bold shadow-sm transition" title="Xác nhận dự phòng">
                                    <i class="fas fa-check"></i> Xác nhận
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-900 bg-indigo-50 px-3 py-1.5 rounded-lg text-xs font-bold transition">
                            Xem chi tiết
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                        Chưa có hoá đơn nào phù hợp.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>

</div>
@endsection
