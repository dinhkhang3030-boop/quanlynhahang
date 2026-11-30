@extends('layouts.app')
@section('title', 'Lịch Đặt Bàn (7 Ngày)')

@section('content')
<div class="min-h-screen bg-[#F7F2E8] p-4 sm:p-6 lg:p-8">
    
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-6">
        <div>
            <h4 class="text-[#A61919] font-bold tracking-[0.2em] uppercase text-xs mb-2">Trang Nhân Viên</h4>
            <h1 class="text-3xl font-serif font-bold text-[#0D0D0D]">Thời Khoá Biểu Đặt Bàn</h1>
            <div class="w-16 h-1 bg-[#D4AF37] mt-3"></div>
        </div>
        
        <!-- Date Navigator -->
        <div class="flex items-center gap-4 bg-white p-2 rounded-lg shadow-sm border border-[#D4AF37]/30">
            <a href="{{ route('staff.reservations.index', ['start_date' => $startDate->copy()->subDays(7)->format('Y-m-d')]) }}" class="p-2 hover:bg-gray-100 rounded text-gray-600 transition">
                <i class="fas fa-chevron-left"></i> Tuần trước
            </a>
            <div class="px-4 font-bold text-[#0D0D0D]">
                {{ $startDate->format('d/m') }} - {{ $endDate->format('d/m/Y') }}
            </div>
            <a href="{{ route('staff.reservations.index', ['start_date' => $startDate->copy()->addDays(7)->format('Y-m-d')]) }}" class="p-2 hover:bg-gray-100 rounded text-gray-600 transition">
                Tuần sau <i class="fas fa-chevron-right"></i>
            </a>
            <a href="{{ route('staff.reservations.index') }}" class="ml-2 px-3 py-1.5 bg-[#0D0D0D] text-white text-sm font-bold rounded hover:bg-[#A61919] transition">
                Hôm nay
            </a>
        </div>
    </div>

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
                    {{ count($day['reservations']) }} lịch đặt bàn
                </div>
            </div>

            <!-- Cards Container -->
            <div class="p-3 flex-1 overflow-y-auto space-y-4 custom-scrollbar">
                @if(count($day['reservations']) === 0)
                    <div class="text-center py-8 text-gray-400">
                        <i class="fas fa-calendar-times text-3xl mb-2 opacity-50"></i>
                        <p class="text-sm">Trống lịch</p>
                    </div>
                @else
                    @foreach($day['reservations'] as $res)
                    <!-- Reservation Card -->
                    <div class="bg-white rounded-lg p-4 border border-gray-100 shadow-sm hover:shadow transition relative">
                        <!-- Newest Badge Indicator (Since we ordered by created_at DESC) -->
                        @if($loop->first && \Carbon\Carbon::parse($res->created_at)->isToday())
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow animate-pulse">MỚI!</span>
                        @endif

                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest block mb-1">Giờ đến</span>
                                <span class="text-lg font-bold text-[#A61919]"><i class="far fa-clock"></i> {{ \Carbon\Carbon::parse($res->reservation_time)->format('H:i') }}</span>
                            </div>
                            <div class="text-right">
                                @if($res->status === 'pending')
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase bg-yellow-100 text-yellow-800">Chờ duyệt</span>
                                @elseif($res->status === 'confirmed')
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase bg-green-100 text-green-800">Đã duyệt</span>
                                @elseif($res->status === 'completed')
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase bg-gray-200 text-gray-700">Xong</span>
                                @elseif($res->status === 'cancelled')
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase bg-red-100 text-red-800">Hủy</span>
                                @endif
                            </div>
                        </div>

                        <div class="space-y-2 mb-4">
                            <p class="text-sm font-semibold text-[#0D0D0D]"><i class="fas fa-user-circle text-gray-400 w-5"></i> {{ $res->user->name ?? 'Khách' }}</p>
                            <p class="text-sm font-semibold text-[#0D0D0D]"><i class="fas fa-chair text-gray-400 w-5"></i> {{ $res->table->name ?? 'Đang xếp bàn' }} ({{ $res->guest_count }} người)</p>
                            
                            @if($res->note)
                            <div class="text-xs bg-yellow-50 text-yellow-800 p-2 rounded border border-yellow-200 mt-2">
                                <i class="fas fa-sticky-note"></i> {{ $res->note }}
                            </div>
                            @endif

                            @if($res->order && $res->order->items->count() > 0)
                            <div class="mt-2 text-xs border-t border-gray-100 pt-2">
                                <p class="font-bold text-gray-500 mb-1">Món đặt trước:</p>
                                <ul class="list-disc pl-4 text-gray-700 space-y-0.5 max-h-24 overflow-y-auto">
                                    @foreach($res->order->items as $item)
                                    <li class="line-clamp-1" title="{{ $item->product->name ?? 'Món đã xóa' }}">{{ $item->product->name ?? 'Món đã xóa' }} x {{ $item->quantity }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2 pt-3 border-t border-gray-100">
                            @if($res->status === 'pending')
                                <form action="{{ route('staff.reservations.update-status', $res->id) }}" method="POST" class="flex-1">
                                    @csrf @method('PATCH') <input type="hidden" name="status" value="confirmed">
                                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-1.5 rounded text-xs font-bold transition">Duyệt</button>
                                </form>
                                <form action="{{ route('staff.reservations.update-status', $res->id) }}" method="POST" class="flex-1">
                                    @csrf @method('PATCH') <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 py-1.5 rounded text-xs font-bold transition" onclick="return confirm('Hủy đơn này?')">Hủy</button>
                                </form>
                            @elseif($res->status === 'confirmed')
                                <form action="{{ route('staff.reservations.update-status', $res->id) }}" method="POST" class="w-full">
                                    @csrf @method('PATCH') <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="w-full bg-[#0D0D0D] hover:bg-black text-white py-1.5 rounded text-xs font-bold transition">Hoàn thành</button>
                                </form>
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
@endsection
