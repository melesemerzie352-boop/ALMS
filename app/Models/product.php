
<?php

class Product
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Create a new agricultural product.
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO products (
                    farmer_id,
                    category_id,
                    name,
                    description,
                    price,
                    currency_code,
                    quantity,
                    unit,
                    status
                ) VALUES (
                    :farmer_id,
                    :category_id,
                    :name,
                    :description,
                    :price,
                    :currency_code,
                    :quantity,
                    :unit,
                    :status
                )";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':farmer_id' => $data['farmer_id'],
            ':category_id' => $data['category_id'],
            ':name' => $data['name'],
            ':description' => $data['description'] ?? null,
            ':price' => $data['price'],
            ':currency_code' => $data['currency_code'] ?? 'ETB',
            ':quantity' => $data['quantity'],
            ':unit' => $data['unit'],
            ':status' => $data['status'] ?? 'draft'
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Get all products belonging to a farmer.
     */
    public function getByFarmer(int $farmerId): array
    {
        $sql = "SELECT
                    p.*,
                    c.name AS category_name
                FROM products p
                INNER JOIN categories c
                    ON c.id = p.category_id
                WHERE p.farmer_id = :farmer_id
                ORDER BY p.created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':farmer_id' => $farmerId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get one product belonging to a specific farmer.
     */
    public function getById(int $productId, int $farmerId): ?array
    {
        $sql = "SELECT *
                FROM products
                WHERE id = :id
                  AND farmer_id = :farmer_id
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id' => $productId,
            ':farmer_id' => $farmerId
        ]);

        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        return $product ?: null;
    }

    /**
     * Update an existing product.
     * A farmer can only update their own product.
     */
    public function update(
        int $productId,
        int $farmerId,
        array $data
    ): bool {

        // Verify product ownership.
        $check = $this->pdo->prepare("
            SELECT id
            FROM products
            WHERE id = :id
              AND farmer_id = :farmer_id
            LIMIT 1
        ");

        $check->execute([
            ':id' => $productId,
            ':farmer_id' => $farmerId
        ]);

        if (!$check->fetch(PDO::FETCH_ASSOC)) {
            return false;
        }

        $sql = "
            UPDATE products
            SET
                category_id = :category_id,
                name = :name,
                description = :description,
                price = :price,
                quantity = :quantity,
                unit = :unit
            WHERE id = :id
              AND farmer_id = :farmer_id
        ";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':category_id' => $data['category_id'],
            ':name' => $data['name'],
            ':description' => $data['description'] ?? null,
            ':price' => $data['price'],
            ':quantity' => $data['quantity'],
            ':unit' => $data['unit'],
            ':id' => $productId,
            ':farmer_id' => $farmerId
        ]);
    }
}
