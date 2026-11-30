@extends('layouts.app')
@section('title', 'Quản lý Hóa đơn & Thanh toán')
@section('content')
<div class="max-w-[1440px] mx-auto py-6 px-4 sm:px-6 lg:px-8">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Quản lý Hóa đơn & Đối soát</h1>
            <p class="text-sm text-gray-500 mt-1">Xác nhận thanh toán online qua MoMo và tạo đơn tại quầy</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('staff.orders.create') }}" class="inline-flex items-center gap-2 bg-[#A61919] hover:bg-[#7A0F0F] text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-md transition">
                <i class="fas fa-plus-circle"></i> + Tạo Hóa Đơn Tại Quầy
            </a>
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
                <a href="{{ route('staff.orders.index', ['payment_status' => 'all', 'search' => $search]) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 {{ $status === 'all' ? 'bg-[#0D0D0D] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Tất cả
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'all' ? 'bg-gray-700 text-white' : 'bg-gray-200 text-gray-800' }}">{{ $counts['all'] }}</span>
                </a>

                <a href="{{ route('staff.orders.index', ['payment_status' => 'pending_confirmation', 'search' => $search]) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 {{ $status === 'pending_confirmation' ? 'bg-amber-600 text-white' : 'bg-amber-50 text-amber-900 border border-amber-200 hover:bg-amber-100' }}">
                    <i class="fas fa-clock text-xs"></i> Chờ xác nhận
                    @if($counts['pending_confirmation'] > 0)
                        <span class="px-2 py-0.5 rounded-full text-xs bg-red-600 text-white font-black animate-pulse">{{ $counts['pending_confirmation'] }}</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-xs bg-amber-200 text-amber-900">0</span>
                    @endif
                </a>

                <a href="{{ route('staff.orders.index', ['payment_status' => 'unpaid', 'search' => $search]) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 {{ $status === 'unpaid' ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Chưa thanh toán
                    <span class="px-2 py-0.5 rounded-full text-xs bg-gray-200 text-gray-800">{{ $counts['unpaid'] }}</span>
                </a>

                <a href="{{ route('staff.orders.index', ['payment_status' => 'paid', 'search' => $search]) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 {{ $status === 'paid' ? 'bg-green-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Đã thanh toán
                    <span class="px-2 py-0.5 rounded-full text-xs bg-gray-200 text-gray-800">{{ $counts['paid'] }}</span>
                </a>
            </div>

            <!-- Search -->
            <form method="GET" action="{{ route('staff.orders.index') }}" class="w-full md:w-72 flex items-center gap-2">
                <input type="hidden" name="payment_status" value="{{ $status }}">
                <div class="relative w-full">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Tìm mã HĐ, mã MoMo, khách..." 
                           class="w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-[#A61919] focus:border-[#A61919]">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-search text-xs"></i>
                    </div>
                </div>
                @if($search)
                    <a href="{{ route('staff.orders.index', ['payment_status' => $status]) }}" class="text-xs text-gray-500 hover:text-gray-700">Xóa</a>
                @endif
            </form>

        </div>
    </div>

    <!-- Table -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Mã HĐ</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-[#A61919] uppercase tracking-wider">Mã đối soát MoMo</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Khách hàng & Bàn</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tổng tiền</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Trạng thái TT</th>
                        <th class="px-4 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Xác nhận bởi</th>
                        <th class="px-4 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider whitespace-nowrap">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 transition {{ $order->payment_status === 'pending_confirmation' ? 'bg-amber-50/40' : '' }}">
                        <td class="px-4 py-3.5 whitespace-nowrap text-sm font-bold text-gray-900">
                            #HD{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                            <div class="text-[11px] text-gray-400 font-normal">{{ $order->created_at->format('d/m H:i') }}</div>
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span class="px-2.5 py-1 bg-red-50 text-[#A61919] border border-red-200 rounded font-mono font-black text-xs tracking-wider inline-flex items-center gap-1">
                                <i class="fas fa-barcode text-xs"></i> {{ $order->formatted_payment_code }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">{{ $order->user->name ?? 'Khách vãng lai' }}</div>
                            <div class="text-xs text-gray-500">
                                @if($order->reservation && $order->reservation->table_id)
                                    <span class="text-blue-700 font-medium">Bàn #{{ $order->reservation->table_id }}</span>
                                @else
                                    <span class="text-orange-700 font-medium">Mua đem về</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-sm font-black text-gray-900">
                            {{ number_format($order->total_amount, 0, ',', '.') }} đ
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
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
                        <td class="px-4 py-3.5 whitespace-nowrap text-xs text-gray-600">
                            @if($order->confirmedByUser)
                                <div class="font-bold text-gray-800">{{ $order->confirmedByUser->display_name ?: $order->confirmedByUser->name }}</div>
                                <div class="text-[11px] text-gray-400">{{ $order->confirmed_at ? $order->confirmed_at->format('d/m H:i') : '' }}</div>
                            @else
                                <span class="text-gray-400 italic">Chưa xác nhận</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-right">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                @if($order->payment_status !== 'paid')
                                    <!-- Quick confirm button -->
                                    <form action="{{ route('staff.orders.confirm-payment', $order->id) }}" method="POST" class="inline m-0 p-0" onsubmit="return confirm('Khớp mã đối soát {{ $order->formatted_payment_code }} và số tiền {{ number_format($order->total_amount, 0, ',', '.') }} đ?\nXác nhận đã nhận được tiền?')">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 bg-green-600 hover:bg-green-700 text-white px-2.5 py-1.5 rounded-lg text-xs font-bold shadow-sm transition">
                                            <i class="fas fa-check"></i> Xác nhận
                                        </button>
                                    </form>

                                    <!-- Reject button -->
                                    <button type="button" onclick="openRejectModal({{ $order->id }}, '{{ $order->formatted_payment_code }}')" class="inline-flex items-center gap-1 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 px-2.5 py-1.5 rounded-lg text-xs font-bold transition">
                                        <i class="fas fa-times"></i> Từ chối
                                    </button>
                                @endif

                                <a href="{{ route('staff.orders.show', $order) }}" class="inline-flex items-center gap-1 text-gray-700 hover:text-black bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg text-xs font-bold transition">
                                    <i class="fas fa-eye"></i> Chi tiết
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-receipt text-4xl mb-3 opacity-40"></i>
                            <p class="text-sm">Không tìm thấy hoá đơn nào phù hợp.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>

</div>

<!-- Modal Từ Chối Xác Nhận -->
<div id="rejectModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden">
    <div class="bg-white rounded-2xl max-w-md w-full mx-4 shadow-2xl border border-gray-200 overflow-hidden" onclick="event.stopPropagation()">
        <form id="rejectForm" method="POST" action="">
            @csrf
            <div class="p-6">
                <div class="flex items-center gap-3 text-red-600 mb-4">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">Từ Chối Thanh Toán</h3>
                        <p id="rejectModalSubtitle" class="text-xs text-gray-500"></p>
                    </div>
                </div>
                <div class="space-y-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-700">Lý do từ chối:</label>
                    <textarea name="reason" rows="3" class="w-full text-sm border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500" placeholder="Ví dụ: Chưa thấy thông báo tiền về, nội dung chuyển khoản sai mã, số tiền không khớp..."></textarea>
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-xs font-bold transition">Hủy bỏ</button>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-bold transition">Xác Nhận Từ Chối</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRejectModal(orderId, code) {
        var form = document.getElementById('rejectForm');
        form.action = '/staff/orders/' + orderId + '/reject-payment';
        document.getElementById('rejectModalSubtitle').innerText = 'Đơn #' + orderId + ' - Mã đối soát: ' + code;
        document.getElementById('rejectModal').classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }
</script>
@endsection
