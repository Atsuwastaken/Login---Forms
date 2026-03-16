document.addEventListener('DOMContentLoaded', () => {
    const loginView = document.getElementById('loginView');
    const forgotPasswordView = document.getElementById('forgotPasswordView');
    const registerView = document.getElementById('registerView');
    
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const resetForm = document.getElementById('resetForm');

    const usernameInput = document.getElementById('username');
    const regUsernameInput = document.getElementById('regUsername');
    const passwordInput = document.getElementById('password');
    const rememberCheckbox = document.getElementById('remember');
    
    const togglePassword = document.getElementById('togglePassword');
    const forgotPasswordLink = document.getElementById('forgotPasswordLink');
    const backToLogin = document.getElementById('backToLogin');
    const showRegister = document.getElementById('showRegister');
    const backToLoginFromReg = document.getElementById('backToLoginFromReg');
    
    const usernameGroup = document.getElementById('usernameGroup');
    const usernameError = document.getElementById('usernameError');
    const regUsernameGroup = document.getElementById('regUsernameGroup');
    const regUsernameError = document.getElementById('regUsernameError');

    // --- NAVIGATION LOGIC ---
    const switchView = (toView) => {
        [loginView, forgotPasswordView, registerView].forEach(v => v.classList.add('hidden'));
        toView.classList.remove('hidden');
    };

    if (showRegister) showRegister.addEventListener('click', (e) => { e.preventDefault(); switchView(registerView); });
    if (backToLoginFromReg) backToLoginFromReg.addEventListener('click', (e) => { e.preventDefault(); switchView(loginView); });
    if (forgotPasswordLink) forgotPasswordLink.addEventListener('click', (e) => { e.preventDefault(); switchView(forgotPasswordView); });
    if (backToLogin) backToLogin.addEventListener('click', (e) => { e.preventDefault(); switchView(loginView); });

    // --- SHARED UTILS ---
    const togglePass = (input, icon) => {
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
    };

    if (togglePassword) togglePassword.addEventListener('click', () => togglePass(passwordInput, togglePassword.querySelector('i')));

    const validateUsername = (value, reqParent) => {
        const regex = /^[a-zA-Z0-9_]*$/;
        const valid = regex.test(value) && value.length >= 3 && value.length <= 15;
        
        // Update indicators if they exist
        const relObj = document.getElementById('req-alphanumeric');
        const lenObj = document.getElementById('req-length');
        if (relObj && lenObj) {
            relObj.className = `req-item ${regex.test(value) && value.length > 0 ? 'valid' : 'invalid'}`;
            lenObj.className = `req-item ${value.length >= 3 && value.length <= 15 ? 'valid' : 'invalid'}`;
        }
        return valid;
    };

    const handleUsernameInput = (input, group, error) => {
        let value = input.value;
        const cleanedValue = value.replace(/[^a-zA-Z0-9_]/g, '');
        if (value !== cleanedValue) {
            input.value = cleanedValue;
            group.classList.add('has-error');
            error.textContent = 'Only letters, numbers, and underscores allowed';
            setTimeout(() => { if (input.value.length >= 3) group.classList.remove('has-error'); }, 2000);
        }
        validateUsername(input.value);
        if (input.value.length >= 3) group.classList.remove('has-error');
    };

    if (usernameInput) usernameInput.addEventListener('input', () => handleUsernameInput(usernameInput, usernameGroup, usernameError));
    if (regUsernameInput) regUsernameInput.addEventListener('input', () => handleUsernameInput(regUsernameInput, regUsernameGroup, regUsernameError));

    // --- FORM SUBMISSIONS ---

    // Login
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = loginForm.querySelector('.login-btn');
            const originalContent = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Authenticating...';
            btn.disabled = true;

            const formData = new FormData(loginForm);
            formData.append('action', 'login');

            fetch('auth.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.success) window.location.href = 'logout.php';
                else {
                    usernameGroup.classList.add('has-error');
                    usernameError.textContent = data.message || 'Login failed';
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                }
            })
            .catch(() => {
                alert('Connection error');
                btn.innerHTML = originalContent;
                btn.disabled = false;
            });
        });
    }

    // Register
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = registerForm.querySelector('.login-btn');
            const originalContent = btn.innerHTML;

            const username = regUsernameInput.value;
            if (username.length < 3) {
                regUsernameGroup.classList.add('has-error');
                regUsernameError.textContent = 'Username must be at least 3 characters';
                return;
            }

            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
            btn.disabled = true;

            const formData = new FormData(registerForm);
            formData.append('action', 'register');

            fetch('auth.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Registration successful! Please login.');
                    switchView(loginView);
                    registerForm.reset();
                } else {
                    regUsernameGroup.classList.add('has-error');
                    regUsernameError.textContent = data.message || 'Registration failed';
                }
                btn.innerHTML = originalContent;
                btn.disabled = false;
            })
            .catch(() => {
                alert('Connection error');
                btn.innerHTML = originalContent;
                btn.disabled = false;
            });
        });
    }

    // Reset Password
    if (resetForm) {
        resetForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = document.getElementById('resetEmail').value;
            const btn = resetForm.querySelector('.login-btn');
            const originalContent = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending link...';
            btn.disabled = true;
            setTimeout(() => {
                alert('A password reset link has been sent to: ' + email);
                btn.innerHTML = originalContent;
                btn.disabled = false;
                switchView(loginView);
            }, 1500);
        });
    }
});
