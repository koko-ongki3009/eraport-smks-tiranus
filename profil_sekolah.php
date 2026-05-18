<?php
session_start();
include 'koneksi.php';

if($_SESSION['peran'] != "admin"){ header("location:index.php"); exit; }

// Logika Simpan Perubahan Profil (DENGAN KEAMANAN TINGKAT TINGGI)
if(isset($_POST['simpan_profil'])){
    $nama_sekolah   = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['nama_sekolah']));
    $alamat         = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['alamat']));
    $npsn           = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['npsn']));
    $nama_kepsek    = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['nama_kepsek']));
    $tanggal_raport = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['tanggal_raport']));

    $query_update = "";
    $ekstensi_diperbolehkan = array('png', 'jpg', 'jpeg');

    // Upload Logo
    if($_FILES['logo']['name'] != ''){
        $nama_file_logo = $_FILES['logo']['name'];
        $x_logo         = explode('.', $nama_file_logo);
        $ekstensi_logo  = strtolower(end($x_logo));
        $ukuran_logo    = $_FILES['logo']['size'];
        $file_tmp_logo  = $_FILES['logo']['tmp_name'];

        if(in_array($ekstensi_logo, $ekstensi_diperbolehkan) === true){
            if($ukuran_logo < 2000000){
                $nama_logo_baru = time() . '_logo_' . $nama_file_logo;
                move_uploaded_file($file_tmp_logo, 'uploads/' . $nama_logo_baru);
                $query_update .= ", logo='$nama_logo_baru'";
            } else {
                echo "<script>alert('Gagal! Ukuran Logo terlalu besar (Maks 2MB).');</script>";
            }
        } else {
            echo "<script>alert('Gagal! Ekstensi Logo hanya boleh JPG/PNG.');</script>";
        }
    }

    // Upload TTD Kepsek
    if($_FILES['ttd_kepsek']['name'] != ''){
        $nama_file_ttd = $_FILES['ttd_kepsek']['name'];
        $x_ttd         = explode('.', $nama_file_ttd);
        $ekstensi_ttd  = strtolower(end($x_ttd));
        $ukuran_ttd    = $_FILES['ttd_kepsek']['size'];
        $file_tmp_ttd  = $_FILES['ttd_kepsek']['tmp_name'];

        if(in_array($ekstensi_ttd, $ekstensi_diperbolehkan) === true){
            if($ukuran_ttd < 2000000){
                $nama_ttd_baru = time() . '_ttdkepsek_' . $nama_file_ttd;
                move_uploaded_file($file_tmp_ttd, 'uploads/' . $nama_ttd_baru);
                $query_update .= ", ttd_kepsek='$nama_ttd_baru'";
            } else {
                echo "<script>alert('Gagal! Ukuran TTD terlalu besar (Maks 2MB).');</script>";
            }
        } else {
            echo "<script>alert('Gagal! Ekstensi TTD hanya boleh JPG/PNG.');</script>";
        }
    }

    mysqli_query($koneksi, "UPDATE profil_sekolah SET nama_sekolah='$nama_sekolah', alamat='$alamat', npsn='$npsn', nama_kepsek='$nama_kepsek', tanggal_raport='$tanggal_raport' $query_update WHERE id=1");
    echo "<script>alert('Data Sekolah berhasil diperbarui secara aman!'); window.location='profil_sekolah.php';</script>";
}

$q_profil = mysqli_query($koneksi, "SELECT * FROM profil_sekolah WHERE id=1");
$profil   = mysqli_fetch_assoc($q_profil);
?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Profil Sekolah - SMKS Tiranus</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: #0f172a;
    height: 100vh;
    display: flex;
    overflow: hidden;
}

/* ======================================
   SIDEBAR
====================================== */

.sidebar {
    width: 290px;
    height: 100vh;
    background: rgba(15, 23, 42, 0.92);
    backdrop-filter: blur(18px);
    border-right: 1px solid rgba(255, 255, 255, 0.06);
    padding: 28px 20px;
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    flex-shrink: 0;
    overflow-y: auto;
}

.sidebar::before {
    content: '';
    position: absolute;
    top: -100px;
    left: -100px;
    width: 250px;
    height: 250px;
    background: #2563eb;
    filter: blur(120px);
    opacity: 0.22;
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
    filter: drop-shadow(0 12px 22px rgba(0, 0, 0, 0.25));
}

.logo-box h2 {
    color: white;
    font-size: 24px;
    font-weight: 700;
}

.logo-box p {
    color: #94a3b8;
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
    background: rgba(255, 255, 255, 0.08);
    transform: translateX(4px);
}

.menu a.active {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: white;
    box-shadow: 0 10px 25px rgba(37, 99, 235, 0.25);
}

.logout {
    margin-top: 24px;
    background: rgba(239, 68, 68, 0.15);
    color: #fca5a5 !important;
}

.logout:hover {
    background: #ef4444 !important;
    color: white !important;
}

/* ======================================
   MAIN CONTENT
====================================== */

