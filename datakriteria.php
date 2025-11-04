<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: index.php"); // atau login.php
    exit();
}

// Cegah halaman tersimpan di cache browser
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0");

// Koneksi ke database
$conn = mysqli_connect('localhost', 'root', '', 'penentuan_cabang');

// Menangani pencarian data kriteria
if (isset($_POST["cari"])) {
    $cari = $_POST["keyword"];
    $q = "SELECT * FROM tb_kriteria WHERE kriteria LIKE '%$cari%'";
    $result = mysqli_query($conn, $q);
} else {
    // Query untuk mengambil semua data tb_kriteria jika tidak ada pencarian
    $q = "SELECT * FROM tb_kriteria";
    $result = mysqli_query($conn, $q);
}



// Cek jika query berhasil dijalankan
if (!$result) {
    echo "Query failed: " . mysqli_error($conn);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="img/logo.png">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <title>Toko Gaptech Komputer - Data Kriteria</title>
</head>
<body>
     <!-- Navbar Atas -->
     <header class="navbar">
        <div class="navbar-left">
            <h2>Toko Gaptech Komputer</h2>
        </div>
        <div class="navbar-right">
            <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
            <div class="menu-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16" id="menu-toggle">
                    <path fill-rule="evenodd" d="M2.5 12.5a.5.5 0 0 1 0-1h11a.5.5 0 0 1 0 1h-11zm0-5a.5.5 0 0 1 0-1h11a.5.5 0 0 1 0 1h-11zm0-5a.5.5 0 0 1 0-1h11a.5.5 0 0 1 0 1h-11z"/>
                </svg>
            </div>
        </div>
    </header>

    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="logo">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
            </svg>
            <span>
                <?php echo htmlspecialchars($_SESSION['nama']); ?>
            </span>
        </div>
        <div class="menu">
            <a href="dashboard.php" class="menu-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
                    <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
                </svg>Home
            </a>
        
            <a href="datapengguna.php" class="menu-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clipboard2-data" viewBox="0 0 16 16">
                    <path d="M9.5 0a.5.5 0 0 1 .5.5.5.5 0 0 0 .5.5.5.5 0 0 1 .5.5V2a.5.5 0 0 1-.5.5h-5A.5.5 0 0 1 5 2v-.5a.5.5 0 0 1 .5-.5.5.5 0 0 0 .5-.5.5.5 0 0 1 .5-.5z"/>
                    <path d="M3 2.5a.5.5 0 0 1 .5-.5H4a.5.5 0 0 0 0-1h-.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1H12a.5.5 0 0 0 0 1h.5a.5.5 0 0 1 .5.5v12a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5z"/>
                    <path d="M10 7a1 1 0 1 1 2 0v5a1 1 0 1 1-2 0zm-6 4a1 1 0 1 1 2 0v1a1 1 0 1 1-2 0zm4-3a1 1 0 0 0-1 1v3a1 1 0 1 0 2 0V9a1 1 0 0 0-1-1"/>
                </svg>Data Pengguna
            </a>

            <a href="datalokasi.php" class="menu-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-laptop" viewBox="0 0 16 16">
                   <path d="M13.5 3a.5.5 0 0 1 .5.5V11H2V3.5a.5.5 0 0 1 .5-.5zm-11-1A1.5 1.5 0 0 0 1 3.5V12h14V3.5A1.5 1.5 0 0 0 13.5 2zM0 12.5h16a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 12.5"/>
                </svg>Data Lokasi Strategis
            </a>

            <a href="datakriteria.php" class="menu-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-gear-fill" viewBox="0 0 16 16">
                    <path d="M9.405 1.05c-.413-1.4-2.397-1.4-2.81 0l-.1.34a1.464 1.464 0 0 1-2.105.872l-.31-.17c-1.283-.698-2.686.705-1.987 1.987l.169.311c.446.82.023 1.841-.872 2.105l-.34.1c-1.4.413-1.4 2.397 0 2.81l.34.1a1.464 1.464 0 0 1 .872 2.105l-.17.31c-.698 1.283.705 2.686 1.987 1.987l.311-.169a1.464 1.464 0 0 1 2.105.872l.1.34c.413 1.4 2.397 1.4 2.81 0l.1-.34a1.464 1.464 0 0 1 2.105-.872l.31.17c1.283.698 2.686-.705 1.987-1.987l-.169-.311a1.464 1.464 0 0 1 .872-2.105l.34-.1c1.4-.413 1.4-2.397 0-2.81l-.34-.1a1.464 1.464 0 0 1-.872-2.105l.17-.31c.698-1.283-.705-2.686-1.987-1.987l-.311.169a1.464 1.464 0 0 1-2.105-.872zM8 10.93a2.929 2.929 0 1 1 0-5.86 2.929 2.929 0 0 1 0 5.858z"/>
                </svg>Data Kriteria</a> 

            <a href="lokasidankriteria.php" class="menu-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-card-list" viewBox="0 0 16 16">
                    <path d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5zm-13-1A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2z"/>
                    <path d="M5 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 5 8m0-2.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m0 5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-1-5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0M4 8a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0m0 2.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0"/>
                </svg>Data Lokasi dan Kriteria</a>  

            <a href="alternatif.php" class="menu-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-database" viewBox="0 0 16 16">
                    <path d="M4.318 2.687C5.234 2.271 6.536 2 8 2s2.766.27 3.682.687C12.644 3.125 13 3.627 13 4c0 .374-.356.875-1.318 1.313C10.766 5.729 9.464 6 8 6s-2.766-.27-3.682-.687C3.356 4.875 3 4.373 3 4c0-.374.356-.875 1.318-1.313M13 5.698V7c0 .374-.356.875-1.318 1.313C10.766 8.729 9.464 9 8 9s-2.766-.27-3.682-.687C3.356 7.875 3 7.373 3 7V5.698c.271.202.58.378.904.525C4.978 6.711 6.427 7 8 7s3.022-.289 4.096-.777A5 5 0 0 0 13 5.698M14 4c0-1.007-.875-1.755-1.904-2.223C11.022 1.289 9.573 1 8 1s-3.022.289-4.096.777C2.875 2.245 2 2.993 2 4v9c0 1.007.875 1.755 1.904 2.223C4.978 15.71 6.427 16 8 16s3.022-.289 4.096-.777C13.125 14.755 14 14.007 14 13zm-1 4.698V10c0 .374-.356.875-1.318 1.313C10.766 11.729 9.464 12 8 12s-2.766-.27-3.682-.687C3.356 10.875 3 10.373 3 10V8.698c.271.202.58.378.904.525C4.978 9.71 6.427 10 8 10s3.022-.289 4.096-.777A5 5 0 0 0 13 8.698m0 3V13c0 .374-.356.875-1.318 1.313C10.766 14.729 9.464 15 8 15s-2.766-.27-3.682-.687C3.356 13.875 3 13.373 3 13v-1.302c.271.202.58.378.904.525C4.978 12.71 6.427 13 8 13s3.022-.289 4.096-.777c.324-.147.633-.323.904-.525"/>
                </svg>Data Alternatif</a>   

            <a href="proseswaspas.php" class="menu-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calculator" viewBox="0 0 16 16">
                    <path d="M12 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z"/>
                    <path d="M4 2.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5zm0 4a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3-6a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3-6a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5z"/>
                </svg>Proses Metode WASPAS</a>   

            <a href="hasil.php" class="menu-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-graph-up-arrow" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M0 0h1v15h15v1H0zm10 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-1 0V4.9l-3.613 4.417a.5.5 0 0 1-.74.037L7.06 6.767l-3.656 5.027a.5.5 0 0 1-.808-.588l4-5.5a.5.5 0 0 1 .758-.06l2.609 2.61L13.445 4H10.5a.5.5 0 0 1-.5-.5"/>
                </svg>Hasil Akhir</a>   

            <a href="logout.php" class="menu-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-left" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0z"/>
                    <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708z"/>
                </svg>Logout</a>
        </div>
    </nav>

    <div class="container" id="content">
    <h1>Data Kriteria</h1>
    <div class="cek">
        <a href="inputdatakriteria.php" class="inputpengguna">Input Kriteria</a>
    </div>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="text" name="keyword" size="50" placeholder="Ketikkan di sini" autofocus>
        <button type="submit" name="cari" class="search">
            <i class="fas fa-search"></i>
        </button>
    </form>

    <table cellpadding="10" cellspacing="0">
    <tr>
    <th>No</th>
    <th>Kriteria</th>
    <th>Nama Kriteria</th>
    <th>Bobot</th>
    <th>Jenis</th>
    <th>Aksi</th>
</tr>
<?php $i = 1; while($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $i; ?></td>
    <td><?= htmlspecialchars($row["kriteria"]); ?></td>
    <td><?= htmlspecialchars($row["nama_kriteria"]); ?></td>
    <td><?= htmlspecialchars($row["bobot"]); ?></td>
    <td><?= htmlspecialchars($row["jenis"]); ?></td>
    <td class="kol7 none">
        <a href="#" class="edit-btn" 
           onclick="openEditModal(
               <?= $row['id_kriteria']; ?>, 
               '<?= addslashes($row['kriteria']); ?>', 
               '<?= addslashes($row['nama_kriteria']); ?>', 
               '<?= addslashes($row['bobot']); ?>', 
               '<?= addslashes($row['jenis']); ?>'
           )">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
            <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
            <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
            </svg>
        </a>  
        <a href="#" onclick="confirmDelete(<?= $row['id_kriteria']; ?>, '<?= htmlspecialchars($row['kriteria']); ?>')" class="delete-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                        <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
                    </svg>
        </a>
    </td>
</tr>
<?php $i++; endwhile; ?>
    </table>
</div>

<!-- Modal Edit -->
    <div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeEditModal()">&times;</span>
        <h2>Edit Data Kriteria</h2>
        <form method="POST">
            <input type="hidden" name="id_kriteria" id="editId">

            <label for="editkriteria">Kriteria:</label>
            <input type="text" id="editkriteria" name="kriteria" class="form-control" required>

            <label for="editnamakriteria">Nama Kriteria:</label>
            <input type="text" id="editnamakriteria" name="nama_kriteria" class="form-control" required>

            <label for="editbobot">Bobot:</label>
            <input type="text" id="editbobot" name="bobot" class="form-control" required>

            <label for="editjenis">Jenis:</label>
            <div class="input-group mb-3">
                <select id="editjenis" name="jenis" class="form-control" required>
                    <option value="benefit">Benefit</option>
                    <option value="cost">Cost</option>
                </select>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>


<!-- Modal Hapus -->
<div id="deleteModal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close" onclick="closeDeleteModal()">&times;</span>
        <h2>Konfirmasi Hapus</h2>
        <p>Apakah Anda yakin ingin menghapus data <strong id="deleteNama"></strong>?</p>
        <form method="POST">
            <input type="hidden" name="delete_id" id="deleteIdModal">
            <button type="submit" name="hapus" style="background-color: red; color: white;">Ya, Hapus</button>
            <button type="button" onclick="closeDeleteModal()">Batal</button>
        </form>
    </div>
</div>

<?php
// Proses update ketika submit edit form
if (isset($_POST['submit'])) {
    $id = $_POST['id_kriteria'];
    $kriteria = $_POST['kriteria'];
    $nama_kriteria = $_POST['nama_kriteria'];
    $bobot = $_POST['bobot'];
    $jenis = $_POST['jenis'];

    $sql_update = "UPDATE tb_kriteria SET kriteria=?, nama_kriteria=?, bobot=?, jenis=? WHERE id_kriteria=?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("ssssi", $kriteria, $nama_kriteria, $bobot, $jenis, $id);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Data berhasil diperbarui!'); window.location.href='datakriteria.php';</script>";
}

    //hapus
    if (isset($_POST['hapus'])) {
        $deleteId = (int) $_POST['delete_id'];
        $delete_sql = "DELETE FROM tb_kriteria WHERE id_kriteria = $deleteId";
        if (mysqli_query($conn, $delete_sql)) {
            echo "<script>alert('Data berhasil dihapus!'); window.location.href='datakriteria.php';</script>";
            exit;
        } else {
            echo "<script>alert('Gagal menghapus data: " . mysqli_error($conn) . "');</script>";
        }
    }
    
// Ambil data kriteria
$result = $conn->query("SELECT * FROM tb_kriteria");
?>
<footer class="footer">
    <p>&copy; 2025 Toko Gaptech Komputer. All rights reserved.</p>
</footer>

    <script>
        const menuToggle = document.getElementById("menu-toggle");
        const sidebar = document.getElementById("sidebar");
        const content = document.getElementById("content");
        const footer = document.querySelector(".footer"); // ambil elemen footer

    menuToggle.addEventListener("click", () => {
        sidebar.classList.toggle("active");  // toggle sidebar
        content.classList.toggle("shift");   // toggle konten utama
        footer.classList.toggle("shift");    // toggle footer agar bergeser juga
    });

    //edit
    function openEditModal(id, kriteria, nama_kriteria, bobot, jenis) {
    event.preventDefault();

    document.getElementById('editId').value = id;
    document.getElementById('editkriteria').value = kriteria;
    document.getElementById('editnamakriteria').value = nama_kriteria;
    document.getElementById('editbobot').value = bobot;
    document.getElementById('editjenis').value = jenis;

    document.getElementById('editModal').style.display = 'block';
}

    function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
    }
    
    //hapus
    function confirmDelete(id_kriteria, kriteria) {
    document.getElementById('deleteIdModal').value = id_kriteria;
    document.getElementById('deleteNama').textContent = kriteria;
    document.getElementById('deleteModal').style.display = 'block';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}
    </script>
</body>
</html>