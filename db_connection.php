<?php
/**
 * Database Connection Script
 * Lab #7 - Server Side Scripting
 * Course: BIC 21203 Web Development
 */

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'expenditure_db');

/**
 * Establishes connection to the MySQL database
 * @return mysqli|false Returns mysqli object on success, false on failure
 */
function getDatabaseConnection() {
    $connection = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    }
    
    $connection->set_charset("utf8mb4");
    return $connection;
}

/**
 * Close database connection
 * @param mysqli $connection The database connection object
 */
function closeDatabaseConnection($connection) {
    if ($connection) {
        $connection->close();
    }
}

/**
 * Execute a SELECT query and return results as associative array
 * @param string $query The SQL query string
 * @param array $params Optional parameters for prepared statements
 * @return array Returns array of results or empty array
 */
function executeQuery($query, $params = []) {
    $connection = getDatabaseConnection();
    $results = [];
    
    $stmt = $connection->prepare($query);
    
    if ($stmt) {
        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
        
        $stmt->close();
    }
    
    closeDatabaseConnection($connection);
    return $results;
}
?>