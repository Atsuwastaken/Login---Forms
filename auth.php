<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'login') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        // Check user
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Success - Update session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            // Log the successful login
            $logStmt = $pdo->prepare("INSERT INTO login_log (user_id, username, ip_address, status) VALUES (?, ?, ?, 'success')");
            $logStmt->execute([$user['id'], $user['username'], $_SERVER['REMOTE_ADDR']]);

            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $expiry = time() + (30 * 24 * 60 * 60);
                
                $updateStmt = $pdo->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
                $updateStmt->execute([$token, $user['id']]);
                
                setcookie('remember_me', $token, $expiry, "/");
            }

            echo json_encode(['success' => true]);
        } else {
            // Log the failed attempt if user exists, otherwise log username
            $userId = $user ? $user['id'] : null;
            $logStmt = $pdo->prepare("INSERT INTO login_log (user_id, username, ip_address, status) VALUES (?, ?, ?, 'failed')");
            $logStmt->execute([$userId, $username, $_SERVER['REMOTE_ADDR']]);

            echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
        }
        exit;
    }

    if ($_POST['action'] === 'register') {
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'All fields are required']);
            exit;
        }

        // Check if username or email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Username or Email already exists']);
            exit;
        }

        // Create user
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        
        try {
            $stmt->execute([$username, $email, $hashedPassword]);
            echo json_encode(['success' => true]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error during registration']);
        }
        exit;
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    if (isset($_SESSION['user_id'])) {
        $pdo->prepare("UPDATE users SET remember_token = NULL WHERE id = ?")->execute([$_SESSION['user_id']]);
    }
    setcookie('remember_me', '', time() - 3600, "/");
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
