<?php
session_start();
include 'koneksi.php';

if($_SESSION['peran'] != "admin"){ header("location:index.php"); exit; }

$ekstensi_diperbolehkan = array('png','jpg','jpeg');

// --- 1. Tambah Guru ---
if(isset($_POST['tambah_guru'])){
    $nama         = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['nama']));
    $username     = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['username']));
    $password     = mysqli_real_escape_string($koneksi, $_POST['password']);
    $id_kelas_wali = empty($_POST['id_kelas_wali']) ? 'NULL' : "'".mysqli_real_escape_string($koneksi, $_POST['id_kelas_wali'])."'";

    $nama_ttd_baru = ""; $upload_sukses = true;
    if($_FILES['ttd']['name'] != ''){
        $ekstensi_ttd = strtolower(end(explode('.', $_FILES['ttd']['name'])));
        if(in_array($ekstensi_ttd, $ekstensi_diperbolehkan)){
            if($_FILES['ttd']['size'] < 2000000){
                $nama_ttd_baru = time().'_'.$_FILES['ttd']['name'];
                move_uploaded_file($_FILES['ttd']['tmp_name'], 'uploads/'.$nama_ttd_baru);
            } else { echo "<script>alert('Gagal! Ukuran TTD terlalu besar (Maks 2MB).');</script>"; $upload_sukses = false; }
        } else { echo "<script>alert('Gagal! Ekstensi TTD hanya boleh JPG/PNG.');</script>"; $upload_sukses = false; }
    }

    if($upload_sukses){
        if(!isset($_POST['mapel_pilihan'])){
            echo "<script>alert('Gagal! Pilih minimal 1 Mata Pelajaran.');</script>";
        } else {
            $stmt_cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username=?");
            mysqli_stmt_bind_param($stmt_cek, "s", $username);
            mysqli_stmt_execute($stmt_cek); mysqli_stmt_store_result($stmt_cek);
            if(mysqli_stmt_num_rows($stmt_cek) > 0){
                echo "<script>alert('Gagal! Username sudah digunakan.');</script>";
            } else {
                mysqli_query($koneksi, "INSERT INTO users (nama, username, password, peran, id_kelas_wali, ttd) VALUES ('$nama', '$username', '$password', 'guru', $id_kelas_wali, '$nama_ttd_baru')");
                $id_guru_baru = mysqli_insert_id($koneksi);
                foreach($_POST['mapel_pilihan'] as $id_mapel){
                    $idm = mysqli_real_escape_string($koneksi, $id_mapel);
                    mysqli_query($koneksi, "INSERT INTO guru_mapel (id_user, id_mapel) VALUES ('$id_guru_baru', '$idm')");
                }
                echo "<script>alert('Guru berhasil ditambahkan!'); window.location='kelola_guru.php';</script>";
            }
        }
    }
}

// --- 2. Hapus Guru ---
if(isset($_GET['hapus'])){
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    $d_ttd = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT ttd FROM users WHERE id='$id'"));
    if($d_ttd['ttd'] != "" && file_exists('uploads/'.$d_ttd['ttd'])) unlink('uploads/'.$d_ttd['ttd']);
    mysqli_query($koneksi, "DELETE FROM guru_mapel WHERE id_user='$id'");
    mysqli_query($koneksi, "DELETE FROM users WHERE id='$id'");
    header("location:kelola_guru.php");
}

// --- 3. Ubah Password ---
if(isset($_POST['ubah_password'])){
    $id_user  = mysqli_real_escape_string($koneksi, $_POST['id_user']);
    $pass_baru = mysqli_real_escape_string($koneksi, $_POST['password_baru']);
    mysqli_query($koneksi, "UPDATE users SET password='$pass_baru' WHERE id='$id_user'");
    echo "<script>alert('Password Guru berhasil diubah!'); window.location='kelola_guru.php';</script>";
}

