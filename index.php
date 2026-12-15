<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kreativa Store</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f6f9;
    color: #222;
}

header {
    background: #142d4e;
    color: white;
    padding: 20px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.logo {
    font-size: 25px;
    font-weight: bold;
}

nav a {
    color: white;
    text-decoration: none;
    margin: 10px;
}

nav a:hover {
    color: orange;
}

.hero {
    background: linear-gradient(120deg, #142d4e, #287271);
    color: white;
    padding: 100px 8%;
    text-align: center;
}

.hero h1 {
    font-size: 40px;
    margin-bottom: 20px;
}

.hero p {
    margin-bottom: 25px;
    line-height: 1.7;
}

.tombol {
    background: orange;
    color: #142d4e;
    padding: 12px 25px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
}

.produk {
    padding: 60px 8%;
    text-align: center;
}

.produk h2 {
    font-size: 32px;
    margin-bottom: 30px;
}

.container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px #ddd;
    text-align: left;
}

.card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 8px;
}

.card h3 {
    margin: 15px 0;
}

.card p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 15px;
}

.kategori {
    color: #287271;
    font-weight: bold;
}

.harga {
    color: #e67e22;
    font-size: 20px;
    margin: 15px 0;
}

.tentang {
    background: #e3ebf3;
    padding: 60px 10%;
    text-align: center;
    line-height: 1.8;
}

footer {
    background: #142d4e;
    color: white;
    text-align: center;
    padding: 30px;
    line-height: 1.8;
}

@media(max-width: 768px) {
    .container {
        grid-template-columns: 1fr;
    }

    header {
        flex-direction: column;
        gap: 15px;
    }

    .hero h1 {
        font-size: 30px;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">KREATIVA STORE</div>

    <nav>
        <a href="#home">Beranda</a>
        <a href="#produk">Produk</a>
        <a href="#tentang">Tentang</a>
        <a href="#kontak">Kontak</a>
    </nav>
</header>

<section class="hero" id="home">
    <h1>Selamat Datang di Kreativa Store</h1>
    <p>
        Temukan produk unggulan hasil kreativitas siswa
        jurusan TITL, DKV, dan TKR.
    </p>
    <a href="#produk" class="tombol">Lihat Produk</a>
</section>

<section class="produk" id="produk">
    <h2>Produk Kami</h2>

    <div class="container">

        <div class="card">
            <img src="mesin.jpg" alt="Mesin Pemotong Rumput">
            <span class="kategori">Jurusan TITL</span>
            <h3>Mesin Pemotong Rumput</h3>
            <p>
                Mesin pemotong rumput untuk membantu
                perawatan taman dan halaman.
            </p>
            <div class="harga">Rp850.000</div>
            <a class="tombol"
               href="https://wa.me/6281234567890?text=Saya%20ingin%20memesan%20Mesin%20Pemotong%20Rumput">
               Pesan Sekarang
            </a>
        </div>

        <div class="card">
            <img src="kaos.jpg" alt="Kaos Sablon">
            <span class="kategori">Jurusan DKV</span>
            <h3>Kaos Sablon Custom</h3>
            <p>
                Kaos sablon dengan desain menarik
                sesuai keinginan pelanggan.
            </p>
            <div class="harga">Rp75.000</div>
            <a class="tombol"
               href="https://wa.me/6281234567890?text=Saya%20ingin%20memesan%20Kaos%20Sablon">
               Pesan Sekarang
            </a>
        </div>

        <div class="card">
            <img src="furnitur.jpg" alt="Hiasan Furnitur Besi">
            <span class="kategori">Jurusan TKR</span>
            <h3>Hiasan Furnitur Besi</h3>
            <p>
                Hiasan dan furnitur berbahan besi
                dengan desain kreatif dan menarik.
            </p>
            <div class="harga">Rp180.000</div>
            <a class="tombol"
               href="https://wa.me/6281234567890?text=Saya%20ingin%20memesan%20Hiasan%20Furnitur%20Besi">
               Pesan Sekarang
            </a>
        </div>

    </div>
</section>

<section class="tentang" id="tentang">
    <h2>Tentang Kami</h2>
    <p>
        Kreativa Store adalah website toko online yang
        memasarkan produk hasil kolaborasi jurusan TITL,
        DKV, dan TKR. Kami menghadirkan produk kreatif,
        inovatif, dan bermanfaat bagi masyarakat.
    </p>
</section>

<footer id="kontak">
    <h3>KREATIVA STORE</h3>
    <p>Kolaborasi Jurusan TITL | DKV | TKR</p>
    <p>WhatsApp: 6281234567890</p>
    <p>&copy; 2026 Kreativa Store</p>
</footer>

</body>
</html>