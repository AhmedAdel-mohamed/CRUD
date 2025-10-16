<?php

$host ='localhost';
$user ='root';
$pass = '';
$db   ='oop_day4';
$charset = 'utf8mb4';


$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    // يرمي استثناءات لو حصل خطأ
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
     // يخلي الجلب بشكل مصفوفة عادية
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // يخلي الـ prepared statements حقيقية
    PDO::ATTR_EMULATE_PREPARES   => false,

];

try{
    $pdo = new PDO($dsn, $user, $pass,$options);
}catch (PDOException $e){
    exit ("Database connection failed:".htmlspecialchars($e->getMessage()));
}
?>