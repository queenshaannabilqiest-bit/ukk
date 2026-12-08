<?php
// Menentukan masa aktif session selama 30 hari (dalam detik)
$masaAktif = 60 * 60 * 24 * 30;
// Server menyimpan data session selama 30 hari
ini_set('session.gc_maxlifetime', $masaAktif);
// Cookie session tetap tersimpan 30 hari walau browser ditutup
session_set_cookie_params(['lifetime' => $masaAktif, 'path' => '/']);
// Memulai session untuk menyimpan data siswa
session_start();
// Jika data siswa belum ada, buat array kosong (data diisi sendiri lewat form)
if (!isset($_SESSION['data_siswa'])) {
    // Membuat array kosong untuk menampung data siswa
    $_SESSION['data_siswa'] = [];
} // Penutup if data awal
// Fungsi menghitung total nilai seorang siswa
function hitungTotal($s) {
    // Menjumlahkan nilai ketiga mapel
    return $s['matematika'] + $s['bahasa'] + $s['ipa'];
} // Penutup fungsi hitungTotal
// Fungsi menghitung rata-rata seorang siswa
function hitungRataRata($s) {
    // Total dibagi 3 mapel, dibulatkan 2 desimal
    return round(hitungTotal($s) / 3, 2);
} // Penutup fungsi hitungRataRata
// Fungsi menentukan keterangan lulus atau tidak
function keterangan($rata) {
    // Lulus jika rata-rata >= 70, selain itu Tidak Lulus
    return ($rata >= 70) ? 'Lulus' : 'Tidak Lulus';
} // Penutup fungsi keterangan
// Fungsi menentukan class CSS sesuai keterangan
function kelasKet($ket) {
    // Hijau untuk Lulus, merah untuk Tidak Lulus
    return ($ket === 'Lulus') ? 'lulus' : 'tidak-lulus';
} // Penutup fungsi kelasKet
// Cek apakah form tambah data dikirim (metode POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil nama dan membuang spasi di awal/akhir
    $nama = trim($_POST['nama']);
    // Mengambil nilai Matematika sebagai angka
    $mtk = (int) $_POST['matematika'];
    // Mengambil nilai Bahasa sebagai angka
    $bhs = (int) $_POST['bahasa'];
    // Mengambil nilai IPA sebagai angka
    $ipa = (int) $_POST['ipa'];
    // Validasi: nama terisi dan semua nilai 0-100
    if ($nama !== '' && $mtk >= 0 && $mtk <= 100 && $bhs >= 0 && $bhs <= 100 && $ipa >= 0 && $ipa <= 100) {
        // Menyimpan siswa baru ke session
        $_SESSION['data_siswa'][] = ['nama' => $nama, 'matematika' => $mtk, 'bahasa' => $bhs, 'ipa' => $ipa];
    } // Penutup if validasi
    // Kembali ke halaman utama agar tidak terkirim ulang saat refresh
    header('Location: index.php');
    // Hentikan eksekusi setelah redirect
    exit;
} // Penutup if POST
// Mengambil seluruh data siswa dari session
$dataSiswa = $_SESSION['data_siswa'];
// Menyiapkan array penampung rata-rata semua siswa
$semuaRata = [];
// Perulangan untuk menghitung rata-rata tiap siswa
foreach ($dataSiswa as $s) {
    // Menambahkan rata-rata siswa ke array
    $semuaRata[] = hitungRataRata($s);
} // Penutup foreach
// Mencari rata-rata tertinggi (0 jika belum ada data)
$rataTertinggi = count($semuaRata) ? max($semuaRata) : 0;
// Mencari rata-rata terendah (0 jika belum ada data)
$rataTerendah = count($semuaRata) ? min($semuaRata) : 0;
// Mode detail aktif jika ada parameter ?detail= dan datanya ada
$modeDetail = isset($_GET['detail']) && isset($dataSiswa[(int) $_GET['detail']]);
?>
<!DOCTYPE html> <!-- Deklarasi dokumen HTML5 -->
<html lang="id"> <!-- Elemen akar, bahasa Indonesia -->
<head> <!-- Bagian kepala halaman -->
    <meta charset="UTF-8"> <!-- Encoding UTF-8 -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsif di HP -->
    <title>Aplikasi Pengolahan Nilai Ujian</title> <!-- Judul tab browser -->
    <link rel="stylesheet" href="style.css"> <!-- Menghubungkan file CSS -->
