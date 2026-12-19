
<?php

require_once __DIR__ . '/../Helpers/Database.php';

class ProfileController
{
    public function updateProfile(
        int $userId,
        string $role,
        array $data
    ): array {

        if ($userId <= 0) {
            return [
                'success' => false,
                'message' => 'Invalid user account.'
            ];
        }

        if (!in_array($role, ['farmer', 'buyer'], true)) {
            return [
                'success' => false,
                'message' => 'Invalid account role.'
            ];
        }

        try {
            $pdo = Database::getConnection();

            if ($role === 'farmer') {

                $farmName = trim($data['farm_name'] ?? '');
                $region = trim($data['region'] ?? '');
                $zone = trim($data['zone'] ?? '');
                $woreda = trim($data['woreda'] ?? '');
                $kebele = trim($data['kebele'] ?? '');
                $address = trim($data['address'] ?? '');
                $description = trim($data['farm_description'] ?? '');

                if ($region === '') {
                    return [
                        'success' => false,
                        'message' => 'Region is required.'
                    ];
                }

                if (
                    strlen($farmName) > 180 ||
                    strlen($region) > 100 ||
                    strlen($zone) > 100 ||
                    strlen($woreda) > 100 ||
                    strlen($kebele) > 100 ||
                    strlen($address) > 255
                ) {
                    return [
                        'success' => false,
                        'message' => 'One or more fields are too long.'
                    ];
                }

                $sql = "
                    INSERT INTO farmer_profiles
                    (
                        user_id,
                        farm_name,
                        region,
                        zone,
                        woreda,
                        kebele,
                        address,
                        farm_description
                    )
                    VALUES
                    (
                        :user_id,
                        :farm_name,
                        :region,
                        :zone,
                        :woreda,
                        :kebele,
                        :address,
                        :description
                    )
                    ON DUPLICATE KEY UPDATE
                        farm_name = VALUES(farm_name),
                        region = VALUES(region),
                        zone = VALUES(zone),
                        woreda = VALUES(woreda),
                        kebele = VALUES(kebele),
                        address = VALUES(address),
                        farm_description = VALUES(farm_description)
                ";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    'user_id' => $userId,
                    'farm_name' => $farmName ?: null,
                    'region' => $region,
                    'zone' => $zone ?: null,
                    'woreda' => $woreda ?: null,
                    'kebele' => $kebele ?: null,
                    'address' => $address ?: null,
                    'description' => $description ?: null
                ]);

            } else {

                $organization = trim(
                    $data['organization_name'] ?? ''
                );

                $region = trim($data['region'] ?? '');
                $zone = trim($data['zone'] ?? '');
                $woreda = trim($data['woreda'] ?? '');
                $city = trim($data['city'] ?? '');
                $address = trim($data['address'] ?? '');

                if (
                    strlen($organization) > 180 ||
                    strlen($region) > 100 ||
                    strlen($zone) > 100 ||
                    strlen($woreda) > 100 ||
                    strlen($city) > 100 ||
                    strlen($address) > 255
                ) {
                    return [
                        'success' => false,
                        'message' => 'One or more fields are too long.'
                    ];
                }

                $sql = "
                    INSERT INTO buyer_profiles
                    (
                        user_id,
                        organization_name,
                        region,
                        zone,
                        woreda,
                        city,
                        address
                    )
                    VALUES
                    (
                        :user_id,
                        :organization_name,
                        :region,
                        :zone,
                        :woreda,
                        :city,
                        :address
                    )
                    ON DUPLICATE KEY UPDATE
                        organization_name = VALUES(organization_name),
                        region = VALUES(region),
                        zone = VALUES(zone),
                        woreda = VALUES(woreda),
                        city = VALUES(city),
                        address = VALUES(address)
                ";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    'user_id' => $userId,
                    'organization_name' => $organization ?: null,
                    'region' => $region ?: null,
                    'zone' => $zone ?: null,
                    'woreda' => $woreda ?: null,
                    'city' => $city ?: null,
                    'address' => $address ?: null
                ]);
            }

            return [
                'success' => true,
                'message' => 'Profile saved successfully.'
            ];

        } catch (Throwable $e) {

            error_log(
                'ALMS profile update error: ' . $e->getMessage()
            );

            return [
                'success' => false,
                'message' => 'Profile update failed. Please try again.'
            ];
        }
    }
}
