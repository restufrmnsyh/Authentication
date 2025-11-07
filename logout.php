<?php
session_start();
session_unset();  // hapus semua variabel session
session_destroy(); // hapus session
header("Location: view/login.php"); // arahkan ke halaman login
exit();
?>
