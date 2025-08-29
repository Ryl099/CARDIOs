<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CardioHealth - Login & Register</title>
    <link rel="stylesheet" href="login_register.css" />

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
</head>
<body>
    <div class="floating-shapes">
        <div class="shape shape1"></div>
        <div class="shape shape2"></div>
        <div class="shape shape3"></div>
        <div class="shape shape4"></div>
    </div>

    <div class="auth-container">
        <div class="header">
            <button class="back-button" onclick="goBack()">
                ←
            </button>
            <h1 id="authTitle">Welcome Back</h1>
            <p id="authSubtitle">Sign in to your CardioHealth account</p>
            <div id="adminIndicator" class="admin-indicator">
                🔐 Admin Portal
            </div>
        </div>

        <div class="auth-body">
            <div id="secretMessage" class="secret-message">
                🔐 Admin mode activated! Use Ctrl+A to toggle admin mode.
            </div>

            <div id="notification" class="notification">
                <span class="notification-icon">✓</span>
                <span id="notification-text">Success!</span>
            </div>

            <div class="form-container">
                <div id="loginForm" class="form-slide">
                    <form id="loginFormElement">
                        <div class="form-group">
                            <label for="loginEmail">Email Address</label>
                            <input type="email" id="loginEmail" name="email" required placeholder="your@email.com">
                        </div>

                        <div class="form-group">
                            <label for="loginPassword">Password</label>
                            <input type="password" id="loginPassword" name="password" required placeholder="Enter your password">
                        </div>

                        <div class="captcha-container">
                            <div class="captcha-display" id="loginCaptcha"></div>
                            <button type="button" class="refresh-captcha" onclick="refreshCaptcha('login')" title="Refresh Captcha">
                                ↻
                            </button>
                            <input type="text" class="captcha-input" placeholder="Enter captcha code" id="loginCaptchaInput" required>
                        </div>

                        <button type="submit" class="auth-button">
                            🔑 <span id="loginBtnText">Sign In to CardioHealth</span>
                            <span class="loading" id="loginLoading">⟳</span>
                        </button>
                    </form>

                    <div class="divider">
                        Don't have an account yet?
                    </div>

                    <div class="toggle-container">
                        <button type="button" class="toggle-btn" onclick="switchToRegister()">
                            ✨ Create New Account
                        </button>
                    </div>
                </div>

                <div id="registerForm" class="form-slide slide-right">
                    <form id="registerFormElement">
                        <div class="form-group">
                            <label for="fullName">Full Name</label>
                            <input type="text" id="fullName" name="fullName" required placeholder="Enter your full name">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="registerEmail">Email Address</label>
                                <input type="email" id="registerEmail" name="email" required placeholder="your@email.com">
                            </div>

                            <div class="form-group" id="contactGroup">
                                <label for="contact">Contact Number</label>
                                <input type="tel" id="contact" name="contact" required placeholder="09XXXXXXXXX">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="registerPassword">Password</label>
                                <input type="password" id="registerPassword" name="password" required placeholder="Minimum 6 characters">
                                <div class="password-strength">
                                    <div class="password-strength-fill" id="passwordStrength"></div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="confirmPassword">Confirm Password</label>
                                <input type="password" id="confirmPassword" name="confirmPassword" required placeholder="Re-enter your password">
                            </div>
                        </div>

                        <div id="adminToggle" class="admin-toggle">
                            <label>
                                <input type="checkbox" id="adminRegister" name="adminRegister" value="true" onchange="toggleAdminMode()">
                                🔐 Register as Admin/Doctor
                            </label>
                        </div>

                        <div class="captcha-container">
                            <div class="captcha-display" id="registerCaptcha"></div>
                            <button type="button" class="refresh-captcha" onclick="refreshCaptcha('register')" title="Refresh Captcha">
                                ↻
                            </button>
                            <input type="text" class="captcha-input" placeholder="Enter captcha code" id="registerCaptchaInput" required>
                        </div>

                        <button type="submit" class="auth-button">
                            🚀 <span id="registerBtnText">Create My Account</span>
                            <span class="loading" id="registerLoading">⟳</span>
                        </button>
                    </form>

                    <div class="divider">
                        Already have an account?
                    </div>

                    <div class="toggle-container">
                        <button type="button" class="toggle-btn" onclick="switchToLogin()">
                            ✨ Sign In Here
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let ctrlPressed = false;
        let adminModeActive = false;
        let adminModeUnlocked = false;
        let currentForm = 'login'; 
        let loginCaptcha = '';
        let registerCaptcha = '';

        function generateCaptcha() {
            const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
            let captcha = '';
            for (let i = 0; i < 6; i++) {
                captcha += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return captcha;
        }

        function refreshCaptcha(form) {
            const newCaptcha = generateCaptcha();
            
            if (form === 'login') {
                loginCaptcha = newCaptcha;
                document.getElementById('loginCaptcha').textContent = newCaptcha;
                document.getElementById('loginCaptchaInput').value = '';
                
                const captchaElement = document.getElementById('loginCaptcha');
                captchaElement.style.transform = 'rotate(360deg) scale(1.1)';
                setTimeout(() => {
                    captchaElement.style.transform = 'rotate(0deg) scale(1)';
                }, 400);
            } else {
                registerCaptcha = newCaptcha;
                document.getElementById('registerCaptcha').textContent = newCaptcha;
                document.getElementById('registerCaptchaInput').value = '';
                
                const captchaElement = document.getElementById('registerCaptcha');
                captchaElement.style.transform = 'rotate(360deg) scale(1.1)';
                setTimeout(() => {
                    captchaElement.style.transform = 'rotate(0deg) scale(1)';
                }, 400);
            }
        }

        function switchToRegister() {
            currentForm = 'register';
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            const title = document.getElementById('authTitle');
            const subtitle = document.getElementById('authSubtitle');
            
            loginForm.classList.add('slide-left');
            registerForm.classList.remove('slide-right');
            
            setTimeout(() => {
                if (!adminModeActive) {
                    title.textContent = 'Join CardioHealth';
                    subtitle.textContent = 'Create your account and start your journey to better heart health';
                }
            }, 300);
            
            document.querySelector('.auth-container').scrollTop = 0;
        }

        function switchToLogin() {
            currentForm = 'login';
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            const title = document.getElementById('authTitle');
            const subtitle = document.getElementById('authSubtitle');
            
            registerForm.classList.add('slide-right');
            loginForm.classList.remove('slide-left');
            
            setTimeout(() => {
                if (!adminModeActive) {
                    title.textContent = 'Welcome Back';
                    subtitle.textContent = 'Sign in to your CardioHealth account';
                }
            }, 300);
            
            if (adminModeActive) {
                adminModeActive = false;
                document.getElementById('adminIndicator').style.display = 'none';
                updateAdminUI();
            }
            
            document.querySelector('.auth-container').scrollTop = 0;
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Control') {
                ctrlPressed = true;
            }
            
            if (ctrlPressed && e.key === 'a' && !e.shiftKey && !e.altKey) {
                e.preventDefault();
                if (currentForm === 'register' && !adminModeUnlocked) {
                    unlockAdminMode();
                } else if (currentForm === 'login') {
                    toggleLoginAdminMode();
                }
            }
        });

        document.addEventListener('keyup', function(e) {
            if (e.key === 'Control') {
                ctrlPressed = false;
            }
        });

        function unlockAdminMode() {
            adminModeUnlocked = true;
            const adminToggle = document.getElementById('adminToggle');
            const secretMessage = document.getElementById('secretMessage');
            
            adminToggle.style.display = 'flex';
            adminToggle.style.opacity = '0';
            adminToggle.style.transform = 'translateY(-20px) scale(0.8)';
            adminToggle.style.transition = 'all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
            
            setTimeout(() => {
                adminToggle.style.opacity = '1';
                adminToggle.style.transform = 'translateY(0) scale(1)';
            }, 100);

            secretMessage.style.display = 'block';
            secretMessage.style.opacity = '0';
            secretMessage.style.transform = 'translateY(-20px)';
            secretMessage.style.transition = 'all 0.4s ease';
            
            setTimeout(() => {
                secretMessage.style.opacity = '1';
                secretMessage.style.transform = 'translateY(0)';
            }, 50);

            setTimeout(() => {
                secretMessage.style.opacity = '0';
                secretMessage.style.transform = 'translateY(-20px)';
                setTimeout(() => {
                    secretMessage.style.display = 'none';
                }, 400);
            }, 3000);
        }

        function toggleLoginAdminMode() {
            adminModeActive = !adminModeActive;
            const adminIndicator = document.getElementById('adminIndicator');
            const secretMessage = document.getElementById('secretMessage');
            
            if (adminModeActive) {
                adminIndicator.style.display = 'inline-block';
                adminIndicator.style.opacity = '0';
                adminIndicator.style.transform = 'translateY(-20px) scale(0.8)';
                adminIndicator.style.transition = 'all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
                
                setTimeout(() => {
                    adminIndicator.style.opacity = '1';
                    adminIndicator.style.transform = 'translateY(0) scale(1)';
                }, 100);

                secretMessage.style.display = 'block';
                secretMessage.style.opacity = '0';
                secretMessage.style.transform = 'translateY(-20px)';
                secretMessage.style.transition = 'all 0.4s ease';
                
                setTimeout(() => {
                    secretMessage.style.opacity = '1';
                    secretMessage.style.transform = 'translateY(0)';
                }, 50);

                setTimeout(() => {
                    secretMessage.style.opacity = '0';
                    secretMessage.style.transform = 'translateY(-20px)';
                    setTimeout(() => {
                        secretMessage.style.display = 'none';
                    }, 400);
                }, 3000);
                
            } else {
                adminIndicator.style.opacity = '0';
                adminIndicator.style.transform = 'translateY(-20px) scale(0.8)';
                setTimeout(() => {
                    adminIndicator.style.display = 'none';
                }, 400);
            }
            
            updateAdminUI();
        }

        function toggleAdminMode() {
            const checkbox = document.getElementById('adminRegister');
            adminModeActive = checkbox.checked;
            
            const indicator = document.getElementById('adminIndicator');
            
            if (adminModeActive) {
                indicator.style.display = 'inline-block';
                indicator.style.opacity = '0';
                indicator.style.transform = 'translateY(-20px) scale(0.8)';
                indicator.style.transition = 'all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
                
                setTimeout(() => {
                    indicator.style.opacity = '1';
                    indicator.style.transform = 'translateY(0) scale(1)';
                }, 100);
            } else {
                indicator.style.opacity = '0';
                indicator.style.transform = 'translateY(-20px) scale(0.8)';
                setTimeout(() => {
                    indicator.style.display = 'none';
                }, 400);
            }
            
            updateAdminUI();
        }

        function updateAdminUI() {
            const title = document.getElementById('authTitle');
            const subtitle = document.getElementById('authSubtitle');
            const loginBtnText = document.getElementById('loginBtnText');
            const registerBtnText = document.getElementById('registerBtnText');
            const contactGroup = document.getElementById('contactGroup');
            const contactInput = document.getElementById('contact');
            
            if (currentForm === 'login') {
                if (adminModeActive) {
                    title.textContent = 'Admin Access';
                    subtitle.textContent = 'Administrative login to CardioHealth system';
                    loginBtnText.textContent = 'Sign In as Admin';
                } else {
                    title.textContent = 'Welcome Back';
                    subtitle.textContent = 'Sign in to your CardioHealth account';
                    loginBtnText.textContent = 'Sign In to CardioHealth';
                }
            } else if (currentForm === 'register') {
                if (adminModeActive) {
                    title.textContent = 'Admin Registration';
                    subtitle.textContent = 'Create administrative access to CardioHealth system';
                    registerBtnText.textContent = 'Create Admin Account';
                    
                    contactGroup.style.opacity = '0.5';
                    contactGroup.style.pointerEvents = 'none';
                    contactInput.required = false;
                    contactInput.value = 'Not Required';
                    contactInput.disabled = true;
                } else {
                    title.textContent = 'Join CardioHealth';
                    subtitle.textContent = 'Create your account and start your journey to better heart health';
                    registerBtnText.textContent = 'Create My Account';
                    
                    contactGroup.style.opacity = '1';
                    contactGroup.style.pointerEvents = 'auto';
                    contactInput.required = true;
                    contactInput.value = '';
                    contactInput.disabled = false;
                }
            }
        }

        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const notificationText = document.getElementById('notification-text');
            const icon = notification.querySelector('.notification-icon');
            
            notification.className = `notification ${type} show`;
            notificationText.textContent = message;
            
            switch(type) {
                case 'success':
                    icon.textContent = '✓';
                    break;
                case 'warning':
                    icon.textContent = '⚠';
                    break;
                case 'error':
                    icon.textContent = '✗';
                    break;
                default:
                    icon.textContent = '✓';
            }

            setTimeout(() => {
                notification.classList.remove('show');
            }, 5000);
        }

        document.getElementById('registerPassword').addEventListener('input', function() {
            const password = this.value;
            const strengthFill = document.getElementById('passwordStrength');
            let strength = 0;
            
            if (password.length >= 6) strength += 25;
            if (password.match(/[a-z]/)) strength += 25;
            if (password.match(/[A-Z]/)) strength += 25;
            if (password.match(/[0-9]/) || password.match(/[^a-zA-Z0-9]/)) strength += 25;
            
            strengthFill.style.width = strength + '%';
            
            if (strength < 50) {
                strengthFill.style.background = '#dc3545';
            } else if (strength < 75) {
                strengthFill.style.background = '#ffc107';
            } else {
                strengthFill.style.background = '#28a745';
            }
        });

        document.getElementById('confirmPassword').addEventListener('input', function() {
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = this.value;
            
            if (confirmPassword && password !== confirmPassword) {
                this.style.borderColor = '#dc3545';
                this.style.boxShadow = '0 0 0 4px rgba(220, 53, 69, 0.25)';
                this.style.background = '#ffebee';
            } else if (confirmPassword && password === confirmPassword) {
                this.style.borderColor = '#28a745';
                this.style.boxShadow = '0 0 0 4px rgba(40, 167, 69, 0.15)';
                this.style.background = '#f8fff8';
            } else {
                this.style.borderColor = '#e9ecef';
                this.style.boxShadow = 'none';
                this.style.background = '#f8f9fa';
            }
        });

        function setupEmailValidation(emailId) {
            document.getElementById(emailId).addEventListener('input', function() {
                const email = this.value;
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                
                if (email && emailRegex.test(email)) {
                    this.style.borderColor = '#28a745';
                    this.style.background = '#f8fff8';
                } else if (email) {
                    this.style.borderColor = '#dc3545';
                    this.style.background = '#ffebee';
                } else {
                    this.style.borderColor = '#e9ecef';
                    this.style.background = '#f8f9fa';
                }
            });
        }

        document.getElementById('contact').addEventListener('input', function() {
            if (this.disabled) return;
            
            const contact = this.value.replace(/\D/g, ''); 
            this.value = contact;
            
            if (contact.length >= 10) {
                this.style.borderColor = '#28a745';
                this.style.background = '#f8fff8';
            } else if (contact.length > 0) {
                this.style.borderColor = '#ffc107';
                this.style.background = '#fff8e1';
            } else {
                this.style.borderColor = '#e9ecef';
                this.style.background = '#f8f9fa';
            }
        });

