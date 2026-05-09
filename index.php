<?php
require 'koneksi.php';
$queryProduk = mysqli_query($conn, "SELECT id, nama, harga, foto, detail FROM produk LIMIT 6");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Online | Home</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="fontawesome/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="" style="background-color: #333;">
    <?php
    require 'navbar.php';
    ?>

    <!-- Banner -->
    <div class="container-fluid banner d-flex align-items-center">
        <div class="container text-center text-white">
            <h1>Weapons Online Shop</h1>
            <h3>What Are You Looking For?</h3>

            <div class="col-md-8 offset-md-2">
                <form action="produk.php" method="get">
                    <div class="input-group input-group-lg my-4">
                        <input type="text" class="form-control" placeholder="Weapons Name"
                            aria-label="Recipient's username" aria-describedby="basic-addon2" name="keyword">
                        <button type="submit" class="btn warna5 text-white">Telusuri</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Highlighted Kategori -->
    <div class="container-fluid py-5">
        <div class="container text-center text-white">
            <h3>Best Selling Category</h3>

            <div class="row mt-5">
                <div class="col-md-4 mb-3">
                    <div
                        class="highlighted-kategori kategori-baju-pria d-flex justify-content-center align-items-center">
                        <h4 class="text-white"><a href="produk.php?kategori=Assault Rifle" class="no-decoration">Assault
                                Rifle</a></h4>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div
                        class="highlighted-kategori kategori-baju-wanita d-flex justify-content-center align-items-center">
                        <h4 class="text-white"><a href="produk.php?kategori=Sniper Rifle" class="no-decoration">Sniper
                                Rifle</a></h4>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="highlighted-kategori kategori-sepatu d-flex justify-content-center align-items-center">
                        <h4 class="text-white"><a href="produk.php?kategori=Shotgun" class="no-decoration">Shotgun</a>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tentang Kami -->
    <div class="container-fluid bg-dark py-5 text-white" id="about">
        <div class="container text-center">
            <h3>Warning</h3>

            <p class="fs-5 mt-3">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sit neque aut obcaecati quis
                sint voluptate suscipit accusamus veritatis earum mollitia. Fuga laboriosam laudantium corrupti
                accusamus suscipit quidem consequuntur! Maxime corrupti delectus enim et non, error pariatur sunt,
                dolorem aspernatur eveniet cupiditate impedit vitae distinctio eius unde fugiat culpa eum itaque sed id?
                Aliquam delectus est modi illo eius expedita placeat, illum dignissimos. Voluptatibus, provident? Et
                magnam, maiores exercitationem minima odio in assumenda blanditiis beatae quibusdam commodi architecto,
                saepe totam ut.</p>
        </div>
    </div>

    <!-- Produk -->
    <div class="container-fluid py-5">
        <div class="container text-center text-white">
            <h3>Get Your Weapons</h3>

            <div class="row mt-5">
                <?php while ($data = mysqli_fetch_array($queryProduk)) { ?>
                    <div class="col-sm-6 col-md-4 mb-3">
                        <div class="card bg-dark h-100">
                            <div class="image-box">
                                <img src="image/<?php echo $data['foto']; ?>" class="card-img-top" alt="...">
                            </div>
                            <div class="card-body" style="margin-top: 5rem;">
                                <h4 class="card-title"><?php echo $data['nama']; ?></h4>
                                <p class="card-text text-truncate"><?php echo $data['detail']; ?></p>

                                <p class="card-text text-harga">Rp <?php echo $data['harga']; ?></p>
                                <a href="produk-detail.php?nama=<?php echo $data['nama']; ?>"
                                    class="btn warna5 text-white">See Details</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <a class="btn btn-outline-light mt-3 p-2 fs-6" href="produk.php">See More</a>

        </div>
    </div>

    <!-- Footer -->
    <?php
    require 'footer.php';
    ?>

    <!-- JS Bootstrap -->
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- JS Fontawesome -->
    <script src="fontawesome/js/all.min.js"></script>
</body>

</html>