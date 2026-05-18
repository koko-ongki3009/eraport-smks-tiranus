<?php
session_start();
include 'koneksi.php';

if($_SESSION['peran'] != "guru"){ header("location:index.php"); exit; }

$nama_guru = $_SESSION['nama'];
$q_guru = mysqli_query($koneksi, "SELECT id FROM users WHERE nama='$nama_guru' AND peran='guru'");
$data_guru = mysqli_fetch_assoc($q_guru);
$id_guru = $data_guru['id'];

$q_mapel = mysqli_query($koneksi, "
    SELECT guru_mapel.id_mapel, mata_pelajaran.nama_mapel 
    FROM guru_mapel 
    JOIN mata_pelajaran ON guru_mapel.id_mapel = mata_pelajaran.id_mapel 
    WHERE guru_mapel.id_user = '$id_guru'
");
$punya_mapel = (mysqli_num_rows($q_mapel) > 0);

$options_mapel = "";
$info_mapel = "";
if($punya_mapel){
    while($m = mysqli_fetch_assoc($q_mapel)){
        $options_mapel .= "<option value='".$m['id_mapel']."'>".htmlspecialchars($m['nama_mapel'])."</option>";
        $info_mapel .= "<span class='badge-mapel'>".htmlspecialchars($m['nama_mapel'])."</span>";
    }
} else {
    $info_mapel = "<span style='color:#fca5a5; font-weight:bold;'>Belum ada mapel yang ditugaskan. Hubungi Admin.</span>";
}

// Keamanan: Filter Input Nilai & Deskripsi
if(isset($_POST['simpan_nilai'])){
    $id_siswa = mysqli_real_escape_string($koneksi, $_POST['id_siswa']);
    $id_mapel = mysqli_real_escape_string($koneksi, $_POST['id_mapel']); 
    $nilai_angka = (int)$_POST['nilai_angka'];
    $deskripsi = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['deskripsi']));

    if(!$punya_mapel){
        echo "<script>alert('Gagal! Anda belum memiliki Mata Pelajaran.');</script>";
    } else {
        $cek_nilai = mysqli_query($koneksi, "SELECT * FROM nilai WHERE id_siswa='$id_siswa' AND id_mapel='$id_mapel'");
        if(mysqli_num_rows($cek_nilai) > 0){
            mysqli_query($koneksi, "UPDATE nilai SET nilai_angka='$nilai_angka', deskripsi='$deskripsi' WHERE id_siswa='$id_siswa' AND id_mapel='$id_mapel'");
        } else {
            mysqli_query($koneksi, "INSERT INTO nilai (id_siswa, id_mapel, nilai_angka, deskripsi) VALUES ('$id_siswa', '$id_mapel', '$nilai_angka', '$deskripsi')");
        }
        echo "<script>alert('Nilai dan Kompetensi berhasil disimpan!'); window.location='guru.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Guru - SMKS Tiranus</title>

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
SIDEBAR (Senada dengan Admin)
====================================== */
.sidebar {
    width: 290px;
    background: rgba(2, 44, 34, 0.92); /* Transparansi Hijau */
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
    background: #f59e0b; /* Cahaya Emas di Sudut */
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

.logo-box h2 {
    color: white;
    font-size: 24px;
    font-weight: 700;
}

.logo-box p {
    color: #fcd34d; /* Teks Emas */
    font-size: 13px;
    margin-top: 5px;
}

.menu {
    position: relative;
    z-index: 2;
}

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
    background: linear-gradient(135deg, #f59e0b, #d97706); /* Tombol Aktif Emas */
    color: white;
    font-weight: 600;
    box-shadow: 0 10px 25px rgba(245, 158, 11, 0.25);
}

.logout {
    margin-top: 24px;
    background: rgba(239,68,68,0.15);
    color: #fca5a5 !important;
}

.logout:hover {
    background: #ef4444 !important;
    color: white !important;
}

/* ======================================
MAIN CONTENT (Senada dengan Admin)
====================================== */
.main-content {
    flex: 1;
    position: relative;
    overflow-y: auto;
    background:
        linear-gradient(rgba(2, 44, 34, 0.88), rgba(2, 44, 34, 0.95)), /* Filter Hijau Gelap */
        url('https://images.unsplash.com/photo-1511497584788-876760111969?q=80&w=1800&auto=format&fit=crop')
        center/cover no-repeat;
}

/* Overlay Grid Teknologi Emas */
.main-content::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        repeating-linear-gradient(90deg, rgba(250, 204, 21, 0.04) 0px, rgba(250, 204, 21, 0.04) 1px, transparent 1px, transparent 80px),
        repeating-linear-gradient(0deg, rgba(250, 204, 21, 0.04) 0px, rgba(250, 204, 21, 0.04) 1px, transparent 1px, transparent 80px);
    pointer-events: none;
}

.content-wrapper {
    position: relative;
    z-index: 2;
    padding: 40px;
}

/* ======================================
HEADER
====================================== */
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
}

