<?php if ($msg = session()->getFlashdata('error')): ?>
<div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-800 rounded-lg text-sm"><?= esc($msg) ?></div>
<?php endif; ?>
