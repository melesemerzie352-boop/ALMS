
<?php

session_start();

require_once __DIR__ . '/../app/Controllers/ProductController.php';

// Only logged-in farmers can access this page.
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
        $message = 'Invalid form submission. Please refresh the page and try again.';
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

    <title>Add Agricultural Product | ALMS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f8f4;
            color: #26352a;
        }

        header {
            background: #176b3a;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
        }

        header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.07);
        }

        h1 {
            color: #176b3a;
            margin-top: 0;
        }

        .subtitle {
            color: #68756b;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd8ce;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #23834a;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        button {
            background: #176b3a;
            color: white;
            border: none;
            padding: 13px 24px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #10552d;
        }

        .message {
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .success {
            background: #e3f5e8;
            color: #176b3a;
        }

        .error {
            background: #fde8e8;
            color: #a12626;
        }

        .empty {
            padding: 15px;
            background: #fff4dc;
            color: #76520b;
            border-radius: 6px;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #176b3a;
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px 12px;
                padding: 20px;
            }

            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            header {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>ALMS Farmer Portal</h2>
    <a href="dashboard.php">Dashboard</a>
</header>

<div class="container">

    <h1>Add Agricultural Product</h1>

    <p class="subtitle">
        Enter accurate information about the agricultural product you want to sell.
    </p>

    <?php if ($message !== ''): ?>
        <div class="message <?= e($messageType) ?>">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($categories)): ?>

        <div class="empty">
            No active product categories are currently available.
            Please contact the administrator.
        </div>

    <?php else: ?>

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
                    placeholder="Describe the product quality, variety, harvest information, and other relevant details."
                ><?= e($formData['description']) ?></textarea>
            </div>

            <div class="row">

                <div class="form-group">
                    <label for="price">Price per Unit (ETB) *</label>

                    <input
                        type="number"
                        id="price"
                        name="price"
                        min="0.01"
                        step="0.01"
                        value="<?= e($formData['price']) ?>"
                        placeholder="Example: 150.00"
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
                        placeholder="Example: 500"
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

            <button type="submit">Save Product</button>

        </form>

    <?php endif; ?>

    <a class="back-link" href="dashboard.php">
        &larr; Back to Dashboard
    </a>

</div>

</body>
</html>
