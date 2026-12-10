<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

final class User
{
    public const ADMIN = 'admin';
    public const MODERATEUR = 'moderateur';
    public const UTILISATEUR = 'utilisateur';

    private static ?PDO $pdo = null;

    public function __construct(
        private readonly int $id,
        private readonly string $username,
        private readonly string $email,
        private readonly string $passwordHash,
        private readonly string $role = self::UTILISATEUR,
        private readonly ?int $equipeId = null,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getEquipeId(): ?int
    {
        return $this->equipeId;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ADMIN;
    }

    public function isModerateur(): bool
    {
        return $this->role === self::MODERATEUR;
    }

    public function hasRole(array $roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }

    public static function findByEmail(string $email): ?self
    {
        $stmt = self::pdo()->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);

        return self::hydrate($stmt->fetch());
    }

    public static function findById(int $id): ?self
    {
        $stmt = self::pdo()->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);

        return self::hydrate($stmt->fetch());
    }

    public static function findAll(): array
    {
        $rows = self::pdo()->query('SELECT * FROM users ORDER BY id')->fetchAll();

        return array_map(fn (array $row): self => self::hydrate($row), $rows);
    }

    public static function create(string $username, string $email, string $passwordHash): ?self
    {
        try {
            $stmt = self::pdo()->prepare(
                'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)'
            );
            $stmt->execute([$username, $email, $passwordHash]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return null;
            }
            throw $e;
        }

        return new self((int) self::pdo()->lastInsertId(), $username, $email, $passwordHash);
    }

    private static function hydrate(array|false $row): ?self
    {
        if (!$row) {
            return null;
        }

        return new self(
            (int) $row['id'],
            $row['username'],
            $row['email'],
            $row['password_hash'],
            $row['role'],
            $row['equipe_id'] !== null ? (int) $row['equipe_id'] : null,
        );
    }

    private static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=utf8mb4',
                $_ENV['DB_HOST'] ?? 'db',
                $_ENV['DB_NAME'] ?? ''
            );

            self::$pdo = new PDO($dsn, $_ENV['DB_USER'] ?? '', $_ENV['DB_PASS'] ?? '', [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }

        return self::$pdo;
    }
}
