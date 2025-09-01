<?php
/**
 * ملف الاتصال بقاعدة البيانات
 * Database Connection File
 */

// إعدادات قاعدة البيانات
define('DB_HOST', 'localhost');
define('DB_NAME', 'security_reports_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    private $charset = DB_CHARSET;
    private $pdo;
    
    /**
     * الاتصال بقاعدة البيانات
     */
    public function connect() {
        $this->pdo = null;
        
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch(PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            throw new Exception("فشل في الاتصال بقاعدة البيانات");
        }
        
        return $this->pdo;
    }
    
    /**
     * إغلاق الاتصال
     */
    public function disconnect() {
        $this->pdo = null;
    }
}

/**
 * دالة للحصول على اتصال قاعدة البيانات
 */
function getDBConnection() {
    try {
        $database = new Database();
        return $database->connect();
    } catch(Exception $e) {
        error_log("Database connection failed: " . $e->getMessage());
        return false;
    }
}

/**
 * دالة لتنفيذ استعلام SELECT
 */
function executeQuery($sql, $params = []) {
    try {
        $pdo = getDBConnection();
        if (!$pdo) {
            return false;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
        
    } catch(PDOException $e) {
        error_log("Query execution error: " . $e->getMessage());
        return false;
    }
}

/**
 * دالة لتنفيذ استعلام INSERT/UPDATE/DELETE
 */
function executeNonQuery($sql, $params = []) {
    try {
        $pdo = getDBConnection();
        if (!$pdo) {
            return false;
        }
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute($params);
        
        if ($result) {
            return $pdo->lastInsertId() ?: true;
        }
        return false;
        
    } catch(PDOException $e) {
        error_log("Non-query execution error: " . $e->getMessage());
        return false;
    }
}

/**
 * دالة للحصول على سجل واحد
 */
function fetchSingle($sql, $params = []) {
    try {
        $pdo = getDBConnection();
        if (!$pdo) {
            return false;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
        
    } catch(PDOException $e) {
        error_log("Fetch single error: " . $e->getMessage());
        return false;
    }
}

/**
 * دالة للحصول على قيمة مفردة
 */
function fetchValue($sql, $params = []) {
    try {
        $pdo = getDBConnection();
        if (!$pdo) {
            return false;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
        
    } catch(PDOException $e) {
        error_log("Fetch value error: " . $e->getMessage());
        return false;
    }
}

/**
 * دالة للحصول على إعدادات النظام
 */
function getSystemConfig($key = null) {
    if ($key) {
        $sql = "SELECT config_value FROM system_config WHERE config_key = ?";
        return fetchValue($sql, [$key]);
    } else {
        $sql = "SELECT config_key, config_value FROM system_config";
        $results = executeQuery($sql);
        $config = [];
        if ($results) {
            foreach ($results as $row) {
                $config[$row['config_key']] = $row['config_value'];
            }
        }
        return $config;
    }
}

/**
 * دالة لتحديث إعدادات النظام
 */
function updateSystemConfig($key, $value) {
    $sql = "UPDATE system_config SET config_value = ?, updated_at = NOW() WHERE config_key = ?";
    return executeNonQuery($sql, [$value, $key]);
}

/**
 * دالة أمان لتنظيف البيانات
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * دالة للتحقق من صحة البريد الإلكتروني
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * دالة لتشفير كلمة المرور
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * دالة للتحقق من كلمة المرور
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * دالة لإنشاء CSRF Token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * دالة للتحقق من CSRF Token
 */
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// بدء الجلسة إذا لم تكن بدأت بعد
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
