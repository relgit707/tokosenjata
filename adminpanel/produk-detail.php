<?php
require "session.php";
require "../koneksi.php";

$id = $_GET['p'];

$query = mysqli_query($conn, "SELECT a.*, b.nama AS nama_kategori FROM produk a JOIN kategori b ON a.kategori_id=b.id WHERE a.id='$id'");
$data = mysqli_fetch_array($query);

$queryKategori = mysqli_query($conn, "SELECT * FROM kategori WHERE id!='$data[kategori_id]'");

// Fungsi Random Name untuk raname file foto
function generateRandomString($length = 10)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';

    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }

    return $randomString;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="../fontawesome/css/fontawesome.min.css">

    <link rel="stylesheet" href="../css/style.css">
</head>

<style>
    form div {
        margin-bottom: 10px;
    }
</style>

<body class="bg-secondary">
    <?php
    require 'navbar.php';
    ?>

    <div class="container mt-5">
        <h2 class="text-white">Detail Produk</h2>

        <div class="col-12 col-md-6 mb-5">
            <form action="" method="post" enctype="multipart/form-data" class="text-white">
                <!-- Form Nama -->
                <div class="">
                    <label for="nama">Nama</label>
                    <input type="text" name="nama" value="<?php echo $data['nama'] ?>" id="nama" class="form-control"
                        autocomplete="off" required>
                </div>
                <!-- Form Kategori -->
                <div class="">
                    <label for="kategori">Kategori</label>
                    <select name="kategori" id="kategori" class="form-control" required>
                        <option value="<?php echo $data['kategori_id']; ?>"><?php echo $data['nama_kategori'] ?>
                        </option>
                        <?php
                        while ($dataKategori = mysqli_fetch_array($queryKategori)) {
                            ?>
                            <option value="<?php echo $dataKategori['id']; ?>"><?php echo $dataKategori['nama'] ?></option>
                            <?PHP
                        }
                        ?>
                    </select>
                </div>
                <!-- Form Harga -->
                <div class="">
                    <label for="harga">Harga</label>
                    <input type="number" name="harga" id="harga" class="form-control"
                        value="<?php echo $data['harga']; ?>" required>
                </div>
                <!-- Form Foto -->
                <div class="">
                    <label for="currentFoto">Foto Produk</label><br>
                    <img class="" src="../image/<?php echo $data['foto']; ?>" alt="" width="200px">
                </div>

                <div class="">
                    <label for="foto">Ubah Foto</label>
                    <input type="file" name="foto" id="foto" class="form-control">
                </div>

                <!-- Form Detail -->
                <div class="">
                    <label for="detail">Detail</label>
                    <textarea name="detail" id="detail" cols="30" rows="10" class="form-control"><?php echo $data['detail']; ?></textarea>
                </div>
                <!-- Form Stok -->
                <div class="">
                    <label for="ketersediaan_stok">Ketersedian Stok</label>
                    <select name="ketersediaan_stok" id="ketersediaan_stok" class="form-control">
                        <option value="<?php echo $data['ketersediaan_stok'] ?>">
                            <?php echo $data['ketersediaan_stok'] ?>
                        </option>
                        <?php
                        if ($data['ketersediaan_stok'] == 'tersedia') {
                            ?>
                            <option value="habis">habis</option>
                            <?php
                        } else {
                            ?>
                            <option value="tersedia">tersedia</option>
                            <?php
                        }
                        ?>

                    </select>
                </div>

                <!-- Button -->
                <div class="d-flex justify-content-between">
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                    <button type="submit" name="hapus" class="btn btn-danger">Hapus</button>
                </div>
            </form>

            <?php
            if (isset($_POST['simpan'])) {
                $nama = htmlspecialchars($_POST['nama']);
                $kategori = htmlspecialchars($_POST['kategori']);
                $harga = htmlspecialchars($_POST['harga']);
                $detail = htmlspecialchars($_POST['detail']);
                $ketersediaan_stok = htmlspecialchars($_POST['ketersediaan_stok']);

                $target_dir = "../image/";
                $nama_file = basename($_FILES["foto"]["name"]);
                $target_file = $target_dir . $nama_file;
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                $image_size = $_FILES["foto"]["size"];
                $random_name = generateRandomString(20);
                $new_name = $random_name . "." . $imageFileType;

                if ($nama == '' || $kategori == '' || $harga == '') {
                    ?>
                    <div class="alert alert-warning mt-3" role="alert">
                        Nama, Kategori, dan Harga Tidak Boleh Kosong
                    </div>
                    <?php
                } else {
                    $queryUpdate = mysqli_query($conn, "UPDATE produk SET kategori_id='$kategori', nama='$nama', harga='$harga', detail='$detail', ketersediaan_stok='$ketersediaan_stok' WHERE id='$id'");

                    if ($queryUpdate) {
                        ?>
                        <div class="alert alert-primary mt-3" role="alert">
                            Produk Berhasil Diubah
                        </div>

                        <meta http-equiv="refresh" content="0; url=produk.php" />
                        <?php
                    }

                    if ($nama_file != '') {
                        if ($image_size > 3000000) {
                            ?>
                            <div class="alert alert-warning mt-3" role="alert">
                                Ukuran File tidak boleh lebih dari 3mb
                            </div>
                            <?php

                        } else {
                            if ($imageFileType != 'jpg' && $imageFileType != 'png' && $imageFileType != 'gif') {

                                ?>
                                <div class="alert alert-warning mt-3" role="alert">
                                    File harus bertipe jpg atau png atau gif
                                </div>
                                <?php
                            } else {
                                move_uploaded_file($_FILES["foto"]["tmp_name"], $target_dir . $new_name);

                                $queryUpdate = mysqli_query($conn, "UPDATE produk SET foto='$new_name' WHERE id='$id'");

                                if ($queryUpdate) {
                                    ?>
                                    <div class="alert alert-primary mt-3" role="alert">
                                        Produk Berhasil Diubah
                                    </div>

                                    <meta http-equiv="refresh" content="2; url=produk.php" />
                                    <?php
                                } else {
                                    echo mysqli_errno($conn);
                                }

                                if ($queryUpdate) {

                                }

                            }
                        }
                    }
                }
            }

            if (isset($_POST['hapus'])) {
                $queryHapus = mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");

                if ($queryHapus) {
                    ?>
                    <div class="alert alert-primary mt-3" role="alert">
                        Produk Berhasil Dihapus
                    </div>

                    <meta http-equiv="refresh" content="2; url=produk.php" />
                    <?php
                } else {
                    echo mysqli_error($conn);
                }
            }

            ?>
        </div>
    </div>


    <!-- JS Bootstrap -->
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- JS Fontawesom -->
    <script src="../fontawesome/js/all.min.js"></script>
</body>

</html>