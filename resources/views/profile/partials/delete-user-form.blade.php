<section class="space-y-6">
    <header class="border-b border-red-100 pb-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-red-50 border border-red-200 flex items-center justify-center text-[#A61919] shadow-sm">
                <i class="fas fa-triangle-exclamation text-base"></i>
            </div>
            <div>
                <h2 class="text-xl font-serif font-bold text-[#A61919]">
                    Xóa Tài Khoản
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                    Hành động này không thể hoàn tác. Mọi dữ liệu liên quan sẽ bị xóa vĩnh viễn.
                </p>
            </div>
        </div>
    </header>

    <div>
        <button
            type="button"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border-2 border-red-200 hover:border-red-500 hover:bg-red-50 text-[#A61919] rounded-xl font-bold text-xs uppercase tracking-widest transition-all shadow-sm focus:outline-none focus:ring-2 focus:ring-[#A61919] focus:ring-offset-2"
        >
            <i class="fas fa-trash-can text-sm"></i> Xóa Tài Khoản
        </button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8 bg-white rounded-2xl">
            @csrf
            @method('delete')

            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-[#A61919]">
                    <i class="fas fa-triangle-exclamation text-lg"></i>
                </div>
                <h2 class="text-2xl font-serif font-bold text-[#0D0D0D]">
                    Xác nhận xóa tài khoản?
                </h2>
            </div>

            <p class="text-sm text-gray-600 mb-6 leading-relaxed">
                Khi tài khoản bị xóa, toàn bộ dữ liệu lịch sử và thông tin sẽ bị gỡ bỏ hoàn toàn khỏi hệ thống. Vui lòng nhập mật khẩu tài khoản của bạn để xác nhận hành động này.
            </p>

            <div>
                <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-1.5">
                    Mật khẩu xác nhận
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-[#0D0D0D] placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D4AF37] focus:border-transparent transition"
                    placeholder="Nhập mật khẩu của bạn"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-sm text-[#A61919]" />
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold text-xs uppercase tracking-wider transition-colors">
                    Hủy bỏ
                </button>

                <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#A61919] hover:bg-[#7A0F0F] text-white rounded-xl font-bold text-xs uppercase tracking-wider transition-colors shadow-md">
                    <i class="fas fa-trash-can text-xs"></i> Xóa vĩnh viễn
                </button>
            </div>
        </form>
    </x-modal>
</section>
