<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;
use PDO;

class User
{
    public int $id;
    public string $name;
    public string $email;
    public string $passwordHash;

    public static function findByEmail(string $email): ?self
    {
        $stmt = DB::pdo()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? self::fromRow($row) : null;
    }

    public static function create(string $name, string $email, string $password): self
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = DB::pdo()->prepare('INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :hash)');
        $stmt->execute([':name' => $name, ':email' => $email, ':hash' => $hash]);
        $id = (int) DB::pdo()->lastInsertId();
        $user = new self();
        $user->id = $id;
        $user->name = $name;
        $user->email = $email;
        $user->passwordHash = $hash;
        return $user;
    }

    public static function verifyPassword(string $email, string $password): ?self
    {
        $user = self::findByEmail($email);
        if ($user && password_verify($password, $user->passwordHash)) {
            return $user;
        }
        return null;
    }

    private static function fromRow(array $row): self
    {
        $u = new self();
        $u->id = (int) $row['id'];
        $u->name = $row['name'];
        $u->email = $row['email'];
        $u->passwordHash = $row['password_hash'];
        return $u;
    }
}

