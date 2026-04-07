<?php
session_start();
$username = $_SESSION['username'] ?? 'Admin';
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>
<style>
body { margin:0; font-family:Arial; display:flex; }

.sidebar {
    width:220px;
    height:100vh;
    background:#2c3e50;
    color:white;
    padding:20px;
}

.sidebar a {
    display:block;
    color:white;
    text-decoration:none;
    padding:10px;
    margin:5px 0;
    border-radius:8px;
}

.sidebar a:hover {
    background:#34495e;
}

.content {
    flex:1;
    padding:20px;
    background:#ecf0f1;
}

.card {
    background:white;
    padding:20px;
    border-radius:10px;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>ADMIN</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="alat.php">Alat</a>
    <a href="user.php">User</a>
    <a href="kategori.php">Kategori</a>
    <a href="alat_masuk.php">Alat Masuk</a>
    <a href="pengembalian.php">Pengembalian</a>
    <a href="peminjaman.php">Peminjaman</a>
    <a href="login.php">Log Aktivitas</a>
  <td>  
    <a href="logout.php">Logout</a>
 </td>
</div>

<div class="content">
    <div class="card">
        <h2>Selamat datang, <?php echo $username; ?> 👋</h2>
        <p>Ini dashboard admin sistem peminjaman alat</p>
    </div>
</div>

</body>
</html>