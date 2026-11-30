<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h4 class="text-[#A61919] font-bold tracking-[0.2em] uppercase text-xs mb-1">Tài Khoản</h4>
                <h1 class="text-3xl font-serif font-bold text-[#0D0D0D]">Hồ Sơ Của Bạn</h1>
                <div class="w-16 h-1 bg-[#D4AF37] mt-2"></div>
            </div>
            <div class="hidden sm:flex items-center gap-3">
                <div class="w-12 h-12 bg-[#A61919] rounded-full flex items-center justify-center border-2 border-[#D4AF37] shadow-sm">
                    <span class="text-[#D4AF37] font-serif font-bold text-xl" style="line-height: 1; transform: translateY(-1px);">清</span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Thông tin cá nhân -->
            <div class="bg-white rounded-2xl shadow-xl border border-[#D4AF37]/30 p-6 sm:p-10 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#D4AF37]/5 rounded-bl-full pointer-events-none"></div>
                <div class="relative z-10">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Đổi mật khẩu -->
            <div class="bg-white rounded-2xl shadow-xl border border-[#D4AF37]/30 p-6 sm:p-10 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#D4AF37]/5 rounded-bl-full pointer-events-none"></div>
                <div class="relative z-10">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Xoá tài khoản -->
            <div class="bg-white rounded-2xl shadow-xl border border-red-200/80 p-6 sm:p-10 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-red-500/5 rounded-bl-full pointer-events-none"></div>
                <div class="relative z-10">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
