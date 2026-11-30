<div class="bg-white rounded-lg p-4 border border-gray-100 shadow-sm hover:shadow transition relative" x-data="orderChecklist({{ $order->items->count() }})">
    <!-- Indicator for recent orders -->
    @if(\Carbon\Carbon::parse($order->created_at)->isToday() && \Carbon\Carbon::parse($order->created_at)->diffInMinutes(now()) <= 30)
        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow animate-pulse">MỚI!</span>
    @endif

    <!-- Card Header -->
    <div class="flex justify-between items-start mb-3">
        <div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest block mb-1">Giờ đặt</span>
            <span class="text-lg font-bold text-[#A61919]"><i class="far fa-clock"></i> {{ $order->created_at->format('H:i') }}</span>
            <span class="text-xs text-gray-400 block mt-0.5 font-medium">{{ $order->created_at->locale('vi')->diffForHumans() }}</span>
        </div>
        <div class="text-right">
            <div class="font-serif font-black text-xl text-[#0D0D0D]">#{{ $order->id }}</div>
            @if($order->reservation && $order->reservation->table_id)
                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-blue-100 text-blue-800 inline-flex items-center gap-1 mt-1">
                    <i class="fas fa-chair"></i> Bàn {{ $order->reservation->table_id }}
                </span>
            @else
                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-orange-100 text-orange-800 inline-flex items-center gap-1 mt-1">
                    <i class="fas fa-bag-shopping"></i> Mang về
                </span>
            @endif
        </div>
    </div>

    <!-- Order Info -->
    <div class="space-y-2 mb-4">
        @if($order->reservation && $order->reservation->user)
            <p class="text-sm font-semibold text-[#0D0D0D]"><i class="fas fa-user-circle text-gray-400 w-5"></i> {{ $order->reservation->user->name }}</p>
        @elseif($order->user)
            <p class="text-sm font-semibold text-[#0D0D0D]"><i class="fas fa-user-circle text-gray-400 w-5"></i> {{ $order->user->name }}</p>
        @endif

        @if($order->reservation)
            <p class="text-sm font-semibold text-[#0D0D0D]">
                <i class="fas fa-chair text-gray-400 w-5"></i> 
                {{ $order->reservation->table->name ?? ('Bàn ' . $order->reservation->table_id) }}
                @if($order->reservation->guest_count) ({{ $order->reservation->guest_count }} người) @endif
            </p>
        @endif

        @if($order->reservation && $order->reservation->note)
            <div class="text-xs bg-yellow-50 text-yellow-800 p-2 rounded border border-yellow-200 mt-2">
                <i class="fas fa-sticky-note mr-1"></i> {{ $order->reservation->note }}
            </div>
        @endif

        <!-- Dish Items List -->
        <div class="mt-2 text-xs border-t border-gray-100 pt-2">
            <div class="flex justify-between items-center mb-1.5">
                <span class="font-bold text-gray-500">Món ăn ({{ $order->items->count() }}):</span>
                @if($order->status === 'preparing' && $order->items->count() > 0)
                    <span class="text-[10px] text-[#A61919] font-bold" x-text="checkedCount + '/' + totalItems + ' món'"></span>
                @endif
            </div>

            @if($order->items->isEmpty())
                <p class="text-gray-400 italic text-[11px] py-1 text-center">Không có món ăn trong đơn này</p>
            @else
                <ul class="space-y-1.5 max-h-48 overflow-y-auto custom-scrollbar pr-1">
                    @foreach($order->items as $item)
                    <li class="p-1 rounded transition hover:bg-gray-50" x-data="{ checked: false }">
                        @if($order->status === 'preparing')
                            <label class="flex items-start gap-2 cursor-pointer">
                                <input type="checkbox" x-model="checked" @change="toggleCheck($el.checked)" class="mt-0.5 w-4 h-4 rounded border-gray-300 text-[#A61919] focus:ring-[#A61919] cursor-pointer">
                                <div class="flex-1" :class="checked ? 'line-through opacity-40' : ''">
                                    <div class="flex items-baseline gap-1.5">
                                        <span class="font-bold text-sm text-[#A61919]">{{ $item->quantity }}x</span>
                                        <span class="font-semibold text-gray-800 text-sm">{{ $item->product->name ?? 'Món đã xóa' }}</span>
                                    </div>
                                    @if($item->note)
                                        <div class="text-[10px] text-orange-700 bg-orange-50 px-1.5 py-0.5 rounded border border-orange-200 mt-0.5 inline-block">
                                            <i class="fas fa-comment-dots mr-1"></i> {{ $item->note }}
                                        </div>
                                    @endif
                                </div>
                            </label>
                        @else
                            <div class="flex items-start gap-2">
                                <span class="font-bold text-sm {{ $order->status === 'completed' ? 'text-gray-400' : 'text-[#A61919]' }}">{{ $item->quantity }}x</span>
                                <div class="flex-1">
                                    <span class="font-semibold text-gray-800 text-sm {{ $order->status === 'completed' ? 'line-through text-gray-400' : '' }}">{{ $item->product->name ?? 'Món đã xóa' }}</span>
                                    @if($item->note)
                                        <div class="text-[10px] text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded border border-gray-200 mt-0.5 inline-block">
                                            <i class="fas fa-comment-dots mr-1"></i> {{ $item->note }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <!-- Actions (Matching Staff actions style) -->
    <div class="flex gap-2 pt-3 border-t border-gray-100">
        @if($order->status === 'pending' || $order->status === 'paid')
            <form action="{{ route('chef.kitchen.update_status', $order) }}" method="POST" class="w-full">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="preparing">
                <button type="submit" class="w-full bg-[#D4AF37] hover:bg-[#b88a20] text-black py-1.5 rounded text-xs font-bold uppercase transition flex items-center justify-center gap-1.5 shadow-sm">
                    <i class="fas fa-fire-burner"></i> Bắt đầu nấu
                </button>
            </form>
        @elseif($order->status === 'preparing')
            <form x-ref="completeForm" action="{{ route('chef.kitchen.update_status', $order) }}" method="POST" class="w-full">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="completed">
                <button type="submit" class="w-full bg-[#0D0D0D] hover:bg-black text-white py-1.5 rounded text-xs font-bold uppercase transition flex items-center justify-center gap-1.5 shadow-sm">
                    <i class="fas fa-check"></i> Hoàn thành
                </button>
            </form>
        @elseif($order->status === 'completed')
            <div class="w-full flex items-center justify-between">
                <span class="px-2 py-1.5 rounded text-[10px] font-bold uppercase bg-green-100 text-green-800 flex items-center gap-1 flex-1 justify-center">
                    <i class="fas fa-check-circle"></i> Đã hoàn thành
                </span>
                <form action="{{ route('chef.kitchen.update_status', $order) }}" method="POST" class="ml-2">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="preparing">
                    <button type="submit" title="Chuyển lại về Đang nấu" class="px-2 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded text-xs transition">
                        <i class="fas fa-rotate-left"></i>
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
