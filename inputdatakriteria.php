<?php
include 'koneksi.php'; // pastikan ini koneksi ke database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil input array
    $kriteria = $_POST['kriteria'];
    $nama_kriteria = $_POST['nama_kriteria'];
    $bobot = $_POST['bobot'];
    $jenis = $_POST['jenis'];

    $berhasil = true;

    for ($i = 0; $i < count($kriteria); $i++) {
        // Pastikan semua data terisi
        if (
            !empty($kriteria[$i]) &&
            !empty($nama_kriteria[$i]) &&
            !empty($bobot[$i]) &&
            !empty($jenis[$i])
        ) {
            // Escape data
            $krit = mysqli_real_escape_string($conn, $kriteria[$i]);
            $nama = mysqli_real_escape_string($conn, $nama_kriteria[$i]);
            $bobot_val = mysqli_real_escape_string($conn, $bobot[$i]);
            $jenis_val = mysqli_real_escape_string($conn, $jenis[$i]);

            // Query insert
            $sql = "INSERT INTO tb_kriteria (kriteria, nama_kriteria, bobot, jenis) 
                    VALUES ('$krit', '$nama', '$bobot_val', '$jenis_val')";

            if (!mysqli_query($conn, $sql)) {
                $berhasil = false;
                echo "Error: " . mysqli_error($conn);
                break;
            }
        }
    }

    if ($berhasil) {
        echo "<script>alert('Data berhasil disimpan!'); window.location.href='datakriteria.php';</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Input Data Kriteria</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="css/input.css" />
</head>
<body>
<div class="register">
        <div class="register1">
            <form action="" method="post">
                <a href="datakriteria.php" class="back">&larr; Kembali</a>
                <h2 class="text-center mb-4">Input Data Kriteria</h2>

        <div id="input-container">
            <div class="input-set mb-4">
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-gear-wide-connected"></i></span>
                    <input type="text" class="form-control" name="kriteria[]" placeholder="Kriteria" required />
                </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-pass-fill"></i></span>
                <input type="text" class="form-control" name="nama_kriteria[]" placeholder="Nama Kriteria" required />
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" class="form-control" name="bobot[]" placeholder="Masukkan Bobot" required />
            </div>
            <label>Jenis:</label><br>
            <select name="jenis[]" required>
                <option value="benefit">Benefit</option>
                <option value="cost">Cost</option>
            </select>
        </div>
    </div>

    <button type="button" class="btn btn-success mb-3 add-btn" onclick="addInput()">+ Tambah Data</button>
    <button type="submit" class="btn btn-primary w-100">Simpan Semua</button>
</form>
        </div>
    </div>

    <script>
    function addInput() {
        const container = document.getElementById("input-container");

        const wrapper = document.createElement("div");
        wrapper.className = "input-set mb-4";

        wrapper.innerHTML = `
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-gear-wide-connected"></i></span>
                <input type="text" class="form-control" name="kriteria[]" placeholder="Kriteria" required />
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-pass-fill"></i></span>
                <input type="text" class="form-control" name="nama_kriteria[]" placeholder="Nama Kriteria" required />
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" class="form-control" name="bobot[]" placeholder="Masukkan Bobot" required />
            </div>
            <label>Jenis:</label><br>
                <select name="jenis[]" required>
                    <option value="benefit">Benefit</option>
                    <option value="cost">Cost</option>
                </select>
            `;

        container.appendChild(wrapper);
    }
</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
