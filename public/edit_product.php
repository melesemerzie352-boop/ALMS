<?php

session_start();

require_once __DIR__ . '/../app/Controllers/ProductController.php';

// Allow only logged-in farmers.
if (
    empty($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'farmer'
) {
    header('Location: login.php');
    exit;
}

$farmerId = (int) $_SESSION['user_id'];

// Validate the product ID.
$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$productId || $productId < 1) {
    http_response_code(400);
    exit('Invalid product ID.');
}

$controller = new ProductController();

// Retrieve only a product belonging to this farmer.
$product = $controller->getFarmerProductById(
    $productId,
    $farmerId
);

if ($product === null) {
    http_response_code(404);
    exit('Product not found or access denied.');
}

$categories = $controller->getActiveCategories();
$message = '';

// Create a CSRF token.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Initial form values.
$form = [
    'name' => $product['name'],
    'category_id' => $product['category_id'],
    'description' => $product['description'] ?? '',
    'price' => $product['price'],
    'quantity' => $product['quantity'],
    'unit' => $product['unit']
];

// Escape values before displaying them in HTML.
function escapeHtml($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Process the submitted form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Invalid request. Please reload the page.');
    }

    // Keep submitted values when validation fails.
    foreach (array_keys($form) as $field) {
        if (isset($_POST[$field]) && is_string($_POST[$field])) {
            $form[$field] = $_POST[$field];
        }
    }

    $result = $controller->updateProduct(
        $productId,
        $farmerId,
        $_POST
    );

    if ($result['success']) {
        header('Location: farmer_products.php?updated=1');
        exit;
    }

    $message = $result['message'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Product | ALMS</title>

    <link rel="stylesheet" href="assets/css/edit_product.css">
</head>
<body>

<header class="page-header">
    <div class="header-content">
        <strong>ALMS</strong>
        <a href="logout.php" class="logout-link">Logout</a>
    </div>
</header>

<main class="container">

    <a href="farmer_products.php" class="back-link">
        &larr; Back to My Products
    </a>

    <section class="form-card">
        <h1>Edit Product</h1>
        <p class="subtitle">Update your product information below.</p>

        <?php if ($message !== ''): ?>
            <div class="error-message" role="alert">
                <?= escapeHtml($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= escapeHtml($_SESSION['csrf_token']) ?>"
            >

            <div class="form-group">
                <label for="name">Product name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="180"
                    value="<?= escapeHtml($form['name']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select category</option>

                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= (int) $category['id'] ?>"
                            <?= (string) $form['category_id'] ===
                                (string) $category['id']
                                ? 'selected' : '' ?>
                        >
                            <?= escapeHtml($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                ><?= escapeHtml($form['description']) ?></textarea>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="price">Price (ETB)</label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        min="0.01"
                        max="999999999999.99"
                        step="0.01"
                        value="<?= escapeHtml($form['price']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="0"
                        max="99999999999.999"
                        step="0.001"
                        value="<?= escapeHtml($form['quantity']) ?>"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="unit">Unit</label>
                <input
                    type="text"
                    id="unit"
                    name="unit"
                    maxlength="40"
                    placeholder="e.g. kg, quintal, bag"
                    value="<?= escapeHtml($form['unit']) ?>"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="save-button">
                    Save Changes
                </button>

                <a href="farmer_products.php" class="cancel-button">
                    Cancel
                </a>
            </div>

        </form>
    </section>
</main>

</body>
</html>