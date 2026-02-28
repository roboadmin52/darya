<div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 transform transition-all">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-extrabold text-[#0EA5E9] tracking-tight">Dayra Space</h1>
        <p class="text-gray-500 mt-2">Sign in to your account</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="bg-red-50 border-r-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg text-sm">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form action="/login" method="POST" class="space-y-6">
        <?= \App\Core\CSRF::field() ?>
        <div>
            <label for="username" class="block text-sm font-semibold text-gray-700 mb-1">Username</label>
            <input type="text" name="username" id="username" required
                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition-all">
        </div>
        <div x-data="{ show: false }" class="relative">
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
            <input :type="show ? 'text' : 'password'" name="password" id="password" required
                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition-all">
            <button type="button" @click="show = !show" class="absolute left-3 top-[38px] text-gray-400 hover:text-cyan-500">
                👁️
            </button>
        </div>
        <button type="submit"
                class="w-full py-4 px-6 bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold rounded-xl shadow-lg shadow-cyan-500/30 hover:shadow-cyan-500/40 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-150">
            Login
        </button>
    </form>
</div>