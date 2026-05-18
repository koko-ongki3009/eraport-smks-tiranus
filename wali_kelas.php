<?php
session_start();
include 'koneksi.php';

if($_SESSION['peran'] != "guru"){ header("location:index.php"); exit; }

$nama_guru = $_SESSION['nama'];
$q_guru = mysqli_query($koneksi, "SELECT * FROM users WHERE nama='$nama_guru' AND peran='guru'");
$data_guru = mysqli_fetch_assoc($q_guru);
$id_kelas_wali = $data_guru['id_kelas_wali'];

$is_wali = !empty($id_kelas_wali);
$nama_kelas_wali = "-";

if($is_wali){
    $q_kelas = mysqli_query($koneksi, "SELECT nama_kelas FROM kelas WHERE id_kelas='$id_kelas_wali'");
    $d_kelas = mysqli_fetch_assoc($q_kelas);
    $nama_kelas_wali = $d_kelas['nama_kelas'];
}

// Keamanan: Filter Input Wali Kelas
if(isset($_POST['simpan_data'])){
    $id_siswa = mysqli_real_escape_string($koneksi, $_POST['id_siswa']);
    
    // Paksa menjadi angka (integer) murni untuk absensi
    $sakit = $_POST['sakit'] == '' ? 0 : (int)$_POST['sakit'];
    $izin = $_POST['izin'] == '' ? 0 : (int)$_POST['izin'];
    $alpa = $_POST['alpa'] == '' ? 0 : (int)$_POST['alpa'];
    
    // Filter input teks semester, ekskul, dll
    $semester = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['semester']));
    $tahun_ajaran = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['tahun_ajaran']));

    $ekskul_1 = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['ekskul_1']));
    $ket_1 = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['ket_1']));
    $ekskul_2 = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['ekskul_2']));
    $ket_2 = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['ket_2']));

    $cek_absen = mysqli_query($koneksi, "SELECT * FROM absensi WHERE id_siswa='$id_siswa'");
    if(mysqli_num_rows($cek_absen) > 0){
        mysqli_query($koneksi, "UPDATE absensi SET sakit='$sakit', izin='$izin', alpa='$alpa', semester='$semester', tahun_ajaran='$tahun_ajaran' WHERE id_siswa='$id_siswa'");
    } else {
        mysqli_query($koneksi, "INSERT INTO absensi (id_siswa, sakit, izin, alpa, semester, tahun_ajaran) VALUES ('$id_siswa', '$sakit', '$izin', '$alpa', '$semester', '$tahun_ajaran')");
    }

    $cek_eks = mysqli_query($koneksi, "SELECT * FROM ekstrakurikuler WHERE id_siswa='$id_siswa'");
    if(mysqli_num_rows($cek_eks) > 0){
        mysqli_query($koneksi, "UPDATE ekstrakurikuler SET ekskul_1='$ekskul_1', ket_1='$ket_1', ekskul_2='$ekskul_2', ket_2='$ket_2' WHERE id_siswa='$id_siswa'");
    } else {
        mysqli_query($koneksi, "INSERT INTO ekstrakurikuler (id_siswa, ekskul_1, ket_1, ekskul_2, ket_2) VALUES ('$id_siswa', '$ekskul_1', '$ket_1', '$ekskul_2', '$ket_2')");
    }

    echo "<script>alert('Data Kelas berhasil disimpan secara aman!'); window.location='wali_kelas.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tugas Wali Kelas - SMKS Tiranus</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: 'Poppins', sans-serif;
    background: #022c22; /* Hijau Sangat Gelap (Base) */
    min-height: 100vh;
    display: flex;
    overflow: hidden;
}

