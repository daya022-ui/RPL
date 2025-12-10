<?php
/**
 * SkillSync - Database Configuration & Connection
 * File untuk mengatur koneksi ke database MySQL
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'skillsync');
define('DB_PORT', 3306);

// =====================================================
// CREATE DATABASE CONNECTION
// =====================================================
try {
    // Membuat koneksi ke database
    $conn = new mysqli(
        DB_HOST,
        DB_USER,
        DB_PASS,
        DB_NAME,
        DB_PORT
    );

    // Check connection error
    if ($conn->connect_error) {
        throw new Exception("Koneksi Database Gagal: " . $conn->connect_error);
    }

    // Set charset to UTF-8
    if (!$conn->set_charset("utf8mb4")) {
        throw new Exception("Error loading character set utf8mb4: " . $conn->error);
    }

    // Set timezone
    $conn->query("SET time_zone = '+07:00'");

} catch (Exception $e) {
    // Log error
    error_log("Database Connection Error: " . $e->getMessage());
    
    // Display error message
    die("
        <div style='
            background: #e74c3c;
            color: white;
            padding: 20px;
            border-radius: 5px;
            font-family: Arial, sans-serif;
            margin: 20px;
        '>
            <h2>❌ Koneksi Database Gagal</h2>
            <p>" . htmlspecialchars($e->getMessage()) . "</p>
            <p style='font-size: 12px; margin-top: 10px;'>
                Pastikan MySQL server berjalan di port 3306 dan database 'skillsync' sudah dibuat.
            </p>
        </div>
    ");
}

// =====================================================
// DATABASE HELPER FUNCTIONS
// =====================================================

/**
 * Execute query dengan error handling
 * @param string $sql SQL query
 * @return mysqli_result|bool
 */
function executeQuery($sql) {
    global $conn;
    
    $result = $conn->query($sql);
    
    if (!$result) {
        error_log("Database Query Error: " . $conn->error . " | Query: " . $sql);
        return false;
    }
    
    return $result;
}

/**
 * Escape string untuk mencegah SQL injection
 * @param string $string
 * @return string
 */
function escapeString($string) {
    global $conn;
    return $conn->real_escape_string($string);
}

/**
 * Prepare statement dengan binding parameters
 * @param string $sql SQL query dengan placeholders (?)
 * @param array $params Parameter yang akan di-bind
 * @return mysqli_stmt|false
 */
function prepareStatement($sql, $params = []) {
    global $conn;
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        error_log("Prepare Statement Error: " . $conn->error);
        return false;
    }
    
    if (!empty($params)) {
        // Determine parameter types
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        
        // Bind parameters
        if (!$stmt->bind_param($types, ...$params)) {
            error_log("Bind Param Error: " . $stmt->error);
            return false;
        }
    }
    
    return $stmt;
}

/**
 * Execute prepared statement
 * @param mysqli_stmt $stmt
 * @return bool
 */
function executeStatement(&$stmt) {
    if (!$stmt->execute()) {
        error_log("Execute Statement Error: " . $stmt->error);
        return false;
    }
    return true;
}

/**
 * Get single row result
 * @param mysqli_stmt $stmt
 * @return array|null
 */
function getRow(&$stmt) {
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

/**
 * Get all rows result
 * @param mysqli_stmt $stmt
 * @return array
 */
function getAllRows(&$stmt) {
    $result = $stmt->get_result();
    $rows = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }
    
    return $rows;
}

/**
 * Get last insert ID
 * @return int
 */
function getLastInsertId() {
    global $conn;
    return $conn->insert_id;
}

/**
 * Get affected rows
 * @return int
 */
function getAffectedRows() {
    global $conn;
    return $conn->affected_rows;
}

/**
 * Begin transaction
 * @return bool
 */
function beginTransaction() {
    global $conn;
    return $conn->begin_transaction();
}

/**
 * Commit transaction
 * @return bool
 */
function commitTransaction() {
    global $conn;
    return $conn->commit();
}

/**
 * Rollback transaction
 * @return bool
 */
function rollbackTransaction() {
    global $conn;
    return $conn->rollback();
}

?>