<div class="max-w-4xl mx-auto bg-white p-10 rounded-2xl shadow-xl">
    <h2 class="text-2xl font-bold mb-8 text-gray-800">إعدادات النظام (System Settings)</h2>
    <form action="/admin/settings" method="POST" class="space-y-8">
        <?= \App\Core\CSRF::field() ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">اسم المكان (Venue Name)</label>
                <input type="text" name="venue_name" value="<?= $settings['venue_name'] ?? 'Dayra Space' ?>" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-cyan-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">نسبة الضريبة (VAT Rate %)</label>
                <input type="number" step="0.01" name="tax_rate" value="<?= $settings['tax_rate'] ?? '0.14' ?>" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-cyan-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">تفعيل WhatsApp</label>
                <select name="whatsapp_enabled" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-cyan-500">
                    <option value="1" <?= ($settings['whatsapp_enabled'] ?? '0') == '1' ? 'selected' : '' ?>>نعم</option>
                    <option value="0" <?= ($settings['whatsapp_enabled'] ?? '0') == '0' ? 'selected' : '' ?>>لا</option>
                </select>
            </div>
        </div>

        <button type="submit" class="px-10 py-4 bg-cyan-500 text-white font-bold rounded-xl shadow-lg hover:bg-cyan-600 transition-colors">حفظ جميع الإعدادات</button>
    </form>
</div>