.main-content {
    flex: 1;
    position: relative;
    overflow-y: auto;
    height: 100vh;
    background:
        linear-gradient(rgba(15, 23, 42, 0.88), rgba(15, 23, 42, 0.95)),
        url('https://images.unsplash.com/photo-1511497584788-876760111969?q=80&w=1800&auto=format&fit=crop')
        center / cover no-repeat;
}

.main-content::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        repeating-linear-gradient(
            90deg,
            rgba(59, 130, 246, 0.05) 0px,
            rgba(59, 130, 246, 0.05) 1px,
            transparent 1px,
            transparent 80px
        ),
        repeating-linear-gradient(
            0deg,
            rgba(59, 130, 246, 0.05) 0px,
            rgba(59, 130, 246, 0.05) 1px,
            transparent 1px,
            transparent 80px
        );
    pointer-events: none;
}

.content-wrapper {
    position: relative;
    z-index: 2;
    padding: 40px;
}

/* ======================================
   TOPBAR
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
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(14px);
    padding: 14px 18px;
    border-radius: 18px;
    color: white;
    white-space: nowrap;
}

/* ======================================
   FORM CARD
====================================== */

.form-card {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(14px);
    border-radius: 32px;
    padding: 38px;
    max-width: 680px;
    margin: 0 auto;
}

/* Logo preview area */
.logo-preview-box {
    text-align: center;
    margin-bottom: 28px;
}

.logo-preview-box img {
    width: 100px;
    height: 100px;
    object-fit: contain;
    border-radius: 16px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    padding: 8px;
    background: rgba(255, 255, 255, 0.05);
}

.logo-preview-box .no-logo {
    display: inline-block;
    width: 100px;
    height: 100px;
    line-height: 100px;
    border-radius: 16px;
    border: 1px dashed rgba(255, 255, 255, 0.2);
    color: #64748b;
    font-size: 13px;
}

/* Divider */
.section-divider {
    border: none;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    margin: 28px 0;
}

/* Form group */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #cbd5e1;
    letter-spacing: 0.3px;
}

.form-group input[type="text"],
.form-group textarea {
    width: 100%;
    padding: 13px 16px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 14px;
    color: white;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    outline: none;
    transition: border-color 0.25s, background 0.25s;
    box-sizing: border-box;
    resize: vertical;
}

.form-group input[type="text"]::placeholder,
.form-group textarea::placeholder {
    color: #64748b;
}

.form-group input[type="text"]:focus,
.form-group textarea:focus {
    border-color: rgba(37, 99, 235, 0.7);
    background: rgba(37, 99, 235, 0.08);
}

/* File input */
.form-group input[type="file"] {
    width: 100%;
    padding: 10px 14px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px dashed rgba(255, 255, 255, 0.15);
    border-radius: 14px;
    color: #94a3b8;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    cursor: pointer;
    outline: none;
    transition: border-color 0.25s;
    box-sizing: border-box;
}

.form-group input[type="file"]:hover {
    border-color: rgba(37, 99, 235, 0.5);
}

.form-group small {
    display: block;
    margin-top: 7px;
    font-size: 12px;
    color: #64748b;
}

/* TTD section */
.ttd-section {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 20px;
    padding: 22px;
    margin-bottom: 20px;
}

.ttd-section label {
    display: block;
    margin-bottom: 14px;
    font-size: 14px;
    font-weight: 600;
    color: #cbd5e1;
}

.ttd-preview-img {
    max-width: 160px;
    border-radius: 12px;
    border: 1px dashed rgba(255, 255, 255, 0.15);
    padding: 6px;
    background: rgba(255, 255, 255, 0.04);
    margin-bottom: 14px;
    display: block;
}

.no-ttd {
    font-size: 13px;
    color: #f87171;
    margin-bottom: 14px;
}

/* Submit button */
.btn-simpan {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: white;
    border: none;
    border-radius: 18px;
    font-family: 'Poppins', sans-serif;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 8px;
    box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    letter-spacing: 0.3px;
}

.btn-simpan:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(37, 99, 235, 0.45);
}

.btn-simpan:active {
    transform: translateY(0);
}

/* ======================================
   RESPONSIVE
====================================== */

@media (max-width: 1000px) {
    body {
        flex-direction: column;
        height: auto;
        overflow: auto;
    }

    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        overflow-y: visible;
    }

    .main-content {
        height: auto;
        overflow: visible;
    }
}

@media (max-width: 700px) {
    .content-wrapper {
        padding: 25px;
    }

    .topbar {
        flex-direction: column;
        align-items: flex-start;
        gap: 18px;
    }

    .topbar h1 {
        font-size: 28px;
    }

    .form-card {
        padding: 24px;
    }
}

</style>
</head>

<body>

<!-- ======================================
     SIDEBAR
