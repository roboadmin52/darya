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