</head> <!-- Penutup head -->
<body> <!-- Bagian isi halaman -->
<?php if ($modeDetail): // Jika mode detail, tampilkan detail satu siswa ?>
    <?php $s = $dataSiswa[(int) $_GET['detail']]; // Ambil data siswa sesuai index ?>
    <?php $rata = hitungRataRata($s); // Hitung rata-rata siswa ?>
    <?php $ket = keterangan($rata); // Tentukan keterangan siswa ?>
    <div class="halaman-detail"> <!-- Pembungkus halaman detail -->
        <h3>Detail Nilai Siswa</h3> <!-- Judul halaman detail -->
        <table> <!-- Awal tabel detail -->
            <thead> <!-- Kepala tabel -->
                <tr> <!-- Baris judul kolom -->
                    <th>Nama</th> <!-- Kolom nama -->
                    <th>Matematika</th> <!-- Kolom Matematika -->
                    <th>Bahasa</th> <!-- Kolom Bahasa -->
                    <th>IPA</th> <!-- Kolom IPA -->
                    <th>Nilai Tertinggi</th> <!-- Kolom nilai tertinggi -->
                    <th>Nilai Terendah</th> <!-- Kolom nilai terendah -->
                    <th>Total</th> <!-- Kolom total -->
                    <th>Rata-rata</th> <!-- Kolom rata-rata -->
                    <th>Keterangan</th> <!-- Kolom keterangan -->
                </tr> <!-- Penutup baris judul -->
            </thead> <!-- Penutup kepala tabel -->
            <tbody> <!-- Isi tabel -->
                <tr> <!-- Baris data siswa -->
                    <td><?= htmlspecialchars($s['nama']) ?></td> <!-- Nama siswa -->
                    <td><?= $s['matematika'] ?></td> <!-- Nilai Matematika -->
                    <td><?= $s['bahasa'] ?></td> <!-- Nilai Bahasa -->
                    <td><?= $s['ipa'] ?></td> <!-- Nilai IPA -->
                    <td><?= max($s['matematika'], $s['bahasa'], $s['ipa']) ?></td> <!-- Nilai tertinggi -->
                    <td><?= min($s['matematika'], $s['bahasa'], $s['ipa']) ?></td> <!-- Nilai terendah -->
                    <td><?= hitungTotal($s) ?></td> <!-- Total nilai -->
                    <td><?= number_format($rata, 2) ?></td> <!-- Rata-rata -->
                    <td class="<?= kelasKet($ket) ?>"><?= $ket ?></td> <!-- Keterangan berwarna -->
                </tr> <!-- Penutup baris data -->
            </tbody> <!-- Penutup isi tabel -->
        </table> <!-- Penutup tabel -->
        <p><a href="index.php">&larr; Kembali</a></p> <!-- Link kembali ke halaman utama -->
    </div> <!-- Penutup pembungkus detail -->
