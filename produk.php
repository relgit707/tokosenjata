<?php
require 'koneksi.php';

$queryKategori = mysqli_query($conn, "SELECT * FROM kategori");

// Get Produk by name produk / keyword
if (isset($_GET['keyword'])) {
    $queryProduk = mysqli_query($conn, "SELECT * FROM produk WHERE nama LIKE '%$_GET[keyword]%'");
}
// Get Produk by kategori 
else if (isset($_GET['kategori'])) {
    $queryGetKategoriId = mysqli_query($conn, "SELECT id FROM kategori WHERE nama='$_GET[kategori]'");
    $kategoriId = mysqli_fetch_array($queryGetKategoriId);

    $queryProduk = mysqli_query($conn, "SELECT * FROM produk WHERE kategori_id='$kategoriId[id]'");
}
// Get Produk defult
else {
    $queryProduk = mysqli_query($conn, "SELECT * FROM produk");
}

$countData = mysqli_num_rows($queryProduk);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Online | Produk</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="fontawesome/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body style="background-color: #333;">
    <?php
    require 'navbar.php';
    ?>

<!-- Banner -->
    <div class="container-fluid banner2 d-flex align-items-center">
        <div class="container">
            <h1 class="text-white text-center">Get Your Wepons</h1>
        </div>
    </div>

    <!-- body -->
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-3 mb-5 text-white">
                <h2>Category</h2>
                <ul class="list-group">
                    <?php while ($kategori = mysqli_fetch_array($queryKategori)) { ?>
                        <a class="no-decoration" href="produk.php?kategori=<?php echo $kategori['nama']; ?>">
                            <li class="list-group-item bg-dark text-white">
                                <?php echo $kategori['nama']; ?>
                            </li>
                        </a>
                    <?php } ?>
                </ul>
            </div>
            <div class="col-lg-9">
                <h3 class="text-center mb-3 text-white">Wepons</h3>
                <div class="row">

                    <?php
                    if ($countData < 1) {
                        ?>
                            <h4 class="text-center my-5">Produk yang anda cari tidak tersedia</h4>
                        <?php
                    }
                    ?>
                    <?php while ($produk = mysqli_fetch_array($queryProduk)) { ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 bg-dark">
                                <div class="image-box">
                                    <img src="image/<?php echo $produk['foto']; ?>" class="card-img-top" alt="...">
                                </div>
                                <div class="card-body text-white" style="margin-top: 5rem;">
                                    <h4 class="card-title"><?php echo $produk['nama'] ?></h4>
                                    <p class="card-text text-truncate"><?php echo $produk['detail'] ?></p>

                                    <p class="card-text text-harga">Rp <?php echo $produk['harga'] ?></p>
                                    <a href="produk-detail.php?nama=<?php echo $produk['nama'] ?>" class="btn warna5 text-white">See Details</a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <!-- footer -->
    <?php
require 'footer.php';
    ?>

    <!-- JS Bootstrap -->
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- JS Fontawesome -->
    <script src="fontawesome/js/all.min.js"></script>
</body>

</html>