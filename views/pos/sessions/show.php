<div class="flex flex-col lg:flex-row gap-8" x-data="{ partySize: <?= $session['party_size'] ?>, bill: <?= json_encode($bill) ?> }">
    <!-- LEFT PANEL (40% width) -->
    <div class="lg:w-2/5 space-y-6">
        <!-- Customer Info Card -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center space-x-4 space-x-reverse mb-6">
                <div class="w-12 h-12 bg-cyan-100 rounded-full flex items-center justify-center text-cyan-600 font-bold">
                    <?= substr($session['customer_name'], 0, 1) ?>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900"><?= $session['customer_name'] ?></h3>
                    <p class="text-xs text-gray-500"><?= $session['customer_phone'] ?></p>
                </div>
                <?php if ($session['is_free_entry']): ?>
                    <span class="mr-auto bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">دخول مجاني (Free)</span>
                <?php endif; ?>
            </div>

            <div class="space-y-4">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-400">الغرفة الحالية:</span>
                    <span class="font-bold text-gray-700"><?= $session['room_name'] ?></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-400">وقت البدء:</span>
                    <span class="font-bold text-gray-700"><?= format_date($session['opened_at']) ?></span>
                </div>
            </div>

            <div class="mt-8 text-center border-t border-gray-50 pt-8">
                <div class="text-4xl font-black text-blue-600 tracking-wider mb-2" x-data="{ time: '00:00:00', opened: '<?= $session['opened_at'] ?>' }" x-init="setInterval(() => {
                    let diff = Math.floor((new Date() - new Date(opened)) / 1000);
                    let h = Math.floor(diff / 3600);
                    let m = Math.floor((diff % 3600) / 60);
                    let s = diff % 60;
                    time = [h,m,s].map(v => v < 10 ? '0' + v : v).join(':');
                }, 1000)" x-text="time"></div>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">الوقت المنقضي (Duration)</p>
            </div>
        </div>

        <!-- Party Size Controls -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h4 class="text-sm font-bold text-gray-800 mb-6 uppercase tracking-wider">إدارة عدد الأفراد (Party Size)</h4>
            <div class="flex items-center justify-center space-x-6 space-x-reverse">
                <button @click="if(partySize > 1) { partySize--; updatePartySize() }" class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 hover:bg-red-100 hover:text-red-600 transition-colors">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                </button>
                <div class="text-center">
                    <span class="text-4xl font-black text-gray-900" x-text="partySize"></span>
                    <p class="text-[10px] text-gray-400 font-bold uppercase">أفراد</p>
                </div>
                <button @click="partySize++; updatePartySize()" class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 hover:bg-cyan-100 hover:text-cyan-600 transition-colors">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </button>
            </div>
        </div>

        <!-- Guest List -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h4 class="text-sm font-bold text-gray-800 mb-6 uppercase tracking-wider">قائمة المرافقين (Guests)</h4>
            <div class="space-y-4">
                <?php foreach ($guests as $guest): ?>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl <?= $guest['left_at'] ? 'opacity-50 grayscale' : '' ?>">
                        <div class="flex items-center space-x-3 space-x-reverse">
                            <div class="w-2 h-2 rounded-full <?= $guest['left_at'] ? 'bg-gray-400' : 'bg-green-500' ?>"></div>
                            <span class="text-sm font-bold text-gray-700"><?= $guest['label'] ?></span>
                            <span class="text-[10px] text-gray-400"><?= format_date($guest['joined_at'], 'H:i') ?></span>
                        </div>
                        <?php if (!$guest['left_at']): ?>
                            <button class="text-xs font-bold text-red-500 hover:text-red-700">خروج</button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($guests)): ?>
                    <p class="text-center text-gray-400 text-xs py-4">لا يوجد مرافقين حالياً</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- RIGHT PANEL (60% width) -->
    <div class="lg:w-3/5 space-y-8">
        <!-- Live Bill Summary -->
        <div class="bg-[#0F172A] text-white p-8 rounded-3xl shadow-2xl relative overflow-hidden">
             <div class="absolute -right-10 -top-10 w-40 h-40 bg-cyan-500/10 rounded-full blur-3xl"></div>
             <h4 class="text-sm font-bold text-cyan-400 mb-8 uppercase tracking-widest">ملخص الفاتورة اللحظي (Live Bill)</h4>

             <div class="space-y-6">
                 <div class="flex justify-between items-center">
                     <span class="text-gray-400">تكلفة الوقت (Time Cost)</span>
                     <span class="text-xl font-bold" x-text="bill.time_cost + ' EGP'"></span>
                 </div>
                 <template x-if="bill.member_discount > 0">
                    <div class="flex justify-between items-center text-cyan-400">
                        <span class="text-sm">خصم العضوية (Member Disc.)</span>
                        <span class="text-sm font-bold" x-text="'-' + bill.member_discount + ' EGP'"></span>
                    </div>
                 </template>
                 <div class="border-t border-gray-800 pt-6 mt-6 flex justify-between items-center">
                     <span class="text-lg font-bold">الإجمالي المستحق</span>
                     <span class="text-4xl font-black text-[#0EA5E9]" x-text="bill.net_total + ' EGP'"></span>
                 </div>
             </div>
        </div>

        <!-- Operational Actions -->
        <div class="grid grid-cols-2 gap-4">
             <button class="py-6 bg-white border border-gray-100 rounded-2xl shadow-sm font-bold text-gray-800 hover:bg-gray-50 transition-colors flex flex-col items-center justify-center gap-2">
                 <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-cyan-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                 نقل لغرفة أخرى
             </button>
             <button class="py-6 bg-white border border-gray-100 rounded-2xl shadow-sm font-bold text-gray-800 hover:bg-gray-50 transition-colors flex flex-col items-center justify-center gap-2">
                 <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                 إضافة منتجات
             </button>
        </div>

        <a href="/pos/sessions/checkout/<?= $session['id'] ?>" class="block w-full py-6 bg-gradient-to-r from-green-500 to-emerald-600 text-white text-center rounded-3xl shadow-xl shadow-green-500/20 text-2xl font-black hover:shadow-green-500/40 hover:-translate-y-1 transition-all">
            دفع وإغلاق الجلسة (Checkout)
        </a>
    </div>
</div>

<script>
function updatePartySize() {
    let formData = new FormData();
    formData.append('party_size', partySize);
    formData.append('csrf_token', '<?= \App\Core\CSRF::generate() ?>');

    fetch('/api/sessions/update-party/<?= $session['id'] ?>', {
        method: 'POST',
        body: formData
    }).then(res => res.json()).then(data => {
        if(data.success) {
            bill = data.bill;
            window.location.reload(); // To refresh guest list UI
        } else {
            alert(data.message);
        }
    });
}

// Refresh bill every 30s
setInterval(() => {
    fetch('/api/sessions/bill/<?= $session['id'] ?>')
        .then(res => res.json())
        .then(data => {
            bill = data;
        });
}, 30000);
</script>
