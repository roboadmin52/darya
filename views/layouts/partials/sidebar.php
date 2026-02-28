<aside class="w-64 bg-[#0F172A] text-white hidden md:block">
    <div class="p-6 border-b border-gray-800"><h1 class="text-2xl font-bold text-[#0EA5E9]">Dayra Space</h1></div>
    <nav class="p-4 space-y-2">
        <a href="/" class="block px-4 py-2 rounded hover:bg-cyan-500">الرئيسية</a>
        <a href="/pos/sessions" class="block px-4 py-2 rounded hover:bg-cyan-500">الجلسات</a>
        <a href="/pos/quick-sale" class="block px-4 py-2 rounded hover:bg-cyan-500">بيع سريع</a>
        <a href="/bookings" class="block px-4 py-2 rounded hover:bg-cyan-500">الحجوزات</a>
        <?php if(\App\Core\Auth::isAdmin()): ?>
            <div class="pt-4 text-xs text-gray-500 uppercase px-4">Admin</div>
            <a href="/admin/staff" class="block px-4 py-2 rounded hover:bg-cyan-500">الموظفين</a>
            <a href="/admin/rooms" class="block px-4 py-2 rounded hover:bg-cyan-500">الغرف</a>
            <a href="/admin/memberships" class="block px-4 py-2 rounded hover:bg-cyan-500">العضويات</a>
            <a href="/admin/reports/revenue" class="block px-4 py-2 rounded hover:bg-cyan-500">التقارير</a>
        <?php endif; ?>
        <a href="/shifts/close" class="block px-4 py-2 mt-8 text-red-400 hover:bg-red-500 hover:text-white">إغلاق الوردية</a>
    </nav>
</aside>