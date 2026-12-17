
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio | NOVA DIGITAL</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">NOVA<span>.</span>DIGITAL</a>
    <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>
    <nav class="nav-menu" id="navMenu">
        <a href="index.php">Beranda</a>
        <a href="tentang.php">Tentang</a>
        <a href="layanan.php">Layanan</a>
        <a href="portofolio.php" class="active">Portofolio</a>
        <a href="kontak.php" class="nav-button">Hubungi Kami</a>
    </nav>
</header>

<main>
    <section class="page-hero">
        <span class="eyebrow">OUR WORK</span>
        <h1>Proyek dan <span>Portofolio</span></h1>
        <p>Contoh konsep proyek digital yang dapat dikembangkan.</p>
    </section>

    <section class="section">
        <div class="card-grid">
            <article class="project-card">
                <div class="project-visual project-one">
                    <span>WEBSITE</span>
                </div>
                <div class="project-info">
                    <span class="eyebrow">WEB DEVELOPMENT</span>
                    <h3>Company Profile Website</h3>
                    <p>Konsep website profil perusahaan modern.</p>
                </div>
            </article>

            <article class="project-card">
                <div class="project-visual project-two">
                    <span>INFORMATION SYSTEM</span>
                </div>
                <div class="project-info">
                    <span class="eyebrow">SYSTEM DEVELOPMENT</span>
                    <h3>Business Management System</h3>
                    <p>Konsep sistem pengelolaan data bisnis.</p>
                </div>
            </article>

            <article class="project-card">
                <div class="project-visual project-three">
                    <span>DASHBOARD</span>
                </div>
                <div class="project-info">
                    <span class="eyebrow">DIGITAL SOLUTION</span>
                    <h3>Analytics Dashboard</h3>
                    <p>Konsep dashboard informasi dan analisis data.</p>
                </div>
            </article>
        </div>

        <p class="notice">
            Catatan: Proyek di atas merupakan contoh konsep tampilan,
            bukan klaim hasil pekerjaan klien yang telah diselesaikan.
        </p>
    </section>
</main>

<footer class="footer">
    <a href="index.php" class="logo">NOVA<span>.</span>DIGITAL</a>
    <p>© <?php echo date("Y"); ?> NOVA DIGITAL. All Rights Reserved.</p>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