document.getElementById('loginFormElement').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const email = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value;
    const captchaInput = document.getElementById('loginCaptchaInput').value;
    const loading = document.getElementById('loginLoading');
    const submitButton = this.querySelector('button[type="submit"]');
    const loginBtnText = document.getElementById('loginBtnText');

    if (captchaInput !== loginCaptcha) {
        showNotification('Captcha code is incorrect. Please try again.', 'warning');
        refreshCaptcha('login');
        return;
    }

    loading.classList.add('show');
    submitButton.disabled = true;
    submitButton.style.opacity = '0.7';
    loginBtnText.textContent = adminModeActive ? 'Authenticating Admin...' : 'Signing In...';

    try {
        const response = await fetch('login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                email: email,
                password: password,
                isAdmin: adminModeActive
            })
        });

        const data = await response.json();

        loading.classList.remove('show');
        submitButton.disabled = false;
        submitButton.style.opacity = '1';
        loginBtnText.textContent = adminModeActive ? 'Sign In as Admin' : 'Sign In to CardioHealth';

        if (data.success) {
            showNotification(data.message, 'success');
            
            if (data.user_data) {
                sessionStorage.setItem('user_data', JSON.stringify(data.user_data));
                sessionStorage.setItem('user_type', data.user_type);
            }
            
            setTimeout(() => {
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else if (adminModeActive) {
                    window.location.href = 'admin/admin_dashboard.php';
                } else {
                    window.location.href = 'user/user_dashboard.php';
                }
            }, 1500);
        } else {
            showNotification(data.message || 'Login failed. Please try again.', 'error');
            refreshCaptcha('login');
        }
    } catch (error) {
        console.error('Login error:', error);
        
        loading.classList.remove('show');
        submitButton.disabled = false;
        submitButton.style.opacity = '1';
        loginBtnText.textContent = adminModeActive ? 'Sign In as Admin' : 'Sign In to CardioHealth';
        
        showNotification('Network error. Please check your connection and try again.', 'error');
        refreshCaptcha('login');
    }
});

