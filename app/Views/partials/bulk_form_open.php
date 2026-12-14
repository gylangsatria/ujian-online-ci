<?php /** @var string $action */ ?>
<form action="<?= base_url($action) ?>" method="post" data-bulk-form>
    <?= csrf_field() ?>
    <div class="mb-3">
        <button type="submit" data-bulk-submit disabled
            class="px-3 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 disabled:opacity-40 disabled:cursor-not-allowed">
            <i class="fas fa-trash mr-1"></i> Hapus Terpilih
        </button>
    </div>
