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
