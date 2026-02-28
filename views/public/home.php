<section class="relative h-[80vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0F172A] to-[#1E40AF]/80 mix-blend-multiply"></div>
        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80" class="w-full h-full object-cover" alt="Co-working Space">
    </div>

    <div class="relative z-10 text-center px-6 max-w-4xl">
        <h1 class="text-5xl md:text-7xl font-black text-white mb-8 leading-tight">Your Space to Create.</h1>
        <p class="text-xl md:text-2xl text-blue-100 mb-10 font-medium">Premium co-working spaces, private rooms, and creative lounges in the heart of the city.</p>
        <div class="flex flex-col md:flex-row items-center justify-center gap-4">
            <a href="/public/rooms" class="w-full md:w-auto px-10 py-5 bg-sky-500 text-white font-bold rounded-2xl shadow-xl shadow-sky-500/30 hover:bg-sky-600 hover:-translate-y-1 transition-all">Explore Rooms</a>
            <a href="/public/booking" class="w-full md:w-auto px-10 py-5 bg-white text-[#0F172A] font-bold rounded-2xl shadow-xl hover:bg-gray-50 hover:-translate-y-1 transition-all">Book Now</a>
        </div>
    </div>
</section>

<section id="rooms" class="py-24 px-6 max-w-7xl mx-auto">
    <h2 class="text-3xl md:text-4xl font-bold text-[#0F172A] mb-12">Our Spaces</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        <?php foreach ($rooms as $room): ?>
            <div class="group bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-2xl hover:-translate-y-2 transition-all">
                <div class="h-64 bg-gray-200 overflow-hidden relative">
                    <div class="absolute top-4 left-4 z-10">
                        <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-[#0F172A] text-[10px] font-black uppercase rounded-full shadow-sm"><?= $room['booking_mode'] ?></span>
                    </div>
                </div>
                <div class="p-8">
                    <h3 class="text-2xl font-bold text-[#0F172A] mb-2"><?= $room['name'] ?></h3>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-2"><?= $room['description'] ?></p>
                    <div class="flex items-center justify-between pt-6 border-t border-gray-50">
                        <div>
                            <span class="text-gray-400 text-xs block uppercase font-bold tracking-widest">Starting from</span>
                            <span class="text-xl font-black text-sky-600"><?= $room['price_per_hour'] ?> EGP/hr</span>
                        </div>
                        <a href="/public/booking?room_id=<?= $room['id'] ?>" class="w-12 h-12 bg-sky-50 rounded-2xl flex items-center justify-center text-sky-500 group-hover:bg-sky-500 group-hover:text-white transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
