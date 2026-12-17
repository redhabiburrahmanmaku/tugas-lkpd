<?php
    // 1. Panggil jembatan koneksinya!
    include 'koneksi.php';

    // 2. Tangkap data dari form
    $user = $_POST['input_username'];
    $pass = $_POST['input_password'];
    $role = $_POST['input_role'];

    // 3. Siapkan kueri SQL INSERT INTO
    $query = "INSERT INTO users (username, password, role) VALUES ('$user', '$pass', '$role')";

    // 4. Eksekusi kueri ke MySQL
    $eksekusi = mysqli_query($koneksi, $query);

    // 5. Cek apakah berhasil, lalu alihkan halaman!
    if ($eksekusi) {
        header("location: data_users.php");
    } else {
        echo "Gagal menyimpan data ke lemari besi MySQL!";
    }
?>
