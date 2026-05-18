<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username=? AND password=?");
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0){
        $data = mysqli_fetch_assoc($result);

        $_SESSION['peran'] = $data['peran'];
        $_SESSION['nama'] = $data['nama'];

        if($data['peran'] == 'admin'){
            header("location:admin.php");
        }else if($data['peran'] == 'guru'){
            header("location:guru.php");
        }else if($data['peran'] == 'siswa'){
            header("location:siswa.php");
        }

    }else{
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SMKS Tiranus Wamena</title>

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
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    /* PERBAIKAN: Mengizinkan scroll ke bawah di layar kecil */
    overflow-x: hidden;
    overflow-y: auto; 
    position: relative;
    background: 
        linear-gradient(rgba(2,6,23,0.78), rgba(2,6,23,0.88)),
        url('https://images.unsplash.com/photo-1511497584788-876760111969?q=80&w=1800&auto=format&fit=crop') center/cover no-repeat;
    background-attachment: fixed; /* Background tetap diam saat di-scroll */
}

/* Overlay Teknologi */
.tech-overlay {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.4)),
        repeating-linear-gradient(90deg, rgba(59,130,246,0.05) 0px, rgba(59,130,246,0.05) 1px, transparent 1px, transparent 80px),
        repeating-linear-gradient(0deg, rgba(59,130,246,0.05) 0px, rgba(59,130,246,0.05) 1px, transparent 1px, transparent 80px);
    z-index: 1;
    pointer-events: none;
}

/* Glow */
.glow-1 {
    position: absolute;
    width: 450px;
    height: 450px;
    background: #2563eb;
    filter: blur(140px);
    opacity: 0.22;
    top: -100px;
    left: -120px;
    z-index: 1;
}

.glow-2 {
    position: absolute;
    width: 350px;
    height: 350px;
    background: #22c55e;
    filter: blur(120px);
    opacity: 0.16;
    bottom: -100px;
    right: -100px;
    z-index: 1;
}

/* Container utama diubah ke Flexbox agar mudah dibalik posisinya di HP */
.container {
    position: relative;
    z-index: 3;
    width: 100%;
    max-width: 1180px;
    display: flex;
    flex-direction: row;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    backdrop-filter: blur(18px);
    border-radius: 34px;
    overflow: hidden;
    box-shadow: 0 25px 70px rgba(0,0,0,0.45);
    margin: 40px 20px; /* Memberi jarak aman agar tidak mentok di layar HP */
}

/* LEFT */
.left-side {
    flex: 1.1;
    padding: 70px 60px;
    color: white;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.badge {
    width: max-content;
    padding: 10px 18px;
    border-radius: 999px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    color: #facc15;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 1px;
    margin-bottom: 26px;
}

.left-side h1 {
    font-size: 58px;
    line-height: 1.08;
    font-weight: 800;
    margin-bottom: 24px;
}

.left-side h1 span {
    color: #38bdf8;
}

.left-side p {
    color: rgba(255,255,255,0.82);
    line-height: 1.9;
    font-size: 15px;
    max-width: 540px;
}

/* RIGHT */
.right-side {
    flex: 0.9;
    background: rgba(255,255,255,0.97);
    padding: 60px 48px;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-box {
    width: 100%;
    position: relative;
    z-index: 2;
}

.logo-wrapper {
    display: flex;
    justify-content: center;
    margin-bottom: 22px;
}

.school-logo {
    width: 120px;
    height: 120px;
    object-fit: contain;
    filter: drop-shadow(0 12px 22px rgba(0,0,0,0.15));
}

.login-title {
    text-align: center;
    font-size: 34px;
    color: #0f172a;
    font-weight: 800;
    margin-bottom: 8px;
}

.subtitle {
    text-align: center;
    color: #64748b;
    line-height: 1.8;
    font-size: 14px;
    margin-bottom: 34px;
}

.input-group {
    margin-bottom: 22px;
}

.input-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #1e293b;
}

.input-group input {
    width: 100%;
    padding: 16px 18px;
    border-radius: 16px;
    border: 1px solid #dbe4f0;
    background: #f8fafc;
    outline: none;
    font-size: 14px;
    transition: 0.3s;
}

.input-group input:focus {
    border-color: #2563eb;
    background: white;
    box-shadow: 0 0 0 5px rgba(37,99,235,0.12);
}

.btn-login {
    width: 100%;
    border: none;
    padding: 16px;
    border-radius: 16px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: white;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 8px;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 18px 30px rgba(37,99,235,0.25);
}

.error {
    background: #fee2e2;
    color: #b91c1c;
    padding: 14px;
    border-radius: 14px;
    margin-bottom: 20px;
    text-align: center;
    font-size: 14px;
}

.footer-text {
    margin-top: 28px;
    text-align: center;
    font-size: 12px;
    color: #94a3b8;
    line-height: 1.8;
}

.tech-circle {
    position: absolute;
    width: 180px;
    height: 180px;
    border: 1px solid rgba(37,99,235,0.12);
    border-radius: 50%;
    right: -50px;
    bottom: -50px;
}

/* RESPONSIVE KHUSUS TABLET DAN HP */
@media(max-width: 950px){
    .container {
        /* Membalik posisi: kotak login menjadi di atas, teks di bawah */
        flex-direction: column-reverse; 
        max-width: 600px;
        margin: 40px 15px;
    }

    .left-side {
        padding: 50px 35px;
        text-align: center;
        align-items: center;
    }

    .left-side h1 {
        font-size: 42px;
    }

    .left-side p {
        margin: 0 auto;
    }

    .right-side {
        padding: 45px 30px;
    }
}

@media(max-width: 600px){
    .container {
        margin: 20px 15px;
        border-radius: 24px;
    }

    .left-side h1 {
        font-size: 34px;
    }

    .left-side,
    .right-side {
        padding: 35px 24px;
    }

    .school-logo {
        width: 95px;
        height: 95px;
    }
}
</style>
</head>

<body>

<div class="tech-overlay"></div>
<div class="glow-1"></div>
<div class="glow-2"></div>

<div class="container">

    <div class="left-side">
        <div class="badge">
            YP3RP • SMKS TIRANUS WAMENA
        </div>
        <h1>
            Teknologi untuk<br>
            <span>Generasi Papua</span>
        </h1>
        <p>
            SMKS Tiranus Wamena membentuk generasi muda Papua
            yang unggul dalam teknologi, berkarakter Kristiani,
            dan siap menghadapi dunia digital modern.
        </p>
    </div>

    <div class="right-side">
        <div class="tech-circle"></div>
        <div class="login-box">
            <div class="logo-wrapper">
                <img src="SMKS TIRANUS LOGO.png" alt="Logo SMKS Tiranus" class="school-logo">
            </div>

            <h2 class="login-title">SELAMAT DATANG</h2>
            <p class="subtitle">
                di Sistem e-Raport<br>
                SMKS Tiranus Wamena
            </p>

            <?php if(isset($error)) { ?>
                <div class="error"><?php echo $error; ?></div>
            <?php } ?>

            <form method="POST" action="">
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" required autocomplete="off">
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" name="login" class="btn-login">
                    Masuk ke Sistem
                </button>
            </form>

            <div class="footer-text">
                © 2026 SMKS Tiranus Wamena<br>
                Memanusiakan Manusia
            </div>
        </div>
    </div>

</div>

</body>
</html>