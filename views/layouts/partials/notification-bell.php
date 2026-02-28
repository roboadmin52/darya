<div x-data="{ open: false, notifications: [], unreadCount: 0 }" class="relative">
    <button @click="open = !open" class="p-2 text-gray-500 hover:text-cyan-500 relative">
        🔔<span x-show="unreadCount > 0" class="absolute top-0 right-0 bg-red-500 text-white text-[10px] rounded-full px-1" x-text="unreadCount"></span>
    </button>
</div>