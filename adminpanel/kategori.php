<?php
require "session.php";
require "../koneksi.php";

$queryKategori = mysqli_query($conn, "SELECT * FROM kategori");
$jumlahKategori = mysqli_num_rows($queryKategori);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="../fontawesome/css/fontawesome.min.css">

        <!-- CSS -->
    <link rel="stylesheet" href="../css/style.css">
</head>

<style>
    .no-decoration {
        text-decoration: none;
    }
</style>

<body class="bg-secondary">
    <?php require 'navbar.php' ?>
    <div class="container mt-5 mb-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    <a class="no-decoration text-white " href="../adminpanel"><i class="fa-solid fa-house"></i> Home / kategori</a>
                </li>
            </ol>
        </nav>

        <div class="my-5 col-12 col-md-6">
            <h2 class="text-white">Tambah Kategori</h2>

            <form action="" method="post">
                <div class="">
                    <label class="text-white mb-2 fs-5" for="kategori">Kategori</label>
                    <input class="form-control" autocomplete="off" type="text" name="kategori" id="kategori"
                        placeholder="Input Nama Kategori">
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary" type="submit" name="simpan_kategori">Simpan</button>
                </div>
            </form>

            <!-- <div class="alert alert-primary mt-3" role="alert">
                Data
            </div> -->

            <?php

            if (isset($_POST['simpan_kategori'])) {
                $kategori = htmlspecialchars($_POST['kategori']);

                $queryExist = mysqli_query($conn, "SELECT nama FROM kategori WHERE nama='$kategori'");
                $jumlahKategoriBaru = mysqli_num_rows($queryExist);

                if ($jumlahKategoriBaru > 0) {
                    ?>

                    <div class="alert alert-warning mt-3" role="alert">
                        Kategori Sudah Ada
                    </div>

                    <?php
                } else {
                    $querySimpan = mysqli_query($conn, "INSERT INTO kategori (nama) VALUES ('$kategori')");
                    if ($querySimpan) {
                        ?>
                        <div class="alert alert-primary mt-3" role="alert">
                            Kategori Ditambahkan 
                        </div>

                        <meta http-equiv="refresh" content="2; url=kategori.php"/>
                        <?php
                    } else {
                        echo mysqli_error($conn);
                    }
                }
            }

            ?>
        </div>

        <div class="mt-3 text-white">
            <h2 class="">List Kategori</h2>

            <div class="table-responsive mt-5 ">
                <table class="table ">
                    <thead>
                        <tr class="text-white">
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($jumlahKategori == 0) {

                            ?>
                            <tr class="text-white">
                                <td colspan="3" class="text-center">Data kategori tidak tersedia</td>
                            </tr>
                            <?php
                        } else {
                            $jumlah = 1;
                            while ($data = mysqli_fetch_array($queryKategori)) {
                                ?>
                                <tr class="text-white">
                                    <td><?php echo $jumlah; ?></td>
                                    <td><?php echo $data['nama']; ?></td>
                                    <td>
                                        <a href="kategori-detail.php?p=<?php echo $data['id']; ?>" class="btn warna5"><i class="fas fa-search text-white"></i></a>
                                    </td>
                                </tr>
                                <?php
                                $jumlah++;
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <!-- JS Bootstrap -->
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- JS Fontawesom -->
    <script src="../fontawesome/js/all.min.js"></script>
</body>

</html>