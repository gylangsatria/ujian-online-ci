<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <div class="flex items-start justify-between gap-3 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800"><?= esc($title) ?></h2>
            <p class="text-gray-600 mt-1">Upload file CSV untuk menambah akun sekaligus.</p>
        </div>
        <a href="<?= base_url($active_menu) ?>" class="text-sm text-blue-600 hover:underline whitespace-nowrap">&larr; Kembali</a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="mb-4 p-3 bg-green-100 border border-green-300 text-green-800 rounded-lg text-sm"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-800 rounded-lg text-sm">
            <ul class="list-disc ml-5">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url($action) ?>" method="post" enctype="multipart/form-data" class="space-y-4">
        <?= csrf_field() ?>
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2" for="csv">File CSV</label>
            <input type="file" name="csv" id="csv" accept=".csv,text/csv" required
                   class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
            <i class="fas fa-file-import mr-1"></i> Import
        </button>
    </form>

    <div class="mt-8 pt-4 border-t text-sm text-gray-600">
        <p class="font-semibold text-gray-700 mb-1">Format CSV</p>
        <p class="mb-2">Kolom: <code class="bg-gray-100 px-1 rounded"><?= esc($kolom) ?></code></p>
        <ul class="list-disc ml-5 space-y-1">
            <?php foreach ($petunjuk as $p): ?>
                <li><?= esc($p) ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="<?= base_url($template) ?>" class="inline-block mt-3 text-blue-600 hover:underline">
            <i class="fas fa-download mr-1"></i> Unduh template CSV
        </a>
    </div>
</div>
<?= $this->endSection() ?>
