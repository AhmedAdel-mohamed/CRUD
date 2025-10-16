<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../src/UserRepository.php';
require __DIR__ . '/../templates/header.php';


$repo = new UserRepository($pdo);
$users = $repo->all();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Users List</title>
</head>
<body>
    <h1>All Users</h1>
    <a href="create.php">➕ Add New User</a>
    <table border="1" cellpadding="8" style="margin-top:10px;">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Created</th><th>Actions</th>
        </tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= htmlspecialchars($user->id) ?></td>
            <td><?= htmlspecialchars($user->name) ?></td>
            <td><?= htmlspecialchars($user->email) ?></td>
            <td><?= htmlspecialchars($user->created_at) ?></td>
            <td>
                <a href="edit.php?id=<?= $user->id ?>">✏️ Edit</a> |
                <a href="delete.php?id=<?= $user->id ?>" onclick="return confirm('Delete this user?')">🗑️ Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
