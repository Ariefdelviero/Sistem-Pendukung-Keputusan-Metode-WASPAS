<?php
include 'koneksi.php'; // pastikan ini koneksi ke database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lokasiList = $_POST['nama_lokasi'];
    $sukses = 0;
    $gagal = 0;

    foreach ($lokasiList as $lokasi) {
        $nama_lokasi = trim(mysqli_real_escape_string($conn, $lokasi));
        if (!empty($nama_lokasi)) {
            $sql = "INSERT INTO lokasi (nama_lokasi) VALUES ('$nama_lokasi')";
            $result = mysqli_query($conn, $sql);
            $result ? $sukses++ : $gagal++;
        }
    }

    echo "<script>
        alert('Berhasil disimpan: $sukses lokasi. Gagal: $gagal');
        window.location.href='datalokasi.php';
        </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Input Data Lokasi</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="css/input.css" />
</head>
<body>
<div class="register">
        <div class="register1">
            <form action="" method="post">
                <a href="datalokasi.php" class="back">&larr; Kembali</a>
                <h2 class="text-center mb-4">Input Data Lokasi</h2>

                <div id="input-container">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                        <input type="text" class="form-control" name="nama_lokasi[]" placeholder="Masukkan Lokasi" required />
                    </div>
                </div>

                <button type="button" class="btn btn-success mb-3 add-btn" onclick="addInput()">+ Tambah Lokasi</button>
                <button type="submit" class="btn btn-primary w-100">Simpan Semua</button>
            </form>
        </div>
    </div>

    <script>
        function addInput() {
            const container = document.getElementById("input-container");

            const inputGroup = document.createElement("div");
            inputGroup.className = "input-group mb-3";

            inputGroup.innerHTML = `
                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                <input type="text" class="form-control" name="nama_lokasi[]" placeholder="Masukkan Lokasi" required />
            `;

            container.appendChild(inputGroup);
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
