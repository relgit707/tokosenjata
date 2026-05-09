<?php
require "session.php";
require "../koneksi.php";

$id = $_GET['p'];

$query = mysqli_query($conn, "SELECT * FROM kategori WHERE id='$id'");
$data = mysqli_fetch_array($query);
// var_dump($data);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kategori</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="../fontawesome/css/fontawesome.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="bg-secondary">
    <?php
    require 'navbar.php';
    ?>
    <div class="container mt-5">
        <h2 class="text-white">Detail Kategori</h2>

        <div class="col-12 col-md-6">
            <form action="" method="post">
                <div class="">
                    <label class="text-white mb-2 fs-5" for="kategori">Kategori</label>
                    <input class="form-control" autocomplete="off" type="text" name="kategori" id="kategori"
                        value="<?php echo $data['nama']; ?>">
                </div>

                <div class="mt-3 d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary" name="editBtn">
                        Edit
                    </button>
                    <button type="submit" class="btn btn-danger" name="deleteBtn">
                        Delete
                    </button>
                </div>
            </form>

            <?php
            if (isset($_POST['editBtn'])) {
                $kategori = htmlspecialchars($_POST['kategori']);

                if ($data['nama'] == $kategori) {
                    ?>
                    <meta http-equiv="refresh" content="0 ; url=kategori.php" />
                    <?php
                } else {
                    $query = mysqli_query($conn, "SELECT * FROM kategori WHERE nama='$kategori'");
                    $jumlahData = mysqli_num_rows($query);


                    if ($jumlahData > 0) {
                        ?>
                        <div class="alert alert-warning mt-3" role="alert">
                            Kategori Sudah Ada
                        </div>
                        <?php
                    } else {
                        $querySimpan = mysqli_query($conn, "UPDATE kategori SET nama='$kategori' WHERE id='$id'");
                        if ($querySimpan) {
                            ?>
                            <div class="alert alert-primary mt-3" role="alert">
                                Kategori Berhasil DiUbah
                            </div>

                            <meta http-equiv="refresh" content="0; url=kategori.php" />
                            <?php
                        } else {
                            echo mysqli_error($conn);
                        }
                    }
                }

            }

            if (isset($_POST['deleteBtn'])) {

                $queryCheck = mysqli_query($conn, "SELECT * FROM produk WHERE kategori_id='$id'");

                $dataCount = mysqli_num_rows($queryCheck);

                if ($dataCount > 0) {
                    ?>
                    <div class="alert alert-warning mt-3" role="alert">
                        Data kategori masih ada
                    </div>
                    <?php
                    die();
                }

                $queryDelete = mysqli_query($conn, "DELETE FROM kategori WHERE id='$id'");

                if ($queryDelete) {
                    ?>
                    <div class="alert alert-primary mt-3" role="alert">
                        Kategori Berhasil Dihapus
                    </div>

                    <meta http-equiv="refresh" content="0; url=kategori.php" />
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