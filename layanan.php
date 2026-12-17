
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan | NOVA DIGITAL</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">NOVA<span>.</span>DIGITAL</a>
    <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>
    <nav class="nav-menu" id="navMenu">
        <a href="index.php">Beranda</a>
        <a href="tentang.php">Tentang</a>
        <a href="layanan.php" class="active">Layanan</a>
        <a href="portofolio.php">Portofolio</a>
        <a href="kontak.php" class="nav-button">Hubungi Kami</a>
    </nav>
</header>

<main>
    <section class="page-hero">
        <span class="eyebrow">OUR SERVICES</span>
        <h1>Solusi Digital untuk <span>Kebutuhan Anda</span></h1>
        <p>Kami menyediakan layanan teknologi untuk mendukung pertumbuhan bisnis.</p>
    </section>

    <section class="section">
        <div class="card-grid">
            <article class="service-card">
                <div class="service-icon">⌘</div>
                <h3>Website Development</h3>
                <p>Pembuatan company profile, landing page, dan website bisnis.</p>
                <ul>
                    <li>Responsive Website</li>
                    <li>Company Profile</li>
                    <li>Landing Page</li>
                </ul>
            </article>

            <article class="service-card">
                <div class="service-icon">▦</div>
                <h3>System Development</h3>
                <p>Pengembangan sistem informasi untuk kebutuhan organisasi.</p>
                <ul>
                    <li>Sistem Informasi</li>
                    <li>Dashboard Admin</li>
                    <li>Manajemen Data</li>
                </ul>
            </article>

            <article class="service-card">
                <div class="service-icon">✧</div>
                <h3>Digital Solutions</h3>
                <p>Penerapan teknologi untuk membantu proses bisnis.</p>
                <ul>
                    <li>Konsultasi Digital</li>
                    <li>Optimasi Website</li>
                    <li>Integrasi Sistem</li>
                </ul>
            </article>
        </div>
    </section>
</main>

<footer class="footer">
    <a href="index.php" class="logo">NOVA<span>.</span>DIGITAL</a>
    <p>© <?php echo date("Y"); ?> NOVA DIGITAL. All Rights Reserved.</p>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
