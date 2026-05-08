<?php
require_once __DIR__ . '/init.php';

// Redirect if not logged in
if (!SessionManager::isLoggedIn()) {
    header('Location: auth.php#signin');
    exit;
}

// Check if registration is open
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT `value` FROM site_settings WHERE `key` = 'registration_open' LIMIT 1");
$stmt->execute();
$registrationOpen = $stmt->fetchColumn();
if ($registrationOpen !== '1' && $registrationOpen !== 1 && $registrationOpen !== true) {
    header('Location: auth.php#signin');
    exit;
}

// Ensure CSRF token exists
SessionManager::getCSRFToken();

// Check if user has already completed onboarding (check session and database)
$userId = SessionManager::getUserId();
$needsOnboarding = SessionManager::get('needs_onboarding');

// If session says user doesn't need onboarding, redirect
if ($needsOnboarding === false) {
    header('Location: dashboard.php');
    exit;
}

// Double-check database - if user has profile, they've completed onboarding
$stmt = $db->prepare("SELECT id FROM user_profiles WHERE user_id = ? LIMIT 1");
$stmt->execute([$userId]);
if ($stmt->fetch()) {
    SessionManager::set('needs_onboarding', false);
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?php echo htmlspecialchars(SessionManager::getCSRFToken()); ?>">
  <title>Onboarding - SAB Auto Glass</title>
  <link rel="stylesheet" href="index.css">
  <link rel="stylesheet" href="onboarding.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<style>
    /* ================================
   ONBOARDING PAGE STYLES
   ================================ */

.onboarding-container {
  display: flex;
  min-height: 100vh;
  background-color: #f8fafc;
}

/* Left Panel */
.onboarding-left {
  width: 45%;
  max-width: 520px;
  background: linear-gradient(180deg, #0D1B2A 0%, #1E3A5F 50%, #2563EB 100%);
  position: relative;
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

.onboarding-left-content {
  padding: 40px;
  display: flex;
  flex-direction: column;
  height: 100%;
  position: relative;
  z-index: 1;
}

.onboarding-logo {
  display: flex;
  align-items: center;
  gap: 12px;
  text-decoration: none;
  margin-bottom: 60px;
}

.onboarding-logo svg {
  width: 60px;
  height: 60px;
}

.onboarding-logo-text {
  display: flex;
  flex-direction: column;
}

.onboarding-logo-text .logo-name {
  font-size: 28px;
  font-weight: 800;
  color: #ffffff;
  letter-spacing: 2px;
}

.onboarding-logo-text .logo-tagline {
  font-size: 10px;
  font-weight: 500;
  color: rgba(255, 255, 255, 0.7);
  letter-spacing: 3px;
}

.onboarding-welcome {
  margin-bottom: auto;
}

.onboarding-welcome h1 {
  font-size: 36px;
  font-weight: 700;
  color: #ffffff;
  line-height: 1.2;
  margin-bottom: 20px;
}

.onboarding-welcome p {
  font-size: 15px;
  color: rgba(255, 255, 255, 0.8);
  line-height: 1.7;
}

.onboarding-hero-image {
  position: relative;
  margin: 40px -40px 40px 0;
}

.onboarding-hero-image img {
  width: 100%;
  height: auto;
  object-fit: contain;
}

.onboarding-secure {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 16px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 12px;
  backdrop-filter: blur(10px);
}

.onboarding-secure svg {
  flex-shrink: 0;
  color: #ffffff;
}

.onboarding-secure strong {
  display: block;
  font-size: 14px;
  font-weight: 600;
  color: #ffffff;
  margin-bottom: 4px;
}

.onboarding-secure span {
  font-size: 12px;
  color: rgba(255, 255, 255, 0.7);
  line-height: 1.5;
}

/* Right Panel */
.onboarding-right {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px;
}

.onboarding-step {
  display: none;
  width: 100%;
  max-width: 700px;
  background: #ffffff;
  border-radius: 16px;
  padding: 40px;
  box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
}

.onboarding-step.active {
  display: block;
}

/* Step Header */
.step-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.step-indicator {
  font-size: 14px;
  font-weight: 600;
  color: #1E56DB;
}

.step-progress-text {
  font-size: 14px;
  color: #64748b;
}

.step-progress-bar {
  height: 6px;
  background-color: #e2e8f0;
  border-radius: 3px;
  overflow: hidden;
  margin-bottom: 40px;
}

.step-progress-fill {
  height: 100%;
  background-color: #1E56DB;
  border-radius: 3px;
  transition: width 0.4s ease;
}

/* Step Content */
.step-content {
  margin-bottom: 40px;
}

.step-title {
  font-size: 32px;
  font-weight: 700;
  color: #0D1B2A;
  margin-bottom: 8px;
}

.step-description {
  font-size: 15px;
  color: #64748b;
  margin-bottom: 32px;
}

.step-form {
  display: flex;
  flex-direction: column;
  gap: 32px;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 40px;
}

.form-label {
  display: block;
  font-size: 14px;
  font-weight: 600;
  color: #0D1B2A;
  margin-bottom: 16px;
}

/* Vehicle Options */
.vehicle-options {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.vehicle-option {
  cursor: pointer;
}

.vehicle-option input {
  position: absolute;
  opacity: 0;
  pointer-events: none;
}

.vehicle-option-content {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 16px;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  transition: all 0.2s ease;
}

.vehicle-option input:checked + .vehicle-option-content {
  border-color: #1E56DB;
  background-color: rgba(30, 86, 219, 0.04);
}

.radio-circle {
  width: 20px;
  height: 20px;
  border: 2px solid #cbd5e1;
  border-radius: 50%;
  position: relative;
  flex-shrink: 0;
  transition: all 0.2s ease;
}

.vehicle-option input:checked + .vehicle-option-content .radio-circle {
  border-color: #1E56DB;
}

.vehicle-option input:checked + .vehicle-option-content .radio-circle::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 10px;
  height: 10px;
  background-color: #1E56DB;
  border-radius: 50%;
}

.vehicle-icon {
  width: 40px;
  height: 20px;
  color: #64748b;
}

.vehicle-option input:checked + .vehicle-option-content .vehicle-icon {
  color: #1E56DB;
}

.vehicle-option-content span:last-child {
  font-size: 15px;
  font-weight: 500;
  color: #0D1B2A;
}

/* Year Input */
.input-with-icon {
  position: relative;
}

.input-icon {
  position: absolute;
  left: 14px;
  top: 50%;
  transform: translateY(-50%);
  color: #94a3b8;
  pointer-events: none;
}

.input-with-icon input {
  width: 100%;
  padding: 14px 14px 14px 44px;
  font-size: 15px;
  font-family: inherit;
  color: #0D1B2A;
  background-color: #ffffff;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.input-with-icon input::placeholder {
  color: #94a3b8;
}

.input-with-icon input:focus {
  outline: none;
  border-color: #1E56DB;
  box-shadow: 0 0 0 3px rgba(30, 86, 219, 0.1);
}

.input-hint {
  display: block;
  font-size: 13px;
  color: #94a3b8;
  margin-top: 8px;
}

/* Checkbox Options */
.checkbox-options {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.checkbox-option {
  display: flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
  padding: 14px 16px;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  transition: all 0.2s ease;
}

.checkbox-option:has(input:checked) {
  border-color: #1E56DB;
  background-color: rgba(30, 86, 219, 0.04);
}

.checkbox-option input {
  position: absolute;
  opacity: 0;
  pointer-events: none;
}

.checkbox-box {
  width: 22px;
  height: 22px;
  border: 2px solid #cbd5e1;
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: all 0.2s ease;
}

.checkbox-box svg {
  opacity: 0;
  color: #ffffff;
  transition: opacity 0.2s ease;
}

.checkbox-option input:checked + .checkbox-box {
  background-color: #1E56DB;
  border-color: #1E56DB;
}

.checkbox-option input:checked + .checkbox-box svg {
  opacity: 1;
}

.checkbox-option span:last-child {
  font-size: 15px;
  font-weight: 500;
  color: #0D1B2A;
}

/* Contact Options */
.contact-options {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.contact-option {
  cursor: pointer;
}

.contact-option input {
  position: absolute;
  opacity: 0;
  pointer-events: none;
}

.contact-option-content {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 16px;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  transition: all 0.2s ease;
}

.contact-option input:checked + .contact-option-content {
  border-color: #1E56DB;
  background-color: rgba(30, 86, 219, 0.04);
}

.contact-option input:checked + .contact-option-content .radio-circle {
  border-color: #1E56DB;
}

.contact-option input:checked + .contact-option-content .radio-circle::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 10px;
  height: 10px;
  background-color: #1E56DB;
  border-radius: 50%;
}

.contact-icon {
  color: #64748b;
}

.contact-option input:checked + .contact-option-content .contact-icon {
  color: #1E56DB;
}

.contact-option-content span:last-child {
  font-size: 15px;
  font-weight: 500;
  color: #0D1B2A;
}

/* Step Footer */
.step-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 24px;
  border-top: 1px solid #e2e8f0;
}

.secure-note {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 14px;
  color: #64748b;
}

.secure-note svg {
  color: #1E56DB;
}

.btn-continue,
.btn-complete,
.btn-dashboard {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 14px 28px;
  font-size: 15px;
  font-weight: 600;
}

.btn-back {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 14px 24px;
  font-size: 15px;
  font-weight: 500;
}

  /* Success Screen */
  .onboarding-step.onboarding-success {
    display: none;
  }

  .onboarding-step.onboarding-success.active {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    background-color: #F8FAFC;
    padding: 24px;
    animation: fadeIn 0.4s ease;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .success-card-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
  }

  .success-card {
    background: #FFFFFF;
    border-radius: 18px;
    padding: 48px 36px 40px;
    width: 100%;
    max-width: 360px;
    border: 1px solid #F1F3F5;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
    text-align: center;
    animation: cardFadeIn 0.5s ease;
  }

  @keyframes cardFadeIn {
    from {
      opacity: 0;
      transform: translateY(10px) scale(0.98);
    }
    to {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  .success-icon-area {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 120px;
    height: 120px;
    margin: 0 auto;
  }

  .success-circle {
    width: 90px;
    height: 90px;
    background: rgba(30, 86, 219, 0.08);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 2;
  }

  .success-check {
    color: #1E56DB;
    animation: checkPop 0.4s ease;
  }

  @keyframes checkPop {
    0% {
      transform: scale(0);
      opacity: 0;
    }
    50% {
      transform: scale(1.1);
    }
    100% {
      transform: scale(1);
      opacity: 1;
    }
  }

  .confetti {
    position: absolute;
    width: 6px;
    height: 6px;
    border-radius: 1px;
    z-index: 1;
    animation: float 2s ease-in-out infinite;
  }

  .confetti-1 { background: #1E56DB; top: 10%; left: 20%; animation-delay: 0s; transform: rotate(45deg); }
  .confetti-2 { background: #22C55E; top: 15%; right: 25%; animation-delay: 0.3s; transform: rotate(-30deg); }
  .confetti-3 { background: #F59E0B; top: 30%; left: 10%; animation-delay: 0.6s; transform: rotate(15deg); }
  .confetti-4 { background: #60A5FA; top: 25%; right: 15%; animation-delay: 0.9s; transform: rotate(-45deg); }
  .confetti-5 { background: #1E56DB; bottom: 30%; left: 15%; animation-delay: 1.2s; transform: rotate(60deg); }
  .confetti-6 { background: #22C55E; bottom: 25%; right: 20%; animation-delay: 1.5s; transform: rotate(-15deg); }
  .confetti-7 { background: #F59E0B; bottom: 15%; left: 25%; animation-delay: 1.8s; transform: rotate(30deg); }
  .confetti-8 { background: #60A5FA; bottom: 10%; right: 10%; animation-delay: 2.1s; transform: rotate(75deg); }

  @keyframes float {
    0%, 100% {
      transform: translateY(0) rotate(45deg);
      opacity: 0.8;
    }
    50% {
      transform: translateY(-8px) rotate(45deg);
      opacity: 1;
    }
  }

  .success-title {
    font-size: 36px;
    font-weight: 700;
    color: #0F172A;
    margin: 28px 0 14px 0;
    letter-spacing: -0.03em;
    line-height: 1.1;
    text-align: center;
  }

  .success-description {
    font-size: 15px;
    font-weight: 400;
    color: #64748B;
    line-height: 1.7;
    max-width: 280px;
    text-align: center;
    margin: 14px auto 30px;
  }

  .btn-dashboard {
    width: 100%;
    height: 52px;
    background: #1E56DB;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s ease;
    margin-top: 30px;
  }

  .btn-dashboard:hover {
    background: #1746B5;
    transform: translateY(-1px);
  }

  .btn-dashboard:active {
    transform: scale(0.98);
  }

  /* Responsive Success Screen */
  @media (max-width: 768px) {
    .success-card {
      max-width: calc(100% - 32px);
      padding: 40px 24px 32px;
      border-radius: 16px;
    }

    .success-title {
      font-size: 30px;
    }

    .success-icon-area {
      width: 100px;
      height: 100px;
    }

    .success-circle {
      width: 76px;
      height: 76px;
    }

    .success-check {
      width: 36px;
      height: 36px;
    }
  }

  /* Responsive */
@media (max-width: 1024px) {
  .onboarding-left {
    display: none;
  }
  
  .onboarding-right {
    padding: 24px;
  }
  
  .onboarding-step {
    padding: 32px 24px;
  }
  
  .form-row {
    grid-template-columns: 1fr;
    gap: 32px;
  }
}

@media (max-width: 768px) {
  .onboarding-container {
    min-height: 100dvh;
  }
  
  .onboarding-right {
    padding: 16px;
    align-items: flex-start;
  }
  
  .onboarding-step {
    padding: 24px 20px;
    border-radius: 12px;
    margin-top: 16px;
  }
  
  .step-title {
    font-size: 24px;
  }
  
  .step-progress-bar {
    margin-bottom: 24px;
  }
  
  .step-content {
    margin-bottom: 24px;
  }
  
  .step-footer {
    flex-direction: column;
    gap: 16px;
  }
  
  .secure-note {
    order: 2;
  }
  
  .btn-continue,
  .btn-complete {
    width: 100%;
    justify-content: center;
  }
  
  .step-footer:has(.btn-back) {
    flex-direction: row;
  }
  
  .step-footer:has(.btn-back) .btn-back {
    flex: 1;
  }
  
   .step-footer:has(.btn-back) .btn-complete {
     flex: 2;
     width: auto;
   }
   
   .success-title {
     font-size: 30px;
   }
   
   .success-card {
     max-width: calc(100% - 32px);
     padding: 40px 24px 32px;
   }
   
   .success-circle {
     width: 76px;
     height: 76px;
   }
   
   .success-check {
     width: 36px;
     height: 36px;
   }
 }
</style>
<body>
  <div class="onboarding-container">
    <!-- Left Panel - Welcome -->
    <div class="onboarding-left">
      <div class="onboarding-left-content">
        <a href="index.html" class="onboarding-logo">
          <svg width="80" height="80" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20 40L60 20L100 40V80L60 100L20 80V40Z" stroke="white" stroke-width="3" fill="none"/>
            <path d="M35 50L55 65L85 35" stroke="#1E56DB" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M60 20V45" stroke="white" stroke-width="3"/>
            <path d="M30 55H90" stroke="white" stroke-width="3"/>
          </svg>
          <div class="onboarding-logo-text">
            <span class="logo-name">SAB</span>
            <span class="logo-tagline">AUTO GLASS</span>
          </div>
        </a>
        
        <div class="onboarding-welcome">
          <h1>Welcome to<br>SAB Auto Glass</h1>
          <p>We're excited to have you with us.<br>Help us personalize your experience<br>in just a few quick steps.</p>
        </div>
        
        <div class="onboarding-hero-image">
          <img src="./public/images/hero-car.png" alt="Car with windshield">
        </div>
        
        <div class="onboarding-secure">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            <path d="M9 12l2 2 4-4"/>
          </svg>
          <div>
            <strong>Your information is secure</strong>
            <span>We protect your data and<br>never share it with anyone.</span>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Right Panel - Steps -->
    <div class="onboarding-right">
      <!-- Step 1: Vehicle Info -->
      <div class="onboarding-step active" data-step="1">
        <div class="step-header">
          <span class="step-indicator">Step 1 of 2</span>
          <span class="step-progress-text">50% Complete</span>
        </div>
        <div class="step-progress-bar">
          <div class="step-progress-fill" style="width: 50%"></div>
        </div>
        
        <div class="step-content">
          <h2 class="step-title">Tell Us About Your Vehicle</h2>
          <p class="step-description">This helps us provide better recommendations and services.</p>
          
          <div class="step-form">
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">1. What type of vehicle do you drive?</label>
                <div class="vehicle-options">
                  <label class="vehicle-option">
                    <input type="radio" name="vehicle-type" value="sedan" checked>
                    <span class="vehicle-option-content">
                      <span class="radio-circle"></span>
                      <svg class="vehicle-icon" viewBox="0 0 48 24" fill="none">
                        <path d="M8 16h32M12 12h24l4 4H8l4-4zM16 12V8h16v4M12 16v2h4v-2M32 16v2h4v-2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
                      <span>Sedan</span>
                    </span>
                  </label>
                  <label class="vehicle-option">
                    <input type="radio" name="vehicle-type" value="suv">
                    <span class="vehicle-option-content">
                      <span class="radio-circle"></span>
                      <svg class="vehicle-icon" viewBox="0 0 48 24" fill="none">
                        <path d="M6 16h36M10 12h28l4 4H6l4-4zM14 12V6h20v6M10 16v2h6v-2M32 16v2h6v-2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
                      <span>SUV</span>
                    </span>
                  </label>
                  <label class="vehicle-option">
                    <input type="radio" name="vehicle-type" value="truck">
                    <span class="vehicle-option-content">
                      <span class="radio-circle"></span>
                      <svg class="vehicle-icon" viewBox="0 0 48 24" fill="none">
                        <path d="M4 16h40M8 12h20v-6H8v6zM28 12h12l4 4H28v-4zM8 16v2h6v-2M34 16v2h6v-2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
                      <span>Truck</span>
                    </span>
                  </label>
                  <label class="vehicle-option">
                    <input type="radio" name="vehicle-type" value="van">
                    <span class="vehicle-option-content">
                      <span class="radio-circle"></span>
                      <svg class="vehicle-icon" viewBox="0 0 48 24" fill="none">
                        <path d="M4 16h40M8 12h24l8 4H4l4-4zM8 12V6h24v6M8 16v2h6v-2M34 16v2h6v-2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
                      <span>Van</span>
                    </span>
                  </label>
                </div>
              </div>
              
              <div class="form-group">
                <label class="form-label">2. Vehicle Year</label>
                <div class="input-with-icon">
                  <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                  </svg>
                  <input type="text" id="vehicle-year" placeholder="e.g., 2022" maxlength="4">
                </div>
                <span class="input-hint">Please enter the year of your vehicle.</span>
              </div>
            </div>
          </div>
        </div>
        
        <div class="step-footer">
          <div class="secure-note">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
              <path d="M9 12l2 2 4-4"/>
            </svg>
            <span>Your information is secure</span>
          </div>
          <button class="btn btn-primary btn-continue" onclick="goToStep(2)">
            Continue
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
          </button>
        </div>
      </div>
      
      <!-- Step 2: Services & Contact -->
      <div class="onboarding-step" data-step="2">
        <div class="step-header">
          <span class="step-indicator">Step 2 of 2</span>
          <span class="step-progress-text">100% Complete</span>
        </div>
        <div class="step-progress-bar">
          <div class="step-progress-fill" style="width: 100%"></div>
        </div>
        
        <div class="step-content">
            <div id="error-message" class="alert alert-danger" style="display:none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span class="error-text"></span>
            </div>
            <h2 class="step-title">Almost There!</h2>
            <p class="step-description">Just a few more details to personalize your experience.</p>
          
          <div class="step-form">
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">3. What services are you interested in?</label>
                <div class="checkbox-options">
                  <label class="checkbox-option">
                    <input type="checkbox" name="services" value="windshield-replacement" checked>
                    <span class="checkbox-box">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path d="M20 6L9 17l-5-5"/>
                      </svg>
                    </span>
                    <span>Windshield Replacement</span>
                  </label>
                  <label class="checkbox-option">
                    <input type="checkbox" name="services" value="window-replacement" checked>
                    <span class="checkbox-box">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path d="M20 6L9 17l-5-5"/>
                      </svg>
                    </span>
                    <span>Window Replacement</span>
                  </label>
                  <label class="checkbox-option">
                    <input type="checkbox" name="services" value="chip-repair" checked>
                    <span class="checkbox-box">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path d="M20 6L9 17l-5-5"/>
                      </svg>
                    </span>
                    <span>Chip Repair</span>
                  </label>
                </div>
              </div>
              
              <div class="form-group">
                <label class="form-label">4. Preferred contact method</label>
                <div class="contact-options">
                  <label class="contact-option">
                    <input type="radio" name="contact-method" value="email" checked>
                    <span class="contact-option-content">
                      <span class="radio-circle"></span>
                      <svg class="contact-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                      </svg>
                      <span>Email</span>
                    </span>
                  </label>
                  <label class="contact-option">
                    <input type="radio" name="contact-method" value="phone">
                    <span class="contact-option-content">
                      <span class="radio-circle"></span>
                      <svg class="contact-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                      </svg>
                      <span>Phone</span>
                    </span>
                  </label>
                  <label class="contact-option">
                    <input type="radio" name="contact-method" value="text">
                    <span class="contact-option-content">
                      <span class="radio-circle"></span>
                      <svg class="contact-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                      </svg>
                      <span>Text Message</span>
                    </span>
                  </label>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="step-footer">
          <button class="btn btn-outline btn-back" onclick="goToStep(1)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Back
          </button>
          <button class="btn btn-primary btn-complete" onclick="completeOnboarding()">
            Complete Profile
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20 6L9 17l-5-5"/>
            </svg>
          </button>
        </div>
      </div>
      
      <!-- Success Screen -->
      <div class="onboarding-step onboarding-success" data-step="success">
        <div class="success-card-wrapper">
          <div class="success-card">
            <!-- Icon Area -->
            <div class="success-icon-area">
              <div class="success-circle">
                <svg class="success-check" width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20 6L9 17l-5-5"/>
                </svg>
              </div>
              <!-- Confetti -->
              <span class="confetti confetti-1" style="top: 10%; left: 20%;"></span>
              <span class="confetti confetti-2" style="top: 15%; right: 25%;"></span>
              <span class="confetti confetti-3" style="top: 30%; left: 10%;"></span>
              <span class="confetti confetti-4" style="top: 25%; right: 15%;"></span>
              <span class="confetti confetti-5" style="bottom: 30%; left: 15%;"></span>
              <span class="confetti confetti-6" style="bottom: 25%; right: 20%;"></span>
              <span class="confetti confetti-7" style="bottom: 15%; left: 25%;"></span>
              <span class="confetti confetti-8" style="bottom: 10%; right: 10%;"></span>
            </div>
            
            <h2 class="success-title">You're All Set!</h2>
            <p class="success-description">Thank you for completing your profile.<br>We'll use this information to serve you better.</p>
            
            <a href="index.html" class="btn btn-dashboard">Go to Dashboard</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <script src="onboarding.js"></script>
</body>
</html>