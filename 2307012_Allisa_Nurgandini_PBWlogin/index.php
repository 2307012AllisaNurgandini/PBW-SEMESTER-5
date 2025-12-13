<?php
include 'cek_login.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portfolio</title>

<style>
:root{
    --bg-main:#bcd4ff;
    --bg-card:#cfe0ff;
    --bg-soft:#eaf1ff;
    --primary:#3b5cff;
    --text-dark:#1e293b;
    --text-muted:#475569;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI", sans-serif;
}

body{
    background:var(--bg-main);
    color:var(--text-dark);
}

/* ===== NAVBAR ===== */
nav{
    max-width:1000px;
    margin:auto;
    padding:24px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:22px;
    font-weight:700;
}

.nav-links{
    list-style:none;
    display:flex;
    gap:22px;
}

.nav-links a{
    text-decoration:none;
    color:var(--text-dark);
    font-size:14px;
}

.logout{
    background:#fff;
    padding:6px 16px;
    border-radius:20px;
    font-size:13px;
}

/* ===== HERO CARD ===== */
.hero{
    max-width:900px;
    margin:40px auto;
    background:var(--bg-card);
    border-radius:26px;
    padding:70px 30px;
    text-align:center;
    box-shadow:0 20px 40px rgba(0,0,0,.15);
}

/* SAPAAN */
.greeting{
    font-size:38px;
    font-weight:700;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
}

.greeting .name{
    color:var(--primary);
}

.wave{
    display:inline-block;
    animation: wave 1.6s infinite;
    transform-origin: 70% 70%;
}

@keyframes wave {
    0% { transform: rotate(0deg); }
    10% { transform: rotate(14deg); }
    20% { transform: rotate(-8deg); }
    30% { transform: rotate(14deg); }
    40% { transform: rotate(-4deg); }
    50% { transform: rotate(10deg); }
    60% { transform: rotate(0deg); }
    100% { transform: rotate(0deg); }
}

.hero p{
    margin-top:12px;
    font-size:16px;
    color:var(--text-muted);
}

.hero a{
    display:inline-block;
    margin-top:28px;
    padding:12px 34px;
    background:#fff;
    color:var(--primary);
    border-radius:30px;
    font-weight:600;
    text-decoration:none;
}

/* ===== SECTION ===== */
.section{
    max-width:900px;
    margin:60px auto;
    padding:0 20px;
}

.section h2{
    text-align:center;
    font-size:28px;
    margin-bottom:32px;
}

/* ===== ABOUT ===== */
.about{
    background:var(--bg-soft);
    padding:36px;
    border-radius:22px;
    text-align:center;
    color:var(--text-muted);
}

/* ===== SKILLS ===== */
.skills{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(150px,1fr));
    gap:20px;
}

.skill{
    background:#fff;
    padding:18px;
    text-align:center;
    border-radius:18px;
    font-weight:600;
    box-shadow:0 10px 20px rgba(0,0,0,.12);
}

/* ===== PROJECTS ===== */
.projects{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:22px;
}

.project{
    background:#fff;
    padding:24px;
    border-radius:22px;
    box-shadow:0 12px 24px rgba(0,0,0,.14);
}

.project h3{
    margin-bottom:8px;
}

.project p{
    color:var(--text-muted);
}

/* ===== CONTACT ===== */
.contact{
    background:var(--bg-soft);
    padding:36px;
    border-radius:22px;
    text-align:center;
}

.contact p{
    margin:6px 0;
    color:var(--text-muted);
}

/* ===== FOOTER ===== */
footer{
    text-align:center;
    padding:20px;
    font-size:14px;
    color:var(--text-muted);
}
</style>
</head>

<body>

<nav>
    <div class="logo">MyPortfolio</div>
    <ul class="nav-links">
        <li><a href="#about">Tentang</a></li>
        <li><a href="#skills">Keahlian</a></li>
        <li><a href="#projects">Projek</a></li>
        <li><a href="#contact">Kontak</a></li>
        <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
</nav>

<div class="hero">
    <h1 class="greeting">
        <span class="wave">👋</span>
        Halo, <span class="name"><?php echo $_SESSION['username']; ?></span>
    </h1>
    <p>Selamat datang di halaman portfolio pribadi saya</p>
    <a href="#projects">Lihat Portfolio</a>
</div>

<section id="about" class="section">
    <h2>Tentang Saya</h2>
    <div class="about">
        <p>
            Saya adalah web developer yang fokus membuat website dengan tampilan rapi,
            nyaman dilihat, dan mudah digunakan.
        </p>
    </div>
</section>

<section id="skills" class="section">
    <h2>Keahlian</h2>
    <div class="skills">
        <div class="skill">HTML</div>
        <div class="skill">CSS</div>
        <div class="skill">JavaScript</div>
        <div class="skill">PHP</div>
        <div class="skill">MySQL</div>
        <div class="skill">UI / UX</div>
    </div>
</section>

<section id="projects" class="section">
    <h2>Projek</h2>
    <div class="projects">
        <div class="project">
            <h3>Login & Register System</h3>
            <p>Sistem autentikasi menggunakan PHP dan session.</p>
        </div>
        <div class="project">
            <h3>Dashboard Admin</h3>
            <p>Dashboard pengelolaan data berbasis web.</p>
        </div>
        <div class="project">
            <h3>Aplikasi Kasir</h3>
            <p>Aplikasi POS sederhana untuk transaksi penjualan.</p>
        </div>
    </div>
</section>

<section id="contact" class="section">
    <h2>Kontak</h2>
    <div class="contact">
        <p>Email : Allisa@gmail.com</p>
        <p>Instagram : allisadini_</p>
    </div>
</section>

<footer>
    © 2025 MyPortfolio
</footer>

</body>
</html>
