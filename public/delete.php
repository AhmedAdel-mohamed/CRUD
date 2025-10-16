<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../src/UserRepository.php';
require __DIR__ . '/../templates/header.php';


$repo = new UserRepository($pdo);
$id = $_GET['id'] ?? null;

if ($id) {
    $repo->delete((int)$id);
}

header('Location: index.php');
exit;
