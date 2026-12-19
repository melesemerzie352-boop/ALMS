
<?php

require_once __DIR__ . '/../Helpers/Database.php';

class LoginController
{
    public function login(array $data): array
    {
        $email = strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';

        if ($email === '' || $password === '') {
            return [
                'success' => false,
                'message' => 'Email and password are required.'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Invalid email or password.'
            ];
        }

        try {
            $pdo = Database::getConnection();

            $stmt = $pdo->prepare(
                'SELECT id, full_name, email, password_hash, role, status
                 FROM users
                 WHERE email = :email
                 LIMIT 1'
            );

            $stmt->execute(['email' => $email]);

            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password_hash'])) {
                return [
                    'success' => false,
                    'message' => 'Invalid email or password.'
                ];
            }

            if ($user['status'] === 'pending') {
                return [
                    'success' => false,
                    'message' => 'Your account is awaiting activation.'
                ];
            }

            if ($user['status'] === 'suspended') {
                return [
                    'success' => false,
                    'message' => 'Your account is suspended. Please contact support.'
                ];
            }

            if ($user['status'] === 'blocked') {
                return [
                    'success' => false,
                    'message' => 'Your account has been blocked.'
                ];
            }

            if ($user['status'] !== 'active') {
                return [
                    'success' => false,
                    'message' => 'Your account cannot currently log in.'
                ];
            }

            if (session_status() !== PHP_SESSION_ACTIVE) {
                throw new RuntimeException('Login session is not active.');
            }

            session_regenerate_id(true);

           

            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            return [
                'success' => true,
                'message' => 'Login successful.'
            ];

        } catch (Throwable $e) {

            error_log('ALMS login error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Login failed. Please try again.'
            ];
        }
    }
}
