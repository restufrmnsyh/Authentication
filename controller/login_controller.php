<?php
include_once(__DIR__ . '/../connection.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        // Cek data user berdasarkan email
        $sql = "SELECT id, username, password FROM users WHERE email = ? LIMIT 1";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $username, $db_password);
            $stmt->fetch();

            // Cocokkan password
            if ($password === $db_password) {
                $_SESSION['username'] = $username;
                header("Location: ../index.php");
                exit();
            } else {
                // Password salah
                echo "<script>alert('Password salah!'); window.location.href='../view/login.php';</script>";
                exit();
            }
        } else {
            // Email tidak ditemukan
            echo "<script>alert('Email tidak ditemukan!'); window.location.href='../view/login.php';</script>";
            exit();
        }

        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
