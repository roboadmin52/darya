<div class="flex flex-col lg:flex-row gap-8" x-data="{ totalPaid: 0, totalDue: <?= $tax['gross'] ?>, splits: [], remaining: <?= $tax['gross'] ?> }">
    <!-- LEFT: Bill Summary -->
    <div class="lg:w-2/5 space-y-6">
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
            <h3 class="text-xl font-bold mb-8 text-gray-800">ملخص الفاتورة (Bill Summary)</h3>

            <div class="space-y-6 mb-8">
                <div class="flex justify-between items-center text-gray-500">
                    <span>تكلفة الوقت (Time Cost)</span>
                    <span class="font-bold text-gray-700"><?= $bill['time_cost'] ?> EGP</span>
                </div>
                <?php if ($bill['member_discount'] > 0): ?>
                    <div class="flex justify-between items-center text-cyan-500">
                        <span>خصم العضوية (Member Disc.)</span>
                        <span class="font-bold">-<?= $bill['member_discount'] ?> EGP</span>
                    </div>
                <?php endif; ?>
                <div class="border-t border-gray-50 pt-6 flex justify-between items-center text-gray-500">
                    <span>الصافي (Subtotal)</span>
                    <span class="font-bold text-gray-700"><?= $tax['net'] ?> EGP</span>
                </div>
                <div class="flex justify-between items-center text-gray-500">
                    <span>ضريبة القيمة المضافة (VAT 14%)</span>
                    <span class="font-bold text-gray-700"><?= $tax['vat'] ?> EGP</span>
                </div>
                <div class="border-t-2 border-gray-100 pt-6 flex justify-between items-center">
                    <span class="text-xl font-bold">الإجمالي النهائي</span>
                    <span class="text-4xl font-black text-green-600"><?= $tax['gross'] ?> EGP</span>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT: Payment -->
    <div class="lg:w-3/5 space-y-6">
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
            <h3 class="text-xl font-bold mb-8 text-gray-800">طرق الدفع (Payment Methods)</h3>

            <!-- Payment Methods Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <button @click="addSplit('cash')" class="py-4 bg-green-50 text-green-600 font-bold rounded-2xl border border-green-100 hover:bg-green-100 transition-colors flex flex-col items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    كاش (Cash)
                </button>
                <button @click="addSplit('instapay')" class="py-4 bg-blue-50 text-blue-600 font-bold rounded-2xl border border-blue-100 hover:bg-blue-100 transition-colors flex flex-col items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    InstaPay
                </button>
                <button @click="addSplit('store_credit')" class="py-4 bg-teal-50 text-teal-600 font-bold rounded-2xl border border-teal-100 hover:bg-teal-100 transition-colors flex flex-col items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    رصيد (Credit)
                </button>
                <button @click="addSplit('loyalty_points')" class="py-4 bg-purple-50 text-purple-600 font-bold rounded-2xl border border-purple-100 hover:bg-purple-100 transition-colors flex flex-col items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                    نقاط (Points)
                </button>
            </div>

            <!-- Splits List -->
            <form action="/pos/sessions/checkout/<?= $session['id'] ?>" method="POST" class="space-y-4">
                <?= \App\Core\CSRF::field() ?>
                <template x-for="(split, index) in splits" :key="index">
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-100">
                        <div class="flex-1">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest block mb-1" x-text="split.method"></span>
                            <input type="number" step="0.01" :name="'splits['+index+'][amount]'" x-model.number="split.amount" @input="updateRemaining" required
                                   class="w-full bg-transparent text-xl font-bold text-gray-900 outline-none">
                            <input type="hidden" :name="'splits['+index+'][method]'" x-model="split.method">
                        </div>
                        <button type="button" @click="removeSplit(index)" class="text-red-500 hover:text-red-700">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </template>

                <!-- Remaining Counter -->
                <div class="p-6 rounded-2xl border-2 border-dashed border-gray-100 flex justify-between items-center" :class="{ 'bg-red-50 border-red-200': remaining > 0, 'bg-green-50 border-green-200': remaining == 0 }">
                    <span class="font-bold text-gray-500 uppercase tracking-wider">المتبقي للدفع:</span>
                    <span class="text-2xl font-black" :class="{ 'text-red-600': remaining > 0, 'text-green-600': remaining == 0 }" x-text="remaining.toFixed(2) + ' EGP'"></span>
                </div>

                <button type="submit" :disabled="remaining != 0"
                        class="w-full py-6 bg-green-600 text-white font-black text-2xl rounded-3xl shadow-xl shadow-green-500/20 hover:shadow-green-500/40 hover:-translate-y-1 transition-all disabled:opacity-50 disabled:grayscale disabled:hover:translate-y-0">
                    تأكيد إتمام الدفع (Confirm Checkout)
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function addSplit(method) {
    if(this.remaining <= 0) return;
    this.splits.push({ method: method, amount: this.remaining });
    this.updateRemaining();
}
function removeSplit(index) {
    this.splits.splice(index, 1);
    this.updateRemaining();
}
function updateRemaining() {
    let totalPaid = this.splits.reduce((acc, split) => acc + (split.amount || 0), 0);
    this.remaining = Math.max(0, this.totalDue - totalPaid);
}
</script>
