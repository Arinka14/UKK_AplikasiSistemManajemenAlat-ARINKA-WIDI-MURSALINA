<?php 
// 1. Koneksi ke database (keluar satu folder karena alat.php ada di folder Admin)
include '../koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Alat Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Data Inventaris Alat</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // 2. Jalankan Query
                    $query = mysqli_query($conn, "SELECT * FROM alat");

                    // 3. Cek apakah query berhasil
                    if ($query) {
                        // 4. Looping data
                        while ($data = mysqli_fetch_array($query)) {
                            // Menentukan warna badge berdasarkan status
                            $warna = ($data['status'] == 'Tersedia') ? 'bg-success' : 'bg-danger';
                    ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['nama_alat']; ?></td>
                                <td><?php echo $data['kategori']; ?></td>
                                <td><?php echo $data['stok']; ?></td>
                                <td><span class="badge <?php echo $warna; ?>"><?php echo $data['status']; ?></span></td>
                            </tr>
                    <?php 
                        } // Akhir perulangan while
                    } else {
                        // Jika query gagal (misal tabel tidak ada)
                        echo "<tr><td colspan='5' class='text-center text-danger'>Gagal mengambil data: " . mysqli_error($conn) . "</td></tr>";
                    } 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>