/* ======================================
SIDEBAR
====================================== */
.sidebar {
    width: 290px;
    background: rgba(2, 44, 34, 0.92);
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
    background: #f59e0b; /* Cahaya Emas */
    filter: blur(120px);
    opacity: 0.15;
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
.logo-box p { color: #fcd34d; font-size: 13px; margin-top: 5px; }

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
    color: #facc15;
}

.menu a.active {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    font-weight: 600;
    box-shadow: 0 10px 25px rgba(245, 158, 11, 0.25);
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
        linear-gradient(rgba(2, 44, 34, 0.88), rgba(2, 44, 34, 0.95)),
        url('https://images.unsplash.com/photo-1511497584788-876760111969?q=80&w=1800&auto=format&fit=crop')
        center/cover no-repeat;
}

.main-content::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        repeating-linear-gradient(90deg, rgba(250, 204, 21, 0.04) 0px, rgba(250, 204, 21, 0.04) 1px, transparent 1px, transparent 80px),
        repeating-linear-gradient(0deg, rgba(250, 204, 21, 0.04) 0px, rgba(250, 204, 21, 0.04) 1px, transparent 1px, transparent 80px);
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
.admin-profile b { color: #facc15; }

.welcome-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(250, 204, 21, 0.2);
    backdrop-filter: blur(14px);
    border-radius: 28px;
    padding: 25px 35px;
    color: white;
    margin-bottom: 30px;
}
.welcome-card h2 { font-size: 20px; margin-bottom: 5px; color: #fcd34d; }
.info-bukan-wali {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.3);
    color: #fca5a5;
    padding: 20px;
    border-radius: 18px;
    margin-bottom: 30px;
    backdrop-filter: blur(10px);
}

/* ======================================
GRID LAYOUT & FORMS
====================================== */
.data-grid {
    display: grid;
    grid-template-columns: 420px 1fr; /* Sedikit lebih lebar untuk form wali kelas */
    gap: 30px;
}

.glass-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(14px);
    border-radius: 28px;
    padding: 30px;
    color: white;
}

.glass-card h3 {
    color: #facc15;
    font-size: 18px;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.glass-card h4 {
    margin-bottom: 15px;
    color: #cbd5e1;
    border-top: 1px solid rgba(255,255,255,0.1);
    padding-top: 15px;
    margin-top: 10px;
    font-size: 14px;
    font-weight: 600;
}

.form-group { margin-bottom: 20px; }
.form-row { display: flex; gap: 15px; }
.form-row > div { flex: 1; }

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    color: #cbd5e1;
    font-weight: 500;
}
.form-group select, .form-group input {
    width: 100%;
    padding: 14px 16px;
    border-radius: 14px;
    border: 1px solid rgba(255,255,255,0.15);
    background: rgba(0,0,0,0.25);
    color: white;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    outline: none;
    transition: 0.3s;
}
.form-group select option { color: #0f172a; background: white; }
.form-group select:focus, .form-group input:focus {
    border-color: #f59e0b;
    box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.15);
}

.btn-simpan {
    width: 100%;
    border: none;
    padding: 16px;
    border-radius: 14px;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 15px;
}
.btn-simpan:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 25px rgba(16, 185, 129, 0.3);
}

