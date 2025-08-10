<?php
// db.php
// MySQLデータベース接続設定

$host = 'localhost';
$db   = 'gsacademy_career';
$user = 'gsacademy_career';
$pass = 'naoko1110';
$charset = 'utf8mb4';



try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'データベース接続失敗: ' . $e->getMessage();
    exit;
}
?>
