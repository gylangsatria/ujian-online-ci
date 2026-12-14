<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $inputClass = 'mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500'; ?>
<div class="max-w-5xl mx-auto">
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-gray-800"><?= esc($title) ?></h1>
        <p class="text-sm text-gray-500 mt-1">Kelola preferensi aplikasi, akun, dan data ujian.</p>
    </div>

    <?php if (session()->getFlashdata('message')) : ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4" role="alert">
            <?= esc(session()->getFlashdata('message')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
            <ul class="list-disc list-inside space-y-1">
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="grid gap-4 lg:grid-cols-2">
        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h2 class="text-lg font-semibold text-gray-700 border-b pb-2 mb-4">Jenis Pendidikan</h2>
            <?php if ($group_name === 'admin') : ?>
                <p class="text-sm text-gray-500 mb-4">Label menu dan istilah di aplikasi mengikuti pilihan ini.</p>
                <form action="<?= base_url('settings/update_jenjang') ?>" method="post" class="flex flex-col sm:flex-row sm:items-end gap-3">
                    <?= csrf_field() ?>
                    <div class="flex-1 min-w-0">
                        <label class="block text-gray-700 text-sm font-bold mb-1" for="jenjang">Jenjang</label>
                        <select id="jenjang" name="jenjang" class="<?= $inputClass ?>">
                            <?php foreach ($profiles as $kode => $profil) : ?>
                                <option value="<?= esc($kode) ?>" <?= $kode === $jenjang_aktif ? 'selected' : '' ?>>
                                    <?= esc($profil['nama']) ?> (<?= esc($kode) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg" type="submit">Simpan</button>
                </form>
            <?php else : ?>
                <p class="text-sm text-gray-600">
                    Jenjang: <strong><?= esc($profiles[$jenjang_aktif]['nama'] ?? $jenjang_aktif) ?></strong>
                </p>
            <?php endif; ?>
        </section>

        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h2 class="text-lg font-semibold text-gray-700 border-b pb-2 mb-4">Change Password</h2>
            <form action="<?= base_url('settings/update_password') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1" for="old_password">Password Lama</label>
                    <input class="<?= $inputClass ?>" id="old_password" name="old_password" type="password" autocomplete="current-password" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1" for="new_password">Password Baru</label>
                    <input class="<?= $inputClass ?>" id="new_password" name="new_password" type="password" autocomplete="new-password" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1" for="confirm_password">Ulangi Password Baru</label>
                    <input class="<?= $inputClass ?>" id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required>
                </div>
                <div class="flex justify-end">
                    <button class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg" type="submit">Update Password</button>
                </div>
            </form>
        </section>

        <?php if ($group_name === 'admin') : ?>
        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6 flex flex-col">
            <h2 class="text-lg font-semibold text-gray-700 border-b pb-2 mb-4">Backup Data</h2>
            <p class="text-sm text-gray-500">Unduh seluruh data database dalam satu file JSON. File upload soal tidak termasuk.</p>
            <a href="<?= base_url('settings/backup') ?>" class="mt-4 sm:mt-auto inline-flex items-center justify-center gap-2 bg-gray-800 hover:bg-gray-900 text-white font-bold py-2 px-4 rounded-lg">
                <i class="fas fa-download"></i> Download Backup
            </a>
        </section>

        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h2 class="text-lg font-semibold text-gray-700 border-b pb-2 mb-4">Restore Data</h2>
            <p class="text-sm text-gray-500 mb-4">Mengganti seluruh data saat ini dengan isi file backup. Anda akan logout setelah restore.</p>
            <form action="<?= base_url('settings/restore') ?>" method="post" enctype="multipart/form-data" class="space-y-3"
                onsubmit="return confirm('Restore akan mengganti seluruh data saat ini. Lanjutkan?')">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1" for="backup">File Backup (.json)</label>
                    <input id="backup" name="backup" type="file" accept=".json,application/json" required
                        class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-medium hover:file:bg-gray-200">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1" for="restore_password">Password Admin</label>
                    <input class="<?= $inputClass ?>" id="restore_password" name="confirm_password" type="password" autocomplete="current-password" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1" for="restore_konfirmasi">Ketik PULIHKAN</label>
                    <input class="<?= $inputClass ?>" id="restore_konfirmasi" name="konfirmasi" type="text" placeholder="PULIHKAN" required>
                </div>
                <button class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg" type="submit">Restore Backup</button>
            </form>
        </section>

        <section class="bg-white rounded-xl shadow-sm border border-red-200 p-5 sm:p-6 lg:col-span-2">
            <h2 class="text-lg font-semibold text-red-700 border-b border-red-100 pb-2 mb-4">Hapus Semua Data</h2>
            <p class="text-sm text-gray-600">Menghapus data ujian, soal, master data, dan akun non-admin. Akun admin, grup, dan pengaturan jenjang tetap disimpan. File upload soal ikut dihapus. Tindakan ini tidak bisa dibatalkan.</p>
            <form action="<?= base_url('settings/delete_all') ?>" method="post" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_auto] sm:items-end"
                onsubmit="return confirm('Hapus semua data? Tindakan ini tidak bisa dibatalkan.')">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1" for="wipe_password">Password Admin</label>
                    <input class="<?= $inputClass ?>" id="wipe_password" name="confirm_password" type="password" autocomplete="current-password" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1" for="wipe_konfirmasi">Ketik HAPUS SEMUA</label>
                    <input class="<?= $inputClass ?>" id="wipe_konfirmasi" name="konfirmasi" type="text" placeholder="HAPUS SEMUA" required>
                </div>
                <button class="w-full lg:w-auto bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg" type="submit">Hapus Semua</button>
            </form>
        </section>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>