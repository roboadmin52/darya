<?php if(\App\Core\Session::has('flash')): ?>
    <?php foreach(\App\Core\Session::get('flash') as $type => $msg): ?>
        <div class="p-4 mb-4 rounded <?= $type == 'error' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' ?>"><?= e($msg) ?></div>
    <?php endforeach; ?>
<?php endif; ?>