<div class="space-y-4">
    <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
        <div class="flex items-start gap-4">
            <div class="w-11 h-11 shrink-0 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-lg">
                <i class="fas fa-user-shield"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">Panduan Admin</h2>
                <p class="text-sm text-gray-600 mt-1">
                    Admin memegang akses penuh: menyiapkan data akademik, akun, relasi, bank soal, jadwal ujian, dan memantau hasil.
                    Menu yang tersedia mengikuti role akun, jadi pastikan data dan hak akses rapi sebelum ujian dimulai.
                </p>
            </div>
        </div>
    </section>

    <div class="grid gap-4 md:grid-cols-2">
        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-database mr-2 text-blue-600"></i>1. Siapkan data master</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc pl-5">
                <li>Atur <strong>Jenis Pendidikan</strong> di Settings agar label menu mengikuti jenjang yang dipakai.</li>
                <li>Isi <?= esc(jenjang('jurusan')) ?>, <?= esc(jenjang('mapel')) ?>, <?= esc(jenjang('kelas')) ?>, <?= esc(jenjang('guru')) ?>, dan <?= esc(jenjang('siswa')) ?> dari menu Master.</li>
                <li>Gunakan menu Import untuk menambahkan data banyak sekaligus. Unduh template lebih dulu agar urutan kolom sesuai.</li>
                <li>Atur relasi <?= esc(jenjang('jurusan')) ?>-<?= esc(jenjang('mapel')) ?> dan <?= esc(jenjang('kelas')) ?>-<?= esc(jenjang('guru')) ?>.</li>
            </ul>
            <p class="mt-3 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg p-3">
                Saat <?= esc(jenjang('guru')) ?> atau <?= esc(jenjang('siswa')) ?> ditambahkan, akun login ikut dibuat. Username memakai <?= esc(jenjang('id_guru')) ?>/<?= esc(jenjang('id_siswa')) ?>; simpan password awal yang ditampilkan dan minta pengguna segera menggantinya.
            </p>
        </section>

        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-users-gear mr-2 text-blue-600"></i>2. Kelola akun dan akses</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc pl-5">
                <li>Menu Users menampilkan semua akun. Tombol Tambah dipakai untuk akun admin tambahan; akun <?= esc(jenjang('guru')) ?>/<?= esc(jenjang('siswa')) ?> dibuat dari data master.</li>
                <li>Akun yang nonaktif tidak bisa login. Akun sendiri tidak bisa dihapus atau dinonaktifkan dari menu ini.</li>
                <li>Jika pengguna lupa password, buka Users, edit akunnya, lalu isi password baru minimal 8 karakter.</li>
                <li>Gunakan password kuat dan jangan membagikan akun admin. Satu orang sebaiknya memakai satu akun.</li>
            </ul>
        </section>
    </div>

    <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
        <h3 class="font-semibold text-gray-800"><i class="fas fa-list-check mr-2 text-blue-600"></i>3. Siapkan soal dan ujian</h3>
        <ol class="mt-3 grid gap-3 sm:grid-cols-2 text-sm text-gray-600">
            <li class="flex gap-3"><span class="w-6 h-6 shrink-0 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold">1</span><span>Buka <strong>Bank Soal</strong>, pilih <?= esc(jenjang('mapel')) ?>, lalu isi pertanyaan, opsi A-E, kunci jawaban, dan bobot. File gambar/PDF bersifat opsional.</span></li>
            <li class="flex gap-3"><span class="w-6 h-6 shrink-0 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold">2</span><span>Pastikan jumlah soal pada <?= esc(jenjang('mapel')) ?> cukup untuk jumlah soal yang akan diujikan.</span></li>
            <li class="flex gap-3"><span class="w-6 h-6 shrink-0 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold">3</span><span>Buka <strong>Ujian</strong> lalu tambahkan jadwal: nama ujian, <?= esc(jenjang('mapel')) ?>, <?= esc(jenjang('guru')) ?>, jumlah soal, tanggal mulai, batas terlambat, durasi, dan jenis urutan soal.</span></li>
            <li class="flex gap-3"><span class="w-6 h-6 shrink-0 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold">4</span><span>Token ujian dibuat otomatis. Bagikan token kepada peserta saat ujian dimulai, atau ganti token jika diperlukan.</span></li>
        </ol>
        <p class="mt-3 text-xs text-gray-500">Soal diambil dari bank soal yang sesuai <?= esc(jenjang('mapel')) ?> ujian. Periksa kembali jadwal dan token sebelum peserta masuk.</p>
    </section>

    <div class="grid gap-4 md:grid-cols-2">
        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-square-poll-vertical mr-2 text-blue-600"></i>4. Pantau hasil</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc pl-5">
                <li>Menu <strong>Hasil Ujian</strong> menampilkan hasil seluruh ujian.</li>
                <li>Gunakan Detail untuk melihat rincian jawaban, atau PDF untuk mencetak laporan.</li>
                <li>Dashboard menampilkan ringkasan jumlah data dan ujian yang tersedia.</li>
            </ul>
        </section>

        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-floppy-disk mr-2 text-blue-600"></i>5. Backup dan pemeliharaan</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc pl-5">
                <li>Unduh backup database dari Settings sebelum perubahan besar.</li>
                <li>Restore mengganti seluruh data dan membuat semua pengguna logout. File upload soal tidak termasuk backup.</li>
                <li>Hapus Semua Data hanya menyisakan akun admin, grup, dan pengaturan jenjang. Baca peringatan sebelum menjalankan.</li>
            </ul>
        </section>
    </div>

    <section class="bg-amber-50 border border-amber-200 rounded-xl p-5 sm:p-6">
        <h3 class="font-semibold text-amber-800"><i class="fas fa-triangle-exclamation mr-2"></i>Yang perlu dihindari</h3>
        <ul class="mt-2 space-y-1 text-sm text-amber-800 list-disc pl-5">
            <li>Jangan menghapus data master yang masih dipakai ujian atau relasi.</li>
            <li>Jangan membagikan token atau akun admin di grup publik.</li>
            <li>Jangan menjalankan restore atau hapus semua data tanpa backup terbaru.</li>
        </ul>
    </section>
</div>
