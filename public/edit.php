<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../src/UserRepository.php';
require __DIR__ . '/../templates/header.php';

$repo = new UserRepository($pdo);
$id = $_GET['id'] ?? null;
$user = $repo->find((int)$id);

if (!$user) {
    exit('User not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = new User($_POST['name'], $_POST['email'], $id);
    $repo->update($user);
    header('Location: index.php');
    exit;
}
?>

<form method="post">
    <h2>Edit User</h2>
    <label>Name: <input type="text" name="name" value="<?= htmlspecialchars($user->name) ?>" required></label><br><br>
    <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($user->email) ?>" required></label><br><br>
    <button type="submit">Update</button>
</form>
