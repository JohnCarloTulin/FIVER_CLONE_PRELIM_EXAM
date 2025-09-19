<?php
class User extends Database {

    // Ensure the session variable are saved
    public function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Check if username exist
    public function usernameExists($username) {
        $sql = "SELECT COUNT(*) as count FROM fiverr_clone_users WHERE username = ? AND role = 'fiverr_administrator'";
        $result = $this->executeQuerySingle($sql, [$username]);
        return $result && $result['count'] > 0;
    }

    // Check if email exist
    public function emailExists($email) {
        $sql = "SELECT COUNT(*) as count FROM fiverr_clone_users WHERE email = ? AND role = 'fiverr_administrator'";
        $result = $this->executeQuerySingle($sql, [$email]);
        return $result && $result['count'] > 0;
    }

    // Register user
    public function registerUser($username, $email, $password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO fiverr_clone_users (username, email, password, role, is_client) 
                VALUES (?, ?, ?, 'fiverr_administrator', 1)";
        return $this->executeNonQuery($sql, [$username, $email, $hash]);
    }

    // Login user
    public function loginUser($email, $password) {
        $sql = "SELECT * FROM fiverr_clone_users WHERE email = ? AND role = 'fiverr_administrator'";
        $user = $this->executeQuerySingle($sql, [$email]);

        if ($user && password_verify($password, $user['password'])) {
            $this->startSession();
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['is_client'] = (bool)$user['is_client'];
            return $user; 
        }
        return false;
    }

    // Check if the user is logged in
    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && isset($_SESSION['role']);
    }

    // Logout function
    public function logout() {
        session_destroy();
        unset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role']);
    }

    // Check if the user is admin
    public function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'fiverr_administrator';
    }
}
