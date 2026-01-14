<?php
$host = "192.168.0.247";   // IP เครื่องฐานข้อมูล
$db   = "hos";             // ชื่อฐานข้อมูล
$user = "sa";              // user
$pass = "nph45210";        // password

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

    echo "เชื่อมต่อฐานข้อมูลสำเร็จ ✅";

} catch (PDOException $e) {
    echo "เชื่อมต่อฐานข้อมูลไม่สำเร็จ ❌ <br>";
    echo $e->getMessage();
}
