<div class="space-y-4">
    <?php foreach ($guests as $guest): ?>
        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl <?= $guest['left_at'] ? 'opacity-50 grayscale' : '' ?>">
            <div class="flex items-center space-x-3 space-x-reverse">
                <div class="w-2 h-2 rounded-full <?= $guest['left_at'] ? 'bg-gray-400' : 'bg-green-500' ?>"></div>
                <span class="text-sm font-bold text-gray-700"><?= $guest['label'] ?></span>
                <span class="text-[10px] text-gray-400"><?= format_date($guest['joined_at'], 'H:i') ?></span>
            </div>
            <?php if (!$guest['left_at']): ?>
                <form action="/pos/sessions/guest-exit/<?= $guest['id'] ?>" method="POST">
                    <?= \App\Core\CSRF::field() ?>
                    <button type="submit" class="text-xs font-bold text-red-500 hover:text-red-700">خروج</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <?php if (empty($guests)): ?>
        <p class="text-center text-gray-400 text-xs py-4">لا يوجد مرافقين حالياً</p>
    <?php endif; ?>
</div>
