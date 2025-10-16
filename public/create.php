<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../src/UserRepository.php';
require __DIR__ . '/../templates/header.php';


$repo = new UserRepository($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = new User($_POST['name'], $_POST['email']);
    $repo->create($user);
    header('Location: index.php');
    exit;
}
?>

<form method="post">
    <h2>Create User</h2>
    <label>Name: <input type="text" name="name" required></label><br><br>
    <label>Email: <input type="email" name="email" required></label><br><br>
    <button type="submit">Save</button>
</form>
