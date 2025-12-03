<?php
// Ganti 'password_baru_anda' dengan password yang Anda inginkan
$password = 'password_baru_anda'; 

// Fungsi untuk membuat hash yang aman
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

echo "Hash untuk password '$password' adalah: <br>";
echo "<code>" . $hashed_password . "</code>";
?>