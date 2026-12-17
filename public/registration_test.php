
<?php

require_once __DIR__ . '/../app/Helpers/Database.php';

try {
    $pdo = Database::getConnection();

    echo 'ALMS registration database helper is working.';

} catch (Throwable $e) {
    error_log($e->getMessage());

    echo 'Database helper test failed. Check the PHP error log.';
}
