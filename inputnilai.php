<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $id_lokasi = $_POST['id_lokasi'];
    $kepadatan_penduduk = $_POST['kepadatan_penduduk'];
    $aksesibilitas = $_POST['aksesibilitas'];
    $keamanan = $_POST['keamanan'];
    $tingkat_persaingan = $_POST['tingkat_persaingan'];
    $harga_sewa = $_POST['harga_sewa'];

    $jumlah_data = count($id_lokasi); // hitung jumlah entri yang dikirim

    $berhasil = 0;

    for ($i = 0; $i < $jumlah_data; $i++) {
        // Validasi tidak kosong
        if (
            !empty($id_lokasi[$i]) && !empty($kepadatan_penduduk[$i]) &&
            !empty($aksesibilitas[$i]) && !empty($keamanan[$i]) &&
            !empty($tingkat_persaingan[$i]) && !empty($harga_sewa[$i])
        ) {
            $query = "INSERT INTO nilai_kriteria 
                        (id_lokasi, kepadatan_penduduk, aksesibilitas, keamanan, tingkat_persaingan, harga_sewa) 
                      VALUES 
                        (
                            '" . mysqli_real_escape_string($conn, $id_lokasi[$i]) . "',
                            '" . mysqli_real_escape_string($conn, $kepadatan_penduduk[$i]) . "',
                            '" . mysqli_real_escape_string($conn, $aksesibilitas[$i]) . "',
                            '" . mysqli_real_escape_string($conn, $keamanan[$i]) . "',
                            '" . mysqli_real_escape_string($conn, $tingkat_persaingan[$i]) . "',
                            '" . mysqli_real_escape_string($conn, $harga_sewa[$i]) . "'
                        )";
            
            if (mysqli_query($conn, $query)) {
                $berhasil++;
            }
        }
    }

    if ($berhasil > 0) {
        echo "<script>alert('Data berhasil disimpan: $berhasil lokasi'); window.location.href='lokasidankriteria.php';</script>";
    } else {
        echo "<script>alert('Tidak ada data yang berhasil disimpan. Pastikan semua data terisi.');</script>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Input Nilai Kriteria</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="css/input.css" />
</head>
<body>
<div class="register">
    <div class="register1">
        <form action="" method="post">
            <a href="lokasidankriteria.php" class="back">&larr; Kembali</a>
            <h2 class="text-center mb-4">Input Data Kriteria Lokasi</h2>
        
        <div id="input-container">
            <div class="input-set mb-4">
                <label for="id_lokasi" class="form-label">Nama Lokasi:</label>
                <select name="id_lokasi[]" class="form-select" required>
                    <option value="">-- Pilih Lokasi --</option>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM lokasi");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='".$row['id_lokasi']."'>".$row['nama_lokasi']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-people-fill"></i></span>
                <input type="text" name="kepadatan_penduduk[]" class="form-control" placeholder="Kepadatan Penduduk" required>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-compass"></i></span>
                <input type="text" name="aksesibilitas[]" class="form-control" placeholder="Aksesibilitas Lokasi" required>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                <input type="text" name="keamanan[]" class="form-control" placeholder="Tingkat Keamanan" required>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-bar-chart"></i></span>
                <input type="text" name="tingkat_persaingan[]" class="form-control" placeholder="Tingkat Persaingan" required>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-cash"></i></span>
                <input type="text" name="harga_sewa[]" class="form-control" placeholder="Harga Sewa" required>
            </div>
        </div>

            <button type="button" class="btn btn-success mb-3 add-btn" onclick="addInput()">+ Tambah Data</button>
            <button type="submit" name="submit" class="btn btn-primary w-100">Simpan Semua</button>
        </form>
    </div>
</div>

<script>
    function addInput() {
        const container = document.getElementById("input-container");

        const wrapper = document.createElement("div");
        wrapper.className = "input-set mb-4";

        wrapper.innerHTML = `
        <label for="id_lokasi" class="form-label">Nama Lokasi:</label>
                <select name="id_lokasi[]" class="form-select" required>
                    <option value="">-- Pilih Lokasi --</option>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM lokasi");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='".$row['id_lokasi']."'>".$row['nama_lokasi']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-people-fill"></i></span>
                <input type="text" name="kepadatan_penduduk[]" class="form-control" placeholder="Kepadatan Penduduk" required>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-compass"></i></span>
                <input type="text" name="aksesibilitas[]" class="form-control" placeholder="Aksesibilitas Lokasi" required>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                <input type="text" name="keamanan[]" class="form-control" placeholder="Tingkat Keamanan" required>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-bar-chart"></i></span>
                <input type="text" name="tingkat_persaingan[]" class="form-control" placeholder="Tingkat Persaingan" required>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-cash"></i></span>
                <input type="text" name="harga_sewa[]" class="form-control" placeholder="Harga Sewa" required>
            </div>

            `;

        container.appendChild(wrapper);
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
