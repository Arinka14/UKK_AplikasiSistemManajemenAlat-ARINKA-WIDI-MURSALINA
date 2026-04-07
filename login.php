<?php session_start(); ?>
</head>
<body>

<div class="card">
    <h2>Ayo login</h2>

   <form method="POST" action="proses_login.php">

    <input type="text" name="username" placeholder="Masukkan username" required>
    <input type="password" name="password" placeholder="Masukkan password" required>

    <div class="role">
        <select name="role" required>
    <option value="">-- Pilih Role --</option>
    <option value="admin">Admin</option>
    <option value="petugas">Petugas</option>
    <option value="peminjam">Peminjam</option>
</select>
    </div>

    <button type="submit">Masuk</button>
</form>

    <?php if(isset($_SESSION['error'])): ?>
        <p style="color:black;"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>

</div>

</body>
</html>