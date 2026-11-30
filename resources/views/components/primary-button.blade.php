<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#A61919] border border-[#D4AF37]/50 rounded-md font-semibold text-xs text-[#F7F2E8] uppercase tracking-widest hover:bg-[#7A0F0F] focus:bg-[#7A0F0F] active:bg-[#7A0F0F] focus:outline-none focus:ring-2 focus:ring-[#A61919] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
