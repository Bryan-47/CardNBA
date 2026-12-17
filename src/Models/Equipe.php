<?php

declare(strict_types=1);

namespace App\Models;

final class Equipe
{
    public function __construct(
        private readonly int $id,
        private readonly string $nom,
        private readonly string $abreviation,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getAbreviation(): string
    {
        return $this->abreviation;
    }

    public static function findAll(): array
    {
        $rows = Database::pdo()->query('SELECT * FROM equipes ORDER BY nom')->fetchAll();

        return array_map(fn (array $row): self => self::hydrate($row), $rows);
    }

    public static function findById(int $id): ?self
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM equipes WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? self::hydrate($row) : null;
    }

    private static function hydrate(array $row): self
    {
        return new self((int) $row['id'], $row['nom'], $row['abreviation']);
    }
}
