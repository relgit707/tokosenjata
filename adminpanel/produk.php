<?php
require "session.php";
require "../koneksi.php";

$query = mysqli_query($conn, "SELECT a.*, b.nama AS nama_kategori FROM produk a JOIN kategori b ON a.kategori_id=b.id");
$jumlahProduk = mysqli_num_rows($query);

$queryKategori = mysqli_query($conn, "SELECT * FROM kategori");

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
    <title>Produk</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="../fontawesome/css/fontawesome.min.css">

    <link rel="stylesheet" href="../css/style.css">
</head>

<style>
    .no-decoration {
        text-decoration: none;
    }

    form div {
        margin-bottom: 10px;
    }
</style>

<body class="bg-secondary text-white">
    <?php
    require 'navbar.php';
    ?>

    <div class="container mt-5 text-white">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    <a class="no-decoration text-white " href="../adminpanel"><i class="fa-solid fa-house"></i> Home / Produk</a>
                </li>
            </ol>
        </nav>

        <!-- tambah produk -->
        <div class="my-5 col-12 col-md-6">
            <h3>Tambah Produk</h3>

            <form action="" method="post" enctype="multipart/form-data">
                <!-- Form Nama -->
                <div class="">
                    <label for="nama">Nama</label>
                    <input type="text" name="nama" id="nama" class="form-control" autocomplete="off" required>
                </div>
                <!-- Form Kategori -->
                <div class="">
                    <label for="kategori">Kategori</label>
                    <select name="kategori" id="kategori" class="form-control" required>
                        <option value="" aria-placeholder="">-- Pilih Kategori --</option>
                        <?php
                        while ($data = mysqli_fetch_array($queryKategori)) {
                            ?>
                            <option value="<?php echo $data['id']; ?>"><?php echo $data['nama'] ?></option>
                            <?PHP
                        }
                        ?>
                    </select>
                </div>
                <!-- Form Harga -->
                <div class="">
                    <label for="harga">Harga</label>
                    <input type="number" name="harga" id="harga" class="form-control" required>
                </div>
                <!-- Form Foto -->
                <div class="">
                    <label for="foto">Foto</label>
                    <input type="file" name="foto" id="foto" class="form-control">
                </div>
                <!-- Form Detail -->
                <div class="">
                    <label for="detail">Detail</label>
                    <textarea name="detail" id="detail" cols="30" rows="10" class="form-control"></textarea>
                </div>
                <!-- Form Stok -->
                <div class="">
                    <label for="ketersediaan_stok">Ketersedian Stok</label>
                    <select name="ketersediaan_stok" id="ketersediaan_stok" class="form-control">
                        <option value="tersedia">tersedia</option>
                        <option value="habis">habis</option>
                    </select>
                </div>
                <!-- Button -->
                <div class="">
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan </button>
                </div>
            </form>
            <!-- Validasi Tidak Boleh Kosong -->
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

                // echo $target_dir."<br>";
                // echo $nama_file."<br>";
                // echo $target_file."<br>";
                // echo $imageFileType."<br>";
                // echo $image_size."<br>";
            
                if ($nama == '' || $kategori == '' || $harga == '') {
                    ?>
                    <div class="alert alert-warning mt-3" role="alert">
                        Nama, Kategori, dan Harga Tidak Boleh Kosong
                    </div>
                    <?php
                } else {
                    if ($nama_file != '') {
                        if ($image_size > 3000000) {
                            ?>
                            <div class="alert alert-warning mt-3" role="alert">
                                File tidak boleh lebih dari 3mb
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
                            }
                        }
                    }

                    // Query Insert to produk table
                    $queryTambah = mysqli_query($conn, "INSERT INTO produk (kategori_id, nama, harga, foto, detail, ketersediaan_stok) VALUES ('$kategori','$nama','$harga','$new_name','$detail','$ketersediaan_stok')");

                    if ($queryTambah) {
                        ?>
                        <div class="alert alert-primary mt-3" role="alert">
                            Produk Ditambahkan
                        </div>

                        <meta http-equiv="refresh" content="2; url=produk.php" />
                        <?php
                    } else {
                        echo mysqli_error($conn);
                    }
                }
            }
            ?>
        </div>

        <div class="mt-3 mb-5" style="height: 90vh;">
            <h2>List Produk</h2>

            <div class="table-responsive mt-5">
                <table class="table text-white">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($jumlahProduk == 0) {
                            ?>
                            <tr>
                                <td colspan="6" class="text-center">Data Produk tidak tersedia</td>
                            </tr>
                            <?php
                        } else {
                            $jumlah = 1;
                            while ($data = mysqli_fetch_array($query)) {
                                ?>
                                <tr>
                                    <td><?php echo $jumlah; ?></td>
                                    <td><?php echo $data['nama']; ?></td>
                                    <td><?php echo $data['nama_kategori']; ?></td>
                                    <td><?php echo $data['harga']; ?></td>
                                    <td><?php echo $data['ketersediaan_stok']; ?></td>
                                    <td>
                                        <a href="produk-detail.php?p=<?php echo $data['id']; ?>" class="btn warna5"><i
                                                class="fas fa-search text-white"></i></a>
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