<?php else: // Jika bukan mode detail, tampilkan halaman utama ?>
    <header class="header"> <!-- Kop aplikasi -->
        <div class="logo"><img src="logo.jpeg" alt="Logo SMK Negeri 1 Tengaran"></div> <!-- Logo sekolah -->
        <h1>Aplikasi Pengolahan Nilai Ujian</h1> <!-- Judul aplikasi -->
        <h2>SMK Negeri 1 Tengaran</h2> <!-- Nama sekolah -->
        <p>Jl. Darul'ssim Desa Karangduren Kec. Tengaran Kab. Semarang</p> <!-- Alamat -->
    </header> <!-- Penutup header -->
    <hr class="garis"> <!-- Garis pemisah kop -->
    <form method="POST" action="index.php" class="form-input"> <!-- Form tambah data -->
        <label for="nama">Nama Siswa:</label> <!-- Label nama -->
        <input type="text" id="nama" name="nama" required> <!-- Input nama -->
        <label for="matematika">Nilai Matematika:</label> <!-- Label Matematika -->
        <input type="number" id="matematika" name="matematika" min="0" max="100" required> <!-- Input Matematika -->
        <label for="bahasa">Nilai Bahasa:</label> <!-- Label Bahasa -->
        <input type="number" id="bahasa" name="bahasa" min="0" max="100" required> <!-- Input Bahasa -->
        <label for="ipa">Nilai IPA:</label> <!-- Label IPA -->
        <input type="number" id="ipa" name="ipa" min="0" max="100" required> <!-- Input IPA -->
        <button type="submit">Tambah Data</button> <!-- Tombol kirim -->
    </form> <!-- Penutup form -->
    <section class="daftar"> <!-- Bagian daftar nilai -->
        <h3>Daftar Nilai Siswa</h3> <!-- Judul tabel -->
        <table> <!-- Awal tabel -->
            <thead> <!-- Kepala tabel -->
                <tr> <!-- Baris judul kolom -->
                    <th>No</th> <!-- Kolom nomor -->
                    <th>Nama</th> <!-- Kolom nama -->
                    <th>Matematika</th> <!-- Kolom Matematika -->
                    <th>Bahasa</th> <!-- Kolom Bahasa -->
                    <th>IPA</th> <!-- Kolom IPA -->
                    <th>Rata-rata</th> <!-- Kolom rata-rata -->
                    <th>Keterangan</th> <!-- Kolom keterangan -->
                    <th>Detail</th> <!-- Kolom link detail -->
                </tr> <!-- Penutup baris judul -->
            </thead> <!-- Penutup kepala tabel -->
            <tbody> <!-- Isi tabel -->
                <?php if (!$dataSiswa): // Jika belum ada data, tampilkan pesan ?>
                    <tr><td colspan="8">Belum ada data siswa. Silakan isi form di atas.</td></tr> <!-- Pesan data kosong -->
                <?php endif; // Akhir pengecekan data kosong ?>
                <?php foreach ($dataSiswa as $i => $s): // Perulangan tiap siswa ?>
                    <?php $rata = hitungRataRata($s); // Hitung rata-rata ?>
                    <?php $ket = keterangan($rata); // Tentukan keterangan ?>
                    <tr> <!-- Baris data siswa -->
                        <td><?= $i + 1 ?></td> <!-- Nomor urut -->
                        <td><?= htmlspecialchars($s['nama']) ?></td> <!-- Nama siswa -->
                        <td><?= $s['matematika'] ?></td> <!-- Nilai Matematika -->
                        <td><?= $s['bahasa'] ?></td> <!-- Nilai Bahasa -->
                        <td><?= $s['ipa'] ?></td> <!-- Nilai IPA -->
                        <td><?= number_format($rata, 2) ?></td> <!-- Rata-rata -->
                        <td class="<?= kelasKet($ket) ?>"><?= $ket ?></td> <!-- Keterangan berwarna -->
                        <td><a href="index.php?detail=<?= $i ?>">Detail</a></td> <!-- Link detail -->
                    </tr> <!-- Penutup baris data -->
                <?php endforeach; // Akhir perulangan ?>
            </tbody> <!-- Penutup isi tabel -->
        </table> <!-- Penutup tabel -->
        <?php if ($dataSiswa): // Tampil hanya jika sudah ada data ?>
        <p class="statistik"> <!-- Ringkasan rata-rata tertinggi dan terendah -->
            Rata-rata Nilai Tertinggi: <strong><?= number_format($rataTertinggi, 2) ?></strong> | <!-- Tertinggi -->
            Rata-rata Nilai Terendah: <strong><?= number_format($rataTerendah, 2) ?></strong> <!-- Terendah -->
        </p> <!-- Penutup ringkasan -->
        <?php endif; // Akhir pengecekan data ?>
    </section> <!-- Penutup bagian daftar -->
<?php endif; // Akhir pemilihan mode tampilan ?>
</body> <!-- Penutup body -->
</html> <!-- Penutup html -->