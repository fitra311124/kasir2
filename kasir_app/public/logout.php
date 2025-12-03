<?php
// public/logout.php

// Tambahkan di paling atas file yang ingin dilindungi (dashboard.php, index.php, dll.)

// Mulai session
session_start();

// Cek apakah user belum login
if (!isset($_SESSION['user_id'])) {
    // Jika belum, redirect ke halaman login
    header('Location: login.php');
    exit();
}

// Mulai session
session_start();

// Hapus semua data session
 $_SESSION = [];

// Hapus session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan session
session_destroy();

// Redirect ke halaman login
header('Location: login.php');
exit();