<?php
session_start();
include 'koneksi.php'; // Menggunakan koneksi.php yang sudah ada

// ===================================
// Proses Registrasi
// ===================================
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        header('Location: register.php?pesan=kosong');
        exit;
    }

    // Cek apakah username sudah ada
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        header('Location: register.php?pesan=user-ada');
        exit;
    }

    // Hash password sebelum disimpan
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user baru ke database
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed_password);

    if ($stmt->execute()) {
        header('Location: login.php?pesan=sukses-daftar');
        exit;
    } else {
        header('Location: register.php?pesan=gagal-daftar');
        exit;
    }
}

// ===================================
// Proses Login
// ===================================
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Login sukses, simpan data ke session
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $user['username'];
            
            header('Location: index.php?pesan=login-sukses');
            exit;
        } else {
            // Password salah
            header('Location: login.php?pesan=gagal');
            exit;
        }
    } else {
        // Username tidak ditemukan
        header('Location: login.php?pesan=gagal');
        exit;
    }
}

// ===================================
// Proses Logout
// ===================================
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_start();
    session_destroy(); // Hapus semua session
    header('Location: login.php?pesan=logout');
    exit;
}

$conn->close();
?>