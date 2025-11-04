<?php
    include 'koneksi.php';
    session_start(); // Pastikan session dimulai

    $conn = mysqli_connect('localhost', 'root', '', 'penentuan_cabang'); // Perbaiki koneksi
    if (isset($_POST['input'])) {
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        // Query untuk memeriksa nama dan password
        $login = mysqli_query($conn, "SELECT * FROM admin WHERE nama='$nama' AND password='$password'");
        $cek = mysqli_num_rows($login);

        if ($cek > 0) {
            $data = mysqli_fetch_assoc($login);

            // Simpan data ke session
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['email'] = $data['email'];

            // Redirect ke halaman dashboard
            echo "<script>
                alert('Login berhasil!');
                document.location.href = 'dashboard.php';
            </script>";
        } else {
            // Jika login gagal
            echo "<script>
                alert('Username atau Password salah!');
                document.location.href = 'index.php';
            </script>";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="css/login.css">
    <link rel="icon" type="image/png" href="img/logo.png">
    <title>Toko Gaptech Komputer - Login</title>
</head>
<body>
    <div class="container">
        <div class="login">
            <form action="" method="post" name="form_input">
            <img src="img/logo.png" alt="Logo Toko" class="logo">
                <h1 class="text-center">LOGIN</h1>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                        </svg>
                    </span>
                    <input type="text" class="form-control" name="nama" placeholder="Masukkan Username" aria-label="Username" aria-describedby="basic-addon1" required>
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-lock-fill" viewBox="0 0 16 16">
                            <path d="M8 1a4 4 0 0 0-4 4v2H3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-1V5a4 4 0 0 0-4-4zm2 6V5a2 2 0 1 0-4 0v2h4z"/>
                        </svg>
                    </span>
                    <input type="password" class="form-control" name="password" placeholder="Masukkan Password" aria-label="Password" aria-describedby="basic-addon2" required>
                </div>
                <button type="submit" name="input" value="LOGIN" class="btn btn-primary w-100">LOGIN</button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>