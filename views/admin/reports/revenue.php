<div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 mb-8">
    <form action="/admin/reports/revenue" method="GET" class="flex flex-col md:flex-row gap-6 items-end">
        <div class="flex-1">
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">من تاريخ</label>
            <input type="datetime-local" name="from" value="<?= date('Y-m-d\TH:i', strtotime($from)) ?>" class="w-full px-4 py-2 bg-gray-50 rounded-xl border-transparent focus:bg-white focus:border-cyan-500 outline-none">
        </div>
        <div class="flex-1">
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">إلى تاريخ</label>
            <input type="datetime-local" name="to" value="<?= date('Y-m-d\TH:i', strtotime($to)) ?>" class="w-full px-4 py-2 bg-gray-50 rounded-xl border-transparent focus:bg-white focus:border-cyan-500 outline-none">
        </div>
        <button type="submit" class="px-10 py-2 bg-cyan-500 text-white font-bold rounded-xl hover:bg-cyan-600 transition-colors">تحديث التقرير</button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <p class="text-xs text-gray-400 font-bold uppercase mb-1">إجمالي الإيرادات</p>
        <p class="text-3xl font-black text-gray-900"><?= number_format($data['total_revenue'], 2) ?> EGP</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <p class="text-xs text-gray-400 font-bold uppercase mb-1">إيرادات الوقت</p>
        <p class="text-3xl font-black text-cyan-600"><?= number_format($data['time_revenue'], 2) ?> EGP</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <p class="text-xs text-gray-400 font-bold uppercase mb-1">إيرادات المنتجات</p>
        <p class="text-3xl font-black text-purple-600"><?= number_format($data['products_revenue'], 2) ?> EGP</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <p class="text-xs text-gray-400 font-bold uppercase mb-1">البيع السريع</p>
        <p class="text-3xl font-black text-blue-600"><?= number_format($data['quick_sale_revenue'], 2) ?> EGP</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
        <h3 class="text-lg font-bold mb-6 text-gray-800">توزيع طرق الدفع</h3>
        <div class="space-y-4">
            <?php foreach ($data['payment_methods'] as $pm): ?>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-bold text-gray-700"><?= $pm['method'] ?></span>
                        <span class="text-gray-500"><?= number_format($pm['total'], 2) ?> EGP</span>
                    </div>
                    <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-cyan-500" style="width: <?= ($pm['total'] / max(1, $data['total_revenue'])) * 100 ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
