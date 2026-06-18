<?php
// =======================================================
//  Saskia Shofawatunnisa 2400686 3A PSTI
//  UTS Pemrograman Internet
//  Pak Jaka Septiadi, S.Kom., M.Kom.
//  Tema: Toko Kpop Merch
//  Materi: HTML, CSS, JavaScript, PHP (foreach, associative array)
// =======================================================

$produk = [
    [
        'id' => 1,
        'nama' => 'NCT THE 2ND ALBUM RESONANCE PT.2',
        'grup' => 'NCT',
        'harga' => 300000,
        'gambar' => 'NCT_ALBUM.jpg',
    ],
    [
        'id' => 2,
        'nama' => 'ITZY OFFICIAL LIGHT RING VER.2',
        'grup' => 'ITZY',
        'harga' => 700000,
        'gambar' => 'ITZY_LS.jpg',
    ],
    [
        'id' => 3,
        'nama' => 'NCT DREAM CANDY MASCOT DOLL',
        'grup' => 'NCT',
        'harga' => 350000,
        'gambar' => 'NCT_DOLL.jpg',
    ],
    [
        'id' => 4,
        'nama' => 'TWINZY PLUSH ORIGINAL',
        'grup' => 'ITZY',
        'harga' => 420000,
        'gambar' => 'ITZY_PLUSH.jpg',
    ],
    [
        'id' => 5,
        'nama' => 'ITZY TUNNEL VISION BOX VER',
        'grup' => 'ITZY',
        'harga' => 270000,
        'gambar' => 'ITZY_BOX.jpg',
    ],
    [
        'id' => 6,
        'nama' => 'NCT Lightstick VER.2',
        'grup' => 'NCT',
        'harga' => 650000,
        'gambar' => 'NCT_LS.jpg',
    ],
];
?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Aigo Jinja Store</title>
        <link rel="stylesheet" href="style.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>   
        <!-- NAVBAR START-->
        <nav class="navbar">
            <div class="nav-container">
                <h2>🛍️ Aigo Jinja Store</h2>
            </div>
        </nav>
        <!-- NAVBAR END-->

        <!-- HERO START -->
        <header class="hero">
            <p>Halo! selamat datang di Aigo Jinja Store👋🏼, kami hanya menyediakan produk NCT dan ITZY✨ <br>Silahkan pilih produk yang kamu cari💐</p>
            <div class="filter-btns">
                <button onclick="filterProduk('all')" class="btn aktif">ALL</button>
                <button onclick="filterProduk('NCT')" class="btn">NCT</button>
                <button onclick="filterProduk('ITZY')" class="btn">ITZY</button>
            </div>
        </header>
        <!-- HERO END -->

        <!-- SECTION PRODUK START -->
        <section id="produk" class="produk">
            <h2>🎀 Daftar Product</h2>
            <div id="produkContainer" class="produk-container">
            <?php foreach ($produk as $p) { ?>
                <div class="card" data-grup="<?php echo $p['grup']; ?>">
                    <img src="img/<?php echo $p['gambar']; ?>" alt="<?php echo $p['nama']; ?>">
                    <h3><?php echo $p['nama']; ?></h3>
                    <p class="grup"><?php echo $p['grup']; ?></p>
                    <p class="harga">Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></p>
                    <button class="btn-add" onclick="tambahKeranjang('<?php echo $p['nama']; ?>', <?php echo $p['harga']; ?>)">Tambah ke Keranjang</button>
                </div>
            <?php } ?>
        </div>
        </section>
       <!-- SECTION PRODUK END -->

       <!-- SECTION KERANJANG START -->
        <section class="keranjang">
            <h2>🛒 Keranjang Belanja</h2>
            <ul id="listKeranjang"></ul> 
            <p id="totalHarga">Total : Rp 0</p>
        </section>

        <footer>
            &copy; 2025 Aigo Jinja Store | UTS Pemrograman Internet | By Saskia
        </footer>

        <script src="script.js"></script>
    </body>
    </html>