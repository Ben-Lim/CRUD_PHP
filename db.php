<?php
// Database configuration for SAP BTP
// This file supports both MySQL and SAP HANA Cloud

// Check if running on Cloud Foundry (SAP BTP)
if (getenv('VCAP_SERVICES')) {
    $vcap = json_decode(getenv('VCAP_SERVICES'), true);
    
    // Try to get MySQL/MariaDB credentials
    if (isset($vcap['mysql']) || isset($vcap['mariadb'])) {
        $db_credentials = isset($vcap['mysql']) ? $vcap['mysql'][0]['credentials'] : $vcap['mariadb'][0]['credentials'];
        
        $host = $db_credentials['hostname'];
        $port = $db_credentials['port'];
        $dbname = $db_credentials['name'];
        $username = $db_credentials['username'];
        $password = $db_credentials['password'];
        
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    } 
    // Try to get SAP HANA credentials
    elseif (isset($vcap['hana'])) {
        $db_credentials = $vcap['hana'][0]['credentials'];
        
        $host = $db_credentials['host'];
        $port = $db_credentials['port'];
        $dbname = $db_credentials['schema'];
        $username = $db_credentials['user'];
        $password = $db_credentials['password'];
        
        $dsn = "odbc:DRIVER={HDBODBC};SERVERNODE=$host:$port;DATABASE=$dbname";
    }
} else {
    // Local development configuration
    $host = getenv('DB_HOST') ?: 'localhost';
    $dbname = getenv('DB_NAME') ?: 'crud_db';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASSWORD') ?: '';
    $port = getenv('DB_PORT') ?: '3306';
    
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
}

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Create table if it doesn't exist (for first run)
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        department VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