// --- 4. Update Profil Guru ---
if(isset($_POST['update_guru'])){
    $id_guru      = mysqli_real_escape_string($koneksi, $_POST['id_guru']);
    $id_kelas_wali = empty($_POST['id_kelas_wali']) ? 'NULL' : "'".mysqli_real_escape_string($koneksi, $_POST['id_kelas_wali'])."'";
    $query_update = ""; $upload_sukses = true;

    if($_FILES['ttd']['name'] != ''){
        $ekstensi_ttd = strtolower(end(explode('.', $_FILES['ttd']['name'])));
        if(in_array($ekstensi_ttd, $ekstensi_diperbolehkan)){
            if($_FILES['ttd']['size'] < 2000000){
                $nama_ttd_baru = time().'_'.$_FILES['ttd']['name'];
                move_uploaded_file($_FILES['ttd']['tmp_name'], 'uploads/'.$nama_ttd_baru);
                $query_update = ", ttd='$nama_ttd_baru'";
            } else { echo "<script>alert('Gagal! Ukuran TTD terlalu besar (Maks 2MB).');</script>"; $upload_sukses = false; }
        } else { echo "<script>alert('Gagal! Ekstensi TTD hanya boleh JPG/PNG.');</script>"; $upload_sukses = false; }
    }

    if($upload_sukses){
        mysqli_query($koneksi, "UPDATE users SET id_kelas_wali=$id_kelas_wali $query_update WHERE id='$id_guru'");
        mysqli_query($koneksi, "DELETE FROM guru_mapel WHERE id_user='$id_guru'");
        if(isset($_POST['mapel_pilihan'])){
            foreach($_POST['mapel_pilihan'] as $id_mapel){
                $idm = mysqli_real_escape_string($koneksi, $id_mapel);
                mysqli_query($koneksi, "INSERT INTO guru_mapel (id_user, id_mapel) VALUES ('$id_guru', '$idm')");
            }
        }
        echo "<script>alert('Profil Guru berhasil diperbarui!'); window.location='kelola_guru.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Guru - SMKS Tiranus</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{ margin:0; padding:0; box-sizing:border-box; }

body{
    font-family:'Poppins',sans-serif;
    background:#0f172a; height:100vh; display:flex; overflow:hidden;
}

/* === SIDEBAR === */
.sidebar{
    width:290px; height:100vh;
    background:rgba(15,23,42,0.92); backdrop-filter:blur(18px);
    border-right:1px solid rgba(255,255,255,0.06);
    padding:28px 20px; display:flex; flex-direction:column;
    position:sticky; top:0; flex-shrink:0; overflow-y:auto;
}
.sidebar::before{
    content:''; position:absolute; top:-100px; left:-100px;
    width:250px; height:250px; background:#2563eb; filter:blur(120px); opacity:0.22;
}
.logo-box{ text-align:center; margin-bottom:40px; position:relative; z-index:2; }
.logo-box img{ width:95px; margin-bottom:16px; filter:drop-shadow(0 12px 22px rgba(0,0,0,0.25)); }
.logo-box h2{ color:white; font-size:24px; font-weight:700; }
.logo-box p{ color:#94a3b8; font-size:13px; margin-top:5px; }
.menu{ position:relative; z-index:2; }
.menu a{
    display:flex; align-items:center; gap:14px; text-decoration:none; color:#cbd5e1;
    padding:15px 18px; border-radius:18px; margin-bottom:12px; transition:0.3s ease;
}
.menu a:hover{ background:rgba(255,255,255,0.08); transform:translateX(4px); }
.menu a.active{ background:linear-gradient(135deg,#2563eb,#1d4ed8); color:white; box-shadow:0 10px 25px rgba(37,99,235,0.25); }
.logout{ margin-top:24px; background:rgba(239,68,68,0.15); color:#fca5a5 !important; }
.logout:hover{ background:#ef4444 !important; color:white !important; }

/* === MAIN === */
.main-content{
    flex:1; position:relative; overflow-y:auto; height:100vh;
    background:
        linear-gradient(rgba(15,23,42,0.88),rgba(15,23,42,0.95)),
        url('https://images.unsplash.com/photo-1511497584788-876760111969?q=80&w=1800&auto=format&fit=crop')
        center/cover no-repeat;
}
.main-content::before{
    content:''; position:absolute; inset:0;
    background:
        repeating-linear-gradient(90deg,rgba(59,130,246,0.05) 0px,rgba(59,130,246,0.05) 1px,transparent 1px,transparent 80px),
        repeating-linear-gradient(0deg,rgba(59,130,246,0.05) 0px,rgba(59,130,246,0.05) 1px,transparent 1px,transparent 80px);
    pointer-events:none;
}
.content-wrapper{ position:relative; z-index:2; padding:40px; }

/* === TOPBAR === */
.topbar{ display:flex; justify-content:space-between; align-items:center; margin-bottom:35px; }
.topbar h1{ color:white; font-size:36px; font-weight:800; }
.topbar p{ color:#cbd5e1; margin-top:8px; }
.admin-profile{
    background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(14px); padding:14px 18px; border-radius:18px; color:white; white-space:nowrap;
}

/* === LAYOUT === */
.split{ display:flex; gap:24px; align-items:flex-start; }
.col-form{ width:340px; flex-shrink:0; }
.col-table{ flex:1; min-width:0; }

/* === CARD === */
.card{
    background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(14px); border-radius:28px; padding:28px; margin-bottom:24px;
}
.card h3{ color:white; font-size:17px; font-weight:700; margin-bottom:20px; }
.card.edit-mode{ border-color:rgba(37,99,235,0.4); }
.card.edit-mode h3{ color:#60a5fa; }

/* === FORM === */
.form-group{ margin-bottom:16px; }
.form-group label{ display:block; margin-bottom:7px; font-size:13px; font-weight:600; color:#cbd5e1; }
.form-group input[type="text"],
.form-group select{
    width:100%; padding:12px 15px;
    background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.1);
    border-radius:14px; color:white;
    font-family:'Poppins',sans-serif; font-size:14px;
    outline:none; transition:0.25s; box-sizing:border-box;
    appearance:none; -webkit-appearance:none;
}
.form-group input[type="text"].readonly-field{
    background:rgba(255,255,255,0.03); color:#64748b; cursor:not-allowed;
}
.form-group input::placeholder{ color:#64748b; }
.form-group input:focus:not(.readonly-field),
.form-group select:focus{ border-color:rgba(37,99,235,0.7); background:rgba(37,99,235,0.08); }
.form-group select option{ background:#1e293b; color:white; }
.form-group input[type="file"]{
    width:100%; padding:10px 14px;
    background:rgba(255,255,255,0.05); border:1px dashed rgba(255,255,255,0.15);
    border-radius:14px; color:#94a3b8;
    font-family:'Poppins',sans-serif; font-size:13px; cursor:pointer; outline:none;
    box-sizing:border-box; transition:0.25s;
}
.form-group input[type="file"]:hover{ border-color:rgba(37,99,235,0.5); }
.form-group small{ display:block; margin-top:6px; font-size:12px; color:#64748b; }

/* Checkbox Group */
.checkbox-group{
    background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08);
    border-radius:14px; padding:14px; max-height:160px; overflow-y:auto;
}
.checkbox-group::-webkit-scrollbar{ width:5px; }
.checkbox-group::-webkit-scrollbar-thumb{ background:rgba(255,255,255,0.15); border-radius:5px; }
.checkbox-item{ margin-bottom:8px; font-size:13px; color:#cbd5e1; display:flex; align-items:center; gap:8px; }
.checkbox-item input[type="checkbox"]{
    width:16px; height:16px; accent-color:#2563eb; cursor:pointer; flex-shrink:0;
}

/* === BUTTONS === */
.btn{
    display:inline-block; padding:11px 18px; border:none; border-radius:12px;
    font-family:'Poppins',sans-serif; font-size:13px; font-weight:600;
    cursor:pointer; color:white; text-decoration:none; transition:0.2s ease;
}
.btn-full{ width:100%; text-align:center; margin-top:6px; }
.btn-tambah{ background:linear-gradient(135deg,#10b981,#059669); box-shadow:0 8px 20px rgba(16,185,129,0.25); }
.btn-tambah:hover{ transform:translateY(-2px); }
.btn-update{ background:linear-gradient(135deg,#2563eb,#1d4ed8); box-shadow:0 8px 20px rgba(37,99,235,0.25); }
.btn-update:hover{ transform:translateY(-2px); }
.btn-batal{ display:block; text-align:center; margin-top:12px; color:#f87171; font-size:14px; font-weight:600; text-decoration:none; }
.btn-batal:hover{ color:#ef4444; }
.btn-hapus{ background:rgba(239,68,68,0.2); border:1px solid rgba(239,68,68,0.3); color:#fca5a5; padding:6px 12px; font-size:12px; border-radius:9px; }
.btn-hapus:hover{ background:#ef4444; color:white; }
.btn-edit{ background:rgba(37,99,235,0.2); border:1px solid rgba(37,99,235,0.3); color:#93c5fd; padding:6px 12px; font-size:12px; border-radius:9px; }
.btn-edit:hover{ background:#2563eb; color:white; }
.btn-ubah{ background:rgba(245,158,11,0.2); border:1px solid rgba(245,158,11,0.3); color:#fcd34d; padding:6px 12px; font-size:12px; border-radius:9px; white-space:nowrap; }
.btn-ubah:hover{ background:#f59e0b; color:white; }

/* === TABLE === */
.table-wrap{ overflow-x:auto; }
table{ width:100%; border-collapse:collapse; font-size:13px; }
thead tr{ background:rgba(255,255,255,0.06); border-bottom:1px solid rgba(255,255,255,0.08); }
th{ padding:13px 14px; color:#94a3b8; font-weight:600; text-align:left; white-space:nowrap; }
td{ padding:12px 14px; color:#e2e8f0; border-bottom:1px solid rgba(255,255,255,0.05); vertical-align:middle; }
tbody tr:hover{ background:rgba(255,255,255,0.04); }
tbody tr:last-child td{ border-bottom:none; }

.form-pass{ display:flex; gap:6px; align-items:center; }
.form-pass input{
    padding:7px 10px; width:100px;
    background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.1);
    border-radius:10px; color:white;
    font-family:'Poppins',sans-serif; font-size:12px; outline:none;
}
.form-pass input::placeholder{ color:#64748b; }

/* === BADGES === */
.badge-mapel{
    display:inline-block; background:rgba(99,102,241,0.2);
    border:1px solid rgba(99,102,241,0.3); color:#a5b4fc;
    padding:3px 9px; border-radius:20px; font-size:11px; margin:2px;
}
.badge-wali{
    display:inline-block; background:rgba(245,158,11,0.2);
    border:1px solid rgba(245,158,11,0.3); color:#fcd34d;
    padding:3px 9px; border-radius:6px; font-size:11px; font-weight:700; margin-top:4px;
}
.img-ttd{
    max-width:60px; border-radius:8px;
    border:1px solid rgba(255,255,255,0.1); padding:3px;
    background:rgba(255,255,255,0.05);
}

/* === RESPONSIVE === */
@media(max-width:1200px){
    .split{ flex-direction:column; }
    .col-form{ width:100%; }
}
@media(max-width:1000px){
    body{ flex-direction:column; height:auto; overflow:auto; }
    .sidebar{ width:100%; height:auto; position:relative; overflow-y:visible; }
    .main-content{ height:auto; overflow:visible; }
}
@media(max-width:700px){
    .content-wrapper{ padding:20px; }
    .topbar{ flex-direction:column; align-items:flex-start; gap:16px; }
    .topbar h1{ font-size:26px; }
}
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo-box">
        <img src="SMKS TIRANUS LOGO.png" alt="Logo">
        <h2>e-Raport</h2>
        <p>SMKS Tiranus Wamena</p>
    </div>
    <div class="menu">
        <a href="admin.php" <?php if(basename($_SERVER['PHP_SELF'])=='admin.php') echo 'class="active"'; ?>>🏠 Dashboard</a>
        <a href="profil_sekolah.php" <?php if(basename($_SERVER['PHP_SELF'])=='profil_sekolah.php') echo 'class="active"'; ?>>🏫 Profil Sekolah</a>
        <a href="kelas.php" <?php if(basename($_SERVER['PHP_SELF'])=='kelas.php') echo 'class="active"'; ?>>📚 Kelola Kelas</a>
        <a href="mapel.php" <?php if(basename($_SERVER['PHP_SELF'])=='mapel.php') echo 'class="active"'; ?>>📖 Kelola Mapel</a>
        <a href="kelola_guru.php" <?php if(basename($_SERVER['PHP_SELF'])=='kelola_guru.php') echo 'class="active"'; ?>>👨‍🏫 Kelola Guru</a>
        <a href="kelola_siswa.php" <?php if(basename($_SERVER['PHP_SELF'])=='kelola_siswa.php') echo 'class="active"'; ?>>👨‍🎓 Kelola Siswa</a>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="content-wrapper">

        <div class="topbar">
            <div>
                <h1>Kelola Guru</h1>
                <p>Tambah dan kelola akun guru beserta mapel pengampunya</p>
            </div>
            <div class="admin-profile">👋 Halo, <b><?php echo $_SESSION['nama']; ?></b></div>
        </div>

        <div class="split">

            <!-- FORM KIRI -->
            <?php if(isset($_GET['edit_guru'])):
                $id_edit = mysqli_real_escape_string($koneksi, $_GET['edit_guru']);
                $d_edit  = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM users WHERE id='$id_edit'"));
                $mapel_guru_saat_ini = [];
                $q_mapel_lama = mysqli_query($koneksi, "SELECT id_mapel FROM guru_mapel WHERE id_user='$id_edit'");
                while($rm = mysqli_fetch_array($q_mapel_lama)) $mapel_guru_saat_ini[] = $rm['id_mapel'];
            ?>
            <div class="col-form">
                <div class="card edit-mode">
                    <h3>✏️ Edit Profil Guru</h3>
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="id_guru" value="<?php echo $d_edit['id']; ?>">

                        <div class="form-group">
                            <label>Nama Guru</label>
                            <input type="text" value="<?php echo htmlspecialchars($d_edit['nama']); ?>" class="readonly-field" readonly>
                        </div>

                        <div class="form-group">
                            <label>Tugas Wali Kelas (Opsional)</label>
                            <select name="id_kelas_wali">
                                <option value="">-- Bukan Wali Kelas --</option>
                                <?php
                                $q_kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
                                while($k = mysqli_fetch_array($q_kelas)){
                                    $pilih = ($d_edit['id_kelas_wali'] == $k['id_kelas']) ? "selected" : "";
                                    echo "<option value='".$k['id_kelas']."' $pilih>".htmlspecialchars($k['nama_kelas'])."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Upload Tanda Tangan Baru</label>
                            <input type="file" name="ttd" accept="image/png, image/jpeg">
                            <small>Maks 2MB (JPG/PNG). Kosongkan jika tidak mengubah TTD.</small>
                        </div>

                        <div class="form-group">
                            <label>Atur Ulang Mata Pelajaran</label>
                            <div class="checkbox-group">
                                <?php
                                $q_mapel = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran ORDER BY nama_mapel ASC");
                                while($m = mysqli_fetch_array($q_mapel)){
                                    $centang = in_array($m['id_mapel'], $mapel_guru_saat_ini) ? "checked" : "";
                                    echo "<label class='checkbox-item'><input type='checkbox' name='mapel_pilihan[]' value='".$m['id_mapel']."' $centang> ".htmlspecialchars($m['nama_mapel'])."</label>";
                                }
                                ?>
                            </div>
                        </div>

                        <button type="submit" name="update_guru" class="btn btn-update btn-full">💾 Simpan Perubahan</button>
                        <a href="kelola_guru.php" class="btn-batal">✕ Batal Edit</a>
                    </form>
                </div>
            </div>

            <?php else: ?>
            <div class="col-form">
                <div class="card">
                    <h3>➕ Tambah Guru Baru</h3>
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" required autocomplete="off" placeholder="Nama lengkap guru">
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" required autocomplete="off" placeholder="Username login">
                        </div>
                        <div class="form-group">
                            <label>Password Awal</label>
                            <input type="text" name="password" required autocomplete="off" placeholder="Password login">
                        </div>
                        <div class="form-group">
                            <label>Tugas Wali Kelas (Opsional)</label>
                            <select name="id_kelas_wali">
                                <option value="">-- Bukan Wali Kelas --</option>
                                <?php
                                $q_kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
                                while($k = mysqli_fetch_array($q_kelas))
                                    echo "<option value='".$k['id_kelas']."'>".htmlspecialchars($k['nama_kelas'])."</option>";
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Upload Tanda Tangan (JPG/PNG)</label>
                            <input type="file" name="ttd" accept="image/png, image/jpeg">
                            <small>Maksimal ukuran file 2MB.</small>
                        </div>
                        <div class="form-group">
                            <label>Mata Pelajaran (Centang minimal 1)</label>
                            <div class="checkbox-group">
                                <?php
                                $q_mapel = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran ORDER BY nama_mapel ASC");
                                while($m = mysqli_fetch_array($q_mapel))
                                    echo "<label class='checkbox-item'><input type='checkbox' name='mapel_pilihan[]' value='".$m['id_mapel']."'> ".htmlspecialchars($m['nama_mapel'])."</label>";
                                ?>
                            </div>
                        </div>
                        <button type="submit" name="tambah_guru" class="btn btn-tambah btn-full">💾 Simpan Akun Guru</button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- TABEL GURU -->
            <div class="col-table">
                <div class="card">
                    <h3>📋 Daftar Guru</h3>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th width="4%">No</th>
                                    <th>Info Guru</th>
                                    <th>Mapel &amp; Wali Kelas</th>
                                    <th style="text-align:center;">TTD</th>
                                    <th>Ubah Password</th>
                                    <th style="text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query = mysqli_query($koneksi, "
                                    SELECT users.*, kelas.nama_kelas AS nama_kelas_wali
                                    FROM users
                                    LEFT JOIN kelas ON users.id_kelas_wali = kelas.id_kelas
                                    WHERE peran = 'guru' ORDER BY nama ASC
                                ");
                                while($data = mysqli_fetch_array($query)):
                                    $id_g = $data['id'];
                                    $q_relasi = mysqli_query($koneksi, "
                                        SELECT mata_pelajaran.nama_mapel FROM guru_mapel
                                        JOIN mata_pelajaran ON guru_mapel.id_mapel = mata_pelajaran.id_mapel
                                        WHERE guru_mapel.id_user='$id_g'
                                    ");
                                    $daftar_mapel = "";
                                    if(mysqli_num_rows($q_relasi) > 0){
                                        while($r = mysqli_fetch_array($q_relasi))
                                            $daftar_mapel .= "<span class='badge-mapel'>".htmlspecialchars($r['nama_mapel'])."</span>";
                                    } else {
                                        $daftar_mapel = "<span style='color:#f87171;font-size:11px;'>Belum ada mapel</span>";
                                    }
                                    $info_wali = $data['nama_kelas_wali']
                                        ? "<br><span class='badge-wali'>⭐ Wali: ".htmlspecialchars($data['nama_kelas_wali'])."</span>"
                                        : "";
                                    $tampil_ttd = ($data['ttd'] != '')
                                        ? "<img src='uploads/".htmlspecialchars($data['ttd'])."' class='img-ttd'>"
                                        : "<span style='font-size:11px;color:#64748b;'>Kosong</span>";
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <b><?php echo htmlspecialchars($data['nama']); ?></b><br>
                                        <span style="font-size:11px;color:#64748b;">User: <?php echo htmlspecialchars($data['username']); ?></span>
                                    </td>
                                    <td><?php echo $daftar_mapel.$info_wali; ?></td>
                                    <td style="text-align:center;"><?php echo $tampil_ttd; ?></td>
                                    <td>
                                        <form method="POST" action="" class="form-pass">
                                            <input type="hidden" name="id_user" value="<?php echo $data['id']; ?>">
                                            <input type="text" name="password_baru" placeholder="Pass baru" required>
                                            <button type="submit" name="ubah_password" class="btn btn-ubah">Ubah</button>
                                        </form>
                                    </td>
                                    <td style="text-align:center;">
                                        <a href="kelola_guru.php?edit_guru=<?php echo $data['id']; ?>" class="btn btn-edit" style="display:inline-block;margin-bottom:4px;">Edit</a><br>
                                        <a href="kelola_guru.php?hapus=<?php echo $data['id']; ?>" class="btn btn-hapus"
                                           onclick="return confirm('Yakin hapus guru ini beserta datanya?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>