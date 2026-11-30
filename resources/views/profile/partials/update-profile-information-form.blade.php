<section>
    <header class="border-b border-gray-100 pb-5 mb-6">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#F7F2E8] border border-[#D4AF37]/40 flex items-center justify-center text-[#A61919] shadow-sm">
                <i class="fas fa-user-gear text-base"></i>
            </div>
            <div>
                <h2 class="text-xl font-serif font-bold text-[#0D0D0D]">
                    Thông Tin Hồ Sơ
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                    Cập nhật thông tin tài khoản và địa chỉ email của bạn.
                </p>
            </div>
        </div>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-1.5">
                Họ tên
            </label>
            <input id="name" name="name" type="text"
                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-[#0D0D0D] placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D4AF37] focus:border-transparent transition"
                value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" placeholder="Nhập họ tên" />
            <x-input-error class="mt-2 text-sm text-[#A61919]" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="display_name" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-1.5">
                Tên hiển thị (Tùy chọn)
            </label>
            <input id="display_name" name="display_name" type="text"
                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-[#0D0D0D] placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D4AF37] focus:border-transparent transition"
                value="{{ old('display_name', $user->display_name) }}" autocomplete="nickname" placeholder="Nhập tên hiển thị trên hệ thống" />
            <x-input-error class="mt-2 text-sm text-[#A61919]" :messages="$errors->get('display_name')" />
        </div>

        <div>
            <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-1.5">
                Email
            </label>
            <input id="email" name="email" type="email"
                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-[#0D0D0D] placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D4AF37] focus:border-transparent transition"
                value="{{ old('email', $user->email) }}" required autocomplete="username" placeholder="Nhập địa chỉ email" />
            <x-input-error class="mt-2 text-sm text-[#A61919]" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 p-3 bg-amber-50 border border-amber-200 rounded-xl">
                    <p class="text-sm text-amber-800">
                        Địa chỉ email của bạn chưa được xác minh.
                        <button form="send-verification" class="underline font-bold text-amber-900 hover:text-black ml-1">
                            Nhấn vào đây để gửi lại email xác minh.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-700">
                            Một liên kết xác minh mới đã được gửi đến email của bạn.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#0D0D0D] hover:bg-[#A61919] border border-[#D4AF37]/40 rounded-xl font-bold text-xs text-white uppercase tracking-widest shadow-md transition-all hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#A61919] focus:ring-offset-2">
                <i class="fas fa-floppy-disk text-sm text-[#D4AF37]"></i> Lưu Thay Đổi
            </button>

            @if (session('status') === 'profile-updated')
                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-semibold text-green-700 bg-green-50 px-3 py-1.5 rounded-lg border border-green-200 inline-flex items-center gap-1.5"
                >
                    <i class="fas fa-check-circle"></i> Đã lưu thành công.
                </span>
            @endif
        </div>
    </form>
</section>
