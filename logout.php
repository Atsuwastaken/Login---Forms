<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Secure Access</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="login-container">
        <div class="glass-card">
            <div id="dashboardView">
                <div class="profile-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <header>
                    <h1>Session Active</h1>
                    <p class="subtitle">Welcome back to your secure dashboard</p>
                </header>
                
                <div class="session-info">
                    <div class="info-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure Connection</span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <span>Session expires in 30 days</span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-id-badge"></i>
                        <span id="userHandle">User: <?php echo htmlspecialchars($username); ?></span>
                    </div>
                </div>

                <div style="margin-top: 2.5rem;">
                    <p style="color: var(--text-muted); text-align: center; margin-bottom: 1rem; font-size: 0.9rem;">
                        Ready to leave? Click below to sign out securely.
                    </p>
                    <a href="auth.php?action=logout" id="logoutBtn" class="login-btn logout-style" style="text-decoration: none;">
                        <span>Secure Logout</span>
                        <i class="fas fa-power-off"></i>
                    </a>
                    
                    <div class="footer-links" style="margin-top: 1rem;">
                        <a href="index.php" style="font-size: 0.8rem; opacity: 0.7;">Return to Main Page</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const logoutBtn = document.getElementById('logoutBtn');
            
            logoutBtn.addEventListener('click', (e) => {
             
                e.preventDefault();
                const originalContent = logoutBtn.innerHTML;
                logoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing out...';
                
                setTimeout(() => {
                    window.location.href = logoutBtn.getAttribute('href');
                }, 800);
            });
        });
    </script>
</body>
</html>
