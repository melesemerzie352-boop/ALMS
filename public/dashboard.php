
<?php

session_start();

if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
    header('Location: login.php');
    exit;
}

$fullName = $_SESSION['full_name'] ?? 'User';
$role = $_SESSION['role'];

if (!in_array($role, ['farmer', 'buyer', 'admin'], true)) {
    session_unset();
    session_destroy();

    header('Location: login.php');
    exit;
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ALMS | Farmer Dashboard</title>

    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>

<body>

<header class="main-header">

    <div class="brand">
        <span class="brand-icon">🌱</span>
        <div>
            <h2>ALMS</h2>
            <small>Agricultural Linkage and Management System</small>
        </div>
    </div>

    <a href="logout.php" class="logout-btn">
        <span>↪</span> Logout
    </a>

</header>

<main class="dashboard-container">

    <section class="welcome-section">

        <div>
            <p class="welcome-label">FARMER WORKSPACE</p>

            <h1>
                Welcome, <?= e($fullName) ?>!
            </h1>

            <p>
                Manage your farm information and agricultural products
                from one place.
            </p>
        </div>

        <div class="farmer-badge">
            🌾 Farmer Account
        </div>

    </section>

    <?php if ($role === 'farmer'): ?>

        <section class="dashboard-section">

            <h2>Manage Your Farm</h2>

            <p class="section-description">
                Select a service below to continue.
            </p>

            <div class="dashboard-grid">

                <!-- PROFILE CARD -->
                <a href="profile.php" class="dashboard-card profile-card">

                    <div class="card-icon">👤</div>

                    <h3>My Profile</h3>

                    <p>
                        Manage your personal information,
                        farm details, location and contact information.
                    </p>

                    <span class="card-link">
                        Manage Profile →
                    </span>

                </a>

                <!-- PRODUCTS CARD -->
                <a href="farmer_products.php" class="dashboard-card products-card">

                    <div class="card-icon">🌾</div>

                    <h3>My Products</h3>

                    <p>
                        View your registered agricultural products,
                        prices, available quantities and product status.
                    </p>

                    <span class="card-link">
                        View Products →
                    </span>

                </a>

                <!-- ADD PRODUCT CARD -->
                <a href="add_product.php" class="dashboard-card add-card">

                    <div class="card-icon">➕</div>

                    <h3>Add New Product</h3>

                    <p>
                        Register a new agricultural product
                        and provide its price, quantity and description.
                    </p>

                    <span class="card-link">
                        Add Product →
                    </span>

                </a>

            </div>

        </section>

    <?php elseif ($role === 'buyer'): ?>

        <section class="dashboard-section">

            <h2>Buyer Dashboard</h2>

            <div class="dashboard-grid">

                <a href="profile.php" class="dashboard-card profile-card">
                    <div class="card-icon">👤</div>
                    <h3>My Profile</h3>
                    <p>Manage your buyer information.</p>
                    <span class="card-link">Manage Profile →</span>
                </a>

            </div>

        </section>

    <?php elseif ($role === 'admin'): ?>

        <section class="dashboard-section">

            <h2>Administrator Dashboard</h2>

            <div class="dashboard-grid">

                <a href="profile.php" class="dashboard-card profile-card">
                    <div class="card-icon">👤</div>
                    <h3>My Profile</h3>
                    <p>Manage your administrator information.</p>
                    <span class="card-link">Manage Profile →</span>
                </a>

            </div>

        </section>

    <?php endif; ?>

    <footer class="dashboard-footer">
        <p>
            © <?= date('Y') ?> ALMS.
            Agricultural Linkage and Management System.
        </p>
    </footer>

</main>

</body>
</html>