document.getElementById('registerFormElement').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const fullName = document.getElementById('fullName').value.trim();
    const email = document.getElementById('registerEmail').value.trim();
    const contact = document.getElementById('contact').value.trim();
    const password = document.getElementById('registerPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const captchaInput = document.getElementById('registerCaptchaInput').value;
    const loading = document.getElementById('registerLoading');
    const submitButton = this.querySelector('button[type="submit"]');
    const registerBtnText = document.getElementById('registerBtnText');

    let errors = [];

    if (fullName.length < 2) {
        errors.push('Full name must be at least 2 characters long.');
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        errors.push('Please enter a valid email address.');
    }

    if (!adminModeActive && contact.length < 10) {
        errors.push('Please enter a valid contact number (at least 10 digits).');
    }

    if (password.length < 6) {
        errors.push('Password must be at least 6 characters long.');
    }

    if (password !== confirmPassword) {
        errors.push('Passwords do not match.');
    }

    if (captchaInput !== registerCaptcha) {
        errors.push('Captcha code is incorrect. Please try again.');
    }

    if (errors.length > 0) {
        showNotification(errors.join(' '), 'error');
        refreshCaptcha('register');
        return;
    }

    loading.classList.add('show');
    submitButton.disabled = true;
    submitButton.style.opacity = '0.7';
    registerBtnText.textContent = adminModeActive ? 'Creating Admin Account...' : 'Creating Account...';

    try {
        const response = await fetch('register.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                fullName: fullName,
                email: email,
                contact: adminModeActive ? 'Not Required' : contact,
                password: password,
                confirmPassword: confirmPassword,
                adminRegister: adminModeActive
            })
        });

        const data = await response.json();

        loading.classList.remove('show');
        submitButton.disabled = false;
        submitButton.style.opacity = '1';
        registerBtnText.textContent = adminModeActive ? 'Create Admin Account' : 'Create My Account';

        if (data.success) {
            showNotification(data.message, 'success');
            
            document.getElementById('loginEmail').value = email;
            
            this.reset();
            
            setTimeout(() => {
                switchToLogin();
                if (adminModeActive) {
                    adminModeActive = false;
                    document.getElementById('adminRegister').checked = false;
                    document.getElementById('adminIndicator').style.display = 'none';
                    updateAdminUI();
                }
            }, 2000);
        } else {
            showNotification(data.message || 'Registration failed. Please try again.', 'error');
            refreshCaptcha('register');
        }
    } catch (error) {
        console.error('Registration error:', error);
        
        loading.classList.remove('show');
        submitButton.disabled = false;
        submitButton.style.opacity = '1';
        registerBtnText.textContent = adminModeActive ? 'Create Admin Account' : 'Create My Account';
        
        showNotification('Network error. Please check your connection and try again.', 'error');
        refreshCaptcha('register');
    }
});

        document.querySelectorAll('.form-group input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
                this.parentElement.style.transition = 'transform 0.3s ease';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });

            input.addEventListener('input', function() {
                if (this.value && this.checkValidity()) {
                    this.style.borderColor = '#28a745';
                    this.style.background = '#f8fff8';
                } else if (this.value) {
                    this.style.borderColor = '#ffc107';
                    this.style.background = '#fff8e1';
                } else {
                    this.style.borderColor = '#e9ecef';
                    this.style.background = '#f8f9fa';
                }
            });
        });

        function goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = 'index.html';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            refreshCaptcha('login');
            refreshCaptcha('register');
            
            setupEmailValidation('loginEmail');
            setupEmailValidation('registerEmail');
            
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach(group => {
                group.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(5px)';
                    this.style.transition = 'transform 0.3s ease';
                });

                group.addEventListener('mouseleave', function() {
                    if (!this.querySelector('input:focus')) {
                        this.style.transform = 'translateX(0)';
                    }
                });
            });

            const shapes = document.querySelectorAll('.shape');
            shapes.forEach((shape, index) => {
                shape.addEventListener('mouseenter', function() {
                    this.style.transform = `scale(1.2) rotate(${index * 90}deg)`;
                    this.style.transition = 'transform 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
                });

                shape.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1) rotate(0deg)';
                });
            });

            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('mode') === 'register') {
                switchToRegister();
            }
            if (urlParams.get('activated') === 'true') {
                setTimeout(() => {
                    showNotification('Your account has been activated by the administrator. You can now log in!', 'success');
                }, 1000);
            }
        });

        function adjustContainerHeight() {
            const container = document.querySelector('.auth-container');
            const windowHeight = window.innerHeight;
            
            if (window.innerWidth <= 768) {
                container.style.maxHeight = (windowHeight * 0.95) + 'px';
            }
        }

        window.addEventListener('resize', adjustContainerHeight);
        window.addEventListener('orientationchange', adjustContainerHeight);
        adjustContainerHeight();

        let lastSubmitTime = 0;
        const SUBMIT_COOLDOWN = 3000;

        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const currentTime = Date.now();
                if (currentTime - lastSubmitTime < SUBMIT_COOLDOWN) {
                    e.preventDefault();
                    showNotification('Please wait a moment before submitting again.', 'warning');
                    return;
                }
                lastSubmitTime = currentTime;
            });
        });
    </script>
</body>
</html>