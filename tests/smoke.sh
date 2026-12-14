#!/usr/bin/env bash
# Smoke test end-to-end. Butuh stack docker-compose jalan.
# Pemakaian: tests/smoke.sh [base_url]
set -uo pipefail

BASE=${1:-${BASE:-http://localhost:8080}}
DBC=${DBC:-ci4-db}
SEED_DOSEN=${SEED_DOSEN:-1980010101}
SEED_MHS=${SEED_MHS:-2024001}
PASS=0 FAIL=0
FAILED=()
JARS=$(mktemp -d)
BODY="$JARS/body"

q() { docker exec -i "$DBC" sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" -N ujianonline' 2>/dev/null; }

cleanup() {
    q <<SQL
DELETE FROM h_ujian WHERE ujian_id IN (SELECT id_ujian FROM m_ujian WHERE nama_ujian = 'Smoke ujian');
DELETE FROM tb_soal WHERE soal LIKE 'Smoke soal%' OR soal LIKE 'Ibu kota Indonesia%';
DELETE FROM m_ujian WHERE nama_ujian = 'Smoke ujian';
DELETE FROM users_groups WHERE user_id IN (SELECT id FROM users WHERE username IN ('99990001','99990002','99990003','99990004','99991001','99991003'));
DELETE FROM users WHERE username IN ('99990001','99990002','99990003','99990004','99991001','99991003');
DELETE FROM kelas_dosen WHERE kelas_id IN (SELECT id_kelas FROM kelas WHERE nama_kelas = 'Smoke Kelas');
DELETE FROM jurusan_matkul WHERE jurusan_id IN (SELECT id_jurusan FROM jurusan WHERE nama_jurusan = 'Smoke Jurusan');
DELETE FROM mahasiswa WHERE nim IN ('99990002','99991001');
DELETE FROM dosen WHERE nip IN ('99990001','99991003');
DELETE FROM kelas WHERE nama_kelas = 'Smoke Kelas';
DELETE FROM matkul WHERE nama_matkul = 'Smoke Matkul';
DELETE FROM jurusan WHERE nama_jurusan = 'Smoke Jurusan';
DELETE FROM jurusan WHERE nama_jurusan LIKE 'Smoke Bulk%';
UPDATE app_settings SET value = 'SMP';
SQL
    rm -rf "$JARS"
}
trap cleanup EXIT

check() { # nama expected actual
    if [ "$2" = "$3" ]; then PASS=$((PASS+1)); echo "PASS  $1 ($3)"
    else FAIL=$((FAIL+1)); FAILED+=("$1: expected $2, got $3"); echo "FAIL  $1 (expected $2, got $3)"; fi
}

get() { # nama jar path expected [extra curl args]
    local name=$1 jar=$2 path=$3 exp=$4; shift 4
    local code
    code=$(curl -s -b "$jar" -c "$jar" -o "$BODY" -w '%{http_code}' "$@" "$BASE$path")
    check "$name" "$exp" "$code"
}

post() { # nama jar path expected [curl args...]
    local name=$1 jar=$2 path=$3 exp=$4; shift 4
    local code
    code=$(curl -s -b "$jar" -c "$jar" -o "$BODY" -w '%{http_code}' "$@" "$BASE$path")
    check "$name" "$exp" "$code"
}

login() { # jar user pass -> location
    local jar=$1 u=$2 p=$3
    : > "$jar"
    curl -s -c "$jar" -b "$jar" -o /dev/null "$BASE/login"
    curl -s -c "$jar" -b "$jar" -o /dev/null -w '%{redirect_url}' -d "identity=$u&password=$p" "$BASE/login"
}

echo "== Prasyarat =="
if ! curl -s -o /dev/null "$BASE/login"; then echo "App tidak merespons di $BASE"; exit 2; fi
if ! q <<< 'SELECT 1' >/dev/null; then echo "Tidak bisa akses DB container $DBC"; exit 2; fi
echo "ok"

ADM="$JARS/adm" DOS="$JARS/dos" MHS="$JARS/mhs"

echo "== Auth & role =="
check "login admin"       "$BASE/dashboard" "$(login "$ADM" Administrator password)"
check "login dosen"       "$BASE/dashboard" "$(login "$DOS" "$SEED_DOSEN" password)"
check "login mahasiswa"   "$BASE/dashboard" "$(login "$MHS" "$SEED_MHS" password)"
check "login salah password" "$BASE/login" "$(login "$JARS/bad" Administrator salah)"
get "anon /"          "$JARS/anon" "/" 200
get "anon /dashboard" "$JARS/anon" "/dashboard" 302
get "banner password default" "$ADM" "/dashboard" 200
check "banner tampil (password default)" "1" "$(grep -c 'password default' "$BODY")"

echo "== Halaman GET per role =="
for p in dashboard jurusan jurusan/create matkul matkul/create dosen dosen/create \
         kelas kelas/create mahasiswa mahasiswa/create jurusan-matkul jurusan-matkul/create \
         kelas-dosen kelas-dosen/create users users/edit/1 settings soal soal/create \
         soal/import ujian ujian/add ujian/edit/1 hasilujian; do
    get "admin GET /$p" "$ADM" "/$p" 200
done

get "admin GET /jurusan/update/1" "$ADM" "/jurusan/update/1" 200
get "settings admin"            "$ADM" "/settings" 200
check "kartu backup tampil" "1" "$(grep -c 'Backup Data' "$BODY")"
get "bantuan admin"             "$ADM" "/bantuan" 200
check "bantuan role admin" "1" "$(grep -c 'Panduan Admin' "$BODY")"
get "bantuan dosen"             "$DOS" "/bantuan?role=dosen" 200
check "bantuan role dosen" "1" "$(grep -c 'Membuat jadwal ujian' "$BODY")"
get "bantuan mahasiswa"         "$MHS" "/bantuan?role=mahasiswa" 200
check "bantuan role mahasiswa" "1" "$(grep -c 'Cara mengerjakan ujian' "$BODY")"
get "backup admin"              "$ADM" "/settings/backup" 200
check "format backup" "1" "$(grep -c '"format":"ujian-online-backup"' "$BODY")"
get "backup dosen (denied)"     "$DOS" "/settings/backup" 302
post "restore password salah"   "$ADM" "/settings/restore" 303 -d "confirm_password=salah&konfirmasi=PULIHKAN"
post "hapus semua password salah" "$ADM" "/settings/delete_all" 303 -d "confirm_password=salah&konfirmasi=HAPUS SEMUA"
get "dosen GET /dashboard"        "$DOS" "/dashboard" 200
get "dosen GET /soal"             "$DOS" "/soal" 200
get "dosen GET /ujian"            "$DOS" "/ujian" 200
get "dosen GET /hasilujian"       "$DOS" "/hasilujian" 200
get "dosen GET /users (denied)"   "$DOS" "/users" 302
get "dosen GET /mahasiswa (denied)" "$DOS" "/mahasiswa" 302
get "mhs GET /dashboard"          "$MHS" "/dashboard" 200
get "mhs GET /tes"                "$MHS" "/tes" 200
get "mhs GET /hasilujian"         "$MHS" "/hasilujian" 200
get "mhs GET /soal (denied)"      "$MHS" "/soal" 302

echo "== CRUD master =="
post "create jurusan" "$ADM" "/jurusan/create" 303 -d 'nama_jurusan=Smoke Jurusan'
JUR=$(q <<< "SELECT id_jurusan FROM jurusan WHERE nama_jurusan='Smoke Jurusan'")
[ -n "$JUR" ] && echo "      jurusan id=$JUR" || FAILED+=("jurusan tidak terbuat")

post "create matkul" "$ADM" "/matkul/create" 303 -d 'nama_matkul=Smoke Matkul'
MAT=$(q <<< "SELECT id_matkul FROM matkul WHERE nama_matkul='Smoke Matkul'")
[ -n "$MAT" ] && echo "      matkul id=$MAT" || FAILED+=("matkul tidak terbuat")

post "create kelas" "$ADM" "/kelas/create" 303 -d "nama_kelas=Smoke Kelas&jurusan_id=$JUR"
KEL=$(q <<< "SELECT id_kelas FROM kelas WHERE nama_kelas='Smoke Kelas'")
[ -n "$KEL" ] && echo "      kelas id=$KEL" || FAILED+=("kelas tidak terbuat")

post "create jurusan-matkul" "$ADM" "/jurusan-matkul/create" 303 -d "jurusan_id=$JUR&matkul_id=$MAT"
post "create dosen (+akun)" "$ADM" "/dosen/create" 303 \
    -d "nip=99990001&nama_dosen=Smoke Dosen&email=smoke.dosen@example.com&matkul_id=$MAT"
DOSEN=$(q <<< "SELECT id_dosen FROM dosen WHERE nip='99990001'")
DOSUID=$(q <<< "SELECT id FROM users WHERE username='99990001'")
[ -n "$DOSEN" ] && [ -n "$DOSUID" ] && echo "      dosen id=$DOSEN, user id=$DOSUID" || FAILED+=("akun dosen gagal dibuat")

post "create mahasiswa (+akun)" "$ADM" "/mahasiswa/create" 303 \
    -d "nim=99990002&nama=Smoke Mahasiswa&email=smoke.mhs@example.com&jenis_kelamin=L&kelas_id=$KEL"
MHSID=$(q <<< "SELECT id_mahasiswa FROM mahasiswa WHERE nim='99990002'")
MHSUID=$(q <<< "SELECT id FROM users WHERE username='99990002'")
[ -n "$MHSID" ] && [ -n "$MHSUID" ] && echo "      mahasiswa id=$MHSID, user id=$MHSUID" || FAILED+=("akun mahasiswa gagal dibuat")

post "create kelas-dosen" "$ADM" "/kelas-dosen/create" 303 -d "kelas_id=$KEL&dosen_id=$DOSEN"

echo "== Bulk import CSV =="
get "dosen import form" "$ADM" "/dosen/import" 200
get "template dosen csv" "$ADM" "/dosen/template" 200
check "header template dosen" "nip,nama_dosen,email,matkul_id,password" "$(head -n1 "$BODY")"
get "mahasiswa import form" "$ADM" "/mahasiswa/import" 200
get "template mahasiswa csv" "$ADM" "/mahasiswa/template" 200
check "header template mahasiswa" "nim,nama,email,jenis_kelamin,kelas_id,password" "$(head -n1 "$BODY")"

printf 'nip,nama_dosen,email,matkul_id,password\n99991003,Import Dosen,import.dosen@example.com,%s,Rahasia123\n' "$MAT" > "$JARS/dosen.csv"
post "import dosen csv" "$ADM" "/dosen/import" 303 -F "csv=@$JARS/dosen.csv"
check "dosen hasil import" "1" "$(q <<< "SELECT COUNT(*) FROM dosen WHERE nip='99991003'")"
check "grup akun dosen import" "dosen" "$(q <<< 'SELECT g.name FROM users u JOIN users_groups ug ON ug.user_id=u.id JOIN `groups` g ON g.id=ug.group_id WHERE u.username="99991003"')"
check "flag password dosen import" "1" "$(q <<< "SELECT must_change_password FROM users WHERE username='99991003'")"

printf 'nim,nama,email,jenis_kelamin,kelas_id,password\n99991001,Import Satu,import.satu@example.com,P,%s,Rahasia123\n99991002,Import Salah,import.salah@example.com,X,%s,Rahasia123\n' "$KEL" "$KEL" > "$JARS/mhs.csv"
post "import mahasiswa csv" "$ADM" "/mahasiswa/import" 303 -F "csv=@$JARS/mhs.csv"
check "baris valid masuk" "1" "$(q <<< "SELECT COUNT(*) FROM mahasiswa WHERE nim='99991001'")"
check "baris invalid dilewati" "0" "$(q <<< "SELECT COUNT(*) FROM mahasiswa WHERE nim='99991002'")"
get "pesan error import" "$ADM" "/mahasiswa/import" 200
check "error baris invalid tampil" "1" "$(grep -c 'Baris 3: jenis_kelamin' "$BODY")"

NEW="$JARS/new"
check "login user hasil import" "$BASE/dashboard" "$(login "$NEW" 99991001 Rahasia123)"
get "banner user import" "$NEW" "/dashboard" 200
check "banner user import tampil" "1" "$(grep -c 'password default' "$BODY")"
get "settings user import" "$NEW" "/settings" 200
post "ganti password user import" "$NEW" "/settings/update_password" 303 \
    -d "old_password=Rahasia123&new_password=RahasiaBaru123&confirm_password=RahasiaBaru123"
check "flag password jadi 0" "0" "$(q <<< "SELECT must_change_password FROM users WHERE username='99991001'")"
get "dashboard user import" "$NEW" "/dashboard" 200
check "banner hilang setelah ganti" "0" "$(grep -c 'password default' "$BODY")"
check "login password baru" "$BASE/dashboard" "$(login "$NEW" 99991001 RahasiaBaru123)"

post "import ulang (duplikat)" "$ADM" "/mahasiswa/import" 303 -F "csv=@$JARS/mhs.csv"
get "pesan duplikat" "$ADM" "/mahasiswa/import" 200
check "duplikat ditolak" "1" "$(grep -c 'Baris 2: NIM atau email sudah terdaftar' "$BODY")"

echo "== Bank soal =="
post "create soal" "$ADM" "/soal/create" 303 \
    -d "dosen_id=$DOSEN&matkul_id=$MAT&bobot=1&soal=Smoke soal satu&opsi_a=A1&opsi_b=B1&opsi_c=C1&opsi_d=D1&opsi_e=E1&jawaban=A"
SOAL=$(q <<< "SELECT id_soal FROM tb_soal WHERE soal='Smoke soal satu'")
[ -n "$SOAL" ] && echo "      soal id=$SOAL" || FAILED+=("soal tidak terbuat")

post "update soal" "$ADM" "/soal/update/$SOAL" 303 \
    -d "dosen_id=$DOSEN&matkul_id=$MAT&bobot=1&soal=Smoke soal satu&opsi_a=A2&opsi_b=B1&opsi_c=C1&opsi_d=D1&opsi_e=E1&jawaban=A"
check "soal updated" "A2" "$(q <<< "SELECT opsi_a FROM tb_soal WHERE id_soal=$SOAL")"

echo "smoke file soal" > "$JARS/berkas.txt"
post "create soal + upload" "$ADM" "/soal/create" 303 \
    -F "file=@$JARS/berkas.txt" -F "dosen_id=$DOSEN" -F "matkul_id=$MAT" -F "bobot=1" \
    -F "soal=Smoke soal file" -F "opsi_a=A" -F "opsi_b=B" -F "opsi_c=C" -F "opsi_d=D" -F "opsi_e=E" -F "jawaban=A"
FID=$(q <<< "SELECT id_soal FROM tb_soal WHERE soal='Smoke soal file'")
FNAME=$(q <<< "SELECT file FROM tb_soal WHERE id_soal=$FID")
if [ -n "$FNAME" ] && docker exec ci4-app test -f "/var/www/html/public/uploads/soal/$FNAME"; then
    PASS=$((PASS+1)); echo "PASS  file soal tersimpan ($FNAME)"
else
    FAIL=$((FAIL+1)); FAILED+=("file soal tidak tersimpan"); echo "FAIL  file soal tidak tersimpan"
fi
get "delete soal berfile" "$ADM" "/soal/delete/$FID" 302
if docker exec ci4-app test -f "/var/www/html/public/uploads/soal/$FNAME"; then
    FAIL=$((FAIL+1)); FAILED+=("file soal tidak terhapus"); echo "FAIL  file soal tidak terhapus"
else
    PASS=$((PASS+1)); echo "PASS  file soal ikut terhapus"
fi

get "soal export xlsx" "$ADM" "/soal/export?matkul_id=$MAT" 200
check "export mime" "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" "$(file -b --mime-type "$BODY")"
get "soal template xlsx" "$ADM" "/soal/template" 200
cp "$BODY" "$JARS/template.xlsx"
post "soal import xlsx" "$ADM" "/soal/import" 303 \
    -F "file_excel=@$JARS/template.xlsx;type=application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" \
    -F "matkul_id=$MAT" -F "dosen_id=$DOSEN"
check "hasil import" "1" "$(q <<< "SELECT COUNT(*) FROM tb_soal WHERE soal LIKE 'Ibu kota Indonesia%'")"
IMPORTED=$(q <<< "SELECT id_soal FROM tb_soal WHERE soal LIKE 'Ibu kota Indonesia%'")
get "delete soal hasil import" "$ADM" "/soal/delete/$IMPORTED" 302


echo "== Ujian & tes =="
post "create ujian" "$ADM" "/ujian/save" 303 \
    -d "dosen_id=$DOSEN&matkul_id=$MAT&nama_ujian=Smoke ujian&jumlah_soal=1&tgl_mulai=2026-01-01 08:00:00&terlambat=2027-01-01 08:00:00&waktu=30&jenis=urut&token=SMK01"
UJIAN=$(q <<< "SELECT id_ujian FROM m_ujian WHERE nama_ujian='Smoke ujian'")
TK=$(q <<< "SELECT token FROM m_ujian WHERE id_ujian=$UJIAN")
[ -n "$UJIAN" ] && echo "      ujian id=$UJIAN token=$TK" || FAILED+=("ujian tidak terbuat")

get "ujian edit form" "$ADM" "/ujian/edit/$UJIAN" 200
post "ujian edit" "$ADM" "/ujian/save" 303 \
    -d "id_ujian=$UJIAN&dosen_id=$DOSEN&matkul_id=$MAT&nama_ujian=Smoke ujian&jumlah_soal=1&tgl_mulai=2026-01-01 08:00:00&terlambat=2027-01-01 08:00:00&waktu=30&jenis=acak&token=$TK"
get "ujian refresh token" "$ADM" "/ujian/token/$UJIAN" 200
TK=$(q <<< "SELECT token FROM m_ujian WHERE id_ujian=$UJIAN")

get "mhs tes/token" "$MHS" "/tes/token/$UJIAN" 200
post "mhs cek_token salah" "$MHS" "/tes/cek_token" 200 -d "id_ujian=$UJIAN&token=XXXXX"
grep -q '"status":false' "$BODY" && { PASS=$((PASS+1)); echo "PASS  cek_token salah"; } || { FAIL=$((FAIL+1)); FAILED+=("cek_token salah tidak false"); }
post "mhs cek_token benar" "$MHS" "/tes/cek_token" 200 -d "id_ujian=$UJIAN&token=$TK"
grep -q '"status":true' "$BODY" && { PASS=$((PASS+1)); echo "PASS  cek_token benar"; } || { FAIL=$((FAIL+1)); FAILED+=("cek_token benar tidak true"); }

HASIL_URL=$(curl -s -b "$MHS" -c "$MHS" -o /dev/null -w '%{redirect_url}' "$BASE/tes/mulai/$UJIAN")
HASIL=${HASIL_URL##*/}
[ -n "$HASIL" ] && echo "      hasil ujian id=$HASIL" || FAILED+=("mulai tes gagal")
get "mhs kerjakan" "$MHS" "/tes/kerjakan/$HASIL" 200
ANS_SOAL=$(q <<< "SELECT SUBSTRING_INDEX(list_soal, ',', 1) FROM h_ujian WHERE id=$HASIL")
ANS_KEY=$(q <<< "SELECT jawaban FROM tb_soal WHERE id_soal=$ANS_SOAL")
post "mhs simpan_satu" "$MHS" "/tes/simpan_satu" 200 -d "id_hasil=$HASIL&id_soal=$ANS_SOAL&jawaban=$ANS_KEY"
post "mhs selesai" "$MHS" "/tes/selesai" 303 -d "id_hasil=$HASIL"
check "nilai terisi" "1" "$(q <<< "SELECT jml_benar FROM h_ujian WHERE id=$HASIL")"

echo "== Hasil ujian =="
get "admin hasilujian"   "$ADM" "/hasilujian" 200
get "admin detail hasil" "$ADM" "/hasilujian/detail/$HASIL" 200
get "admin cetak pdf"    "$ADM" "/hasilujian/cetak/$HASIL" 200
get "dosen hasilujian"   "$DOS" "/hasilujian" 200
get "dosen detail hasil orang lain (denied)" "$DOS" "/hasilujian/detail/$HASIL" 302
get "mhs hasilujian"     "$MHS" "/hasilujian" 200
get "mhs detail hasil"   "$MHS" "/hasilujian/detail/$HASIL" 200
get "mhs detail hasil tidak ada" "$MHS" "/hasilujian/detail/999999" 302

echo "== Users & settings =="
get "users edit akun mhs" "$ADM" "/users/edit/$MHSUID" 200
post "users reset password mhs" "$ADM" "/users/update" 303 \
    -d "id=$MHSUID&first_name=Smoke&last_name=Mahasiswa&email=smoke.mhs@example.com&phone=&password=SmokePass123"
get "users deactivate mhs" "$ADM" "/users/deactivate/$MHSUID" 302
check "login akun disabled" "$BASE/login" "$(login "$JARS/x1" 99990002 SmokePass123)"
get "users activate mhs" "$ADM" "/users/activate/$MHSUID" 302
check "login akun aktif" "$BASE/dashboard" "$(login "$JARS/x2" 99990002 SmokePass123)"
post "users update tanpa last_name" "$ADM" "/users/update" 303 \
    -d "id=$MHSUID&first_name=Smoke&last_name=&email=smoke.mhs@example.com&phone=&password="
check "last_name kosong tersimpan" "" "$(q <<< "SELECT last_name FROM users WHERE id=$MHSUID")"

echo "== Tambah admin =="
get "users form tambah admin" "$ADM" "/users/create" 200
post "users tambah admin" "$ADM" "/users/store" 303 \
    -d "first_name=Smoke&last_name=Admin&username=99990003&email=smoke.admin@example.com&phone=&password=SmokePass123"
check "grup admin baru" "admin" "$(q <<< 'SELECT g.name FROM users u JOIN users_groups ug ON ug.user_id=u.id JOIN `groups` g ON g.id=ug.group_id WHERE u.username="99990003"')"
check "flag password admin baru" "1" "$(q <<< "SELECT must_change_password FROM users WHERE username='99990003'")"
check "login admin baru" "$BASE/dashboard" "$(login "$JARS/x4" 99990003 SmokePass123)"
post "users tambah admin duplikat" "$ADM" "/users/store" 303 \
    -d "first_name=Smoke&last_name=Admin&username=99990003&email=smoke.admin2@example.com&phone=&password=SmokePass123"
check "user duplikat tidak dibuat" "1" "$(q <<< "SELECT COUNT(*) FROM users WHERE username='99990003'")"
get "dosen buka form admin (denied)" "$DOS" "/users/create" 302
post "dosen tambah admin (denied)" "$DOS" "/users/store" 303 \
    -d "first_name=Evil&username=99990004&email=evil@example.com&password=EvilPass123"
check "admin tidak dibuat oleh dosen" "0" "$(q <<< "SELECT COUNT(*) FROM users WHERE username='99990004'")"

post "settings ganti password" "$ADM" "/settings/update_password" 303 \
    -d "old_password=password&new_password=SmokePass123&confirm_password=SmokePass123"
check "login admin password baru" "$BASE/dashboard" "$(login "$JARS/x3" Administrator SmokePass123)"
post "settings kembalikan password" "$ADM" "/settings/update_password" 303 \
    -d "old_password=SmokePass123&new_password=password&confirm_password=password"
check "login admin password lama" "$BASE/dashboard" "$(login "$ADM" Administrator password)"
q <<< "UPDATE users SET must_change_password=1 WHERE username='Administrator'"

echo "== Jenjang pendidikan =="
post "jenjang -> Kuliah" "$ADM" "/settings/update_jenjang" 303 -d "jenjang=Kuliah"
get "label mahasiswa (Kuliah)" "$ADM" "/mahasiswa" 200
check "label berubah ke Mahasiswa" "1" "$(grep -c 'Tambah Mahasiswa' "$BODY")"
post "jenjang -> SD" "$ADM" "/settings/update_jenjang" 303 -d "jenjang=SD"
get "label siswa (SD)" "$ADM" "/mahasiswa" 200
check "label berubah ke Siswa" "1" "$(grep -c 'Tambah Siswa' "$BODY")"
post "jenjang tidak valid" "$ADM" "/settings/update_jenjang" 303 -d "jenjang=XYZ"
check "jenjang tetap SD" "SD" "$(q <<< 'SELECT value FROM app_settings WHERE `key`="jenjang"')"
post "dosen ubah jenjang (ditolak)" "$DOS" "/settings/update_jenjang" 303 -d "jenjang=SMP"
check "jenjang tidak berubah oleh dosen" "SD" "$(q <<< 'SELECT value FROM app_settings WHERE `key`="jenjang"')"
post "reset jenjang SMP" "$ADM" "/settings/update_jenjang" 303 -d "jenjang=SMP"

echo "== Bulk delete =="
post "create jurusan bulk 1" "$ADM" "/jurusan/create" 303 -d 'nama_jurusan=Smoke Bulk A'
post "create jurusan bulk 2" "$ADM" "/jurusan/create" 303 -d 'nama_jurusan=Smoke Bulk B'
B1=$(q <<< "SELECT id_jurusan FROM jurusan WHERE nama_jurusan='Smoke Bulk A'")
B2=$(q <<< "SELECT id_jurusan FROM jurusan WHERE nama_jurusan='Smoke Bulk B'")
get "jurusan (toolbar bulk)" "$ADM" "/jurusan" 200
check "toolbar bulk tampil" "1" "$(grep -c 'Hapus Terpilih' "$BODY")"
post "bulk delete jurusan" "$ADM" "/jurusan/bulk_delete" 303 -d "ids[]=$B1&ids[]=$B2"
check "bulk delete jurusan" "0" "$(q <<< "SELECT COUNT(*) FROM jurusan WHERE id_jurusan IN ($B1,$B2)")"
post "bulk delete tanpa pilihan" "$ADM" "/jurusan/bulk_delete" 303 -d ''

echo "== Hapus data uji =="
get "delete soal"           "$ADM" "/soal/delete/$SOAL" 302
get "delete ujian saat masih ada hasil (ditolak)" "$ADM" "/ujian/delete/$UJIAN" 302
check "ujian tidak ikut terhapus" "1" "$(q <<< "SELECT COUNT(*) FROM m_ujian WHERE id_ujian=$UJIAN")"
q <<< "DELETE FROM h_ujian WHERE id=$HASIL"
get "delete ujian"          "$ADM" "/ujian/delete/$UJIAN" 302
KLD=$(q <<< "SELECT id FROM kelas_dosen WHERE kelas_id=$KEL AND dosen_id=$DOSEN")
JM=$(q <<< "SELECT id FROM jurusan_matkul WHERE jurusan_id=$JUR AND matkul_id=$MAT")
get "delete kelas-dosen"    "$ADM" "/kelas-dosen/delete/$KLD" 302
get "delete jurusan-matkul" "$ADM" "/jurusan-matkul/delete/$JM" 302
get "delete mahasiswa"      "$ADM" "/mahasiswa/delete/$MHSID" 302
get "delete dosen"          "$ADM" "/dosen/delete/$DOSEN" 302
check "dosen terhapus" "0" "$(q <<< "SELECT COUNT(*) FROM dosen WHERE id_dosen=$DOSEN")"
IMP_MHS=$(q <<< "SELECT id_mahasiswa FROM mahasiswa WHERE nim='99991001'")
IMP_DOS=$(q <<< "SELECT id_dosen FROM dosen WHERE nip='99991003'")
get "delete mahasiswa hasil import" "$ADM" "/mahasiswa/delete/$IMP_MHS" 302
get "delete dosen hasil import"     "$ADM" "/dosen/delete/$IMP_DOS" 302
get "delete kelas"          "$ADM" "/kelas/delete/$KEL" 302
get "delete matkul"         "$ADM" "/matkul/delete/$MAT" 302
get "delete jurusan"        "$ADM" "/jurusan/delete/$JUR" 302
get "logout"                "$ADM" "/logout" 302

echo
echo "== Hasil: $PASS lulus, $FAIL gagal =="
if [ "$FAIL" -gt 0 ]; then
    printf ' - %s\n' "${FAILED[@]}"
    exit 1
fi