/* ======================================
TABLE
====================================== */
.table-responsive { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: 13px; }
th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.06); }
th { color: #94a3b8; font-weight: 600; text-transform: uppercase; font-size: 11px; letter-spacing: 1px; }
td { color: #f8fafc; }
tbody tr:hover { background: rgba(255,255,255,0.03); }
.tengah { text-align: center; }

/* ======================================
RESPONSIVE
====================================== */
@media(max-width: 1100px){
    .data-grid { grid-template-columns: 1fr; }
}

@media(max-width: 900px){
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
    .form-row { flex-direction: column; gap: 0; }
}
</style>
</head>

<body>

<div class="sidebar">
    <div class="logo-box">
        <img src="SMKS TIRANUS LOGO.png" alt="Logo">
        <div>
            <h2>e-Raport</h2>
            <p>Panel Guru</p>
        </div>
    </div>
    <div class="menu">
        <a href="guru.php" <?php if(basename($_SERVER['PHP_SELF']) == 'guru.php') echo 'class="active"'; ?>>
            📝 Input Nilai Siswa
        </a>
        <a href="wali_kelas.php" <?php if(basename($_SERVER['PHP_SELF']) == 'wali_kelas.php') echo 'class="active"'; ?>>
            👥 Tugas Wali Kelas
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
                <h1>Tugas Wali Kelas</h1>
                <p>Kelola Absensi & Ekstrakurikuler Kelas</p>
            </div>
            <div class="admin-profile">
                👋 Halo, <b><?php echo htmlspecialchars($nama_guru); ?></b>
            </div>
        </div>

        <?php if(!$is_wali) { ?>
            <div class="info-bukan-wali">
                Maaf, Anda belum ditugaskan sebagai Wali Kelas. Hanya Wali Kelas yang dapat mengakses form halaman ini.
            </div>
        <?php } else { ?>
            <div class="welcome-card">
                <h2>⭐ Anda adalah Wali Kelas untuk: <span style="color: white;"><?php echo htmlspecialchars($nama_kelas_wali); ?></span></h2>
                <p style="color: #cbd5e1; font-size: 14px;">Silakan masukkan data absensi, periode akademik, dan ekstrakurikuler siswa di kelas perwalian Anda.</p>
            </div>
            
            <div class="data-grid">
                
                <div class="glass-card">
                    <h3>Input Data Tambahan</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Pilih Siswa (Kelas <?php echo htmlspecialchars($nama_kelas_wali); ?>)</label>
                            <select name="id_siswa" required>
                                <option value="">-- Pilih Siswa --</option>
                                <?php
                                $q_siswa = mysqli_query($koneksi, "SELECT * FROM users WHERE peran='siswa' AND id_kelas='$id_kelas_wali' ORDER BY nama ASC");
                                while($s = mysqli_fetch_array($q_siswa)){
                                    echo "<option value='".$s['id']."'>".htmlspecialchars($s['nama'])."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <h4>Periode Akademik</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Semester</label>
                                <select name="semester" required>
                                    <option value="Ganjil">Ganjil</option>
                                    <option value="Genap">Genap</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" placeholder="Contoh: 2025/2026" required autocomplete="off">
                            </div>
                        </div>

                        <h4>Data Kehadiran (Hari)</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Sakit</label>
                                <input type="number" name="sakit" min="0" placeholder="0">
                            </div>
                            <div class="form-group">
                                <label>Izin</label>
                                <input type="number" name="izin" min="0" placeholder="0">
                            </div>
                            <div class="form-group">
                                <label>Tanpa Ket</label>
                                <input type="number" name="alpa" min="0" placeholder="0">
                            </div>
                        </div>

                        <h4>Ekstrakurikuler</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Kegiatan 1</label>
                                <input type="text" name="ekskul_1" placeholder="Nama Ekskul">
                            </div>
                            <div class="form-group">
                                <label>Keterangan 1</label>
                                <input type="text" name="ket_1" placeholder="Contoh: Baik">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Kegiatan 2</label>
                                <input type="text" name="ekskul_2" placeholder="Nama Ekskul">
                            </div>
                            <div class="form-group">
                                <label>Keterangan 2</label>
                                <input type="text" name="ket_2" placeholder="Contoh: Sangat Baik">
                            </div>
                        </div>
                        
                        <button type="submit" name="simpan_data" class="btn-simpan">
                            Simpan Data Wali Kelas
                        </button>
                    </form>
                </div>

                <div class="glass-card">
                    <h3>Rekap Data Kelas <?php echo htmlspecialchars($nama_kelas_wali); ?></h3>
                    
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th rowspan="2" class="tengah" width="5%">No</th>
                                    <th rowspan="2">Nama Siswa</th>
                                    <th colspan="3" class="tengah" style="border-bottom: 1px solid rgba(255,255,255,0.1);">Absensi</th>
                                    <th rowspan="2" class="tengah">Semester</th>
                                    <th rowspan="2" class="tengah">Tahun Ajaran</th>
                                </tr>
                                <tr>
                                    <th width="8%" class="tengah">S</th>
                                    <th width="8%" class="tengah">I</th>
                                    <th width="8%" class="tengah">A</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $q_rekap = mysqli_query($koneksi, "
                                    SELECT users.id, users.nama, absensi.sakit, absensi.izin, absensi.alpa, absensi.semester, absensi.tahun_ajaran 
                                    FROM users 
                                    LEFT JOIN absensi ON users.id = absensi.id_siswa 
                                    WHERE users.peran='siswa' AND users.id_kelas='$id_kelas_wali' 
                                    ORDER BY users.nama ASC
                                ");
                                
                                while($r = mysqli_fetch_array($q_rekap)){
                                ?>
                                <tr>
                                    <td class="tengah" style="color: #64748b;"><?php echo $no++; ?></td>
                                    <td style="font-weight: 500;"><?php echo htmlspecialchars($r['nama']); ?></td>
                                    <td class="tengah" style="color: #facc15;"><?php echo $r['sakit'] !== null ? $r['sakit'] : '-'; ?></td>
                                    <td class="tengah" style="color: #facc15;"><?php echo $r['izin'] !== null ? $r['izin'] : '-'; ?></td>
                                    <td class="tengah" style="color: #fca5a5;"><?php echo $r['alpa'] !== null ? $r['alpa'] : '-'; ?></td>
                                    <td class="tengah" style="font-size: 12px; color: #cbd5e1;"><?php echo $r['semester'] ? htmlspecialchars($r['semester']) : '-'; ?></td>
                                    <td class="tengah" style="font-size: 12px; color: #cbd5e1;"><?php echo $r['tahun_ajaran'] ? htmlspecialchars($r['tahun_ajaran']) : '-'; ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        <?php } ?>

    </div>
</div>

</body>
</html>