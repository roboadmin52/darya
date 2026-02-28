<div class="flex items-center justify-between mb-8">
    <h2 class="text-2xl font-bold text-gray-800">الحجوزات (Bookings)</h2>
</div>

<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-right">
        <thead class="bg-gray-50 border-b border-gray-100 text-xs font-bold text-gray-500 uppercase tracking-widest">
            <tr>
                <th class="px-6 py-4">العميل</th>
                <th class="px-6 py-4">الغرفة</th>
                <th class="px-6 py-4">الموعد</th>
                <th class="px-6 py-4">العدد</th>
                <th class="px-6 py-4">الحالة</th>
                <th class="px-6 py-4">الإجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php foreach ($bookings as $b): ?>
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-bold text-gray-900"><?= $b['customer_name'] ?></p>
                        <p class="text-xs text-gray-400"><?= $b['customer_phone'] ?></p>
                    </td>
                    <td class="px-6 py-4 font-semibold text-gray-700"><?= $b['room_name'] ?></td>
                    <td class="px-6 py-4">
                        <p class="text-sm font-bold text-gray-700"><?= format_date($b['start_time'], 'Y-m-d') ?></p>
                        <p class="text-xs text-gray-400"><?= format_date($b['start_time'], 'H:i') ?> - <?= format_date($b['end_time'], 'H:i') ?></p>
                    </td>
                    <td class="px-6 py-4 font-bold text-gray-700"><?= $b['party_size'] ?></td>
                    <td class="px-6 py-4">
                         <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase <?= $b['status'] == 'pending' ? 'bg-orange-100 text-orange-600' : ($b['status'] == 'confirmed' ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-600') ?>">
                             <?= $b['status'] ?>
                         </span>
                    </td>
                    <td class="px-6 py-4">
                        <?php if ($b['status'] == 'pending'): ?>
                            <div class="flex gap-2">
                                <a href="/bookings/confirm/<?= $b['id'] ?>" class="px-3 py-1 bg-green-500 text-white text-xs font-bold rounded-lg hover:bg-green-600">تأكيد</a>
                                <a href="/bookings/cancel/<?= $b['id'] ?>" class="px-3 py-1 bg-red-100 text-red-600 text-xs font-bold rounded-lg hover:bg-red-200">إلغاء</a>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
