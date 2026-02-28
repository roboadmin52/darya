<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Public Portal | Dayra Space') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-white">
    <nav class="sticky top-0 z-50 bg-white shadow-sm py-4 px-6 flex items-center justify-between">
        <a href="/public" class="text-2xl font-bold text-[#0F172A]">Dayra Space</a>
        <div class="hidden md:flex space-x-6">
            <a href="/public/rooms" class="text-gray-600 hover:text-sky-500">Rooms</a>
        </div>
        <a href="/public/booking" class="bg-sky-500 text-white px-6 py-2 rounded-2xl hover:bg-sky-600">Book Now</a>
    </nav>
    <?= $content ?>
    <script src="/js/app.js"></script>
</body>
</html>