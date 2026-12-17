
<?php
require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "<h2>ALMS Database Connection Successful!</h2>";
    echo "<p>Database: alms_db</p>";
    echo "<p>Number of tables: " . count($tables) . "</p>";

    echo "<h3>Available Tables:</h3><ul>";

    foreach ($tables as $table) {
        echo "<li>" . htmlspecialchars($table, ENT_QUOTES, 'UTF-8') . "</li>";
    }

    echo "</ul>";

} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "Database connection test failed. Check the PHP error log.";
}
