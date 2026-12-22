<?php

session_start();

require_once __DIR__ . '/../app/Controllers/ProductController.php';

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'farmer'
) {
    header('Location: login.php');
    exit;
}

function e($value): string
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

$farmerId = (int) $_SESSION['user_id'];

$controller = new ProductController();

$products = [];
$loadError = false;
$successMessage = '';
$errorMessage = '';

// Create a token for the delete form.
if (empty($_SESSION['product_delete_token'])) {
    $_SESSION['product_delete_token'] = bin2hex(
        random_bytes(32)
    );
}

// Display messages after a successful redirect.
if (isset($_SESSION['product_success'])) {
    $successMessage = $_SESSION['product_success'];

    unset($_SESSION['product_success']);
}

// Process product deletion.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (($_POST['action'] ?? '') === 'delete') {

        $token = $_POST['delete_token'] ?? '';

        $productId = filter_var(
            $_POST['product_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            !is_string($token) ||
            !hash_equals(
                $_SESSION['product_delete_token'],
                $token
            )
        ) {
            $errorMessage = 'Invalid request. Please refresh the page.';

        } elseif (!$productId || $productId <= 0) {
            $errorMessage = 'Invalid product ID.';

        } else {

            $result = $controller->deleteProduct(
                $productId,
                $farmerId
            );

            if ($result['success']) {

                $_SESSION['product_success'] =
                    $result['message'];

                // Prevent repeated deletion on refresh.
                header('Location: farmer_products.php');
                exit;

            } else {

                $errorMessage = $result['message'];
            }
        }
    }
}

// Load the farmer's products.
try {

    $products = $controller->getFarmerProducts(
        $farmerId
    );

    // Hide soft-deleted products from the normal list.
    $products = array_values(
        array_filter(
            $products,
            static function (array $product): bool {
                return strtolower(
                    (string) ($product['status'] ?? '')
                ) !== 'inactive';
            }
        )
    );

} catch (Throwable $e) {

    error_log(
        'ALMS farmer products page error: ' .
        $e->getMessage()
    );

    $products = [];
    $loadError = true;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>My Products | ALMS</title>

    <link
        rel="stylesheet"
        href="assets/css/farmer_products.css"
    >

</head>

<body>

<header class="page-header">

    <div class="brand">
        ALMS Farmer Portal
    </div>

    <nav class="header-actions">

        <a href="dashboard.php" class="dashboard-btn">
            Back to Dashboard
        </a>

        <a href="logout.php" class="logout-btn">
            Logout
        </a>

    </nav>

</header>

<main class="page-container">

    <section class="page-heading">

        <div>

            <h1>My Agricultural Products</h1>

            <p>
                View and manage the agricultural products
                you have registered.
            </p>

        </div>

        <a href="add_product.php" class="add-product-btn">
            + Add New Product
        </a>

    </section>

    <?php if ($successMessage !== ''): ?>

        <div class="alert alert-success">
            <?= e($successMessage) ?>
        </div>

    <?php endif; ?>

    <?php if ($errorMessage !== ''): ?>

        <div class="alert alert-error">
            <?= e($errorMessage) ?>
        </div>

    <?php endif; ?>

    <section class="table-card">

        <?php if ($loadError): ?>

            <div class="empty-state">

                <h3>Unable to load products</h3>

                <p>
                    Please refresh the page or try again later.
                </p>

            </div>

        <?php elseif (empty($products)): ?>

            <div class="empty-state">

                <h3>No Products Registered Yet</h3>

                <p>
                    You have no products to display.
                    Start by adding a new agricultural product.
                </p>

                <a href="add_product.php">
                    Register a Product
                </a>

            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table class="products-table">

                    <thead>

                        <tr>
                            <th>No.</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Status</th>
                            <th>Date Added</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($products as $index => $product): ?>

                            <?php

                            $status = strtolower(
                                (string) (
                                    $product['status'] ?? 'draft'
                                )
                            );

                            $allowedStatuses = [
                                'active',
                                'draft',
                                'inactive',
                                'sold_out'
                            ];

                            if (!in_array(
                                $status,
                                $allowedStatuses,
                                true
                            )) {
                                $status = 'draft';
                            }

                            $currency =
                                $product['currency_code'] ?? 'ETB';

                            ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <?= e($product['name']) ?>
                                </td>

                                <td>
                                    <?= e(
                                        $product['category_name']
                                        ?? 'Uncategorized'
                                    ) ?>
                                </td>

                                <td>
                                    <?= e($currency) ?>

                                    <?= number_format(
                                        (float) $product['price'],
                                        2
                                    ) ?>
                                </td>

                                <td>
                                    <?= number_format(
                                        (float) $product['quantity'],
                                        3
                                    ) ?>
                                </td>

                                <td>
                                    <?= e($product['unit']) ?>
                                </td>

                                <td>

                                    <span
                                        class="status status-<?= e($status) ?>"
                                    >
                                        <?= e(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $status
                                            )
                                        ) ?>
                                    </span>

                                </td>

                                <td>
                                    <?= e(
                                        $product['created_at'] ?? ''
                                    ) ?>
                                </td>

                                <td>

                                    <div class="product-actions">

                                        <a
                                            class="update-btn"
                                            href="edit_product.php?id=<?= (int) $product['id'] ?>"
                                        >
                                            Update
                                        </a>

                                        <form
                                            method="POST"
                                            action="farmer_products.php"
                                            class="delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this product?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="delete"
                                            >

                                            <input
                                                type="hidden"
                                                name="product_id"
                                                value="<?= (int) $product['id'] ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="delete_token"
                                                value="<?= e(
                                                    $_SESSION['product_delete_token']
                                                ) ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="delete-btn"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

</main>

<footer class="page-footer">
    Agricultural Linkage and Management System (ALMS)
</footer>

</body>

</html>