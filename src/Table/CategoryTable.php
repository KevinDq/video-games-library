<?php

class CategoryTable
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findAll(): array
    {
        return $this->pdo
            ->query("SELECT * FROM categories ORDER BY name ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO categories (name, slug) VALUES (?, ?)"
        );

        return $stmt->execute([
            $data['name'],
            $data['slug']
        ]);
    }
}