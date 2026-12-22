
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
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$controller = new ProductController();
$categories = $controller->getActiveCategories();

$message = '';
$messageType = '';

$formData = [
    'name' => '',
    'category_id' => '',
    'description' => '',
    'price' => '',
    'quantity' => '',
    'unit' => ''
];

if (empty($_SESSION['product_csrf_token'])) {
    $_SESSION['product_csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($formData as $field => $default) {
        $formData[$field] = trim($_POST[$field] ?? '');
    }

    $submittedToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        !hash_equals($_SESSION['product_csrf_token'], $submittedToken)
    ) {
        $message = 'Invalid form submission. Please refresh and try again.';
        $messageType = 'error';

    } else {

        $result = $controller->createProduct(
            (int) $_SESSION['user_id'],
            $formData
        );

        $message = $result['message'] ?? 'An unexpected error occurred.';
        $messageType = !empty($result['success']) ? 'success' : 'error';

        if (!empty($result['success'])) {
            $formData = [
                'name' => '',
                'category_id' => '',
                'description' => '',
                'price' => '',
                'quantity' => '',
                'unit' => ''
            ];
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ALMS | Add Agricultural Product</title>

    <link rel="stylesheet" href="assets/css/add_product.css">
</head>

<body>

<header class="main-header">

    <div class="brand">
        <h2>🌱 ALMS Farmer Portal</h2>
        <small>Agricultural Linkage and Management System</small>
    </div>

    <div class="header-actions">

        <a href="dashboard.php" class="back-btn">
            ← Dashboard
        </a>

        <a href="logout.php" class="logout-btn">
            Logout
        </a>

    </div>

</header>

<main class="page-container">

    <section class="page-heading">

        <h1>Add New Agricultural Product</h1>

        <p>
            Register your agricultural products with accurate prices,
            quantities and descriptions.
        </p>

    </section>

    <?php if ($message !== ''): ?>

        <div class="message <?= e($messageType) ?>">
            <?= e($message) ?>
        </div>

    <?php endif; ?>

    <?php if (empty($categories)): ?>

        <div class="empty-message">
            No active product categories are currently available.
            Please contact the administrator.
        </div>

    <?php else: ?>

        <section class="form-card">

            <form method="POST" action="">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['product_csrf_token']) ?>"
                >

                <div class="form-group">

                    <label for="name">Product Name *</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        maxlength="180"
                        value="<?= e($formData['name']) ?>"
                        placeholder="Example: Red Onion"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="category_id">Product Category *</label>

                    <select id="category_id" name="category_id" required>

                        <option value="">Select category</option>

                        <?php foreach ($categories as $category): ?>

                            <option
                                value="<?= e($category['id']) ?>"
                                <?= (string) $formData['category_id'] ===
                                    (string) $category['id'] ? 'selected' : '' ?>
                            >
                                <?= e($category['name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="form-group">

                    <label for="description">Product Description</label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Describe product quality, variety and harvest information."
                    ><?= e($formData['description']) ?></textarea>

                </div>

                <div class="form-row">

                    <div class="form-group">

                        <label for="price">Price per Unit (ETB) *</label>

                        <input
                            type="number"
                            id="price"
                            name="price"
                            min="0.01"
                            step="0.01"
                            value="<?= e($formData['price']) ?>"
                            placeholder="150.00"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="quantity">Available Quantity *</label>

                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            min="0"
                            step="0.001"
                            value="<?= e($formData['quantity']) ?>"
                            placeholder="500"
                            required
                        >

                    </div>

                </div>

                <div class="form-group">

                    <label for="unit">Measurement Unit *</label>

                    <select id="unit" name="unit" required>

                        <option value="">Select unit</option>

                        <?php
                        $units = [
                            'kg',
                            'quintal',
                            'ton',
                            'piece',
                            'bag',
                            'liter',
                            'crate'
                        ];
                        ?>

                        <?php foreach ($units as $unit): ?>

                            <option
                                value="<?= e($unit) ?>"
                                <?= $formData['unit'] === $unit ? 'selected' : '' ?>
                            >
                                <?= e(ucfirst($unit)) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="form-actions">

                    <button type="submit" class="submit-btn">
                        Save Product
                    </button>

                    <a href="dashboard.php" class="cancel-btn">
                        Cancel
                    </a>

                </div>

            </form>

        </section>

    <?php endif; ?>

</main>

</body>
</html>
