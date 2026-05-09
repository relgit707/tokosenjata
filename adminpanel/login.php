<?php
session_start();
require "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <!-- Link Bootstrap -->
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">

    <!-- CSS -->
     <link rel="stylesheet" href="../css/style.css">

</head>

<style>
    .main {
        height: 100vh;
    }

    .login-box {
        width: 500px;
        height: 300px;
        box-sizing: border-box;
        border-radius: 10px;
    }
</style>

<body>
    <div class="main d-flex flex-column justify-content-center align-items-center text-white" style="background-color: #111;">
        <div class="login-box p-5 shadow " style="background-color: #000;">
            <form action="" method="post">
                <div>
                    <label for="username">Username</label>
                    <input class="form-control" autocomplete="off" type="text" name="username" id="username">
                </div>
                <div>
                    <label for="password">Password</label>
                    <input class="form-control" autocomplete="off" type="password" name="password" id="password">
                </div>
                <div>
                    <button class="form-control btn text-white mt-3 btn-masuk" type="submit" name="loginbtn">Login</button>
                </div>
            </form>
        </div>

        <div class="mt-3" style="width: 500px ;">
            <?php
            if (isset($_POST['loginbtn'])) {
                $username = htmlspecialchars($_POST['username']);
                $password = htmlspecialchars($_POST['password']);

                $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
                $countdata = mysqli_num_rows($query);
                $data = mysqli_fetch_array($query);

                if ($countdata > 0) {
                    if (password_verify($password, $data['password'])) {
                        $_SESSION['username'] = $data['username'];
                        $_SESSION['login'] = true;
                        header('location: ../adminpanel');
                    } else {
                        ?>
                        <div class="alert alert-warning" role="alert">
                            Password Salah
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="alert alert-warning" role="alert">
                        Akun tidak ditemukan
                    </div>
                    <?php

                }
            }
            ?>
        </div>
    </div>
</body>

</html>