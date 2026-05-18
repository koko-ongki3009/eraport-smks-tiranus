<?php
session_start();
include 'koneksi.php';

if($_SESSION['peran'] != "admin"){ header("location:index.php"); exit; }

if(isset($_POST['tambah_siswa'])){
    $nama     = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['nama']));
    $username = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['username']));
    $nisn     = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['nisn']));
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $id_kelas = mysqli_real_escape_string($koneksi, $_POST['id_kelas']);

    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' OR nisn='$nisn'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Gagal! NIS atau NISN sudah terdaftar.');</script>";
    } else {
        mysqli_query($koneksi, "INSERT INTO users (nama, username, nisn, password, peran, id_kelas) VALUES ('$nama', '$username', '$nisn', '$password', 'siswa', '$id_kelas')");
        header("location:kelola_siswa.php");
    }
}

if(isset($_GET['hapus'])){
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM users WHERE id='$id'");
    header("location:kelola_siswa.php");
}

if(isset($_POST['ubah_password'])){
    $id_user  = mysqli_real_escape_string($koneksi, $_POST['id_user']);
    $pass_baru = mysqli_real_escape_string($koneksi, $_POST['password_baru']);
    mysqli_query($koneksi, "UPDATE users SET password='$pass_baru' WHERE id='$id_user'");
    echo "<script>alert('Password Siswa berhasil diubah!'); window.location='kelola_siswa.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Siswa - SMKS Tiranus</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{ margin:0; padding:0; box-sizing:border-box; }

body{
    font-family:'Poppins',sans-serif;
    background:#0f172a;
    height:100vh; display:flex; overflow:hidden;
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
.col-form{ width:320px; flex-shrink:0; }
.col-table{ flex:1; min-width:0; }

/* === CARD === */
.card{
    background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(14px); border-radius:28px; padding:28px; margin-bottom:24px;
}
.card h3{ color:white; font-size:17px; font-weight:700; margin-bottom:20px; }

/* === FORM === */
.form-group{ margin-bottom:16px; }
.form-group label{ display:block; margin-bottom:7px; font-size:13px; font-weight:600; color:#cbd5e1; }
.form-group input[type="text"],
.form-group input[type="password"],
.form-group select{
    width:100%; padding:12px 15px;
    background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.1);
    border-radius:14px; color:white;
    font-family:'Poppins',sans-serif; font-size:14px;
    outline:none; transition:0.25s; box-sizing:border-box;
    appearance:none; -webkit-appearance:none;
}
.form-group input::placeholder{ color:#64748b; }
.form-group input:focus,
.form-group select:focus{ border-color:rgba(37,99,235,0.7); background:rgba(37,99,235,0.08); }
.form-group select option{ background:#1e293b; color:white; }

/* === BUTTONS === */
.btn{
    display:inline-block; padding:11px 18px; border:none; border-radius:12px;
    font-family:'Poppins',sans-serif; font-size:13px; font-weight:600;
    cursor:pointer; color:white; text-decoration:none; transition:0.2s ease;
}
.btn-full{ width:100%; text-align:center; margin-top:6px; }
.btn-tambah{ background:linear-gradient(135deg,#10b981,#059669); box-shadow:0 8px 20px rgba(16,185,129,0.25); }
.btn-tambah:hover{ transform:translateY(-2px); }
.btn-hapus{ background:rgba(239,68,68,0.2); border:1px solid rgba(239,68,68,0.3); color:#fca5a5; padding:6px 12px; font-size:12px; border-radius:9px; }
.btn-hapus:hover{ background:#ef4444; color:white; }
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

/* Inline password form */
.form-pass{ display:flex; gap:6px; align-items:center; }
.form-pass input{
    padding:7px 10px; width:110px;
    background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.1);
    border-radius:10px; color:white;
    font-family:'Poppins',sans-serif; font-size:12px; outline:none;
}
.form-pass input::placeholder{ color:#64748b; }
.form-pass input:focus{ border-color:rgba(245,158,11,0.5); }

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
                <h1>Kelola Siswa</h1>
                <p>Tambah dan kelola akun siswa beserta kelasnya</p>
            </div>
            <div class="admin-profile">👋 Halo, <b><?php echo $_SESSION['nama']; ?></b></div>
        </div>

        <div class="split">

            <!-- FORM TAMBAH -->
            <div class="col-form">
                <div class="card">
                    <h3>➕ Tambah Siswa Baru</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" required autocomplete="off" placeholder="Nama lengkap siswa">
                        </div>
                        <div class="form-group">
                            <label>NIS (Username)</label>
                            <input type="text" name="username" required autocomplete="off" placeholder="Nomor Induk Siswa">
                        </div>
                        <div class="form-group">
                            <label>NISN</label>
                            <input type="text" name="nisn" required autocomplete="off" placeholder="Contoh: 0012345678">
                        </div>
                        <div class="form-group">
                            <label>Password Awal</label>
                            <input type="text" name="password" required autocomplete="off" placeholder="Password login siswa">
                        </div>
                        <div class="form-group">
                            <label>Penempatan Kelas</label>
                            <select name="id_kelas" required>
                                <option value="">-- Pilih Kelas --</option>
                                <?php
                                $q_kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
                                while($k = mysqli_fetch_array($q_kelas)){
                                    echo "<option value='".$k['id_kelas']."'>".htmlspecialchars($k['nama_kelas'])."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <button type="submit" name="tambah_siswa" class="btn btn-tambah btn-full">💾 Simpan Akun Siswa</button>
                    </form>
                </div>
            </div>

            <!-- TABEL SISWA -->
            <div class="col-table">
                <div class="card">
                    <h3>📋 Daftar Siswa</h3>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Siswa</th>
                                    <th>NIS</th>
                                    <th>NISN</th>
                                    <th>Kelas</th>
                                    <th>Ubah Password</th>
                                    <th style="text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query = mysqli_query($koneksi, "
                                    SELECT users.*, kelas.nama_kelas
                                    FROM users
                                    LEFT JOIN kelas ON users.id_kelas = kelas.id_kelas
                                    WHERE peran = 'siswa' ORDER BY nama ASC
                                ");
                                while($data = mysqli_fetch_array($query)):
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><b><?php echo htmlspecialchars($data['nama']); ?></b></td>
                                    <td><?php echo htmlspecialchars($data['username']); ?></td>
                                    <td><?php echo $data['nisn'] ? htmlspecialchars($data['nisn']) : '-'; ?></td>
                                    <td><?php echo $data['nama_kelas'] ? htmlspecialchars($data['nama_kelas']) : '-'; ?></td>
                                    <td>
                                        <form method="POST" action="" class="form-pass">
                                            <input type="hidden" name="id_user" value="<?php echo $data['id']; ?>">
                                            <input type="text" name="password_baru" placeholder="Pass baru" required>
                                            <button type="submit" name="ubah_password" class="btn btn-ubah">Ubah</button>
                                        </form>
                                    </td>
                                    <td style="text-align:center;">
                                        <a href="kelola_siswa.php?hapus=<?php echo $data['id']; ?>"
                                           class="btn btn-hapus"
                                           onclick="return confirm('Yakin hapus siswa ini?')">🗑 Hapus</a>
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