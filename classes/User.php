<?php
class User {
    private $conn;
    private $table_name = "users";

    // Object properties
    public $id;
    public $username;
    public $password;
    public $fullname;
    public $role;
    public $created_at;

    // Constructor with $db as database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Login user
    public function login($username, $password) {
        // Sanitization
        $username = htmlspecialchars(strip_tags(trim($username)));

        // Query to check if user exists
        $query = "SELECT id, username, password, fullname, role 
                  FROM " . $this->table_name . " 
                  WHERE username = :username LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            
            // Verify password using bcrypt
            if (password_verify($password, $row['password'])) {
                // Start session if not started
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }

                // Store data in session variables
                $_SESSION['logged_in'] = true;
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['fullname'] = $row['fullname'];
                $_SESSION['role'] = $row['role'];

                return true;
            }
        }
        return false;
    }

    // Check if user is logged in
    public static function isLoggedIn() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    // Get current logged-in user data
    public static function getCurrentUser() {
        if (self::isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'fullname' => $_SESSION['fullname'],
                'role' => $_SESSION['role']
            ];
        }
        return null;
    }

    // Logout user
    public function logout() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        // Unset all session variables
        $_SESSION = array();

        // Destroy the session cookie if it exists
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Destroy the session
        session_destroy();
        return true;
    }

    // Register a new user (admin utility)
    public function register($username, $password, $fullname, $role) {
        // Sanitize input
        $username = htmlspecialchars(strip_tags(trim($username)));
        $fullname = htmlspecialchars(strip_tags(trim($fullname)));
        $role = htmlspecialchars(strip_tags(trim($role)));

        // Check if username already exists
        $check_query = "SELECT id FROM " . $this->table_name . " WHERE username = :username LIMIT 0,1";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->bindParam(':username', $username);
        $check_stmt->execute();

        if ($check_stmt->rowCount() > 0) {
            return false; // Username already taken
        }

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Insert query
        $query = "INSERT INTO " . $this->table_name . " 
                  SET username = :username, password = :password, fullname = :fullname, role = :role";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':fullname', $fullname);
        $stmt->bindParam(':role', $role);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
