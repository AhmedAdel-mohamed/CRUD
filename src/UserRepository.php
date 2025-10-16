<?php
require_once __DIR__ . '/User.php';

class UserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
}
// انشاء مستخدم جديد 

public function create(User $user): bool
{
 $stml= $this->pdo->prepare("INSERT INTO users(name, email)VALUES(?, ?)");
 return $stml->execute([$user->name, $user->email]);
}

public function all(): array
{
 $stml= $this->pdo->query("SELECT * FROM users ORDER BY id DESC");
 $rows= $stml->fetchAll();
 $users = [];
 foreach ($rows as $row) {
    $users[] = new User(
        $row['name'],
        $row['email'],
        $row['id'],
        $row['created_at']
        );
    }
    return $users;
}

public function find(int $id): ?user
{
    $stml = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stml->execute([$id]);
    $row = $stml->fetch();
    if (!$row) return null;

        return new User(
             $row['name'],
            $row['email'],
               $row['id'],
       $row['created_at']
        );
}

public function update(user $user): bool
{
    $stml = $this->pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id =?");
    return $stml->execute([$user->name, $user->email,$user->id ]);
}

public function delete(int $id):bool
{
    $stml = $this->pdo->prepare("DELETE FROM users WHERE id =?");
    return $stml->execute([$id]);
}

// public function createMany(array $users): bool

// {
//     try {
//         $this->pdo->beginTransaction();
//         $stml = $this->pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");

//         foreach ($users as $u){
//             $stml->execute([$u['name'], $u['email']]);
//         }
//         $this->pdo->commit();
//         return true;
//     }catch (Exception $e){
//         $this->pdo->rollBack();
//         echo "Transaction failed:". $e->getMessage();
//         return false;
//         }
//     }
}
