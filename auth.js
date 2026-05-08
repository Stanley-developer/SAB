// Authentication Page JavaScript

// Show specific auth view
function showView(view) {
  document.querySelectorAll('.auth-view').forEach(v => {
    v.classList.remove('active');
  });
  
  const viewElement = document.getElementById(view + '-view');
  if (viewElement) {
    viewElement.classList.add('active');
  }
}

// Toggle password visibility
function togglePassword(inputId, button) {
  const input = document.getElementById(inputId);
  const eyeOpen = button.querySelector('.eye-open');
  const eyeClosed = button.querySelector('.eye-closed');
  
  if (input.type === 'password') {
    input.type = 'text';
    eyeOpen.style.display = 'none';
    eyeClosed.style.display = 'block';
  } else {
    input.type = 'password';
    eyeOpen.style.display = 'block';
    eyeClosed.style.display = 'none';
  }
}

// Handle form submission via AJAX
async function handleFormSubmit(form, action) {
  const formData = new FormData(form);
  formData.append('action', action);
  
  try {
    const response = await fetch('auth-handler.php', {
      method: 'POST',
      body: formData
    });
    
    const data = await response.json();
    
    if (data.success) {
      if (action === 'signin') {
        window.location.href = 'dashboard.php';
      } else if (action === 'signup') {
        window.location.href = data.redirect || 'onboarding.php';
      } else if (action === 'forgot_password') {
        showView('signin');
        showNotification(data.message, 'success');
      }
    } else {
      showNotification(data.message, 'error');
    }
  } catch (error) {
    showNotification('An error occurred. Please try again.', 'error');
  }
}

// Show notification
function showNotification(message, type) {
  const alertDiv = document.createElement('div');
  alertDiv.className = `alert alert-${type === 'error' ? 'danger' : 'success'}`;
  alertDiv.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:8px;">
    ${type === 'error' ? '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>' : '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>'}
  </svg>${message}`;
  
  const activeView = document.querySelector('.auth-view.active');
  const authContent = activeView.querySelector('.auth-content');
  const firstForm = authContent.querySelector('.auth-form');
  
  if (firstForm && firstForm.previousElementSibling?.classList?.contains('alert')) {
    firstForm.previousElementSibling.remove();
  }
  
  firstForm.before(alertDiv);
  
  setTimeout(() => {
    alertDiv.remove();
  }, 5000);
}

// Form submission handlers
document.addEventListener('DOMContentLoaded', function() {
  const signupForm = document.getElementById('signup-form');
  if (signupForm) {
    signupForm.addEventListener('submit', function(e) {
      e.preventDefault();
      handleFormSubmit(this, 'signup');
    });
  }
  
  const signinForm = document.getElementById('signin-form');
  if (signinForm) {
    signinForm.addEventListener('submit', function(e) {
      e.preventDefault();
      handleFormSubmit(this, 'signin');
    });
  }
  
  const forgotForm = document.getElementById('forgot-form');
  if (forgotForm) {
    forgotForm.addEventListener('submit', function(e) {
      e.preventDefault();
      handleFormSubmit(this, 'forgot_password');
    });
  }
  
  const hash = window.location.hash.replace('#', '');
  if (hash && ['signup', 'signin', 'forgot'].includes(hash)) {
    showView(hash);
  }
});

if (window.history.replaceState) {
  window.history.replaceState(null, null, window.location.href);
}