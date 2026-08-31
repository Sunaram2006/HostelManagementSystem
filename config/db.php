<?php
$host = "localhost";
$dbname = "hosteldb";
$username = "root";
$password = "";
$port = 3306;

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

   // echo "PDO Connection Successful";

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>