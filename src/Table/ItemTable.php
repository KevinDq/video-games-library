<?php

class ItemTable
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findPaginated(int $limit, int $offset, string $sort, string $direction): array
    {
        // sécurité : whitelist
        $allowedSort = ['title', 'created_at'];
        $allowedDirection = ['asc', 'desc'];

        if (!in_array($sort, $allowedSort)) {
            $sort = 'created_at';
        }

        if (!in_array(strtolower($direction), $allowedDirection)) {
            $direction = 'desc';
        }

        $stmt = $this->pdo->prepare("
            SELECT * FROM items
            ORDER BY $sort $direction
            LIMIT :limit OFFSET :offset
        ");

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count(): int
    {
        return (int) $this->pdo
            ->query("SELECT COUNT(id) FROM items")
            ->fetchColumn();
    }

    public function findBySlug(string $slug)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM items WHERE slug = ?");
        $stmt->execute([$slug]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPdo()
    {
        return $this->pdo;
    }

    public function create(array $data)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO items (title, slug, description, image) VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['description'],
            $data['image']
        ]);
    }

    public function find(int $id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM items WHERE id = ?");
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update(int $id, array $data)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE items SET title = ?, slug = ?, description = ?, image = ? WHERE id = ?"
        );

        return $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['description'],
            $data['image'],
            $id
        ]);
    }

    public function delete(int $id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM items WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function findWithCategories(string $slug)
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                i.*, 
                c.name AS category_name
            FROM items i
            LEFT JOIN item_category ic ON i.id = ic.item_id
            LEFT JOIN categories c ON ic.category_id = c.id
            WHERE i.slug = ?
        ");

        $stmt->execute([$slug]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findCategoryIds(int $itemId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT category_id FROM item_category WHERE item_id = ?
        ");
        $stmt->execute([$itemId]);

        return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'category_id');
    }
}