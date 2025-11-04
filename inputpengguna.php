<?php
include 'koneksi.php';

$conn = mysqli_connect('localhost', 'root', '', 'penentuan_cabang');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $conn->real_escape_string($_POST['nama']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $level = $conn->real_escape_string($_POST['level']);

    // validasi level harus 'admin'
    if ($level !== 'admin') {
        die("Level tidak valid.");
    }


    // cek email sudah ada atau belum
    $cekEmail = $conn->query("SELECT * FROM admin WHERE email='$email'");
    if ($cekEmail->num_rows > 0) {
        die("Email sudah terdaftar.");
    }

    // query insert data
    $sql = "INSERT INTO admin  VALUES ('','$nama', '$email', '$password', '$level')";
    mysqli_query($conn, $sql);

// Cek apakah data berhasil disimpan
    if (mysqli_affected_rows($conn) > 0) {
        echo "<script>
            alert('Data Berhasil Disimpan');
            document.location.href='datapengguna.php';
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/input.css">
    <title>Input Data Pengguna</title>
</head>
<body>
    <div class="register">
        <div class="register1">
            <form action="" method="post" name="form_register">
                <a href="datapengguna.php" class="back">&larr; Kembali</a>
                <h2 class="text-center">Input Data Admin</h2>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                        </svg>
                    </span>
                    <input type="text" class="form-control" name="nama" placeholder="Masukkan Username" aria-label="Username" aria-describedby="basic-addon1" required>
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon3">@</span>
                    <input type="email" class="form-control" name="email" placeholder="Masukkan Email" aria-label="Email" aria-describedby="basic-addon3" required>
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock-fill" viewBox="0 0 16 16">
                            <path d="M8 1a4 4 0 0 0-4 4v2H3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-1V5a4 4 0 0 0-4-4zm2 6V5a2 2 0 1 0-4 0v2h4z"/>
                        </svg>
                    </span>
                    <input type="password" class="form-control" name="password" placeholder="Masukkan Password" aria-label="Password" aria-describedby="basic-addon2" required>
                </div>
                <label>Level:</label><br>
                <select name="level" required>
                    <option value="admin" selected>Admin</option>
                </select>
                
                <button type="submit" name="regis" class="btn btn-primary w-100">Simpan</button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
