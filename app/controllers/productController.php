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
    public function createProduct(
        int $farmerId,
        array $data
    ): array {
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

            // Validate description.
            if (strlen($description) > 65535) {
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
                'description' => $description !== ''
                    ? $description
                    : null,
                'price' => number_format(
                    (float) $price,
                    2,
                    '.',
                    ''
                ),
                'currency_code' => 'ETB',
                'quantity' => number_format(
                    (float) $quantity,
                    3,
                    '.',
                    ''
                ),
                'unit' => $unit,
                'status' => 'draft'
            ]);

            return [
                'success' => true,
                'message' => 'Product created successfully.',
                'product_id' => $productId
            ];

        } catch (Throwable $e) {
            error_log(
                'ALMS product creation error: ' .
                $e->getMessage()
            );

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

    /**
     * Retrieve one product belonging to a farmer.
     */
    public function getFarmerProductById(
        int $productId,
        int $farmerId
    ): ?array {
        return $this->productModel->getById(
            $productId,
            $farmerId
        );
    }

    /**
     * Update an existing product belonging to a farmer.
     */
    public function updateProduct(
        int $productId,
        int $farmerId,
        array $data
    ): array {
        try {
            // Verify the farmer account.
            $stmt = $this->pdo->prepare("
                SELECT id
                FROM users
                WHERE id = :id
                  AND role = 'farmer'
                  AND status = 'active'
                LIMIT 1
            ");

            $stmt->execute([':id' => $farmerId]);

            if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
                return [
                    'success' => false,
                    'message' => 'Only active farmers can update products.'
                ];

            }

            // Verify product ownership.
            if ($this->productModel->getById(
                $productId,
                $farmerId
            ) === null) {
                return [
                    'success' => false,
                    'message' => 'Product not found or access denied.'
                ];
            }

            // Reject unexpected form values.
            foreach ([
                'name',
                'description',
                'category_id',
                'price',
                'quantity',
                'unit'
            ] as $field) {
                if (
                    isset($data[$field]) &&
                    !is_string($data[$field])
                ) {
                    return [
                        'success' => false,
                        'message' => 'Invalid product information.'
                    ];
                }
            }

            // Collect product information.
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
                    'message' => 'Enter a product name of up to 180 characters.'
                ];
            }

            // Validate category.
            if (!$categoryId || $categoryId <= 0) {
                return [
                    'success' => false,
                    'message' => 'Please select a valid category.'
                ];
            }

            $stmt = $this->pdo->prepare("
                SELECT id
                FROM categories
                WHERE id = :id
                  AND status = 'active'
                LIMIT 1
            ");

            $stmt->execute([':id' => $categoryId]);

            if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
                return [
                    'success' => false,
                    'message' => 'The selected category is unavailable.'
                ];
            }

            // Validate price: maximum two decimal places.
            if (
                !preg_match('/^\d{1,12}(\.\d{1,2})?$/D', $price) ||
                (float) $price <= 0
            ) {
                return [
                    'success' => false,
                    'message' => 'Enter a valid price with up to 2 decimal places.'
                ];
            }

            // Validate quantity: maximum three decimal places.
            if (!preg_match(
                '/^\d{1,11}(\.\d{1,3})?$/D',
                $quantity
            )) {
                return [
                    'success' => false,
                    'message' => 'Enter a valid quantity with up to 3 decimal places.'
                ];
            }

            // Validate unit.
            if ($unit === '' || mb_strlen($unit) > 40) {
                return [
                    'success' => false,
                    'message' => 'Enter a unit of up to 40 characters.'
                ];
            }

            // Validate description.
            if (strlen($description) > 65535) {
                return [
                    'success' => false,
                    'message' => 'Product description is too long.'
                ];
            }

            // Save the changes.
            $updated = $this->productModel->update(
                $productId,
                $farmerId,
                [
                    'category_id' => $categoryId,
                    'name' => $name,
                    'description' => $description !== ''
                        ? $description
                        : null,
                    'price' => $price,
                    'quantity' => $quantity,
                    'unit' => $unit
                ]
            );

            if (!$updated) {
                return [
                    'success' => false,
                    'message' => 'Unable to update the product.'
                ];
                
            }

            return [
                'success' => true,
                'message' => 'Product updated successfully.'
            ];

        } catch (Throwable $e) {
            error_log(
                'ALMS product update error: ' .
                $e->getMessage()
            );

            return [
                'success' => false,
                'message' => 'Unable to update product. Please try again.'
            ];
        }
    
        }
    /**
     * Soft delete a product belonging to an active farmer.
     */
    public function deleteProduct(
        int $productId,
        int $farmerId
    ): array {
        try {
            if ($productId <= 0 || $farmerId <= 0) {
                return [
                    'success' => false,
                    'message' => 'Invalid product or farmer ID.'
                ];
            }

            // Verify the farmer account.
            $stmt = $this->pdo->prepare("
                SELECT id
                FROM users
                WHERE id = :id
                  AND role = 'farmer'
                  AND status = 'active'
                LIMIT 1
            ");

            $stmt->execute([
                ':id' => $farmerId
            ]);

            if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
                return [
                    'success' => false,
                    'message' => 'Only active farmers can delete products.'
                ];
            }

            // Verify that the product belongs to the farmer.
            $product = $this->productModel->getById(
                $productId,
                $farmerId
            );

            if ($product === null) {
                return [
                    'success' => false,
                    'message' => 'Product not found or access denied.'
                ];
            }

           
    
        
            // Soft delete: preserve the product record.
            $stmt = $this->pdo->prepare("
                UPDATE products
                SET status = 'inactive'
                WHERE id = :product_id
                  AND farmer_id = :farmer_id
                  AND status <> 'inactive'
            ");

            $stmt->execute([
                ':product_id' => $productId,
                ':farmer_id' => $farmerId
            ]);

            if ($stmt->rowCount() === 0) {
                return [
                    'success' => false,
                    'message' => 'Product is already inactive or could not be deleted.'
                ];
            }

            return [
                'success' => true,
                'message' => 'Product deleted successfully.'
            ];

        } catch (Throwable $e) {
            error_log(
                'ALMS product deletion error: ' .
                $e->getMessage()
            );

            return [
                'success' => false,
                'message' => 'Unable to delete product. Please try again.'
            ];
        }
    }
}