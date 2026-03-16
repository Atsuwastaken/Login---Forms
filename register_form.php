
<div id="registerView" class="hidden">
    <header>
        <h1>Join Us</h1>
        <p class="subtitle">Create your secure account</p>
    </header>

    <form id="registerForm" novalidate>
        <div class="form-group" id="regUsernameGroup">
            <label for="regUsername">Username</label>
            <div class="input-wrapper">
                <i class="fas fa-user"></i>
                <input type="text" id="regUsername" name="username" placeholder="Choose a username" autocomplete="off" maxlength="15">
            </div>
            <div class="error-message" id="regUsernameError">Invalid username</div>
        </div>

        <div class="form-group">
            <label for="regEmail">Email Address</label>
            <div class="input-wrapper">
                <i class="fas fa-envelope"></i>
                <input type="email" id="regEmail" name="email" placeholder="you@example.com" required>
            </div>
        </div>

        <div class="form-group">
            <label for="regPassword">Password</label>
            <div class="input-wrapper">
                <i class="fas fa-lock"></i>
                <input type="password" id="regPassword" name="password" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" class="login-btn">
            <span>Sign Up</span>
            <i class="fas fa-user-plus"></i>
        </button>
    </form>

    <footer class="footer-links">
        <p>Already have an account? <a href="#" id="backToLoginFromReg">Sign In</a></p>
    </footer>
</div>
