<?php
// connect_mysql.php
$host = '127.0.0.1';
$db   = 'magasin';        // اسم القاعدة كما في SQL أعلاه
$user = 'root';           // أو user phpmyadmin
$pass = '';               // password
$port = 3306;
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $conn = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // في بيئة التطوير اطبع الخطأ، في الإنتاج اعرض رسالة عامة
    die("Erreur connexion MySQL : " . $e->getMessage());
}
?>
