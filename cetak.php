<?php
session_start();
include 'koneksi.php';

if($_SESSION['peran'] != "siswa"){ header("location:index.php"); exit; }

// 1. Ambil data sekolah
$q_sekolah = mysqli_query($koneksi, "SELECT * FROM profil_sekolah WHERE id=1");
$sekolah = mysqli_fetch_assoc($q_sekolah);
$tgl_pembagian = ($sekolah['tanggal_raport'] != '') ? $sekolah['tanggal_raport'] : '-';

// 2. Ambil data siswa
$nama_siswa = $_SESSION['nama'];
$query_id = mysqli_query($koneksi, "
    SELECT users.*, kelas.nama_kelas 
    FROM users 
    LEFT JOIN kelas ON users.id_kelas = kelas.id_kelas 
    WHERE nama='$nama_siswa' AND peran='siswa'
");
$data_user = mysqli_fetch_assoc($query_id);
$id_siswa = $data_user['id'];
$nis_siswa = $data_user['username'];
$nisn_siswa = $data_user['nisn'] ? $data_user['nisn'] : '-';
$kelas_siswa = $data_user['nama_kelas'] ? $data_user['nama_kelas'] : "-";
$id_kelas_siswa = $data_user['id_kelas'];

// 3. Ambil data Wali Kelas
$nama_wali = "(...........................................)";
$ttd_wali = "";
if($id_kelas_siswa != ""){
    $q_wali = mysqli_query($koneksi, "SELECT nama, ttd FROM users WHERE peran='guru' AND id_kelas_wali='$id_kelas_siswa'");
    if(mysqli_num_rows($q_wali) > 0){
        $d_wali = mysqli_fetch_assoc($q_wali);
        $nama_wali = $d_wali['nama'];
        if($d_wali['ttd'] != "") $ttd_wali = "uploads/" . $d_wali['ttd'];
    }
}

// 4. Ambil data Absensi & Periode Akademik Dinamis
$q_absen = mysqli_query($koneksi, "SELECT * FROM absensi WHERE id_siswa='$id_siswa'");
$d_absen = mysqli_fetch_assoc($q_absen);
$sakit = (isset($d_absen['sakit']) && $d_absen['sakit'] > 0) ? $d_absen['sakit'] : '-';
$izin = (isset($d_absen['izin']) && $d_absen['izin'] > 0) ? $d_absen['izin'] : '-';
$alpa = (isset($d_absen['alpa']) && $d_absen['alpa'] > 0) ? $d_absen['alpa'] : '-';

// Membaca semester & tahun yang diinput Wali Kelas
$semester_siswa = (isset($d_absen['semester']) && $d_absen['semester'] != '') ? $d_absen['semester'] : '-';
$tahun_ajaran_siswa = (isset($d_absen['tahun_ajaran']) && $d_absen['tahun_ajaran'] != '') ? $d_absen['tahun_ajaran'] : '-';

// 5. Ambil data Ekstrakurikuler
$q_ekskul = mysqli_query($koneksi, "SELECT * FROM ekstrakurikuler WHERE id_siswa='$id_siswa'");
$d_ekskul = mysqli_fetch_assoc($q_ekskul);
$eks_1 = (isset($d_ekskul['ekskul_1']) && $d_ekskul['ekskul_1'] != '') ? $d_ekskul['ekskul_1'] : '-';
$ket_1 = isset($d_ekskul['ket_1']) ? $d_ekskul['ket_1'] : '';
$eks_2 = (isset($d_ekskul['ekskul_2']) && $d_ekskul['ekskul_2'] != '') ? $d_ekskul['ekskul_2'] : '-';
$ket_2 = isset($d_ekskul['ket_2']) ? $d_ekskul['ket_2'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Raport - <?php echo $nama_siswa; ?></title>
    <style>
        @page {
            size: 215mm 330mm; 
            margin: 15mm 15mm 15mm 15mm; 
        }
        body { 
            font-family: 'Times New Roman', Times, serif; 
            color: black; 
            font-size: 12px; 
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .header-container { 
            position: relative; 
            border-top: 3px solid #006600; 
            border-bottom: 3px solid #006600; 
            padding: 20px 0; 
            margin-bottom: 15px; 
            text-align: center;
        }
        .logo-kiri { 
            position: absolute; 
            left: 10px; 
            top: 50%; 
            transform: translateY(-50%); 
        }
        .logo-kiri img { 
            max-height: 70px; 
            width: auto;
        }
        .judul-header { 
            font-size: 18px; 
            font-weight: bold; 
            margin: 0;
            letter-spacing: 1px; 
        }
        .tabel-info { width: 100%; margin-bottom: 15px; border-collapse: collapse; }
        .tabel-info td { padding: 3px 5px; vertical-align: top; }
        .tabel-raport { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .tabel-raport th, .tabel-raport td { border: 1px solid black; padding: 6px; }
        .tabel-raport th { background-color: #fce4d6; text-align: center; font-weight: bold; } 
        .tabel-raport .sub-judul { background-color: white; font-weight: bold; text-align: left; }
        .tengah { text-align: center; }
        .deskripsi-teks { font-size: 11px; text-align: justify; }
        .tanda-tangan { width: 100%; margin-top: 20px; page-break-inside: avoid; }
        .tanda-tangan table { width: 100%; border: none; text-align: center; }
        .tanda-tangan td { border: none; vertical-align: bottom; }
        .box-ttd { height: 65px; display: flex; justify-content: center; align-items: end; margin: 5px 0; }
        .img-ttd { max-height: 60px; max-width: 120px; object-fit: contain; }
        @media print { .btn-print { display: none; } body { max-width: 100%; } }
    </style>
</head>
<body>

    <button class="btn-print" onclick="window.print()" style="padding: 10px 20px; margin-bottom: 20px; cursor: pointer; background-color: #3b82f6; color: white; border: none; border-radius: 5px; font-weight: bold;">Cetak Sekarang</button>

    <div class="header-container">
        <div class="logo-kiri">
            <?php if($sekolah['logo'] != ''){ ?>
                <img src="uploads/<?php echo $sekolah['logo']; ?>" alt="Logo">
            <?php } ?>
        </div>
        <div class="judul-header">
            LAPORAN HASIL BELAJAR SISWA
        </div>
    </div>

    <table class="tabel-info">
        <tr>
            <td width="15%">Nama Siswa</td>
            <td width="2%">:</td>
            <td width="48%"><?php echo $nama_siswa; ?></td>
            <td width="15%">Kelas</td>
            <td width="2%">:</td>
            <td width="18%"><?php echo $kelas_siswa; ?></td>
        </tr>
        <tr>
            <td>NISN</td>
            <td>:</td>
            <td><?php echo $nisn_siswa; ?></td>
            <td>Semester</td>
            <td>:</td>
            <td><?php echo $semester_siswa; ?></td>
        </tr>
        <tr>
            <td>Sekolah</td>
            <td>:</td>
            <td><?php echo $sekolah['nama_sekolah']; ?></td>
            <td>Tahun</td>
            <td>:</td>
            <td><?php echo $tahun_ajaran_siswa; ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td colspan="4"><?php echo $sekolah['alamat']; ?></td>
        </tr>
    </table>

    <table class="tabel-raport">
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="30%">MUATAN PELAJARAN</th>
                <th width="10%">NILAI<br>AKHIR</th>
                <th width="55%">CAPAIAN KOMPETENSI</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="4" class="sub-judul">A. Kelompok Mata Pelajaran Umum</td>
            </tr>
            <?php
            $no_umum = 1; 
            $query_umum = mysqli_query($koneksi, "
                SELECT nilai.nilai_angka, nilai.deskripsi, mata_pelajaran.nama_mapel 
                FROM nilai 
                JOIN mata_pelajaran ON nilai.id_mapel = mata_pelajaran.id_mapel 
                WHERE nilai.id_siswa = '$id_siswa' AND mata_pelajaran.kelompok = 'Umum'
                ORDER BY mata_pelajaran.nama_mapel ASC
            ");
            if(mysqli_num_rows($query_umum) > 0){
                while($data = mysqli_fetch_array($query_umum)){
            ?>
            <tr>
                <td class="tengah"><?php echo $no_umum++; ?></td>
                <td><?php echo $data['nama_mapel']; ?></td>
                <td class="tengah"><b><?php echo $data['nilai_angka']; ?></b></td>
                <td class="deskripsi-teks"><?php echo $data['deskripsi'] ? $data['deskripsi'] : '-'; ?></td>
            </tr>
            <?php } } else { echo "<tr><td colspan='4' class='tengah' style='color: #6b7280; font-size: 10px;'><i>(Belum ada nilai kelompok Umum)</i></td></tr>"; } ?>

            <tr>
                <td colspan="4" class="sub-judul">B. Kelompok Mata Pelajaran Kejuruan</td>
            </tr>
            <?php
            $no_kejuruan = 1; 
            $query_kejuruan = mysqli_query($koneksi, "
                SELECT nilai.nilai_angka, nilai.deskripsi, mata_pelajaran.nama_mapel 
                FROM nilai 
                JOIN mata_pelajaran ON nilai.id_mapel = mata_pelajaran.id_mapel 
                WHERE nilai.id_siswa = '$id_siswa' AND mata_pelajaran.kelompok = 'Kejuruan'
                ORDER BY mata_pelajaran.nama_mapel ASC
            ");
            if(mysqli_num_rows($query_kejuruan) > 0){
                while($data = mysqli_fetch_array($query_kejuruan)){
            ?>
            <tr>
                <td class="tengah"><?php echo $no_kejuruan++; ?></td>
                <td><?php echo $data['nama_mapel']; ?></td>
                <td class="tengah"><b><?php echo $data['nilai_angka']; ?></b></td>
                <td class="deskripsi-teks"><?php echo $data['deskripsi'] ? $data['deskripsi'] : '-'; ?></td>
            </tr>
            <?php } } else { echo "<tr><td colspan='4' class='tengah' style='color: #6b7280; font-size: 10px;'><i>(Belum ada nilai kelompok Kejuruan)</i></td></tr>"; } ?>
        </tbody>
    </table>

    <table class="tabel-raport">
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="30%">Ekstrakurikuler</th>
                <th width="65%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="tengah">1</td>
                <td class="tengah"><?php echo $eks_1; ?></td>
                <td><?php echo $ket_1; ?></td>
            </tr>
            <tr>
                <td class="tengah">2</td>
                <td class="tengah"><?php echo $eks_2; ?></td>
                <td><?php echo $ket_2; ?></td>
            </tr>
        </tbody>
    </table>

    <table class="tabel-raport" style="width: 40%;">
        <thead>
            <tr>
                <th colspan="2">Absensi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td width="60%" class="tengah">Sakit</td>
                <td width="40%" class="tengah"><?php echo $sakit; ?></td>
            </tr>
            <tr>
                <td class="tengah">Izin</td>
                <td class="tengah"><?php echo $izin; ?></td>
            </tr>
            <tr>
                <td class="tengah">Tanpa Keterangan</td>
                <td class="tengah"><?php echo $alpa; ?></td>
            </tr>
        </tbody>
    </table>

    <div class="tanda-tangan">
        <table>
            <tr>
                <td width="33%">
                    <br><br>Orang tua,
                    <div class="box-ttd"></div>
                    <hr style="width: 60%; border: 1px dotted black;">
                </td>
                <td width="33%">
                    Mengetahui,<br>Kepala Sekolah
                    <div class="box-ttd">
                        <?php if($sekolah['ttd_kepsek'] != ''){ ?>
                            <img src="uploads/<?php echo $sekolah['ttd_kepsek']; ?>" class="img-ttd">
                        <?php } ?>
                    </div>
                    <b><?php echo $sekolah['nama_kepsek']; ?></b>
                </td>
                <td width="33%">
                    Wamena, <?php echo $tgl_pembagian; ?><br>Wali Kelas <?php echo $kelas_siswa; ?>
                    <div class="box-ttd">
                        <?php if($ttd_wali != ""){ ?>
                            <img src="<?php echo $ttd_wali; ?>" class="img-ttd">
                        <?php } ?>
                    </div>
                    <b><?php echo $nama_wali; ?></b>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>