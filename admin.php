<?php
session_start();
include 'koneksi.php';

if($_SESSION['peran'] != "admin"){
    header("location:index.php");
    exit;
}

/* Statistik */
$jml_guru  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users WHERE peran='guru'"));
$jml_siswa = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users WHERE peran='siswa'"));
$jml_kelas = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kelas"));
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin - SMKS Tiranus</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins', sans-serif;
    background:#0f172a;
    min-height:100vh;
    display:flex;
    overflow:hidden;
}

/* ======================================
SIDEBAR
====================================== */

.sidebar{
    width:290px;
    background:rgba(15,23,42,0.92);

    backdrop-filter:blur(18px);

    border-right:1px solid rgba(255,255,255,0.06);

    padding:28px 20px;

    display:flex;
    flex-direction:column;

    position:relative;
}

.sidebar::before{
    content:'';

    position:absolute;
    top:-100px;
    left:-100px;

    width:250px;
    height:250px;

    background:#2563eb;

    filter:blur(120px);

    opacity:0.22;
}

.logo-box{
    text-align:center;
    margin-bottom:40px;
    position:relative;
    z-index:2;
}

.logo-box img{
    width:95px;
    margin-bottom:16px;

    filter:drop-shadow(0 12px 22px rgba(0,0,0,0.25));
}

.logo-box h2{
    color:white;
    font-size:24px;
    font-weight:700;
}

.logo-box p{
    color:#94a3b8;
    font-size:13px;
    margin-top:5px;
}

.menu{
    position:relative;
    z-index:2;
}

.menu a{
    display:flex;
    align-items:center;
    gap:14px;

    text-decoration:none;

    color:#cbd5e1;

    padding:15px 18px;

    border-radius:18px;

    margin-bottom:12px;

    transition:0.3s ease;
}

.menu a:hover{
    background:rgba(255,255,255,0.08);
    transform:translateX(4px);
}

.menu a.active{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;

    box-shadow:0 10px 25px rgba(37,99,235,0.25);
}

.logout{
    margin-top:24px;
    background:rgba(239,68,68,0.15);
    color:#fca5a5 !important;
}

.logout:hover{
    background:#ef4444 !important;
    color:white !important;
}

/* ======================================
CONTENT
====================================== */

.main-content{
    flex:1;

    position:relative;

    overflow-y:auto;

    background:
    linear-gradient(rgba(15,23,42,0.88), rgba(15,23,42,0.95)),
    url('https://images.unsplash.com/photo-1511497584788-876760111969?q=80&w=1800&auto=format&fit=crop')
    center/cover no-repeat;
}

/* Overlay Grid Teknologi */

.main-content::before{
    content:'';

    position:absolute;
    inset:0;

    background:
    repeating-linear-gradient(
        90deg,
        rgba(59,130,246,0.05) 0px,
        rgba(59,130,246,0.05) 1px,
        transparent 1px,
        transparent 80px
    ),
    repeating-linear-gradient(
        0deg,
        rgba(59,130,246,0.05) 0px,
        rgba(59,130,246,0.05) 1px,
        transparent 1px,
        transparent 80px
    );

    pointer-events:none;
}

.content-wrapper{
    position:relative;
    z-index:2;

    padding:40px;
}

/* ======================================
HEADER
====================================== */

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;

    margin-bottom:35px;
}

.topbar h1{
    color:white;
    font-size:36px;
    font-weight:800;
}

.topbar p{
    color:#cbd5e1;
    margin-top:8px;
}

.admin-profile{
    background:rgba(255,255,255,0.08);

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(14px);

    padding:14px 18px;

    border-radius:18px;

    color:white;
}

/* ======================================
STAT CARD
====================================== */

.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));

    gap:24px;

    margin-bottom:35px;
}

.stat-card{
    position:relative;

    overflow:hidden;

    padding:28px;

    border-radius:28px;

    background:rgba(255,255,255,0.08);

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(14px);

    transition:0.3s ease;
}

.stat-card:hover{
    transform:translateY(-4px);
}

.stat-card::before{
    content:'';

    position:absolute;

    width:140px;
    height:140px;

    border-radius:50%;

    top:-60px;
    right:-60px;

    opacity:0.18;
}

.blue::before{
    background:#3b82f6;
}

.green::before{
    background:#10b981;
}

.orange::before{
    background:#f59e0b;
}

.stat-card h3{
    color:#cbd5e1;
    font-size:15px;
    font-weight:500;
    margin-bottom:16px;
}

.stat-card h2{
    color:white;
    font-size:46px;
    font-weight:800;
}

.stat-card span{
    display:inline-block;
    margin-top:12px;

    font-size:13px;

    color:#94a3b8;
}

/* ======================================
WELCOME CARD
====================================== */

.welcome-card{
    background:rgba(255,255,255,0.08);

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(14px);

    border-radius:32px;

    padding:35px;

    color:white;

    line-height:1.9;
}

.welcome-card h2{
    font-size:28px;
    margin-bottom:18px;
}

.welcome-card p{
    color:#cbd5e1;
}

.highlight{
    color:#38bdf8;
    font-weight:700;
}

/* ======================================
RESPONSIVE
====================================== */

@media(max-width:1000px){

    body{
        flex-direction:column;
    }

    .sidebar{
        width:100%;
        height:auto;
    }

}

@media(max-width:700px){

    .content-wrapper{
        padding:25px;
    }

    .topbar{
        flex-direction:column;
        align-items:flex-start;
        gap:18px;
    }

    .topbar h1{
        font-size:28px;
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

        <!-- HEADER -->
        <div class="topbar">

            <div>
                <h1>Dashboard Admin</h1>

                <p>
                    Sistem Akademik Modern SMKS Tiranus Wamena
                </p>
            </div>

            <div class="admin-profile">
                👋 Halo,
                <b><?php echo $_SESSION['nama']; ?></b>
            </div>

        </div>

        <!-- STATISTIK -->
        <div class="stats">

            <div class="stat-card green">

                <h3>Total Guru</h3>

                <h2><?php echo $jml_guru; ?></h2>

                <span>Data guru aktif</span>

            </div>

            <div class="stat-card orange">

                <h3>Total Siswa</h3>

                <h2><?php echo $jml_siswa; ?></h2>

                <span>Data siswa aktif</span>

            </div>

            <div class="stat-card blue">

                <h3>Total Kelas</h3>

                <h2><?php echo $jml_kelas; ?></h2>

                <span>Kelas tersedia</span>

            </div>

        </div>

        <!-- WELCOME -->
        <div class="welcome-card">

            <h2>
                Selamat Datang di
                <span class="highlight">
                    Sistem e-Raport Modern
                </span>
            </h2>

            <p>
                Gunakan dashboard ini untuk mengelola seluruh data akademik,
                guru, siswa, mata pelajaran, dan kelas secara modern dan real-time.
                Sistem ini dirancang dengan nuansa teknologi digital yang dipadukan
                dengan identitas Papua Pegunungan agar tampil lebih profesional,
                fresh, dan modern.
            </p>

        </div>

    </div>

</div>

</body>
</html>