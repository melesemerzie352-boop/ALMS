
<?php

require_once __DIR__ . '/../app/Controllers/RegistrationController.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $controller = new RegistrationController();
    $result = $controller->register($_POST);

    if ($result['success']) {
        $success = true;
    } else {
        $errors[] = $result['message'];
    }
}

function escapeOutput($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ALMS - Create Account</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6f4;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 550px;
            margin: 30px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            color: #205c3b;
        }

        p.description {
            text-align: center;
            color: #666;
        }

        label {
            display: block;
            margin-top: 16px;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            background: #247443;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #195c33;
        }

        .message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .error {
            background: #ffe8e8;
            color: #a00000;
        }

        .success {
            background: #e5f7e9;
            color: #17632d;
        }

        .hidden {
            display: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Join ALMS</h1>

    <p class="description">
        Create your Agricultural Linkage and Management System account.
    </p>

    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $error): ?>
            <div class="message error">
                <?= escapeOutput($error) ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($success): ?>

        <div class="message success">
            Registration completed successfully!
        </div>

        <p>You can now proceed to the next account setup step.</p>

    <?php else: ?>

        <form method="POST" action="">

            <label for="full_name">Full Name</label>
            <input
                type="text"
                id="full_name"
                name="full_name"
                maxlength="150"
                autocomplete="name"
                required
            >

            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                maxlength="190"
                autocomplete="email"
                required
            >

            <label for="phone">Phone Number</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                maxlength="30"
                autocomplete="tel"
                required
            >

            <label for="role">Register As</label>
            <select id="role" name="role" required>
                <option value="">Select account type</option>
                <option value="farmer">Farmer</option>
                <option value="buyer">Buyer</option>
            </select>

            <div id="farmerFields" class="hidden">
                <label for="region">Farmer Region</label>
                <input
                    type="text"
                    id="region"
                    name="region"
                    maxlength="100"
                >
            </div>

            <div id="buyerFields" class="hidden">
                <label for="buyer_type">Buyer Type</label>
                <select id="buyer_type" name="buyer_type">
                    <option value="individual">Individual</option>
                    <option value="retailer">Retailer</option>
                    <option value="wholesaler">Wholesaler</option>
                    <option value="processor">Processor</option>
                </select>
            </div>

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="12"
                maxlength="72"
                autocomplete="new-password"
                required
            >

            <button type="submit">
                Create Account
            </button>

        </form>

    <?php endif; ?>

</div>

<script>
    const roleSelect = document.getElementById('role');
    const farmerFields = document.getElementById('farmerFields');
    const buyerFields = document.getElementById('buyerFields');
    const regionInput = document.getElementById('region');

    function updateRegistrationFields() {
        const role = roleSelect.value;

        farmerFields.classList.toggle('hidden', role !== 'farmer');
        buyerFields.classList.toggle('hidden', role !== 'buyer');

        regionInput.required = role === 'farmer';
    }

    roleSelect.addEventListener('change', updateRegistrationFields);

    updateRegistrationFields();
</script>

</body>
</html>
