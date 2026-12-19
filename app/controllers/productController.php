
<?php

require_once __DIR__ . '/../Helpers/Database.php';
require_once __DIR__ . '/../Models/Product.php';

class ProductController
{
    private PDO $pdo;
    private Product $productModel;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
        $this->productModel = new Product($this->pdo);
    }

    /**
     * Retrieve active product categories.
     */
    public function getActiveCategories(): array
    {
        $sql = "SELECT id, name
                FROM categories
                WHERE status = 'active'
                ORDER BY name ASC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Create a product for an authenticated farmer.
     */
    public function createProduct(int $farmerId, array $data): array
    {
        try {
            if ($farmerId <= 0) {
                return [
                    'success' => false,
                    'message' => 'Invalid farmer account.'
                ];
            }

            // Verify farmer account.
            $userQuery = "SELECT id
                          FROM users
                          WHERE id = :id
                            AND role = 'farmer'
                            AND status = 'active'
                          LIMIT 1";

            $userStmt = $this->pdo->prepare($userQuery);
            $userStmt->execute([':id' => $farmerId]);

            if (!$userStmt->fetch(PDO::FETCH_ASSOC)) {
                return [
                    'success' => false,
                    'message' => 'Only active farmer accounts can create products.'
                ];
            }

            // Collect and clean product information.
            $name = trim($data['name'] ?? '');
            $description = trim($data['description'] ?? '');
            $categoryId = filter_var(
                $data['category_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $price = $data['price'] ?? '';
            $quantity = $data['quantity'] ?? '';
            $unit = trim($data['unit'] ?? '');

            // Validate product name.
            if ($name === '' || mb_strlen($name) > 180) {
                return [
                    'success' => false,
                    'message' => 'Product name is required and must not exceed 180 characters.'
                ];
            }

            // Validate category.
            if (!$categoryId || $categoryId <= 0) {
                return [
                    'success' => false,
                    'message' => 'Please select a valid product category.'
                ];
            }

            $categoryQuery = "SELECT id
                              FROM categories
                              WHERE id = :id
                                AND status = 'active'
                              LIMIT 1";

            $categoryStmt = $this->pdo->prepare($categoryQuery);
            $categoryStmt->execute([':id' => $categoryId]);

            if (!$categoryStmt->fetch(PDO::FETCH_ASSOC)) {
                return [
                    'success' => false,
                    'message' => 'The selected category is unavailable.'
                ];
            }

            // Validate price.
            if (
                !is_numeric($price) ||
                !is_finite((float) $price) ||
                (float) $price <= 0 ||
                (float) $price > 999999999999.99
            ) {
                return [
                    'success' => false,
                    'message' => 'Please enter a valid product price.'
                ];
            }

            // Validate quantity.
            if (
                !is_numeric($quantity) ||
                !is_finite((float) $quantity) ||
                (float) $quantity < 0 ||
                (float) $quantity > 99999999999.999
            ) {
                return [
                    'success' => false,
                    'message' => 'Please enter a valid product quantity.'
                ];
            }

            // Validate unit.
            if ($unit === '' || mb_strlen($unit) > 40) {
                return [
                    'success' => false,
                    'message' => 'Product unit is required and must not exceed 40 characters.'
                ];
            }

            if (mb_strlen($description) > 65535) {
                return [
                    'success' => false,
                    'message' => 'Product description is too long.'
                ];
            }

            // Create product.
            $productId = $this->productModel->create([
                'farmer_id' => $farmerId,
                'category_id' => $categoryId,
                'name' => $name,
                'description' => $description !== '' ? $description : null,
                'price' => number_format((float) $price, 2, '.', ''),
                'currency_code' => 'ETB',
                'quantity' => number_format((float) $quantity, 3, '.', ''),
                'unit' => $unit,
                'status' => 'draft'
            ]);

            return [
                'success' => true,
                'message' => 'Product created successfully.',
                'product_id' => $productId
            ];

        } catch (Throwable $e) {

            error_log('ALMS product creation error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Unable to create product. Please try again.'
            ];
        }
    }

    /**
     * Retrieve products belonging to a farmer.
     */
    public function getFarmerProducts(int $farmerId): array
    {
        return $this->productModel->getByFarmer($farmerId);
    }
}
