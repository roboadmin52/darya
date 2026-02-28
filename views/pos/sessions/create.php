<div class="max-w-2xl mx-auto bg-white p-10 rounded-2xl shadow-xl" x-data="{ customerId: '<?= $roomId ? '' : '' ?>', isFree: false, hasFree: false, freeCount: 0 }">
    <h2 class="text-2xl font-bold mb-8 text-gray-800">فتح جلسة جديدة (Open New Session)</h2>
    <form action="/pos/sessions/create" method="POST" class="space-y-8" @submit.prevent="checkFreeAndSubmit">
        <?= \App\Core\CSRF::field() ?>

        <div>
            <label for="customer_id" class="block text-sm font-semibold text-gray-700 mb-2">العميل (Customer)</label>
            <select name="customer_id" id="customer_id" required x-model="customerId" @change="checkCustomerStatus"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-cyan-500 outline-none transition-all">
                <option value="">اختر عميل...</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?= $c['id'] ?>" data-member="<?= $c['is_member'] ?>"><?= $c['name'] ?> (<?= $c['phone'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="room_id" class="block text-sm font-semibold text-gray-700 mb-2">الغرفة (Room)</label>
            <select name="room_id" id="room_id" required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-cyan-500 outline-none transition-all">
                <?php foreach ($rooms as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= $roomId == $r['id'] ? 'selected' : '' ?>><?= $r['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="party_size" class="block text-sm font-semibold text-gray-700 mb-2">عدد الأفراد (Party Size)</label>
            <input type="number" name="party_size" id="party_size" required value="1" min="1"
                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-cyan-500 outline-none transition-all">
        </div>

        <div class="flex items-center space-x-2 space-x-reverse">
            <input type="checkbox" name="is_full_booking" id="is_full_booking" class="w-5 h-5 accent-cyan-500">
            <label for="is_full_booking" class="text-sm font-semibold text-gray-700">حجز الغرفة بالكامل (Full Booking)</label>
        </div>

        <input type="hidden" name="is_free_entry" :value="isFree ? 1 : 0">

        <button type="submit" class="w-full py-4 bg-cyan-500 text-white font-bold rounded-xl shadow-lg hover:bg-cyan-600 transition-colors text-lg">
            ابدأ الجلسة الآن
        </button>
    </form>

    <!-- Free Entry Modal -->
    <div x-show="hasFree" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl transform transition-all">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center text-amber-600 mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                </div>
                <h3 class="text-xl font-black text-gray-900 mb-2">دخول مجاني متاح (Free Entry Available)</h3>
                <p class="text-gray-500">العميل لديه <span class="text-amber-600 font-bold" x-text="freeCount"></span> مرات دخول مجاني متبقية.</p>
            </div>
            <div class="flex flex-col gap-3">
                <button @click="isFree = true; $el.closest('form').submit()" class="py-4 bg-amber-500 text-white font-bold rounded-xl shadow-lg hover:bg-amber-600 transition-colors">نعم، استخدم دخول مجاني</button>
                <button @click="isFree = false; $el.closest('form').submit()" class="py-4 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-colors">لا، جلسة عادية (بخصم عضوية)</button>
            </div>
        </div>
    </div>
</div>

<script>
function checkCustomerStatus() {
    // This would ideally be an AJAX call to check membership and free entries
    // For Prompt 05, we simulate it
    if(this.customerId) {
        fetch('/api/customers/' + this.customerId + '/status')
            .then(res => res.json())
            .then(data => {
                this.hasFree = data.hasFree;
                this.freeCount = data.freeCount;
            });
    }
}

function checkFreeAndSubmit(e) {
    if(this.hasFree && !this.isFree) {
        // Modal is shown by x-show="hasFree"
        return;
    }
    e.target.submit();
}
</script>
