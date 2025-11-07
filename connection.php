<?php 
    $hostname = "localhost";
    $port = "3306";
    $username = "root";
    $password = "";
    $database = "db_authentication";

    $connection = null;

    try{
        $connection = new mysqli(
            $hostname, 
            $username, 
            $password, 
            $database, 
            $port
        );
    } catch (mysqli_sql_exception $e){
        echo "Koneksi Gagal : ". $e->getMessage();
    }
?>