.topbar h1 {
    color: white;
    font-size: 36px;
    font-weight: 800;
}

.topbar p {
    color: #cbd5e1;
    margin-top: 8px;
}

.admin-profile {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(14px);
    padding: 14px 18px;
    border-radius: 18px;
    color: white;
}
.admin-profile b { color: #facc15; }

/* ======================================
INFO MAPEL CARD (Glassmorphism)
====================================== */
.welcome-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(250, 204, 21, 0.2); /* Border Emas Halus */
    backdrop-filter: blur(14px);
    border-radius: 28px;
    padding: 25px 35px;
    color: white;
    margin-bottom: 30px;
}
.welcome-card h2 { font-size: 20px; margin-bottom: 15px; color: #fcd34d; }
.badge-mapel {
    display: inline-block;
    background: rgba(16, 185, 129, 0.2); /* Latar Hijau Transparan */
    border: 1px solid rgba(16, 185, 129, 0.5);
    color: #6ee7b7;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    margin: 5px 8px 5px 0;
}

/* ======================================
GRID LAYOUT (FORM & TABEL)
====================================== */
.data-grid {
    display: grid;
    grid-template-columns: 350px 1fr;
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
    color: #facc15; /* Emas */
    font-size: 18px;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

/* FORM ELEMENTS DALAM DARK MODE */
.form-group { margin-bottom: 20px; }
.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    color: #cbd5e1;
    font-weight: 500;
}
.form-group select, .form-group input, .form-group textarea {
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
/* Warna font untuk option dropdown agar terbaca di OS tertentu */
.form-group select option { color: #0f172a; background: white; }

.form-group select:focus, .form-group input:focus, .form-group textarea:focus {
    border-color: #f59e0b; /* Fokus Emas */
    box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.15);
}

.btn-simpan {
    width: 100%;
    border: none;
    padding: 16px;
    border-radius: 14px;
    background: linear-gradient(135deg, #10b981, #059669); /* Hijau Gradient */
    color: white;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
}
.btn-simpan:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 25px rgba(16, 185, 129, 0.3);
}

/* TABLE DALAM DARK MODE */
.table-responsive { overflow-x: auto; }
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid rgba(255,255,255,0.06);
}
th {
    color: #94a3b8;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 1px;
}
td { color: #f8fafc; }
tbody tr:hover { background: rgba(255,255,255,0.03); }

.nilai-highlight {
    font-size: 15px;
    font-weight: 800;
    color: #facc15; /* Nilai warna Emas */
}
.deskripsi-teks {
    color: #cbd5e1;
    line-height: 1.6;
}

/* ======================================
RESPONSIVE
====================================== */
@media(max-width: 1000px){
    body { flex-direction: column; }
    .sidebar { width: 100%; height: auto; padding: 20px; flex-direction: row; flex-wrap: wrap; align-items: center; justify-content: space-between; }
    .logo-box { margin-bottom: 0; display: flex; align-items: center; gap: 15px; text-align: left; }
    .logo-box img { width: 50px; margin-bottom: 0; }
    .menu { display: flex; flex-wrap: wrap; gap: 10px; width: 100%; margin-top: 20px; }
    .menu a { margin-bottom: 0; padding: 10px 15px; font-size: 13px; }
    .logout { margin-top: 0; }
    .data-grid { grid-template-columns: 1fr; }
}

@media(max-width: 700px){
    .content-wrapper { padding: 25px; }
    .topbar { flex-direction: column; align-items: flex-start; gap: 18px; }
    .topbar h1 { font-size: 28px; }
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
                <h1>Dashboard Guru</h1>
                <p>Sistem Akademik Modern SMKS Tiranus Wamena</p>
            </div>
            <div class="admin-profile">
                👋 Halo, <b><?php echo htmlspecialchars($nama_guru); ?></b>
            </div>
        </div>

        <div class="welcome-card">
            <h2>Mata Pelajaran yang Anda Ampu:</h2>
            <div><?php echo $info_mapel; ?></div>
        </div>

        <div class="data-grid">
            
            <div class="glass-card">
                <h3>Form Penilaian & Capaian</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Mata Pelajaran</label>
                        <select name="id_mapel" required <?php if(!$punya_mapel) echo "disabled"; ?>>
                            <option value="">-- Pilih Mapel --</option>
                            <?php echo $options_mapel; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nama Siswa</label>
                        <select name="id_siswa" required <?php if(!$punya_mapel) echo "disabled"; ?>>
                            <option value="">-- Pilih Siswa --</option>
                            <?php
                            $query_siswa = mysqli_query($koneksi, "
                                SELECT users.id, users.nama, users.username, kelas.nama_kelas 
                                FROM users 
                                LEFT JOIN kelas ON users.id_kelas = kelas.id_kelas 
                                WHERE peran='siswa' ORDER BY kelas.nama_kelas ASC, users.nama ASC
                            ");
                            while($siswa = mysqli_fetch_array($query_siswa)){
                                $kelas = $siswa['nama_kelas'] ? htmlspecialchars($siswa['nama_kelas']) : "Belum ada kelas";
                                echo "<option value='".$siswa['id']."'>".htmlspecialchars($siswa['nama'])." - (".$kelas.")</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nilai Akhir (0-100)</label>
                        <input type="number" name="nilai_angka" min="0" max="100" placeholder="Contoh: 85" required <?php if(!$punya_mapel) echo "disabled"; ?>>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Capaian Kompetensi</label>
                        <textarea name="deskripsi" rows="4" placeholder="Contoh: Sangat baik dalam memahami materi..." required <?php if(!$punya_mapel) echo "disabled"; ?>></textarea>
                    </div>
                    
                    <button type="submit" name="simpan_nilai" class="btn-simpan" <?php if(!$punya_mapel) echo "disabled"; ?>>
                        Simpan Data Nilai
                    </button>
                </form>
            </div>

            <div class="glass-card">
                <h3>Rekap Data yang Anda Masukkan</h3>
                
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th width="5%" style="text-align: center;">No</th>
                                <th width="20%">Mapel</th>
                                <th width="25%">Nama Siswa</th>
                                <th width="10%" style="text-align: center;">Nilai</th>
                                <th width="40%">Deskripsi Capaian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query_nilai = mysqli_query($koneksi, "
                                SELECT nilai.nilai_angka, nilai.deskripsi, users.nama, mata_pelajaran.nama_mapel 
                                FROM nilai 
                                JOIN users ON nilai.id_siswa = users.id 
                                JOIN mata_pelajaran ON nilai.id_mapel = mata_pelajaran.id_mapel
                                JOIN guru_mapel ON nilai.id_mapel = guru_mapel.id_mapel
                                WHERE guru_mapel.id_user = '$id_guru'
                                ORDER BY mata_pelajaran.nama_mapel ASC, users.nama ASC
                            ");
                            
                            if(mysqli_num_rows($query_nilai) > 0){
                                while($data_nilai = mysqli_fetch_array($query_nilai)){
                            ?>
                            <tr>
                                <td style="text-align: center; color: #64748b;"><?php echo $no++; ?></td>
                                <td>
                                    <span class="badge-mapel" style="font-size: 10px; padding: 4px 10px;">
                                        <?php echo htmlspecialchars($data_nilai['nama_mapel']); ?>
                                    </span>
                                </td>
                                <td style="font-weight: 500;"><?php echo htmlspecialchars($data_nilai['nama']); ?></td>
                                <td style="text-align: center;">
                                    <span class="nilai-highlight"><?php echo $data_nilai['nilai_angka']; ?></span>
                                </td>
                                <td class="deskripsi-teks" style="font-size: 12px;"><?php echo $data_nilai['deskripsi'] ? $data_nilai['deskripsi'] : '-'; ?></td>
                            </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align:center; padding: 40px; color: #64748b;'>Belum ada data nilai yang Anda input.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>