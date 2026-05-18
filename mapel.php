<?php
session_start();
include 'koneksi.php';

if($_SESSION['peran'] != "admin"){ header("location:index.php"); exit; }

if(isset($_POST['tambah'])){
    $nama_mapel = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['nama_mapel']));
    $kelompok   = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['kelompok']));
    mysqli_query($koneksi, "INSERT INTO mata_pelajaran (nama_mapel, kelompok) VALUES ('$nama_mapel', '$kelompok')");
    header("location:mapel.php");
}

if(isset($_GET['hapus'])){
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM nilai WHERE id_mapel='$id'");
    mysqli_query($koneksi, "DELETE FROM guru_mapel WHERE id_mapel='$id'");
    mysqli_query($koneksi, "DELETE FROM mata_pelajaran WHERE id_mapel='$id'");
    header("location:mapel.php");
}

if(isset($_POST['update_mapel'])){
    $id_mapel   = mysqli_real_escape_string($koneksi, $_POST['id_mapel']);
    $nama_mapel = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['nama_mapel']));
    $kelompok   = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST['kelompok']));
    mysqli_query($koneksi, "UPDATE mata_pelajaran SET nama_mapel='$nama_mapel', kelompok='$kelompok' WHERE id_mapel='$id_mapel'");
    echo "<script>alert('Mata Pelajaran berhasil diperbarui!'); window.location='mapel.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Mapel - SMKS Tiranus</title>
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
    background:rgba(15,23,42,0.92);
    backdrop-filter:blur(18px);
    border-right:1px solid rgba(255,255,255,0.06);
    padding:28px 20px;
    display:flex; flex-direction:column;
    position:sticky; top:0; flex-shrink:0; overflow-y:auto;
}
.sidebar::before{
    content:''; position:absolute; top:-100px; left:-100px;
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
.form-group{ margin-bottom:18px; }
.form-group label{ display:block; margin-bottom:8px; font-size:13px; font-weight:600; color:#cbd5e1; }
.form-group input[type="text"],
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
    display:inline-block; padding:12px 20px; border:none; border-radius:14px;
    font-family:'Poppins',sans-serif; font-size:14px; font-weight:600;
    cursor:pointer; color:white; text-decoration:none; transition:0.2s ease;
}
.btn-full{ width:100%; text-align:center; }
.btn-tambah{ background:linear-gradient(135deg,#10b981,#059669); box-shadow:0 8px 20px rgba(16,185,129,0.25); }
.btn-tambah:hover{ transform:translateY(-2px); box-shadow:0 12px 25px rgba(16,185,129,0.4); }
.btn-update{ background:linear-gradient(135deg,#2563eb,#1d4ed8); box-shadow:0 8px 20px rgba(37,99,235,0.25); }
.btn-update:hover{ transform:translateY(-2px); }
.btn-batal{ display:block; text-align:center; margin-top:12px; color:#f87171; font-size:14px; font-weight:600; text-decoration:none; }
.btn-batal:hover{ color:#ef4444; }
.btn-edit{ background:rgba(37,99,235,0.2); border:1px solid rgba(37,99,235,0.3); color:#93c5fd; padding:6px 13px; font-size:12px; border-radius:9px; }
.btn-edit:hover{ background:#2563eb; color:white; }
.btn-hapus{ background:rgba(239,68,68,0.2); border:1px solid rgba(239,68,68,0.3); color:#fca5a5; padding:6px 13px; font-size:12px; border-radius:9px; }
.btn-hapus:hover{ background:#ef4444; color:white; }

/* === TABLE === */
.table-wrap{ overflow-x:auto; }
table{ width:100%; border-collapse:collapse; font-size:14px; }
thead tr{ background:rgba(255,255,255,0.06); border-bottom:1px solid rgba(255,255,255,0.08); }
th{ padding:13px 16px; color:#94a3b8; font-weight:600; text-align:left; }
td{ padding:13px 16px; color:#e2e8f0; border-bottom:1px solid rgba(255,255,255,0.05); }
tbody tr:hover{ background:rgba(255,255,255,0.04); }
tbody tr:last-child td{ border-bottom:none; }

/* === BADGE === */
.badge{
    padding:4px 11px; border-radius:20px; font-size:12px; font-weight:600;
}
.badge-umum{ background:rgba(59,130,246,0.2); color:#93c5fd; border:1px solid rgba(59,130,246,0.3); }
.badge-kejuruan{ background:rgba(249,115,22,0.2); color:#fdba74; border:1px solid rgba(249,115,22,0.3); }

/* === RESPONSIVE === */
@media(max-width:1000px){
    body{ flex-direction:column; height:auto; overflow:auto; }
    .sidebar{ width:100%; height:auto; position:relative; overflow-y:visible; }
    .main-content{ height:auto; overflow:visible; }
    .split{ flex-direction:column; }
    .col-form{ width:100%; }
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
                <h1>Kelola Mapel</h1>
                <p>Tambah dan kelola data mata pelajaran</p>
            </div>
            <div class="admin-profile">👋 Halo, <b><?php echo $_SESSION['nama']; ?></b></div>
        </div>

        <div class="split">

            <!-- FORM KIRI -->
            <?php if(isset($_GET['edit_mapel'])):
                $id_edit = mysqli_real_escape_string($koneksi, $_GET['edit_mapel']);
                $q_edit  = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran WHERE id_mapel='$id_edit'");
                $d_edit  = mysqli_fetch_array($q_edit);
            ?>
            <div class="col-form">
                <div class="card edit-mode">
                    <h3>✏️ Edit Mata Pelajaran</h3>
                    <form method="POST" action="">
                        <input type="hidden" name="id_mapel" value="<?php echo $d_edit['id_mapel']; ?>">
                        <div class="form-group">
                            <label>Nama Mata Pelajaran</label>
                            <input type="text" name="nama_mapel" value="<?php echo htmlspecialchars($d_edit['nama_mapel']); ?>" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Kategori Kelompok</label>
                            <select name="kelompok" required>
                                <option value="Umum" <?php if($d_edit['kelompok']=='Umum') echo 'selected'; ?>>A. Kelompok Umum</option>
                                <option value="Kejuruan" <?php if($d_edit['kelompok']=='Kejuruan') echo 'selected'; ?>>B. Kelompok Kejuruan</option>
                            </select>
                        </div>
                        <button type="submit" name="update_mapel" class="btn btn-update btn-full">💾 Simpan Perubahan</button>
                        <a href="mapel.php" class="btn-batal">✕ Batal Edit</a>
                    </form>
                </div>
            </div>

            <?php else: ?>
            <div class="col-form">
                <div class="card">
                    <h3>➕ Tambah Mapel Baru</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Nama Mata Pelajaran</label>
                            <input type="text" name="nama_mapel" placeholder="Contoh: Pemrograman Dasar" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Kategori Kelompok</label>
                            <select name="kelompok" required>
                                <option value="Umum">A. Kelompok Umum</option>
                                <option value="Kejuruan">B. Kelompok Kejuruan</option>
                            </select>
                        </div>
                        <button type="submit" name="tambah" class="btn btn-tambah btn-full">+ Simpan Mapel</button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- TABEL KANAN -->
            <div class="col-table">
                <div class="card">
                    <h3>📋 Daftar Mata Pelajaran</h3>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th width="6%">No</th>
                                    <th>Nama Mata Pelajaran</th>
                                    <th width="22%">Kelompok</th>
                                    <th width="18%" style="text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran ORDER BY kelompok DESC, nama_mapel ASC");
                                while($data = mysqli_fetch_array($query)):
                                    $badge = ($data['kelompok']=='Umum') ? 'badge-umum' : 'badge-kejuruan';
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($data['nama_mapel']); ?></td>
                                    <td><span class="badge <?php echo $badge; ?>"><?php echo $data['kelompok']; ?></span></td>
                                    <td style="text-align:center;">
                                        <a href="mapel.php?edit_mapel=<?php echo $data['id_mapel']; ?>" class="btn btn-edit">Edit</a>
                                        <a href="mapel.php?hapus=<?php echo $data['id_mapel']; ?>" class="btn btn-hapus"
                                           onclick="return confirm('Yakin ingin menghapus mapel ini beserta datanya?')">Hapus</a>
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