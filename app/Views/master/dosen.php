<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/flash_error') ?>
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800"><?= esc(jenjang('guru')) ?></h1>
        <p class="text-gray-600 mt-1">Kelola data <?= esc(strtolower(jenjang('guru'))) ?></p>
    </div>
    <div class="flex gap-2">
        <a href="<?= base_url('dosen/import') ?>" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200">
            <i class="fas fa-file-csv mr-1"></i> Import CSV
        </a>
        <a href="<?= base_url('dosen/create') ?>" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
            <i class="fas fa-plus mr-1"></i> Tambah <?= esc(jenjang('guru')) ?>
        </a>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
<div class="mb-4 p-3 bg-green-100 border border-green-300 text-green-800 rounded-lg text-sm"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?= view('partials/bulk_form_open', ['action' => 'dosen/bulk_delete']) ?>
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="p-3 w-10"><input type="checkbox" data-bulk-all class="rounded border-gray-300"></th>
                <th class="text-left p-3 font-medium text-gray-600">#</th>
                <th class="text-left p-3 font-medium text-gray-600"><?= esc(jenjang('id_guru')) ?></th>
                <th class="text-left p-3 font-medium text-gray-600">Nama <?= esc(jenjang('guru')) ?></th>
                <th class="text-left p-3 font-medium text-gray-600">Email</th>
                <th class="text-left p-3 font-medium text-gray-600"><?= esc(jenjang('mapel')) ?></th>
                <th class="text-center p-3 font-medium text-gray-600">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $i = 1; foreach ($dosen as $row): ?>
            <tr class="hover:bg-gray-50">
                <td class="p-3"><input type="checkbox" name="ids[]" value="<?= $row->id_dosen ?>" data-bulk-item class="rounded border-gray-300"></td>
                <td class="p-3 text-gray-500"><?= $i++ ?></td>
                <td class="p-3 font-mono text-gray-800"><?= esc($row->nip) ?></td>
                <td class="p-3 font-medium text-gray-800"><?= esc($row->nama_dosen) ?></td>
                <td class="p-3 text-gray-600"><?= esc($row->email) ?></td>
                <td class="p-3 text-gray-600"><?= esc($row->nama_matkul) ?></td>
                <td class="p-3 text-center">
                    <a href="<?= base_url('dosen/update/' . $row->id_dosen) ?>" class="inline-block px-3 py-1 bg-yellow-500 text-white rounded text-xs hover:bg-yellow-600 mr-1"><i class="fas fa-edit"></i> Edit</a>
                    <a href="<?= base_url('dosen/delete/' . $row->id_dosen) ?>" class="inline-block px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i> Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($dosen)): ?>
            <tr><td colspan="7" class="p-6 text-center text-gray-500">Belum ada data dosen.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</form>
<?= $this->endSection() ?>