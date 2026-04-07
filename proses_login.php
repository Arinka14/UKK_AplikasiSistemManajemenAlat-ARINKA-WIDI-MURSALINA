<?php
session_start();
include 'koneksi.php';

// Ambil data
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? '';

// Validasi
if($username == '' || $password == '' || $role == ''){
    $_SESSION['error'] = "Semua field wajib diisi!";
    header("Location: login.php");
    exit;
}

// Query
$query = mysqli_query($conn, "SELECT * FROM user 
    WHERE username='$username' 
    AND pass='$password' 
    AND role='$role'");

// Cek error query
if(!$query){
    die("Query error: " . mysqli_error($conn));
}

// Cek login
if(mysqli_num_rows($query) > 0){
    $data = mysqli_fetch_assoc($query);

    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $data['role'];

    // 🔥 Redirect sesuai role
    if($data['role'] == 'admin'){
        header("Location: dashboard.php");
    } elseif($data['role'] == 'petugas'){
        header("Location: dashboard_petugas.php");
    } elseif($data['role'] == 'user'){
        header("Location: dashboard_user.php");
    }

    exit;
} else {
    $_SESSION['error'] = "Login gagal! Username / Password / Role salah";
    header("Location: login.php");
    exit;
}
?>