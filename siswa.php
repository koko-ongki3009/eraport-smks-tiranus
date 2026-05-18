<?php
session_start();
include 'koneksi.php';

if($_SESSION['peran'] != "siswa"){ header("location:index.php"); exit; }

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
$kelas_siswa = $data_user['nama_kelas'] ? $data_user['nama_kelas'] : "Belum diatur";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Siswa - SMKS Tiranus</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: 'Poppins', sans-serif;
    background: #2a1205; /* Orange Sangat Gelap / Coklat (Base) */
    min-height: 100vh;
    display: flex;
    overflow: hidden;
}

/* ======================================
SIDEBAR
====================================== */
.sidebar {
    width: 290px;
    background: rgba(42, 18, 5, 0.92);
    backdrop-filter: blur(18px);
    border-right: 1px solid rgba(255,255,255,0.06);
    padding: 28px 20px;
    display: flex;
    flex-direction: column;
    position: relative;
}

.sidebar::before {
    content: '';
    position: absolute;
    top: -100px;
    left: -100px;
    width: 250px;
    height: 250px;
    background: #f97316; /* Cahaya Orange */
    filter: blur(120px);
    opacity: 0.18;
}

.logo-box {
    text-align: center;
    margin-bottom: 40px;
    position: relative;
    z-index: 2;
}

.logo-box img {
    width: 95px;
    margin-bottom: 16px;
    filter: drop-shadow(0 12px 22px rgba(0,0,0,0.25));
}

