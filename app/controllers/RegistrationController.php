
<?php

require_once __DIR__ . '/../Helpers/Database.php';

class RegistrationController
{
    public function register(array $data): array
    {
        $fullName = trim($data['full_name'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $phone = trim($data['phone'] ?? '');
        $password = $data['password'] ?? '';
        $role = $data['role'] ?? '';

        // Basic validation
        if ($fullName === '' || $email === '' || $phone === '' || $password === '') {
            return [
                'success' => false,
                'message' => 'All required fields must be completed.'
            ];
        }

        if (mb_strlen($fullName) > 150) {
            return [
                'success' => false,
                'message' => 'Full name must not exceed 150 characters.'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            return [
                'success' => false,
                'message' => 'Please enter a valid email address.'
            ];
        }

        if (strlen($phone) > 30) {
            return [
                'success' => false,
                'message' => 'Phone number must not exceed 30 characters.'
            ];
        }

        if (!in_array($role, ['farmer', 'buyer'], true)) {
            return [
                'success' => false,
                'message' => 'Invalid registration role.'
            ];
        }

        if (strlen($password) < 12) {
            return [
                'success' => false,
                'message' => 'Password must contain at least 12 characters.'
            ];
        }

        if (strlen($password) > 72) {
            return [
                'success' => false,
                'message' => 'Password is too long.'
            ];
        }

        $pdo = Database::getConnection();

        try {
            $pdo->beginTransaction();

            // Check for duplicate email or phone.
            $check = $pdo->prepare(
                'SELECT id FROM users
                 WHERE email = :email OR phone = :phone
                 LIMIT 1'
            );

            $check->execute([
                'email' => $email,
                'phone' => $phone
            ]);

            if ($check->fetch()) {
                $pdo->rollBack();

                return [
                    'success' => false,
                    'message' => 'Email address or phone number is already registered.'
                ];
            }

            // Hash password securely.
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            if ($passwordHash === false) {
                throw new RuntimeException('Password hashing failed.');
            }

            // Create user account.
            $userStmt = $pdo->prepare(
                'INSERT INTO users
                 (full_name, email, phone, password_hash, role)
                 VALUES
                 (:full_name, :email, :phone, :password_hash, :role)'
            );

            $userStmt->execute([
                'full_name' => $fullName,
                'email' => $email,
                'phone' => $phone,
                'password_hash' => $passwordHash,
                'role' => $role
            ]);

            $userId = (int) $pdo->lastInsertId();

            // Create the corresponding profile.
            if ($role === 'farmer') {
                $profileStmt = $pdo->prepare(
                    'INSERT INTO farmer_profiles
                     (user_id, region)
                     VALUES (:user_id, :region)'
                );

                $profileStmt->execute([
                    'user_id' => $userId,
                    'region' => trim($data['region'] ?? '')
                ]);

            } else {
                $buyerStmt = $pdo->prepare(
    'INSERT INTO buyer_profiles
     (user_id)
     VALUES (:user_id)'
);

$buyerStmt->execute([
    'user_id' => $userId
]);
            }

            $pdo->commit();

            return [
                'success' => true,
                'message' => 'Registration completed successfully.',
                'user_id' => $userId
            ];

       } catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('ALMS registration error: ' . $e->getMessage());

    return [
        'success' => false,
        'message' => 'Registration failed. Please try again.'
    ];
}
    }
}
