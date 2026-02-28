<div x-show="partySize > <?= $session['included_people_snapshot'] ?>" x-cloak
     class="p-4 bg-orange-50 border-r-4 border-orange-500 text-orange-800 rounded-lg mb-4 text-xs font-bold flex items-center gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
    تنبيه: تم تجاوز العدد المشمول. سيتم احتساب <?= $session['extra_person_rate_snapshot'] ?> EGP لكل فرد إضافي في الساعة.
</div>