.logo-box h2 { color: white; font-size: 24px; font-weight: 700; }
.logo-box p { color: #fdba74; /* Orange Muda */ font-size: 13px; margin-top: 5px; }

.menu { position: relative; z-index: 2; }
.menu a {
    display: flex;
    align-items: center;
    gap: 14px;
    text-decoration: none;
    color: #cbd5e1;
    padding: 15px 18px;
    border-radius: 18px;
    margin-bottom: 12px;
    transition: 0.3s ease;
}

.menu a:hover {
    background: rgba(255,255,255,0.08);
    transform: translateX(4px);
    color: #f97316;
}

.menu a.active {
    background: linear-gradient(135deg, #f97316, #c2410c); /* Gradasi Orange */
    color: white;
    font-weight: 600;
    box-shadow: 0 10px 25px rgba(249, 115, 22, 0.25);
}

.logout { margin-top: 24px; background: rgba(239,68,68,0.15); color: #fca5a5 !important; }
.logout:hover { background: #ef4444 !important; color: white !important; }

/* ======================================
MAIN CONTENT
====================================== */
.main-content {
    flex: 1;
    position: relative;
    overflow-y: auto;
    background:
        linear-gradient(rgba(42, 18, 5, 0.88), rgba(42, 18, 5, 0.95)),
        url('https://images.unsplash.com/photo-1511497584788-876760111969?q=80&w=1800&auto=format&fit=crop')
        center/cover no-repeat;
}

/* Overlay Grid Teknologi Orange */
.main-content::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        repeating-linear-gradient(90deg, rgba(249, 115, 22, 0.04) 0px, rgba(249, 115, 22, 0.04) 1px, transparent 1px, transparent 80px),
        repeating-linear-gradient(0deg, rgba(249, 115, 22, 0.04) 0px, rgba(249, 115, 22, 0.04) 1px, transparent 1px, transparent 80px);
    pointer-events: none;
}

.content-wrapper { position: relative; z-index: 2; padding: 40px; }

/* ======================================
HEADER & INFO
====================================== */
.topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px; }
.topbar h1 { color: white; font-size: 36px; font-weight: 800; }
.topbar p { color: #cbd5e1; margin-top: 8px; }

.admin-profile {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(14px);
    padding: 14px 18px;
    border-radius: 18px;
    color: white;
}
.admin-profile b { color: #f97316; }

/* KARTU INFO SISWA (Glassmorphism Orange) */
.info-siswa-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(249, 115, 22, 0.3);
    backdrop-filter: blur(14px);
    border-radius: 28px;
    padding: 30px;
    color: white;
    margin-bottom: 30px;
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
}
.info-item { display: flex; flex-direction: column; gap: 5px; }
.info-item span { color: #fdba74; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
.info-item strong { color: white; font-size: 20px; font-weight: 700; }

/* ======================================
KARTU TABEL & TOMBOL CETAK
====================================== */
.glass-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(14px);
    border-radius: 28px;
    padding: 35px;
    color: white;
}

.glass-card h3 {
    color: #fdba74; /* Orange Muda */
    font-size: 20px;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.table-responsive { overflow-x: auto; margin-bottom: 30px; }
table { width: 100%; border-collapse: collapse; font-size: 14px; }
th, td { padding: 16px 20px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.06); }
th { 
    color: #fdba74; 
    font-weight: 600; 
    text-transform: uppercase; 
    font-size: 12px; 
    letter-spacing: 1px; 
    background: rgba(249, 115, 22, 0.1);
}
td { color: #f8fafc; }
tbody tr:hover { background: rgba(255,255,255,0.03); transition: 0.3s; }

.tengah { text-align: center; }

/* Highlight Predikat */
.predikat-badge {
    background: rgba(249, 115, 22, 0.2);
    color: #fdba74;
    padding: 6px 15px;
    border-radius: 8px;
    font-weight: 800;
    border: 1px solid rgba(249, 115, 22, 0.4);
}

.row-rata { background: rgba(255,255,255,0.08); font-weight: bold; }
.row-rata td { border-bottom: none; color: #f97316; font-size: 16px; }

/* Tombol Cetak Orange */
.btn-cetak {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: linear-gradient(135deg, #f97316, #c2410c);
    color: white;
    padding: 16px 30px;
    text-decoration: none;
    border-radius: 16px;
    font-weight: 700;
    font-size: 15px;
    transition: 0.3s;
    box-shadow: 0 10px 25px rgba(249, 115, 22, 0.25);
}
.btn-cetak:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(249, 115, 22, 0.4);
}

/* ======================================
RESPONSIVE
====================================== */
@media(max-width: 950px){
    body { flex-direction: column; }
    .sidebar { width: 100%; height: auto; padding: 20px; flex-direction: row; flex-wrap: wrap; align-items: center; justify-content: space-between; }
    .logo-box { margin-bottom: 0; display: flex; align-items: center; gap: 15px; text-align: left; }
    .logo-box img { width: 50px; margin-bottom: 0; }
    .menu { display: flex; flex-wrap: wrap; gap: 10px; width: 100%; margin-top: 20px; }
    .menu a { margin-bottom: 0; padding: 10px 15px; font-size: 13px; }
    .logout { margin-top: 0; }
}

@media(max-width: 700px){
    .content-wrapper { padding: 25px; }
    .topbar { flex-direction: column; align-items: flex-start; gap: 18px; }
    .topbar h1 { font-size: 28px; }
    .info-siswa-card { flex-direction: column; gap: 20px; padding: 20px; }
    .glass-card { padding: 20px; }
}
</style>
</head>

<body>

<div class="sidebar">
    <div class="logo-box">
        <img src="SMKS TIRANUS LOGO.png" alt="Logo">
        <div>
            <h2>e-Raport</h2>
            <p>Panel Siswa</p>
        </div>
    </div>
    <div class="menu">
        <a href="siswa.php" <?php if(basename($_SERVER['PHP_SELF']) == 'siswa.php') echo 'class="active"'; ?>>
            📘 Laporan Belajar
        </a>
        <a href="logout.php" class="logout">
            🚪 Logout
        </a>
    </div>
</div>

<div class="main-content">
    <div class="content-wrapper">

        <div class="topbar">
            <div>
                <h1>Dashboard Siswa</h1>
                <p>Sistem Akademik Modern SMKS Tiranus Wamena</p>
            </div>
            <div class="admin-profile">
                👋 Halo, <b><?php echo htmlspecialchars($nama_siswa); ?></b>
            </div>
        </div>

        <div class="info-siswa-card">
            <div class="info-item">
                <span>Nama Lengkap Siswa</span>
                <strong><?php echo htmlspecialchars($nama_siswa); ?></strong>
            </div>
            <div class="info-item">
                <span>Nomor Induk Siswa</span>
                <strong><?php echo htmlspecialchars($nis_siswa); ?></strong>
            </div>
            <div class="info-item">
                <span>Penempatan Kelas</span>
                <strong><?php echo htmlspecialchars($kelas_siswa); ?></strong>
            </div>
        </div>

        <div class="glass-card">
            <h3>📊 Rekapitulasi Nilai Akhir</h3>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th width="5%" class="tengah">No</th>
                            <th>Mata Pelajaran</th>
                            <th width="20%" class="tengah">Nilai Angka</th>
                            <th width="20%" class="tengah">Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1; $total = 0; $jumlah = 0;
                        $query_nilai = mysqli_query($koneksi, "
                            SELECT nilai.nilai_angka, mata_pelajaran.nama_mapel 
                            FROM nilai 
                            JOIN mata_pelajaran ON nilai.id_mapel = mata_pelajaran.id_mapel 
                            WHERE nilai.id_siswa = '$id_siswa'
                        ");
                        
                        if(mysqli_num_rows($query_nilai) > 0){
                            while($data = mysqli_fetch_array($query_nilai)){
                                $angka = $data['nilai_angka'];
                                if($angka >= 90) $predikat = 'A'; else if($angka >= 80) $predikat = 'B'; else if($angka >= 70) $predikat = 'C'; else $predikat = 'D';
                                $total += $angka; $jumlah++;
                        ?>
                        <tr>
                            <td class="tengah" style="color: #94a3b8;"><?php echo $no++; ?></td>
                            <td style="font-weight: 500;"><?php echo htmlspecialchars($data['nama_mapel']); ?></td>
                            <td class="tengah" style="font-size: 16px; font-weight: 700; color: white;"><?php echo $angka; ?></td>
                            <td class="tengah"><span class="predikat-badge"><?php echo $predikat; ?></span></td>
                        </tr>
                        <?php 
                            } 
                            $rata = $total / $jumlah; 
                        ?>
                        <tr class="row-rata">
                            <td colspan="2" style="text-align: right;">Rata-Rata Seluruh Nilai:</td>
                            <td class="tengah"><?php echo round($rata, 2); ?></td>
                            <td></td>
                        </tr>
                        <?php } else { ?>
                        <tr><td colspan="4" class="tengah" style="color: #fca5a5; padding: 40px;">Data nilai Anda belum diinput oleh guru mata pelajaran.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <?php if(mysqli_num_rows($query_nilai) > 0){ ?>
                <div style="text-align: right;">
                    <a href="cetak.php" target="_blank" class="btn-cetak">
                        🖨️ Cetak Raport Resmi
                    </a>
                </div>
            <?php } ?>
            
        </div>

    </div>
</div>

</body>
</html>