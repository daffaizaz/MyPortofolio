
<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subjek = trim($_POST["subjek"] ?? "");
    $isi_pesan = trim($_POST["pesan"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || $subjek === "" || $isi_pesan === "") {
        $pesan = "Mohon isi semua kolom dengan benar.";
    } else {
        $pesan = "Terima kasih, " . htmlspecialchars($nama, ENT_QUOTES, "UTF-8")
               . ". Formulir berhasil diproses.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak | NOVA DIGITAL</title>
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
        <a href="portofolio.php">Portofolio</a>
        <a href="kontak.php" class="nav-button active">Hubungi Kami</a>
    </nav>
</header>

<main>
    <section class="page-hero">
        <span class="eyebrow">CONTACT US</span>
        <h1>Mari Mulai <span>Berkolaborasi</span></h1>
        <p>Hubungi kami untuk mendiskusikan kebutuhan digital Anda.</p>
    </section>

    <section class="section contact-layout">
        <div class="contact-info">
            <span class="eyebrow">GET IN TOUCH</span>
            <h2>Ceritakan Kebutuhan Anda</h2>
            <p>
                Isi formulir di samping untuk memulai percakapan
                mengenai proyek atau kebutuhan teknologi Anda.
            </p>

            <div class="contact-detail">
                <strong>Email</strong>
                <p>info@novadigital.example</p>
            </div>

            <div class="contact-detail">
                <strong>Lokasi</strong>
                <p>Indonesia</p>
            </div>
        </div>

        <div class="contact-form">
            <?php if ($pesan !== ""): ?>
                <div class="form-message">
                    <?php echo $pesan; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="kontak.php">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama"
                    placeholder="Masukkan nama Anda" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    placeholder="nama@email.com" required>

                <label for="subjek">Subjek</label>
                <input type="text" id="subjek" name="subjek"
                    placeholder="Keperluan Anda" required>

                <label for="pesan">Pesan</label>
                <textarea id="pesan" name="pesan" rows="5"
                    placeholder="Tuliskan kebutuhan Anda..." required></textarea>

                <button type="submit" class="btn btn-primary">
                    Kirim Pesan
                </button>
            </form>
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
