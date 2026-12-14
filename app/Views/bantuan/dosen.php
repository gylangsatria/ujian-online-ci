<div class="space-y-4">
    <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
        <div class="flex items-start gap-4">
            <div class="w-11 h-11 shrink-0 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-lg">
                <i class="fas fa-chalkboard-user"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">Panduan <?= esc(jenjang('guru')) ?></h2>
                <p class="text-sm text-gray-600 mt-1">
                    <?= esc(jenjang('guru')) ?> menyiapkan bank soal, membuat jadwal ujian untuk <?= esc(jenjang('mapel')) ?> yang diampu,
                    membagikan token, lalu memantau hasil ujian. Data master dan akun pengguna dikelola admin.
                </p>
            </div>
        </div>
    </section>

    <div class="grid gap-4 md:grid-cols-2">
        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-right-to-bracket mr-2 text-indigo-600"></i>Sebelum mulai</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc pl-5">
                <li>Login memakai akun dari admin. Username biasanya <?= esc(jenjang('id_guru')) ?> dan password awal diberikan saat akun dibuat.</li>
                <li>Ganti password melalui menu Settings. Jika password default masih aktif, banner peringatan akan muncul di atas halaman.</li>
                <li>Pastikan admin sudah menetapkan <?= esc(jenjang('mapel')) ?> untuk akun Anda. Dari situ bank soal dan jadwal ujian akan dibuat.</li>
            </ul>
        </section>

        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-circle-question mr-2 text-indigo-600"></i>Bank soal</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc pl-5">
                <li>Buka menu <strong>Bank Soal</strong> lalu tambahkan soal: pertanyaan, opsi A-E, kunci jawaban, dan bobot nilai.</li>
                <li>File pendukung gambar/PDF dapat dilampirkan bila soal membutuhkan gambar atau dokumen.</li>
                <li>Soal dapat diedit, dihapus, diimpor dari Excel, atau diekspor. Unduh template import agar format kolom benar.</li>
                <li>Anda hanya dapat mengelola soal untuk <?= esc(jenjang('mapel')) ?> yang ditugaskan kepada akun Anda.</li>
            </ul>
        </section>
    </div>

    <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
        <h3 class="font-semibold text-gray-800"><i class="fas fa-calendar-plus mr-2 text-indigo-600"></i>Membuat jadwal ujian</h3>
        <ol class="mt-3 space-y-3 text-sm text-gray-600">
            <li class="flex gap-3"><span class="w-6 h-6 shrink-0 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold">1</span><span>Buka menu <strong>Ujian</strong>, lalu pilih <strong>Tambah</strong>. Pilih <?= esc(jenjang('mapel')) ?> dan isi nama ujian.</span></li>
            <li class="flex gap-3"><span class="w-6 h-6 shrink-0 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold">2</span><span>Tentukan jumlah soal, durasi dalam menit, tanggal mulai, dan batas terlambat. Pastikan jumlah soal tidak melebihi soal yang tersedia di bank soal.</span></li>
            <li class="flex gap-3"><span class="w-6 h-6 shrink-0 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold">3</span><span>Pilih metode urutan soal: acak atau sesuai input. Simpan jadwal; token ujian dibuat otomatis.</span></li>
            <li class="flex gap-3"><span class="w-6 h-6 shrink-0 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold">4</span><span>Bagikan token kepada peserta saat ujian dimulai. Token dapat diganti dari halaman ujian jika diperlukan.</span></li>
        </ol>
    </section>

    <div class="grid gap-4 md:grid-cols-2">
        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-square-poll-vertical mr-2 text-indigo-600"></i>Memantau hasil</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc pl-5">
                <li>Menu <strong>Hasil Ujian</strong> menampilkan hasil untuk ujian yang Anda buat.</li>
                <li>Buka Detail untuk melihat rincian jawaban peserta, atau PDF untuk mencetak laporan.</li>
                <li>Anda hanya dapat melihat hasil dan mengubah jadwal milik sendiri; data <?= esc(jenjang('guru')) ?> lain tidak dapat diakses.</li>
            </ul>
        </section>

        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-clock mr-2 text-indigo-600"></i>Saat ujian berlangsung</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc pl-5">
                <li>Pastikan jadwal, jumlah soal, dan token sudah benar sebelum peserta mulai.</li>
                <li>Jangan mengubah atau menghapus jadwal saat peserta sedang mengerjakan.</li>
                <li>Peserta yang terkendala dapat diminta login ulang; jawaban yang sudah dipilih tersimpan per soal.</li>
            </ul>
        </section>
    </div>

    <section class="bg-amber-50 border border-amber-200 rounded-xl p-5 sm:p-6">
        <h3 class="font-semibold text-amber-800"><i class="fas fa-key mr-2"></i>Penting</h3>
        <ul class="mt-2 space-y-1 text-sm text-amber-800 list-disc pl-5">
            <li>Jangan membagikan token sebelum waktu ujian dimulai.</li>
            <li>Periksa kembali kunci jawaban dan bobot soal sebelum ujian dipublikasikan ke peserta.</li>
            <li>Hubungi admin jika membutuhkan perubahan data master atau akun.</li>
        </ul>
    </section>
</div>
