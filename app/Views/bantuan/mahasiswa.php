<div class="space-y-4">
    <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
        <div class="flex items-start gap-4">
            <div class="w-11 h-11 shrink-0 rounded-xl bg-green-100 text-green-700 flex items-center justify-center text-lg">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">Panduan <?= esc(jenjang('siswa')) ?></h2>
                <p class="text-sm text-gray-600 mt-1">
                    Sebagai <?= esc(jenjang('siswa')) ?>, Anda dapat melihat ujian yang tersedia, masuk dengan token dari
                    <?= esc(jenjang('guru')) ?>, mengerjakan soal, lalu melihat hasil dan mengunduh laporannya.
                </p>
            </div>
        </div>
    </section>

    <div class="grid gap-4 md:grid-cols-2">
        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-right-to-bracket mr-2 text-green-600"></i>Persiapan</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc pl-5">
                <li>Login memakai username (biasanya <?= esc(jenjang('id_siswa')) ?>) atau email, beserta password dari admin.</li>
                <li>Ganti password awal melalui menu Settings. Jangan memakai password yang mudah ditebak.</li>
                <li>Gunakan browser yang diperbarui, koneksi yang stabil, dan perangkat yang nyaman untuk membaca soal.</li>
                <li>Catat token yang diberikan <?= esc(jenjang('guru')) ?> sebelum menekan tombol mulai.</li>
            </ul>
        </section>

        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-clipboard-list mr-2 text-green-600"></i>Melihat ujian</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc pl-5">
                <li>Buka menu <strong>Ujian</strong> untuk melihat daftar ujian yang tersedia.</li>
                <li>Setiap kartu menampilkan <?= esc(jenjang('mapel')) ?>, nama ujian, <?= esc(jenjang('guru')) ?>, durasi, jumlah soal, dan waktu mulai.</li>
                <li>Tekan <strong>Kerjakan Sekarang</strong> pada ujian yang sesuai, lalu masukkan token.</li>
                <li>Jika ujian tidak terlihat, refresh halaman atau hubungi <?= esc(jenjang('guru')) ?>/admin.</li>
            </ul>
        </section>
    </div>

    <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
        <h3 class="font-semibold text-gray-800"><i class="fas fa-pen-to-square mr-2 text-green-600"></i>Cara mengerjakan ujian</h3>
        <ol class="mt-3 space-y-3 text-sm text-gray-600">
            <li class="flex gap-3"><span class="w-6 h-6 shrink-0 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-xs font-bold">1</span><span>Pilih ujian, lalu masukkan token yang diberikan <?= esc(jenjang('guru')) ?>. Tekan <strong>Mulai Ujian</strong>.</span></li>
            <li class="flex gap-3"><span class="w-6 h-6 shrink-0 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-xs font-bold">2</span><span>Baca soal dan pilih satu jawaban A-E. Jawaban otomatis disimpan setiap kali Anda memilih opsi.</span></li>
            <li class="flex gap-3"><span class="w-6 h-6 shrink-0 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-xs font-bold">3</span><span>Gunakan tombol Sebelumnya, Berikutnya, atau nomor soal untuk berpindah. Periksa kembali jawaban sebelum selesai.</span></li>
            <li class="flex gap-3"><span class="w-6 h-6 shrink-0 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-xs font-bold">4</span><span>Tekan <strong>Selesai</strong> setelah semua jawaban diisi dan konfirmasi. Setelah selesai, jawaban tidak dapat diubah.</span></li>
        </ol>
        <div class="mt-4 bg-green-50 border border-green-200 rounded-lg p-3 text-sm text-green-800">
            <i class="fas fa-hourglass-half mr-2"></i>Timer berjalan sesuai durasi ujian. Jika waktu habis, ujian akan diselesaikan otomatis oleh sistem.
        </div>
    </section>

    <div class="grid gap-4 md:grid-cols-2">
        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-wifi mr-2 text-green-600"></i>Jika koneksi terputus</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc pl-5">
                <li>Jangan panik. Login kembali dengan akun yang sama, lalu buka ujian tersebut.</li>
                <li>Sistem akan melanjutkan pengerjaan yang sama; jawaban yang sudah dipilih tetap tersimpan.</li>
                <li>Segera lanjutkan sebelum waktu ujian habis.</li>
            </ul>
        </section>

        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-square-poll-vertical mr-2 text-green-600"></i>Melihat hasil</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc pl-5">
                <li>Setelah ujian selesai, buka menu <strong>Hasil Ujian</strong> untuk melihat nilai dan jumlah jawaban benar.</li>
                <li>Tekan Detail untuk melihat rincian, atau PDF untuk mengunduh laporan hasil.</li>
                <li>Jika nilai belum muncul, pastikan ujian sudah diselesaikan dan halaman di-refresh.</li>
            </ul>
        </section>
    </div>

    <section class="bg-amber-50 border border-amber-200 rounded-xl p-5 sm:p-6">
        <h3 class="font-semibold text-amber-800"><i class="fas fa-triangle-exclamation mr-2"></i>Penting saat ujian</h3>
        <ul class="mt-2 space-y-1 text-sm text-amber-800 list-disc pl-5">
            <li>Gunakan token yang benar dan jangan membagikannya kepada peserta lain.</li>
            <li>Jangan menutup browser atau mematikan perangkat sebelum menekan Selesai, kecuali benar-benar terpaksa.</li>
            <li>Pastikan semua soal sudah dijawab. Jawaban tidak dapat diubah setelah ujian diselesaikan.</li>
            <li>Hubungi <?= esc(jenjang('guru')) ?> atau admin jika token ditolak, ujian tidak muncul, atau akun tidak bisa login.</li>
        </ul>
    </section>
</div>
