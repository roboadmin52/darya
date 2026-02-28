<div class="max-w-xl mx-auto py-24 px-6">
    <div class="bg-white p-10 md:p-16 rounded-[40px] shadow-2xl border border-gray-50 text-center">
        <div class="w-20 h-20 bg-cyan-100 rounded-3xl flex items-center justify-center text-cyan-600 mx-auto mb-8">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h2 class="text-3xl font-black text-[#0F172A] mb-4">Rate Your Experience</h2>
        <p class="text-gray-500 mb-12">We hope you had a productive session at Dayra Space!</p>

        <form action="/public/feedback" method="POST" class="space-y-10 text-left">
            <?= \App\Core\CSRF::field() ?>
            <input type="hidden" name="token" value="<?= $token ?>">

            <div x-data="{ rating: 0 }">
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-6 text-center">Overall Rating</label>
                <div class="flex justify-center gap-4">
                    <template x-for="i in 5">
                        <button type="button" @click="rating = i" class="transition-all transform hover:scale-110">
                            <svg :class="rating >= i ? 'text-amber-400 fill-current' : 'text-gray-200'" class="w-12 h-12" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        </button>
                    </template>
                </div>
                <input type="hidden" name="overall_rating" :value="rating" required>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-3">Any comments?</label>
                <textarea name="comments" rows="4" class="w-full px-6 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:border-sky-500 outline-none transition-all font-semibold" placeholder="How can we improve?"></textarea>
            </div>

            <button type="submit" class="w-full py-6 bg-[#0F172A] text-white font-black text-xl rounded-3xl shadow-2xl hover:bg-sky-600 transition-all">
                Submit Feedback
            </button>
        </form>
    </div>
</div>
