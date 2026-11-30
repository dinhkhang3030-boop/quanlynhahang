@extends('layouts.app')
@section('title', 'Thời Khoá Biểu Nấu Ăn (7 Ngày)')

@section('content')
<div class="min-h-screen bg-[#F7F2E8] p-4 sm:p-6 lg:p-8">
    
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-6">
        <div>
            <h4 class="text-[#A61919] font-bold tracking-[0.2em] uppercase text-xs mb-2">Trang Đầu Bếp</h4>
            <h1 class="text-3xl font-serif font-bold text-[#0D0D0D]">Thời Khoá Biểu Nấu Ăn</h1>
            <div class="w-16 h-1 bg-[#D4AF37] mt-3"></div>
        </div>
        
        <!-- Date Navigator -->
        <div class="flex items-center gap-4 bg-white p-2 rounded-lg shadow-sm border border-[#D4AF37]/30">
            <a href="{{ route('chef.kitchen.index', ['start_date' => $startDate->copy()->subDays(7)->format('Y-m-d')]) }}" class="p-2 hover:bg-gray-100 rounded text-gray-600 transition">
                <i class="fas fa-chevron-left"></i> Tuần trước
            </a>
            <div class="px-4 font-bold text-[#0D0D0D]">
                {{ $startDate->format('d/m') }} - {{ $endDate->format('d/m/Y') }}
            </div>
            <a href="{{ route('chef.kitchen.index', ['start_date' => $startDate->copy()->addDays(7)->format('Y-m-d')]) }}" class="p-2 hover:bg-gray-100 rounded text-gray-600 transition">
                Tuần sau <i class="fas fa-chevron-right"></i>
            </a>
            <a href="{{ route('chef.kitchen.index') }}" class="ml-2 px-3 py-1.5 bg-[#0D0D0D] text-white text-sm font-bold rounded hover:bg-[#A61919] transition">
                Hôm nay
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 text-sm font-bold text-green-700 bg-green-100 border border-green-300 p-4 rounded-xl shadow-sm flex items-center gap-2">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <!-- 7-Day Timetable Kanban Board -->
    <div class="flex gap-6 overflow-x-auto pb-8 custom-scrollbar items-start h-[calc(100vh-200px)]">
        @foreach($scheduleDays as $day)
        <!-- Day Column -->
        <div class="min-w-[320px] w-[320px] bg-gray-50/50 rounded-xl border {{ $day['date'] == \Carbon\Carbon::today()->format('Y-m-d') ? 'border-[#A61919] ring-1 ring-[#A61919]/50 shadow-md bg-white' : 'border-gray-200' }} flex flex-col h-full overflow-hidden">
            
            <!-- Column Header -->
            <div class="p-4 border-b border-gray-200 {{ $day['date'] == \Carbon\Carbon::today()->format('Y-m-d') ? 'bg-[#A61919] text-white' : 'bg-white text-[#0D0D0D]' }}">
                <div class="flex justify-between items-center mb-1">
                    <span class="font-bold uppercase tracking-wider text-sm">{{ $day['dayName'] }}</span>
                    <span class="font-mono font-bold">{{ $day['dayNumber'] }}</span>
                </div>
                <div class="text-xs {{ $day['date'] == \Carbon\Carbon::today()->format('Y-m-d') ? 'text-red-100' : 'text-gray-500' }}">
                    {{ count($day['orders']) }} đơn nấu
                </div>
            </div>

            <!-- Cards Container -->
            <div class="p-3 flex-1 overflow-y-auto space-y-4 custom-scrollbar">
                @if(count($day['orders']) === 0)
                    <div class="text-center py-8 text-gray-400">
                        <i class="fas fa-calendar-times text-3xl mb-2 opacity-50"></i>
                        <p class="text-sm">Trống đơn</p>
                    </div>
                @else
                    @foreach($day['orders'] as $order)
                    @php
                        $orderTime = $order->reservation ? \Carbon\Carbon::parse($order->reservation->reservation_time) : \Carbon\Carbon::parse($order->created_at);
                    @endphp
                    <!-- Kitchen Order Card -->
                    <div class="bg-white rounded-lg p-4 border border-gray-100 shadow-sm hover:shadow transition relative" x-data="orderChecklist({{ $order->items->count() }})">
                        <!-- Newest Badge Indicator -->
                        @if($loop->first && \Carbon\Carbon::parse($order->created_at)->isToday())
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow animate-pulse">MỚI!</span>
                        @endif

                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest block mb-1">Giờ phục vụ</span>
                                <span class="text-lg font-bold text-[#A61919]"><i class="far fa-clock"></i> {{ $orderTime->format('H:i') }}</span>
                                <span class="text-[11px] text-gray-400 block mt-0.5">{{ $order->created_at->locale('vi')->diffForHumans() }}</span>
                            </div>
                            <div class="text-right">
                                @if($order->status === 'pending' || $order->status === 'paid')
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase bg-yellow-100 text-yellow-800">Chờ nấu</span>
                                @elseif($order->status === 'preparing')
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase bg-orange-100 text-orange-800">Đang nấu</span>
                                @elseif($order->status === 'completed')
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase bg-gray-200 text-gray-700">Đã xong</span>
                                @endif
                                <div class="font-serif font-black text-sm text-[#0D0D0D] mt-1">#{{ $order->id }}</div>
                            </div>
                        </div>

                        <div class="space-y-2 mb-4">
                            <p class="text-sm font-semibold text-[#0D0D0D]">
                                <i class="fas fa-user-circle text-gray-400 w-5"></i> 
                                {{ $order->reservation->user->name ?? $order->user->name ?? 'Khách' }}
                            </p>
                            
                            @if($order->reservation && $order->reservation->table_id)
                                <p class="text-sm font-semibold text-[#0D0D0D]">
                                    <i class="fas fa-chair text-gray-400 w-5"></i> 
                                    {{ $order->reservation->table->name ?? ('Bàn ' . $order->reservation->table_id) }} ({{ $order->reservation->guest_count }} người)
                                </p>
                            @else
                                <p class="text-sm font-semibold text-[#0D0D0D]">
                                    <i class="fas fa-bag-shopping text-gray-400 w-5"></i> Mua đem về
                                </p>
                            @endif

                            @if($order->reservation && $order->reservation->note)
                                <div class="text-xs bg-yellow-50 text-yellow-800 p-2 rounded border border-yellow-200 mt-2">
                                    <i class="fas fa-sticky-note mr-1"></i> {{ $order->reservation->note }}
                                </div>
                            @endif

                            @if($order->items->count() > 0)
                            <div class="mt-2 text-xs border-t border-gray-100 pt-2">
                                <div class="flex justify-between items-center mb-1">
                                    <p class="font-bold text-gray-500">Món cần làm ({{ $order->items->count() }}):</p>
                                    @if($order->status === 'preparing')
                                        <span class="text-[10px] text-[#A61919] font-bold" x-text="checkedCount + '/' + totalItems + ' món'"></span>
                                    @endif
                                </div>
                                <ul class="space-y-1.5 max-h-36 overflow-y-auto custom-scrollbar pr-1">
                                    @foreach($order->items as $item)
                                    <li class="flex items-start gap-2 p-1 rounded hover:bg-gray-50" x-data="{ checked: false }">
                                        @if($order->status === 'preparing')
                                            <input type="checkbox" x-model="checked" @change="toggleCheck($el.checked)" class="mt-0.5 rounded border-gray-300 text-[#A61919] focus:ring-[#A61919] cursor-pointer">
                                            <div class="flex-1" :class="checked ? 'line-through opacity-40' : ''">
                                                <div class="flex items-baseline gap-1">
                                                    <span class="font-bold text-[#A61919]">{{ $item->quantity }}x</span>
                                                    <span class="font-medium text-gray-800">{{ $item->product->name ?? 'Món đã xóa' }}</span>
                                                </div>
                                                @if($item->note)
                                                    <div class="text-[10px] text-orange-600 italic">({{ $item->note }})</div>
                                                @endif
                                            </div>
                                        @else
                                            <span class="font-bold text-[#A61919]">{{ $item->quantity }}x</span>
                                            <div class="flex-1">
                                                <span class="font-medium {{ $order->status === 'completed' ? 'line-through text-gray-400' : 'text-gray-800' }}">{{ $item->product->name ?? 'Món đã xóa' }}</span>
                                                @if($item->note)
                                                    <div class="text-[10px] text-gray-500 italic">({{ $item->note }})</div>
                                                @endif
                                            </div>
                                        @endif
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2 pt-3 border-t border-gray-100">
                            @if($order->status === 'pending' || $order->status === 'paid')
                                <form action="{{ route('chef.kitchen.update_status', $order) }}" method="POST" class="w-full">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="preparing">
                                    <button type="submit" class="w-full bg-[#D4AF37] hover:bg-[#b88a20] text-black py-1.5 rounded text-xs font-bold transition flex items-center justify-center gap-1.5">
                                        <i class="fas fa-fire-burner"></i> Bắt đầu nấu
                                    </button>
                                </form>
                            @elseif($order->status === 'preparing')
                                <form x-ref="completeForm" action="{{ route('chef.kitchen.update_status', $order) }}" method="POST" class="w-full">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="w-full bg-[#0D0D0D] hover:bg-black text-white py-1.5 rounded text-xs font-bold transition flex items-center justify-center gap-1.5">
                                        <i class="fas fa-check"></i> Hoàn thành
                                    </button>
                                </form>
                            @elseif($order->status === 'completed')
                                <div class="w-full flex items-center justify-between">
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase bg-gray-200 text-gray-700 flex items-center gap-1 flex-1 justify-center">
                                        <i class="fas fa-check-circle text-green-600"></i> Đã xong
                                    </span>
                                    <form action="{{ route('chef.kitchen.update_status', $order) }}" method="POST" class="ml-2">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="preparing">
                                        <button type="submit" title="Chuyển lại về đang nấu" class="px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded text-xs transition">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { height: 8px; width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #D4AF37; border-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #A61919; }
</style>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('orderChecklist', (total) => ({
            totalItems: total,
            checkedCount: 0,
            toggleCheck(isChecked) {
                this.checkedCount += isChecked ? 1 : -1;
                if (this.totalItems > 0 && this.checkedCount === this.totalItems) {
                    setTimeout(() => {
                        if (this.$refs.completeForm) {
                            this.$refs.completeForm.submit();
                        }
                    }, 500);
                }
            }
        }));
    });
</script>
@endsection