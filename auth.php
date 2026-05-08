<?php
require_once __DIR__ . '/config/sessions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Authentication - SAB Auto Glass</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="index.css">
  <link rel="stylesheet" href="auth.css">
  <style>
    .alert {
      display: flex;
      align-items: center;
      padding: 12px 16px;
      border-radius: var(--radius-md);
      margin-bottom: 16px;
      font-size: 14px;
      font-weight: 500;
    }
    .alert-danger {
      background-color: #FEF2F2;
      color: #DC2626;
      border: 1px solid #FECACA;
    }
    .alert-success {
      background-color: #F0FDF4;
      color: #16A34A;
      border: 1px solid #BBF7D0;
    }
    .alert svg {
      flex-shrink: 0;
    }
  </style>
</head>
<body class="auth-body">
  
  <!-- Sign Up View -->
  <div class="auth-view auth-signup active" id="signup-view">
    <div class="auth-container">
      <div class="auth-content">
        <!-- Logo -->
        <a href="index.html" class="auth-logo">
          <img src="logo.jpeg" alt="SAB Auto Glass" class="logo-image">
        </a>

        <!-- Heading -->
        <div class="auth-header">
          <h1 class="auth-title">Create Your <span class="text-primary">Account</span></h1>
          <div class="auth-divider"></div>
          <p class="auth-subtitle">Join SAB Auto Glass for a safer drive and premium service.</p>
        </div>

        <!-- Sign Up Form -->
        <form class="auth-form" id="signup-form" action="auth-handler.php" method="POST">
          <input type="hidden" name="action" value="signup">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(SessionManager::getCSRFToken()); ?>">
           <div class="auth-input-group">
             <span class="auth-input-icon">
               <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                 <circle cx="12" cy="8" r="4"/>
                 <path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
               </svg>
             </span>
             <input type="text" name="full_name" placeholder="Full Name" required>
           </div>

          <div class="auth-input-group">
            <span class="auth-input-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="M22 6l-10 7L2 6"/>
              </svg>
            </span>
            <input type="email" name="email" placeholder="Email Address" required>
          </div>

          <div class="auth-input-group">
            <span class="auth-input-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
              </svg>
            </span>
            <input type="tel" name="phone" placeholder="Phone Number" required>
          </div>

          <div class="auth-input-group">
            <span class="auth-input-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
            </span>
            <input type="password" name="password" placeholder="Password" required id="signup-password">
            <button type="button" class="auth-password-toggle" onclick="togglePassword('signup-password', this)">
              <svg class="eye-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
              <svg class="eye-closed" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none;">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                <line x1="1" y1="1" x2="23" y2="23"/>
              </svg>
            </button>
          </div>

          <div class="auth-input-group">
            <span class="auth-input-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                <circle cx="12" cy="16" r="1"/>
              </svg>
            </span>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required id="signup-confirm-password">
            <button type="button" class="auth-password-toggle" onclick="togglePassword('signup-confirm-password', this)">
              <svg class="eye-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
              <svg class="eye-closed" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none;">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                <line x1="1" y1="1" x2="23" y2="23"/>
              </svg>
            </button>
          </div>

          <label class="auth-checkbox">
            <input type="checkbox" required>
            <span class="checkmark"></span>
            <span class="checkbox-text">I agree to the <a href="#" class="text-primary">Terms of Service</a> and <a href="#" class="text-primary">Privacy Policy</a></span>
          </label>

          <button type="submit" class="btn btn-primary btn-full">Create Account</button>
        </form>

        <!-- Social Login -->
        <div class="auth-social">
          <div class="auth-social-divider">
            <span>Or sign up with</span>
          </div>
          <div class="auth-social-buttons">
            <button type="button" class="auth-social-btn">
              <svg width="20" height="20" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
              </svg>
            </button>
            <button type="button" class="auth-social-btn">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="#1877F2">
                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- Switch to Login -->
        <p class="auth-switch">
          Already have an account? <a href="#" class="text-primary" onclick="showView('signin')">Sign in</a>
        </p>
      </div>

      <!-- Background Image -->
      <div class="auth-bg-image signup-bg">
        <img src="./public/images/hero-car.png" alt="Car">
      </div>
    </div>
  </div>

  <!-- Sign In View -->
  <div class="auth-view auth-signin" id="signin-view">
    <div class="auth-container signin-container">
      <!-- Dark Panel with Image -->
      <div class="signin-panel">
        <a href="index.html" class="auth-logo auth-logo-light">
          <img src="logo.jpeg" alt="SAB Auto Glass" class="logo-image">
        </a>

        <div class="signin-panel-image">
          <img src="./public/images/hero-car.png" alt="Car with cracked windshield">
        </div>
      </div>

      <!-- Sign In Form -->
      <div class="auth-content signin-content">
        <div class="auth-header">
          <h1 class="auth-title">Welcome <span class="text-primary">Back!</span></h1>
          <div class="auth-divider"></div>
          <p class="auth-subtitle">Sign in to manage your appointments and view your services.</p>
        </div>

