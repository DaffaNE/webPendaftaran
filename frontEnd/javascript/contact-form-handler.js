// Contact form enhancement script
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.querySelector('form[method="POST"]');
    const submitButton = contactForm?.querySelector('button[type="submit"]');
    
    if (!contactForm || !submitButton) return;
    
    // Form submission handling
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show loading state
        const originalText = submitButton.innerHTML;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengirim...';
        submitButton.disabled = true;
        
        // Prepare form data
        const formData = new FormData(contactForm);
        
        // Submit form
        fetch(contactForm.action || window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(html => {
            // Parse the response to extract messages
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Check for success or error messages
            const successMessage = doc.querySelector('.bg-green-100');
            const errorMessage = doc.querySelector('.bg-red-100');
            
            if (successMessage) {
                // Show success message
                showNotification('success', 'Pesan berhasil dikirim! Tim kami akan segera menghubungi Anda.');
                contactForm.reset();
            } else if (errorMessage) {
                // Show error message
                const errorText = errorMessage.textContent.trim();
                showNotification('error', errorText);
            } else {
                // Reload page to show server response
                window.location.reload();
            }
        })
        .catch(error => {
            showNotification('error', 'Terjadi kesalahan. Silakan coba lagi.');
        })
        .finally(() => {
            // Restore button state
            submitButton.innerHTML = originalText;
            submitButton.disabled = false;
        });
    });
    
    // Enhanced input validation
    const inputs = contactForm.querySelectorAll('input, textarea');
    
    inputs.forEach(input => {
        // Real-time validation
        input.addEventListener('input', function() {
            validateField(this);
        });
        
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        // Special handling for WhatsApp field
        if (input.name === 'whatsapp') {
            input.addEventListener('input', function() {
                formatPhoneNumber(this);
            });
        }
    });
    
    function validateField(field) {
        const value = field.value.trim();
        const name = field.name;
        let isValid = true;
        let message = '';
        
        // Remove existing error styling
        field.classList.remove('border-red-500', 'border-green-500');
        removeFieldError(field);
        
        switch (name) {
            case 'name':
                if (!value) {
                    isValid = false;
                    message = 'Nama harus diisi';
                } else if (value.length < 3) {
                    isValid = false;
                    message = 'Nama minimal 3 karakter';
                } else if (value.length > 100) {
                    isValid = false;
                    message = 'Nama maksimal 100 karakter';
                }
                break;
                
            case 'email':
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!value) {
                    isValid = false;
                    message = 'Email harus diisi';
                } else if (!emailRegex.test(value)) {
                    isValid = false;
                    message = 'Format email tidak valid';
                } else if (value.length > 100) {
                    isValid = false;
                    message = 'Email maksimal 100 karakter';
                }
                break;
                
            case 'whatsapp':
                const phoneRegex = /^[0-9+\-\s()]{10,15}$/;
                if (!value) {
                    isValid = false;
                    message = 'Nomor WhatsApp harus diisi';
                } else if (!phoneRegex.test(value)) {
                    isValid = false;
                    message = 'Format nomor WhatsApp tidak valid';
                }
                break;
                
            case 'question':
                if (!value) {
                    isValid = false;
                    message = 'Pesan harus diisi';
                } else if (value.length < 10) {
                    isValid = false;
                    message = 'Pesan minimal 10 karakter';
                } else if (value.length > 1000) {
                    isValid = false;
                    message = 'Pesan maksimal 1000 karakter';
                }
                break;
        }
        
        if (isValid) {
            field.classList.add('border-green-500');
        } else {
            field.classList.add('border-red-500');
            showFieldError(field, message);
        }
        
        return isValid;
    }
    
    function formatPhoneNumber(field) {
        let value = field.value.replace(/\D/g, '');
        
        // Auto-format Indonesian number
        if (value.startsWith('0')) {
            value = '62' + value.substring(1);
        }
        if (!value.startsWith('62') && value.length > 0) {
            value = '62' + value;
        }
        
        // Update field value
        field.value = value;
    }
    
    function showFieldError(field, message) {
        removeFieldError(field);
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error text-red-600 text-sm mt-1';
        errorDiv.innerHTML = `<i class="fas fa-exclamation-circle mr-1"></i>${message}`;
        
        field.parentNode.appendChild(errorDiv);
    }
    
    function removeFieldError(field) {
        const existingError = field.parentNode.querySelector('.field-error');
        if (existingError) {
            existingError.remove();
        }
    }
    
    function showNotification(type, message) {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification-toast');
        existingNotifications.forEach(notification => notification.remove());
        
        // Create notification
        const notification = document.createElement('div');
        notification.className = `notification-toast fixed top-4 right-4 z-50 max-w-sm w-full p-4 rounded-lg shadow-lg transform transition-all duration-300 translate-x-full ${
            type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
        }`;
        
        notification.innerHTML = `
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
                    <span class="text-sm font-medium">${message}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 300);
            }
        }, 5000);
    }
    
    // Character counter for message field
    const messageField = contactForm.querySelector('textarea[name="question"]');
    if (messageField) {
        const counter = document.createElement('div');
        counter.className = 'text-sm text-gray-500 mt-1 text-right';
        counter.textContent = `0/1000 karakter`;
        messageField.parentNode.appendChild(counter);
        
        messageField.addEventListener('input', function() {
            const length = this.value.length;
            counter.textContent = `${length}/1000 karakter`;
            
            if (length > 1000) {
                counter.className = 'text-sm text-red-500 mt-1 text-right';
            } else if (length > 800) {
                counter.className = 'text-sm text-yellow-500 mt-1 text-right';
            } else {
                counter.className = 'text-sm text-gray-500 mt-1 text-right';
            }
        });
    }
});

// Utility functions for better UX
function addFloatingLabelEffect() {
    const inputGroups = document.querySelectorAll('.group');
    
    inputGroups.forEach(group => {
        const input = group.querySelector('input, textarea');
        const label = group.querySelector('label');
        
        if (!input || !label) return;
        
        function updateLabel() {
            if (input.value.trim() !== '' || input === document.activeElement) {
                label.classList.add('text-blue-600', 'transform', '-translate-y-1');
            } else {
                label.classList.remove('text-blue-600', 'transform', '-translate-y-1');
            }
        }
        
        input.addEventListener('focus', updateLabel);
        input.addEventListener('blur', updateLabel);
        input.addEventListener('input', updateLabel);
        
        // Initial check
        updateLabel();
    });
}

// Initialize floating labels
document.addEventListener('DOMContentLoaded', addFloatingLabelEffect);
