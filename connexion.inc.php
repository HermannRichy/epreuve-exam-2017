<?php 

    $host = "localhost";
    $dbname = "lfp-fbf";
    $username = "root";
    $password = "";

    try {
        $pdo = new PDO("mysql:$host;dbname=$dbname;$username,$password");

        $pdo -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION)
    } catch (PDOException $err) {
        die("Erreur de connexion : " . $err->getMessage());
    }

?>