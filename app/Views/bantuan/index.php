<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $tabClass = 'inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold transition-colors'; ?>
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <p class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Pusat Bantuan</p>
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mt-1">Bantuan Ujian Online</h1>
        <p class="text-sm sm:text-base text-gray-600 mt-2 max-w-3xl">
            Panduan penggunaan aplikasi, alur kerja, dan cara mengikuti ujian. Pilih role di bawah untuk melihat panduan yang sesuai.
        </p>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 shrink-0 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-sm font-bold">1</span>
                <p class="text-sm font-semibold text-gray-800">Admin menyiapkan data</p>
            </div>
            <p class="text-xs text-gray-500 mt-2">Master data, akun, relasi, dan pengaturan aplikasi.</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 shrink-0 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-sm font-bold">2</span>
                <p class="text-sm font-semibold text-gray-800"><?= esc(jenjang('guru')) ?> menyusun ujian</p>
            </div>
            <p class="text-xs text-gray-500 mt-2">Bank soal, jadwal, durasi, dan token ujian.</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 shrink-0 rounded-lg bg-green-100 text-green-700 flex items-center justify-center text-sm font-bold">3</span>
                <p class="text-sm font-semibold text-gray-800"><?= esc(jenjang('siswa')) ?> mengerjakan</p>
            </div>
            <p class="text-xs text-gray-500 mt-2">Masuk dengan token, menjawab, lalu menyelesaikan ujian.</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 shrink-0 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-sm font-bold">4</span>
                <p class="text-sm font-semibold text-gray-800">Hasil dan laporan</p>
            </div>
            <p class="text-xs text-gray-500 mt-2">Nilai, detail jawaban, dan cetak hasil dalam PDF.</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-2 mb-4 overflow-x-auto">
        <nav class="flex min-w-max gap-1" aria-label="Panduan per role">
            <a href="<?= base_url('bantuan?role=admin') ?>" class="<?= $tabClass ?> <?= $active_role === 'admin' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' ?>" <?= $active_role === 'admin' ? 'aria-current="page"' : '' ?>>
                <i class="fas fa-user-shield"></i> Admin
            </a>
            <a href="<?= base_url('bantuan?role=dosen') ?>" class="<?= $tabClass ?> <?= $active_role === 'dosen' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' ?>" <?= $active_role === 'dosen' ? 'aria-current="page"' : '' ?>>
                <i class="fas fa-chalkboard-user"></i> <?= esc(jenjang('guru')) ?>
            </a>
            <a href="<?= base_url('bantuan?role=mahasiswa') ?>" class="<?= $tabClass ?> <?= $active_role === 'mahasiswa' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' ?>" <?= $active_role === 'mahasiswa' ? 'aria-current="page"' : '' ?>>
                <i class="fas fa-user-graduate"></i> <?= esc(jenjang('siswa')) ?>
            </a>
        </nav>
    </div>

    <?= $this->include('bantuan/' . $active_role) ?>

    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-5 sm:p-6">
        <h2 class="font-semibold text-gray-800"><i class="fas fa-circle-info mr-2 text-blue-600"></i>Pertanyaan umum</h2>
        <div class="mt-3 divide-y divide-blue-100">
            <details class="py-3">
                <summary class="cursor-pointer text-sm font-medium text-gray-800">Lupa password, bagaimana cara mengatasinya?</summary>
                <p class="text-sm text-gray-600 mt-2">Hubungi admin. Admin dapat mengubah password akun melalui menu Users, lalu login dengan password baru dan menggantinya di Settings.</p>
            </details>
            <details class="py-3">
                <summary class="cursor-pointer text-sm font-medium text-gray-800">Token ujian ditolak atau berubah?</summary>
                <p class="text-sm text-gray-600 mt-2">Pastikan token diketik dengan benar dan sesuai ujian yang dipilih. Token dapat diganti oleh <?= esc(jenjang('guru')) ?> yang membuat jadwal; minta token terbaru sebelum memulai.</p>
            </details>
            <details class="py-3">
                <summary class="cursor-pointer text-sm font-medium text-gray-800">Ujian tidak muncul di daftar?</summary>
                <p class="text-sm text-gray-600 mt-2">Pastikan sudah login dengan akun yang benar, jadwal ujian sudah dibuat, dan halaman di-refresh. Jika tetap tidak muncul, hubungi <?= esc(jenjang('guru')) ?> atau admin.</p>
            </details>
            <details class="py-3">
                <summary class="cursor-pointer text-sm font-medium text-gray-800">Koneksi terputus saat ujian?</summary>
                <p class="text-sm text-gray-600 mt-2">Jawaban disimpan setiap kali opsi dipilih. Login kembali, buka ujian yang sama, lalu lanjutkan. Segera selesaikan sebelum waktu habis.</p>
            </details>
            <details class="py-3">
                <summary class="cursor-pointer text-sm font-medium text-gray-800">Mengapa nilai belum muncul?</summary>
                <p class="text-sm text-gray-600 mt-2">Nilai dihitung setelah ujian diselesaikan. Jika waktu habis, ujian akan diselesaikan otomatis oleh sistem.</p>
            </details>
            <details class="py-3">
                <summary class="cursor-pointer text-sm font-medium text-gray-800">Apakah data bisa dicadangkan?</summary>
                <p class="text-sm text-gray-600 mt-2">Admin dapat mengunduh backup database dari Settings. File upload soal tidak termasuk dalam backup. Baca petunjuk restore sebelum mengganti data.</p>
            </details>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