====================================== -->
<div class="sidebar">

    <div class="logo-box">
        <img src="SMKS TIRANUS LOGO.png" alt="Logo">
        <h2>e-Raport</h2>
        <p>SMKS Tiranus Wamena</p>
    </div>

    <div class="menu">

        <a href="admin.php"
            <?php if(basename($_SERVER['PHP_SELF']) == 'admin.php') echo 'class="active"'; ?>>
            🏠 Dashboard
        </a>

        <a href="profil_sekolah.php"
            <?php if(basename($_SERVER['PHP_SELF']) == 'profil_sekolah.php') echo 'class="active"'; ?>>
            🏫 Profil Sekolah
        </a>

        <a href="kelas.php"
            <?php if(basename($_SERVER['PHP_SELF']) == 'kelas.php') echo 'class="active"'; ?>>
            📚 Kelola Kelas
        </a>

        <a href="mapel.php"
            <?php if(basename($_SERVER['PHP_SELF']) == 'mapel.php') echo 'class="active"'; ?>>
            📖 Kelola Mapel
        </a>

        <a href="kelola_guru.php"
            <?php if(basename($_SERVER['PHP_SELF']) == 'kelola_guru.php') echo 'class="active"'; ?>>
            👨‍🏫 Kelola Guru
        </a>

        <a href="kelola_siswa.php"
            <?php if(basename($_SERVER['PHP_SELF']) == 'kelola_siswa.php') echo 'class="active"'; ?>>
            👨‍🎓 Kelola Siswa
        </a>

        <a href="logout.php" class="logout">
            🚪 Logout
        </a>

    </div>

</div>

<!-- ======================================
     MAIN CONTENT
====================================== -->
<div class="main-content">

    <div class="content-wrapper">

        <!-- TOPBAR -->
        <div class="topbar">
            <div>
                <h1>Profil Sekolah</h1>
                <p>Kelola data identitas dan informasi resmi sekolah</p>
            </div>
            <div class="admin-profile">
                👋 Halo, <b><?php echo $_SESSION['nama']; ?></b>
            </div>
        </div>

        <!-- FORM CARD -->
        <div class="form-card">

            <form method="POST" action="" enctype="multipart/form-data">

                <!-- Logo Preview -->
                <div class="logo-preview-box">
                    <?php if(!empty($profil['logo'])): ?>
                        <img src="uploads/<?php echo $profil['logo']; ?>" alt="Logo Sekolah">
                    <?php else: ?>
                        <span class="no-logo">Belum ada logo</span>
                    <?php endif; ?>
                </div>

                <!-- Upload Logo -->
                <div class="form-group">
                    <label>🖼️ Upload Logo Baru</label>
                    <input type="file" name="logo" accept="image/png, image/jpeg">
                    <small>Format: JPG / PNG — Maksimal 2MB</small>
                </div>

                <hr class="section-divider">

                <!-- Nama Sekolah -->
                <div class="form-group">
                    <label>🏫 Nama Sekolah</label>
                    <input type="text" name="nama_sekolah"
                        value="<?php echo htmlspecialchars($profil['nama_sekolah']); ?>"
                        placeholder="Contoh: SMKS Tiranus Wamena"
                        required>
                </div>

                <!-- NPSN -->
                <div class="form-group">
                    <label>🔢 NPSN</label>
                    <input type="text" name="npsn"
                        value="<?php echo htmlspecialchars($profil['npsn']); ?>"
                        placeholder="Nomor Pokok Sekolah Nasional"
                        required>
                </div>

                <!-- Alamat -->
                <div class="form-group">
                    <label>📍 Alamat Lengkap</label>
                    <textarea name="alamat" rows="3"
                        placeholder="Jalan, Kelurahan, Kota / Kabupaten"
                        required><?php echo htmlspecialchars($profil['alamat']); ?></textarea>
                </div>

                <hr class="section-divider">

                <!-- Kepala Sekolah -->
                <div class="form-group">
                    <label>👤 Nama Kepala Sekolah</label>
                    <input type="text" name="nama_kepsek"
                        value="<?php echo htmlspecialchars($profil['nama_kepsek']); ?>"
                        placeholder="Nama lengkap kepala sekolah"
                        required>
                </div>

                <!-- Tanggal Raport -->
                <div class="form-group">
                    <label>📅 Tanggal Pembagian Raport</label>
                    <input type="text" name="tanggal_raport"
                        value="<?php echo isset($profil['tanggal_raport']) ? htmlspecialchars($profil['tanggal_raport']) : ''; ?>"
                        placeholder="Contoh: 21 Juni 2025"
                        required
                        autocomplete="off">
                </div>

                <!-- TTD Kepsek -->
                <div class="ttd-section">
                    <label>✍️ Tanda Tangan Kepala Sekolah</label>
                    <?php if(!empty($profil['ttd_kepsek'])): ?>
                        <img src="uploads/<?php echo $profil['ttd_kepsek']; ?>"
                             class="ttd-preview-img"
                             alt="TTD Kepsek">
                    <?php else: ?>
                        <p class="no-ttd">⚠️ Belum ada tanda tangan.</p>
                    <?php endif; ?>
                    <input type="file" name="ttd_kepsek" accept="image/png, image/jpeg">
                    <small>Upload scan tanda tangan (PNG transparan disarankan) — Maks 2MB</small>
                </div>

                <!-- Tombol Simpan -->
                <button type="submit" name="simpan_profil" class="btn-simpan">
                    💾 Simpan Perubahan Data
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>