<section>
    <header class="border-b border-gray-100 pb-5 mb-6">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#F7F2E8] border border-[#D4AF37]/40 flex items-center justify-center text-[#A61919] shadow-sm">
                <i class="fas fa-key text-base"></i>
            </div>
            <div>
                <h2 class="text-xl font-serif font-bold text-[#0D0D0D]">
                    Cập Nhật Mật Khẩu
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                    Đảm bảo tài khoản sử dụng mật khẩu mạnh để bảo mật thông tin.
                </p>
            </div>
        </div>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-1.5">
                Mật khẩu hiện tại
            </label>
            <input id="update_password_current_password" name="current_password" type="password"
                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-[#0D0D0D] placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D4AF37] focus:border-transparent transition"
                autocomplete="current-password" placeholder="Nhập mật khẩu hiện tại" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-sm text-[#A61919]" />
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-1.5">
                Mật khẩu mới
            </label>
            <input id="update_password_password" name="password" type="password"
                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-[#0D0D0D] placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D4AF37] focus:border-transparent transition"
                autocomplete="new-password" placeholder="Nhập mật khẩu mới" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-sm text-[#A61919]" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-1.5">
                Xác nhận mật khẩu mới
            </label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-[#0D0D0D] placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D4AF37] focus:border-transparent transition"
                autocomplete="new-password" placeholder="Nhập lại mật khẩu mới" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-sm text-[#A61919]" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#0D0D0D] hover:bg-[#A61919] border border-[#D4AF37]/40 rounded-xl font-bold text-xs text-white uppercase tracking-widest shadow-md transition-all hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#A61919] focus:ring-offset-2">
                <i class="fas fa-shield-halved text-sm text-[#D4AF37]"></i> Đổi Mật Khẩu
            </button>

            @if (session('status') === 'password-updated')
                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-semibold text-green-700 bg-green-50 px-3 py-1.5 rounded-lg border border-green-200 inline-flex items-center gap-1.5"
                >
                    <i class="fas fa-check-circle"></i> Đã đổi mật khẩu thành công.
                </span>
            @endif
        </div>
    </form>
</section>
