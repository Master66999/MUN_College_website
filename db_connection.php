<?php
/**
 * Database Connection Configuration
 * MUN Registration System
 */

// Database configuration constants
define('DB_HOST', 'localhost');
define('DB_NAME', 'mun_registration');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Function to establish database connection
 * @return PDO|null
 */
function getDbConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            // Create PDO connection
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            return null;
        }
    }
    
    return $pdo;
}

/**
 * Function to test database connection
 * @return bool
 */
function testDbConnection() {
    $pdo = getDbConnection();
    if ($pdo === null) {
        return false;
    }
    
    try {
        // Attempt to execute a simple query
        $stmt = $pdo->query("SELECT 1");
        return $stmt !== false;
    } catch (PDOException $e) {
        error_log("Database test query failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Function to close database connection
 */
function closeDbConnection() {
    global $pdo;
    $pdo = null;
}

// Optional: Auto-test connection when file is included
// Uncomment the following lines if you want to test connection automatically
/*
if (!testDbConnection()) {
    error_log("Failed to connect to database");
    die("Database connection failed. Please check your configuration.");
}
*/
?>