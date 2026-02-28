<div class="h-[calc(100vh-120px)] flex flex-col lg:flex-row gap-6" x-data="{ cart: [], selectedCategory: 'all', customerId: '', total: 0 }">
    <!-- LEFT PANEL (55%): Product Grid -->
    <div class="lg:w-7/12 flex flex-col bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex items-center justify-between gap-4">
             <div class="flex-1 relative">
                 <input type="text" placeholder="ابحث عن منتج..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border-transparent focus:bg-white focus:border-cyan-500 rounded-xl outline-none transition-all">
                 <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
             </div>
             <div class="flex gap-2 overflow-x-auto scrollbar-hide">
                 <button @click="selectedCategory = 'all'" :class="selectedCategory == 'all' ? 'bg-cyan-500 text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-colors">الكل</button>
                 <?php foreach ($categories as $cat): ?>
                    <button @click="selectedCategory = '<?= $cat['id'] ?>'" :class="selectedCategory == '<?= $cat['id'] ?>' ? 'bg-cyan-500 text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-colors"><?= $cat['name'] ?></button>
                 <?php endforeach; ?>
             </div>
        </div>

        <div class="flex-1 overflow-y-auto p-6 grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($products as $p): ?>
                <div @click="addToCart(<?= htmlspecialchars(json_encode($p)) ?>)" class="bg-white border border-gray-100 rounded-2xl p-4 cursor-pointer hover:shadow-lg hover:-translate-y-1 transition-all group">
                     <div class="h-32 bg-gray-50 rounded-xl mb-4 flex items-center justify-center text-gray-300 group-hover:bg-cyan-50 group-hover:text-cyan-500 transition-colors">
                          <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                     </div>
                     <h4 class="font-bold text-gray-800 text-sm mb-1"><?= $p['name'] ?></h4>
                     <div class="flex justify-between items-center">
                          <span class="text-cyan-600 font-bold"><?= $p['price'] ?> EGP</span>
                          <?php if ($p['track_inventory']): ?>
                            <span class="text-[10px] px-2 py-0.5 rounded-full <?= $p['stock_quantity'] <= $p['low_stock_threshold'] ? 'bg-orange-100 text-orange-600' : 'bg-green-100 text-green-600' ?> font-bold"><?= $p['stock_quantity'] ?> متوفر</span>
                          <?php endif; ?>
                     </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- RIGHT PANEL (45%): Cart & Payment -->
    <div class="lg:w-5/12 flex flex-col bg-[#1E293B] rounded-3xl shadow-xl overflow-hidden">
        <div class="p-6 border-b border-gray-700/50">
            <h3 class="text-white font-bold text-xl flex items-center gap-3">
                 <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                 سلة المشتريات
            </h3>
        </div>

        <div class="flex-1 overflow-y-auto p-6 space-y-4">
             <template x-for="(item, index) in cart" :key="index">
                 <div class="flex items-center gap-4 bg-gray-800/50 p-4 rounded-2xl">
                      <div class="flex-1">
                          <h5 class="text-white font-bold text-sm" x-text="item.name"></h5>
                          <span class="text-gray-400 text-xs" x-text="item.price + ' EGP'"></span>
                      </div>
                      <div class="flex items-center gap-3 bg-gray-900 rounded-xl p-1">
                           <button @click="if(item.quantity > 1) item.quantity--" class="w-8 h-8 text-gray-400 hover:text-white">-</button>
                           <span class="text-white font-bold min-w-[20px] text-center" x-text="item.quantity"></span>
                           <button @click="item.quantity++" class="w-8 h-8 text-gray-400 hover:text-white">+</button>
                      </div>
                      <button @click="cart.splice(index, 1)" class="text-red-400 hover:text-red-500">
                           <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                      </button>
                 </div>
             </template>
             <div x-show="cart.length == 0" class="h-full flex flex-col items-center justify-center text-gray-500 opacity-50 py-20">
                  <svg class="w-20 h-20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                  <p class="font-bold">السلة فارغة</p>
             </div>
        </div>

        <div class="p-8 bg-gray-900/50 border-t border-gray-700/50">
             <div class="space-y-4 mb-8">
                  <div class="flex justify-between text-gray-400 font-bold">
                       <span>الإجمالي الفرعي</span>
                       <span x-text="subtotal() + ' EGP'"></span>
                  </div>
                  <div class="flex justify-between text-white text-2xl font-black">
                       <span>الإجمالي النهائي</span>
                       <span class="text-cyan-400" x-text="total() + ' EGP'"></span>
                  </div>
             </div>

             <button class="w-full py-5 bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-black text-xl rounded-2xl shadow-xl shadow-cyan-500/20 hover:shadow-cyan-500/40 hover:-translate-y-1 transition-all">
                  إتمام البيع (COMPLETE SALE)
             </button>
        </div>
    </div>
</div>

<script>
function addToCart(product) {
    let existing = this.cart.find(item => item.id == product.id);
    if(existing) {
        existing.quantity++;
    } else {
        this.cart.push({ ...product, quantity: 1 });
    }
}
function subtotal() {
    return this.cart.reduce((acc, item) => acc + (item.price * item.quantity), 0).toFixed(2);
}
function total() {
    // For now simple total, ignoring tax for this UI draft
    return subtotal();
}
</script>