<form class="auth-form" id="signin-form" action="auth-handler.php" method="POST">
          <input type="hidden" name="action" value="signin">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(SessionManager::getCSRFToken()); ?>">
           <div class="auth-input-group">
            <span class="auth-input-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="M22 6l-10 7L2 6"/>
              </svg>
            </span>
            <input type="email" name="email" placeholder="Email Address" required>
          </div>

          <div class="auth-input-group">
            <span class="auth-input-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
            </span>
            <input type="password" name="password" placeholder="Password" required id="signin-password">
            <button type="button" class="auth-password-toggle" onclick="togglePassword('signin-password', this)">
              <svg class="eye-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
              <svg class="eye-closed" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none;">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                <line x1="1" y1="1" x2="23" y2="23"/>
              </svg>
            </button>
          </div>

          <div class="auth-options">
            <label class="auth-checkbox">
              <input type="checkbox">
              <span class="checkmark"></span>
              <span class="checkbox-text">Remember me</span>
            </label>
            <a href="#" class="text-primary forgot-link" onclick="showView('forgot')">Forgot Password?</a>
          </div>

          <button type="submit" class="btn btn-primary btn-full">Sign In</button>
        </form>

        <!-- Social Login -->
        <div class="auth-social">
          <div class="auth-social-divider">
            <span>Or sign in with</span>
          </div>
          <div class="auth-social-buttons">
            <button type="button" class="auth-social-btn">
              <svg width="20" height="20" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
              </svg>
            </button>
            <button type="button" class="auth-social-btn">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="#1877F2">
                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- Switch to Sign Up -->
        <p class="auth-switch">
          Don&apos;t have an account? <a href="#" class="text-primary" onclick="showView('signup')">Sign up</a>
        </p>
      </div>
    </div>
  </div>

  <!-- Forgot Password View -->
  <div class="auth-view auth-forgot" id="forgot-view">
    <div class="auth-container">
      <div class="auth-content forgot-content">
        <!-- Logo -->
        <a href="index.html" class="auth-logo">
          <img src="logo.jpeg" alt="SAB Auto Glass" class="logo-image">
        </a>

        <!-- Lock Icon -->
        <div class="forgot-icon">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>
        </div>

        <!-- Heading -->
        <div class="auth-header">
          <h1 class="auth-title">Forgot <span class="text-primary">Password?</span></h1>
          <p class="auth-subtitle">No worries! Enter your email address and we&apos;ll send you a link to reset your password.</p>
        </div>

        <!-- Forgot Password Form -->
<form class="auth-form" id="forgot-form" action="auth-handler.php" method="POST">
          <input type="hidden" name="action" value="forgot_password">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(SessionManager::getCSRFToken()); ?>">
           <div class="auth-input-group">
            <span class="auth-input-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="M22 6l-10 7L2 6"/>
              </svg>
            </span>
            <input type="email" name="email" placeholder="Email Address" required>
          </div>

          <button type="submit" class="btn btn-primary btn-full">Send Reset Link</button>
        </form>

        <!-- Switch to Login -->
        <p class="auth-switch">
          Remember your password? <a href="#" class="text-primary" onclick="showView('signin')">Sign in</a>
        </p>
      </div>

      <!-- Background Design -->
      <div class="auth-bg-design forgot-bg">
        <div class="forgot-bg-shape"></div>
        <img src="./public/images/hero-car.png" alt="Car" class="forgot-bg-car">
      </div>
    </div>
  </div>

  <script src="auth.js"></script>
</body>
</html>
