<nav x-data="{ open: false }" class="bg-[#0D0D0D] border-b border-[#D4AF37]/30">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center gap-2 group">
                        <div class="w-10 h-10 bg-[#A61919] rounded-full flex items-center justify-center border-2 border-[#D4AF37] group-hover:scale-105 transition-transform duration-300">
                            <span class="text-[#D4AF37] font-serif font-bold text-xl" style="line-height: 1; transform: translateY(-1px);">清</span>
                        </div>
                        <span class="font-serif text-[#F7F2E8] text-xl font-bold tracking-widest hidden sm:block group-hover:text-[#D4AF37] transition-colors">TAM THANH</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="url('/')" :active="request()->is('/')" class="text-[#F7F2E8] hover:text-[#D4AF37] focus:text-[#D4AF37]">
                        {{ __('Trang Chủ') }}
                    </x-nav-link>

                    @auth
                                                @if (auth()->user()->role === 'admin')
                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-[#F7F2E8] hover:text-[#D4AF37] focus:text-[#D4AF37]">
                                {{ __('Bảng điều khiển') }}
                            </x-nav-link>
                            
                            
                            <x-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')" class="text-[#F7F2E8] hover:text-[#D4AF37] focus:text-[#D4AF37] inline-flex items-center">
                                {{ __('Hoá đơn') }}
                                @php
                                    $adminPendingCount = \App\Models\Order::where('payment_status', 'pending_confirmation')->count();
                                @endphp
                                @if($adminPendingCount > 0)
                                    <span class="ml-1.5 px-2 py-0.5 text-xs font-black bg-[#A61919] text-white rounded-full animate-pulse">{{ $adminPendingCount }}</span>
                                @endif
                            </x-nav-link>

                            <x-nav-link :href="route('admin.reports.monthly')" :active="request()->routeIs('admin.reports.*')" class="text-[#F7F2E8] hover:text-[#D4AF37] focus:text-[#D4AF37]">
                                {{ __('Báo cáo tháng') }}
                            </x-nav-link>
                        @elseif (auth()->user()->role === 'chef')
                            <x-nav-link :href="route('chef.kitchen.index')" :active="request()->routeIs('chef.kitchen.*')" class="text-[#F7F2E8] hover:text-[#D4AF37] focus:text-[#D4AF37]">
                                {{ __('Bếp / KDS') }}
                            </x-nav-link>
                        @elseif (auth()->user()->role === 'staff')
                            <x-nav-link :href="route('staff.reservations.index')" :active="request()->routeIs('staff.reservations.*')" class="text-[#F7F2E8] hover:text-[#D4AF37] focus:text-[#D4AF37]">
                                {{ __('Lịch đặt bàn') }}
                            </x-nav-link>
                            <x-nav-link :href="route('staff.orders.index')" :active="request()->routeIs('staff.orders.*')" class="text-[#F7F2E8] hover:text-[#D4AF37] focus:text-[#D4AF37] inline-flex items-center">
                                {{ __('Quản lý Hoá đơn') }}
                                @php
                                    $staffPendingCount = \App\Models\Order::where('payment_status', 'pending_confirmation')->count();
                                @endphp
                                @if($staffPendingCount > 0)
                                    <span class="ml-1.5 px-2 py-0.5 text-xs font-black bg-[#A61919] text-white rounded-full animate-pulse">{{ $staffPendingCount }}</span>
                                @endif
                            </x-nav-link>
                        @elseif (in_array(auth()->user()->role, ['customer', 'user'], true))
                            <x-nav-link :href="route('customer.menu.index')" :active="request()->routeIs('customer.menu.*')" class="text-[#F7F2E8] hover:text-[#D4AF37] focus:text-[#D4AF37]">
                                {{ __('Xem thực đơn') }}
                            </x-nav-link>
                            <x-nav-link :href="route('customer.reservations.create')" :active="request()->routeIs('customer.reservations.create')" class="text-[#F7F2E8] hover:text-[#D4AF37] focus:text-[#D4AF37]">
                                {{ __('Đặt bàn') }}
                            </x-nav-link>
                            <x-nav-link :href="route('customer.reservations.index')" :active="request()->routeIs('customer.reservations.index')" class="text-[#F7F2E8] hover:text-[#D4AF37] focus:text-[#D4AF37]">
                                {{ __('Lịch sử đặt bàn') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            @auth
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-[#F7F2E8] bg-transparent hover:text-[#D4AF37] focus:outline-none transition ease-in-out duration-150">
                                <div class="flex items-center">
                                    <span>{{ Auth::user()->display_name ?: Auth::user()->name }}</span>
                                    <span class="ms-2 text-xs px-2.5 py-0.5 rounded-full font-bold uppercase {{ Auth::user()->role === 'admin' ? 'bg-[#A61919]/20 text-[#A61919] border border-[#A61919]' : 'bg-[#D4AF37]/20 text-[#D4AF37] border border-[#D4AF37]' }}">
                                        {{ Auth::user()->role ?? 'user' }}
                                    </span>
                                </div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Hồ sơ') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Đăng xuất') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
            @else
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-4">
                <a href="{{ route('login') }}" class="font-medium text-sm text-[#F7F2E8] hover:text-[#D4AF37] focus:outline-none transition ease-in-out duration-150">{{ __('Đăng nhập') }}</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="font-medium text-sm text-[#F7F2E8] hover:text-[#D4AF37] focus:outline-none transition ease-in-out duration-150">{{ __('Đăng ký') }}</a>
                @endif
            </div>
            @endauth

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-[#D4AF37] hover:bg-gray-800 focus:outline-none focus:bg-gray-800 focus:text-[#D4AF37] transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#0D0D0D] border-t border-[#D4AF37]/30">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="url('/')" :active="request()->is('/')" class="text-[#F7F2E8] hover:text-[#D4AF37]">
                {{ __('Trang Chủ') }}
            </x-responsive-nav-link>

            @auth
                                @if (auth()->user()->role === 'admin')
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-[#F7F2E8] hover:text-[#D4AF37]">
                        {{ __('Bảng điều khiển') }}
                    </x-responsive-nav-link>
                    
                    
                    <x-responsive-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')" class="text-[#F7F2E8] hover:text-[#D4AF37] flex items-center justify-between">
                        <span>{{ __('Hoá đơn') }}</span>
                        @if($adminPendingCount > 0)
                            <span class="px-2 py-0.5 text-xs font-black bg-[#A61919] text-white rounded-full">{{ $adminPendingCount }}</span>
                        @endif
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('admin.reports.monthly')" :active="request()->routeIs('admin.reports.*')" class="text-[#F7F2E8] hover:text-[#D4AF37]">
                        {{ __('Báo cáo tháng') }}
                    </x-responsive-nav-link>
                @elseif (auth()->user()->role === 'chef')
                            <x-nav-link :href="route('chef.kitchen.index')" :active="request()->routeIs('chef.kitchen.*')" class="text-[#F7F2E8] hover:text-[#D4AF37] focus:text-[#D4AF37]">
                                {{ __('Bếp / KDS') }}
                            </x-nav-link>
                        @elseif (auth()->user()->role === 'staff')
                    <x-responsive-nav-link :href="route('staff.reservations.index')" :active="request()->routeIs('staff.reservations.*')" class="text-[#F7F2E8] hover:text-[#D4AF37]">
                        {{ __('Lịch đặt bàn') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('staff.orders.index')" :active="request()->routeIs('staff.orders.*')" class="text-[#F7F2E8] hover:text-[#D4AF37] flex items-center justify-between">
                        <span>{{ __('Quản lý Hoá đơn') }}</span>
                        @if($staffPendingCount > 0)
                            <span class="px-2 py-0.5 text-xs font-black bg-[#A61919] text-white rounded-full">{{ $staffPendingCount }}</span>
                        @endif
                    </x-responsive-nav-link>
                @elseif (in_array(auth()->user()->role, ['customer', 'user'], true))
                    <x-responsive-nav-link :href="route('customer.menu.index')" :active="request()->routeIs('customer.menu.*')" class="text-[#F7F2E8] hover:text-[#D4AF37]">
                        {{ __('Xem thực đơn') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('customer.reservations.create')" :active="request()->routeIs('customer.reservations.create')" class="text-[#F7F2E8] hover:text-[#D4AF37]">
                        {{ __('Đặt bàn') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('customer.reservations.index')" :active="request()->routeIs('customer.reservations.index')" class="text-[#F7F2E8] hover:text-[#D4AF37]">
                        {{ __('Lịch sử đặt bàn') }}
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        @auth
        <div class="pt-4 pb-1 border-t border-[#D4AF37]/30">
            <div class="px-4">
                <div class="font-medium text-base text-[#F7F2E8] flex items-center">
                    <span>{{ Auth::user()->display_name ?: Auth::user()->name }}</span>
                    <span class="ms-2 text-xs px-2.5 py-0.5 rounded-full font-bold uppercase {{ Auth::user()->role === 'admin' ? 'bg-[#A61919]/20 text-[#A61919] border border-[#A61919]' : 'bg-[#D4AF37]/20 text-[#D4AF37] border border-[#D4AF37]' }}">
                        {{ Auth::user()->role ?? 'user' }}
                    </span>
                </div>
                <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-[#F7F2E8] hover:text-[#D4AF37]">
                    {{ __('Hồ sơ') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();" class="text-[#F7F2E8] hover:text-[#D4AF37]">
                        {{ __('Đăng xuất') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
        @else
        <div class="pt-4 pb-1 border-t border-[#D4AF37]/30">
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('login')" class="text-[#F7F2E8] hover:text-[#D4AF37]">
                    {{ __('Đăng nhập') }}
                </x-responsive-nav-link>
                @if (Route::has('register'))
                    <x-responsive-nav-link :href="route('register')" class="text-[#F7F2E8] hover:text-[#D4AF37]">
                        {{ __('Đăng ký') }}
                    </x-responsive-nav-link>
                @endif
            </div>
        </div>
        @endauth
    </div>
</nav>
