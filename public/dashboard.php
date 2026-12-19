
<?php

session_start();

// Only authenticated users can access the dashboard.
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

$roleTitle = ucfirst($role);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ALMS Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6f3;
            margin: 0;
        }

        header {
            background: #245b36;
            color: white;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
        }

        .welcome {
            color: #245b36;
        }

        .logout {
            display: inline-block;
            background: #b52d2d;
            color: white;
            padding: 11px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<header>
    <h2>Agricultural Linkage and Management System</h2>
</header>

<div class="container">

    <h2 class="welcome">
        Welcome, <?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>!
    </h2>

    <p>
        You are successfully logged in to ALMS.
    </p>

    <p>
        <strong>Account role:</strong>
        <?= htmlspecialchars($roleTitle, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <?php if ($role === 'farmer'): ?>

        <h3>Farmer Dashboard</h3>
        <p>Your farmer account dashboard is ready.</p>

    <?php elseif ($role === 'buyer'): ?>

        <h3>Buyer Dashboard</h3>
        <p>Your buyer account dashboard is ready.</p>

    <?php elseif ($role === 'admin'): ?>

        <h3>Administrator Dashboard</h3>
        <p>Your administrator dashboard is ready.</p>

    <?php endif; ?>

    <a class="logout" href="logout.php">Logout</a>

</div>

</body>
</html>
