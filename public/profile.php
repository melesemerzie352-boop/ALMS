
<?php

session_start();

require_once __DIR__ . '/../app/Controllers/ProfileController.php';
require_once __DIR__ . '/../app/Helpers/Database.php';

// Require login.
if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$role = $_SESSION['role'];

if (!in_array($role, ['farmer', 'buyer'], true)) {
    http_response_code(403);
    exit('Access denied.');
}

// Create CSRF token.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';
$messageType = '';

try {
    $pdo = Database::getConnection();

    $table = $role === 'farmer'
        ? 'farmer_profiles'
        : 'buyer_profiles';

    $stmt = $pdo->prepare(
        "SELECT * FROM {$table}
         WHERE user_id = :user_id
         LIMIT 1"
    );

   $stmt->execute(['user_id' => $userId]);

$profile = $stmt->fetch();

if (!$profile) {
    $profile = [];
}
    // Process profile update.
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $submittedToken = $_POST['csrf_token'] ?? '';

        if (!hash_equals($_SESSION['csrf_token'], $submittedToken)) {

            $message = 'Invalid request. Please refresh the page.';
            $messageType = 'error';

        } else {

            $controller = new ProfileController();

            $result = $controller->updateProfile(
                $userId,
                $role,
                $_POST
            );

            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'error';

            // Reload profile after successful update.
            if ($result['success']) {
                $stmt->execute(['user_id' => $userId]);
                $profile = $stmt->fetch();
            }
        }
    }

} catch (Throwable $e) {

    error_log('ALMS profile page error: ' . $e->getMessage());

    http_response_code(500);
    exit('Unable to load your profile. Please try again.');
}

function profileValue(array $profile, string $field): string
{
    return htmlspecialchars(
        (string) ($profile[$field] ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ALMS - My Profile</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6f3;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        h2 {
            color: #245b36;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        button {
            background: #287a43;
            color: white;
            border: none;
            padding: 13px 22px;
            margin-top: 25px;
            border-radius: 5px;
            cursor: pointer;
        }

        .message {
            padding: 12px;
            margin: 15px 0;
            border-radius: 5px;
        }

        .success {
            background: #e0f4e5;
            color: #205f34;
        }

        .error {
            background: #fde8e8;
            color: #9b2525;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>My <?= htmlspecialchars(ucfirst($role)) ?> Profile</h2>

    <p>Complete or update your ALMS profile information.</p>

    <?php if ($message !== ''): ?>
        <div class="message <?= htmlspecialchars($messageType) ?>">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="profile.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
        >

        <?php if ($role === 'farmer'): ?>

            <label for="farm_name">Farm Name</label>
            <input
                type="text"
                id="farm_name"
                name="farm_name"
                maxlength="180"
                value="<?= profileValue($profile, 'farm_name') ?>"
            >

            <label for="region">Region *</label>
            <input
                type="text"
                id="region"
                name="region"
                maxlength="100"
                required
                value="<?= profileValue($profile, 'region') ?>"
            >

            <label for="zone">Zone</label>
            <input
                type="text"
                id="zone"
                name="zone"
                maxlength="100"
                value="<?= profileValue($profile, 'zone') ?>"
            >

            <label for="woreda">Woreda</label>
            <input
                type="text"
                id="woreda"
                name="woreda"
                maxlength="100"
                value="<?= profileValue($profile, 'woreda') ?>"
            >

            <label for="kebele">Kebele</label>
            <input
                type="text"
                id="kebele"
                name="kebele"
                maxlength="100"
                value="<?= profileValue($profile, 'kebele') ?>"
            >

            <label for="address">Address</label>
            <textarea
                id="address"
                name="address"
            ><?= profileValue($profile, 'address') ?></textarea>

            <label for="farm_description">Farm Description</label>
            <textarea
                id="farm_description"
                name="farm_description"
            ><?= profileValue($profile, 'farm_description') ?></textarea>

        <?php elseif ($role === 'buyer'): ?>

            <label for="organization_name">Organization Name</label>
            <input
                type="text"
                id="organization_name"
                name="organization_name"
                maxlength="180"
                value="<?= profileValue($profile, 'organization_name') ?>"
            >

            <label for="region">Region</label>
            <input
                type="text"
                id="region"
                name="region"
                maxlength="100"
                value="<?= profileValue($profile, 'region') ?>"
            >

            <label for="zone">Zone</label>
            <input
                type="text"
                id="zone"
                name="zone"
                maxlength="100"
                value="<?= profileValue($profile, 'zone') ?>"
            >

            <label for="woreda">Woreda</label>
            <input
                type="text"
                id="woreda"
                name="woreda"
                maxlength="100"
                value="<?= profileValue($profile, 'woreda') ?>"
            >

            <label for="city">City</label>
            <input
                type="text"
                id="city"
                name="city"
                maxlength="100"
                value="<?= profileValue($profile, 'city') ?>"
            >

            <label for="address">Address</label>
            <textarea
                id="address"
                name="address"
            ><?= profileValue($profile, 'address') ?></textarea>

        <?php endif; ?>

        <button type="submit">Save Profile</button>

    </form>

    <a class="back-link" href="dashboard.php">
        Back to Dashboard
    </a>

</div>

</body>
</html>
