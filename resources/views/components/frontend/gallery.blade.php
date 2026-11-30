<section id="gallery" class="py-20 bg-[#0D0D0D] text-[#F7F2E8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ lightboxOpen: false, imageSrc: '' }">
        
        <div class="text-center mb-16">
            <h4 class="text-[#D4AF37] font-bold tracking-widest uppercase text-sm mb-2">Thư Viện Ảnh</h4>
            <h2 class="font-serif text-4xl md:text-5xl font-bold text-white">Không Gian Nhà Hàng</h2>
            <div class="w-24 h-1 bg-[#A61919] mx-auto mt-6"></div>
        </div>

        <!-- CSS Grid for Gallery -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 auto-rows-[200px]">
            <!-- Item 1 (Large) -->
            <div class="col-span-2 row-span-2 group overflow-hidden rounded cursor-pointer relative" 
                 @click="imageSrc = 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1974&auto=format&fit=crop'; lightboxOpen = true">
                <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1974&auto=format&fit=crop" 
                     alt="Restaurant Interior 1" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition duration-300 flex items-center justify-center">
                    <svg class="w-10 h-10 text-white opacity-0 group-hover:opacity-100 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                </div>
            </div>
            <!-- Item 2 -->
            <div class="group overflow-hidden rounded cursor-pointer relative"
                 @click="imageSrc = 'https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?q=80&w=2070&auto=format&fit=crop'; lightboxOpen = true">
                <img src="https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?q=80&w=2070&auto=format&fit=crop" 
                     alt="Restaurant Interior 2" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition duration-300 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                </div>
            </div>
            <!-- Item 3 -->
            <div class="group overflow-hidden rounded cursor-pointer relative"
                 @click="imageSrc = 'https://images.unsplash.com/photo-1528605248644-14dd04022da1?q=80&w=2070&auto=format&fit=crop'; lightboxOpen = true">
                <img src="https://images.unsplash.com/photo-1528605248644-14dd04022da1?q=80&w=2070&auto=format&fit=crop" 
                     alt="Restaurant Interior 3" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition duration-300 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                </div>
            </div>
            <!-- Item 4 (Tall) -->
            <div class="row-span-2 group overflow-hidden rounded cursor-pointer relative"
                 @click="imageSrc = 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?q=80&w=2070&auto=format&fit=crop'; lightboxOpen = true">
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?q=80&w=2070&auto=format&fit=crop" 
                     alt="Restaurant Interior 4" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition duration-300 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                </div>
            </div>
            <!-- Item 5 -->
            <div class="col-span-2 md:col-span-1 group overflow-hidden rounded cursor-pointer relative"
                 @click="imageSrc = 'https://images.unsplash.com/photo-1552566626-52f8b828add9?q=80&w=2070&auto=format&fit=crop'; lightboxOpen = true">
                <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?q=80&w=2070&auto=format&fit=crop" 
                     alt="Restaurant Interior 5" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition duration-300 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                </div>
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div x-show="lightboxOpen" 
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4"
             @keydown.escape.window="lightboxOpen = false">
            <button @click="lightboxOpen = false" class="absolute top-6 right-6 text-white hover:text-[#D4AF37] focus:outline-none z-50">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <div @click.away="lightboxOpen = false" class="max-w-5xl max-h-full w-full">
                <img :src="imageSrc" alt="Gallery Image" class="w-full h-auto max-h-[85vh] object-contain mx-auto rounded shadow-2xl">
            </div>
        </div>

    </div>
</section>
