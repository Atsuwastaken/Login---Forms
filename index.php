<?php
session_start();
require_once 'db.php';

$isLoggedIn = false;
if (isset($_SESSION['user_id'])) {
    $isLoggedIn = true;
    $username = $_SESSION['username'];
} else if (isset($_COOKIE['remember_me'])) {
    $token = $_COOKIE['remember_me'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE remember_token = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $isLoggedIn = true;
        $username = $user['username'];
    }
}

if ($isLoggedIn) {
    header("Location: logout.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login | Premium Experience</title>
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Style -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Animated Background Elements -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="login-container">
        <div class="glass-card">
            <!-- Login View -->
            <div id="loginView">
                <header>
                    <h1>Welcome Back</h1>
                    <p class="subtitle">Please enter your details to sign in</p>
                </header>

                <form id="loginForm" novalidate>
                    <!-- Username Field -->
                    <div class="form-group" id="usernameGroup">
                        <label for="username">Username</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user"></i>
                            <input type="text" id="username" name="username" placeholder="Enter username" autocomplete="off" maxlength="15">
                        </div>
                        <div class="error-message" id="usernameError">Invalid username</div>
                        
                        <!-- Username Requirements Indicator -->
                        <div class="requirements">
                            <div id="req-alphanumeric" class="req-item invalid">
                                <i class="fas fa-circle"></i>
                                <span>A-Z, 0-9, _</span>
                            </div>
                            <div id="req-length" class="req-item invalid">
                                <i class="fas fa-circle"></i>
                                <span>3-15 chars</span>
                            </div>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" placeholder="••••••••" required>
                            <span class="toggle-password" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </span>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" id="remember"> Remember me
                        </label>
                        <a href="#" id="forgotPasswordLink">Forgot password?</a>
                    </div>

                    <button type="submit" class="login-btn">
                        <span>Sign In</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <footer class="footer-links">
                    <p>Don't have an account? <a href="#" id="showRegister">Create Account</a></p>
                </footer>
            </div>

            <?php include "components/register_form.php"; ?>

            <!-- Forgot Password View (Hidden by default) -->
            <div id="forgotPasswordView" class="hidden">
                <header>
                    <h1 style="font-size: 1.75rem;">Reset Password</h1>
                    <p class="subtitle">Enter your email for the reset link</p>
                </header>
                <form id="resetForm">
                    <div class="form-group">
                        <label for="resetEmail">Email Address</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="resetEmail" placeholder="email@example.com" required>
                        </div>
                    </div>
                    <button type="submit" class="login-btn">
                        <span>Send Reset Link</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
                <div class="footer-links">
                    <a href="#" id="backToLogin"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i>Back to Login</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Logic -->
    <script src="script.js"></script>
</body>
</html>
