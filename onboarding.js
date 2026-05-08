(function() {
    let currentStep = 1;
    
    function showStep(step) {
        document.querySelectorAll('.onboarding-step').forEach(el => el.classList.remove('active'));
        const target = document.querySelector(`.onboarding-step[data-step="${step}"]`);
        if (!target) return;
        target.classList.add('active');
        currentStep = step;
    }
    
    window.goToStep = function(step) {
        if (step < 1 || step > 2) return;
        
        // Validate current step before proceeding
        if (step === 2 && currentStep === 1) {
            if (!validateStep1()) return;
        }
        
        showStep(step);
        updateProgress(step);
    };
    
    function validateStep1() {
        const yearInput = document.getElementById('vehicle-year');
        const year = yearInput.value.trim();
        
        if (!/^\d{4}$/.test(year) || year < 1900 || year > new Date().getFullYear() + 1) {
            yearInput.focus();
            yearInput.classList.add('error');
            setTimeout(() => yearInput.classList.remove('error'), 2000);
            return false;
        }
        return true;
    }
    
    function updateProgress(step) {
        if (step === 'success') {
            return;
        }

        const progressText = step === 1 ? '50% Complete' : '100% Complete';
        const progressFill = step === 1 ? '50%' : '100%';
        const stepIndicator = `Step ${step} of 2`;
        
        document.querySelectorAll('.step-progress-text').forEach(el => {
            if (el.closest('.onboarding-step').classList.contains('active')) {
                el.textContent = progressText;
            }
        });
        
        document.querySelectorAll('.step-indicator').forEach(el => {
            if (el.closest('.onboarding-step').classList.contains('active')) {
                el.textContent = stepIndicator;
            }
        });
        
        document.querySelectorAll('.step-progress-fill').forEach(el => {
            if (el.closest('.onboarding-step').classList.contains('active')) {
                el.style.width = progressFill;
            }
        });
    }
    
    window.completeOnboarding = function() {
        const formData = new FormData();
        formData.append('csrf_token', document.querySelector('meta[name="csrf-token"]')?.content || '');
        formData.append('vehicle_type', document.querySelector('input[name="vehicle-type"]:checked')?.value || '');
        formData.append('vehicle_year', document.getElementById('vehicle-year')?.value || '');
        formData.append('contact_method', document.querySelector('input[name="contact-method"]:checked')?.value || '');
        
        document.querySelectorAll('input[name="services"]:checked').forEach(cb => {
            formData.append('services[]', cb.value);
        });
        
        fetch('process-onboarding.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (response.redirected) {
                window.location.href = response.url;
            } else if (response.ok) {
                document.querySelectorAll('.onboarding-step').forEach(el => el.classList.remove('active'));
                document.querySelector('.onboarding-step[data-step="success"]').classList.add('active');
            } else {
                return response.text().then(text => {
                    showError(text || 'Error completing profile. Please try again.');
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('An error occurred. Please try again.');
        });
    };
    
    function showError(message) {
        const errorEl = document.getElementById('error-message');
        if (errorEl) {
            const textSpan = errorEl.querySelector('.error-text');
            if (textSpan) {
                textSpan.textContent = message;
            } else {
                errorEl.textContent = message;
            }
            errorEl.style.display = 'flex';
            // Auto-hide after 10 seconds
            setTimeout(() => {
                errorEl.style.display = 'none';
            }, 10000);
        } else {
            console.error('Error element not found:', message);
        }
    }
    
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        showStep(1);
        updateProgress(1);
    });
})();