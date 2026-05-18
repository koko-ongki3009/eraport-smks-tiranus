<?php
session_start();
include 'koneksi.php';

if($_SESSION['peran'] != "admin"){
    header("location:index.php");
    exit;
}

if(isset($_POST['tambah'])){
    $nama_kelas = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['nama_kelas']));
    mysqli_query($koneksi, "INSERT INTO kelas (nama_kelas) VALUES ('$nama_kelas')");
    header("location:kelas.php");
}

if(isset($_GET['hapus'])){
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM kelas WHERE id_kelas='$id'");
    header("location:kelas.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Kelas - SMKS Tiranus</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{ margin:0; padding:0; box-sizing:border-box; }

body{
    font-family:'Poppins',sans-serif;
    background:#0f172a;
    height:100vh;
    display:flex;
    overflow:hidden;
}

/* === SIDEBAR === */
.sidebar{
    width:290px; height:100vh;
    background:rgba(15,23,42,0.92);
    backdrop-filter:blur(18px);
    border-right:1px solid rgba(255,255,255,0.06);
    padding:28px 20px;
    display:flex; flex-direction:column;
    position:sticky; top:0;
    flex-shrink:0; overflow-y:auto;
}
.sidebar::before{
    content:'';
    position:absolute; top:-100px; left:-100px;
    width:250px; height:250px;
    background:#2563eb; filter:blur(120px); opacity:0.22;
}
.logo-box{ text-align:center; margin-bottom:40px; position:relative; z-index:2; }
.logo-box img{ width:95px; margin-bottom:16px; filter:drop-shadow(0 12px 22px rgba(0,0,0,0.25)); }
.logo-box h2{ color:white; font-size:24px; font-weight:700; }
.logo-box p{ color:#94a3b8; font-size:13px; margin-top:5px; }
.menu{ position:relative; z-index:2; }
.menu a{
    display:flex; align-items:center; gap:14px;
    text-decoration:none; color:#cbd5e1;
    padding:15px 18px; border-radius:18px;
    margin-bottom:12px; transition:0.3s ease;
}
.menu a:hover{ background:rgba(255,255,255,0.08); transform:translateX(4px); }
.menu a.active{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white; box-shadow:0 10px 25px rgba(37,99,235,0.25);
}
.logout{ margin-top:24px; background:rgba(239,68,68,0.15); color:#fca5a5 !important; }
.logout:hover{ background:#ef4444 !important; color:white !important; }

/* === MAIN === */
.main-content{
    flex:1; position:relative;
    overflow-y:auto; height:100vh;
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
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(14px);
    padding:14px 18px; border-radius:18px; color:white; white-space:nowrap;
}

/* === CARD === */
.card{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(14px);
    border-radius:28px; padding:28px;
    margin-bottom:24px;
}
.card h3{ color:white; font-size:18px; font-weight:700; margin-bottom:20px; }

/* === FORM === */
.form-row{ display:flex; gap:12px; align-items:center; }
.form-row input[type="text"]{
    flex:1; padding:13px 16px;
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.1);
    border-radius:14px; color:white;
    font-family:'Poppins',sans-serif; font-size:14px;
    outline:none; transition:0.25s;
}
.form-row input[type="text"]::placeholder{ color:#64748b; }
.form-row input[type="text"]:focus{
    border-color:rgba(37,99,235,0.7);
    background:rgba(37,99,235,0.08);
}

/* === BUTTONS === */
.btn{
    padding:13px 22px; border:none; border-radius:14px;
    font-family:'Poppins',sans-serif; font-size:14px;
    font-weight:600; cursor:pointer; color:white;
    text-decoration:none; display:inline-block;
    transition:0.2s ease; white-space:nowrap;
}
.btn-tambah{
    background:linear-gradient(135deg,#10b981,#059669);
    box-shadow:0 8px 20px rgba(16,185,129,0.25);
}
.btn-tambah:hover{ transform:translateY(-2px); box-shadow:0 12px 25px rgba(16,185,129,0.4); }
.btn-hapus{
    background:rgba(239,68,68,0.2);
    border:1px solid rgba(239,68,68,0.3);
    color:#fca5a5; padding:7px 14px; font-size:12px; border-radius:10px;
}
.btn-hapus:hover{ background:#ef4444; color:white; }

/* === TABLE === */
.table-wrap{ overflow-x:auto; }
table{ width:100%; border-collapse:collapse; font-size:14px; }
thead tr{
    background:rgba(255,255,255,0.06);
    border-bottom:1px solid rgba(255,255,255,0.08);
}
th{ padding:14px 16px; color:#94a3b8; font-weight:600; text-align:left; }
td{ padding:14px 16px; color:#e2e8f0; border-bottom:1px solid rgba(255,255,255,0.05); }
tbody tr:hover{ background:rgba(255,255,255,0.04); }
tbody tr:last-child td{ border-bottom:none; }

/* === RESPONSIVE === */
@media(max-width:1000px){
    body{ flex-direction:column; height:auto; overflow:auto; }
    .sidebar{ width:100%; height:auto; position:relative; overflow-y:visible; }
    .main-content{ height:auto; overflow:visible; }
}
@media(max-width:700px){
    .content-wrapper{ padding:20px; }
    .topbar{ flex-direction:column; align-items:flex-start; gap:16px; }
    .topbar h1{ font-size:26px; }
    .form-row{ flex-direction:column; align-items:stretch; }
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
                <h1>Kelola Kelas</h1>
                <p>Tambah dan kelola data kelas yang tersedia</p>
            </div>
            <div class="admin-profile">👋 Halo, <b><?php echo $_SESSION['nama']; ?></b></div>
        </div>

        <!-- TAMBAH KELAS -->
        <div class="card">
            <h3>➕ Tambah Kelas Baru</h3>
            <form method="POST" action="">
                <div class="form-row">
                    <input type="text" name="nama_kelas" placeholder="Contoh: Kelas 10-A" required autocomplete="off">
                    <button type="submit" name="tambah" class="btn btn-tambah">+ Simpan Kelas</button>
                </div>
            </form>
        </div>

        <!-- DAFTAR KELAS -->
        <div class="card">
            <h3>📋 Daftar Kelas</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th width="8%">No</th>
                            <th>Nama Kelas</th>
                            <th width="15%" style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
                        while($data = mysqli_fetch_array($query)):
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($data['nama_kelas']); ?></td>
                            <td style="text-align:center;">
                                <a href="kelas.php?hapus=<?php echo $data['id_kelas']; ?>"
                                   class="btn btn-hapus"
                                   onclick="return confirm('Yakin ingin menghapus kelas ini?')">🗑 Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

</body>
</html>