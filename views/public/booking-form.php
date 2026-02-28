<div class="max-w-3xl mx-auto py-24 px-6">
    <div class="bg-white p-10 md:p-16 rounded-[40px] shadow-2xl shadow-sky-500/5 border border-gray-50">
        <h2 class="text-3xl md:text-4xl font-black text-[#0F172A] mb-4">Book Your Space</h2>
        <p class="text-gray-500 mb-12">Fill in the details below and we'll confirm your booking via WhatsApp.</p>

        <form action="/public/booking" method="POST" class="space-y-10">
            <?= \App\Core\CSRF::field() ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-3">Choose a Room</label>
                    <select name="room_id" required class="w-full px-6 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 outline-none transition-all font-semibold">
                        <?php foreach ($rooms as $room): ?>
                            <option value="<?= $room['id'] ?>" <?= $roomId == $room['id'] ? 'selected' : '' ?>><?= $room['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-3">Date</label>
                    <input type="date" name="date" required value="<?= date('Y-m-d') ?>"
                           class="w-full px-6 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:border-sky-500 outline-none transition-all font-semibold">
                </div>

                <div class="flex gap-4">
                    <div class="flex-1">
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-3">Start</label>
                        <input type="time" name="start_time" required
                               class="w-full px-6 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:border-sky-500 outline-none transition-all font-semibold">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-3">End</label>
                        <input type="time" name="end_time" required
                               class="w-full px-6 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:border-sky-500 outline-none transition-all font-semibold">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-3">Party Size</label>
                    <input type="number" name="party_size" required min="1" value="1"
                           class="w-full px-6 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:border-sky-500 outline-none transition-all font-semibold">
                </div>
            </div>

            <div class="pt-10 border-t border-gray-50 space-y-8">
                <h3 class="text-xl font-bold text-[#0F172A]">Your Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-3">Full Name</label>
                        <input type="text" name="name" required placeholder="John Doe"
                               class="w-full px-6 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:border-sky-500 outline-none transition-all font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-3">Phone (Egyptian)</label>
                        <input type="tel" name="phone" required placeholder="01xxxxxxxxx"
                               class="w-full px-6 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:border-sky-500 outline-none transition-all font-semibold">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-6 bg-[#0F172A] text-white font-black text-xl rounded-3xl shadow-2xl hover:bg-sky-600 hover:-translate-y-1 transition-all">
                Send Booking Request
            </button>
        </form>
    </div>
</div>
