/**
 * AJAX Authentication Utilities
 * Shared JavaScript functions for authentication forms
 */

class AuthManager {
    constructor() {
        this.apiBase = 'api/auth/';
    }

    /**
     * Show alert message
     * @param {string} message - Alert message
     * @param {string} type - Alert type ('error' or 'success')
     * @param {string} containerId - Container element ID
     */
    showAlert(message, type = 'error', containerId = 'alert-container') {
        const container = document.getElementById(containerId);
        if (!container) return;

        container.innerHTML = `
            <div class="p-4 rounded ${type === 'error' ? 'bg-red-100 border border-red-400 text-red-700' : 'bg-green-100 border border-green-400 text-green-700'}">
                ${message}
            </div>
        `;
        container.scrollIntoView({ behavior: 'smooth' });
    }

    /**
     * Show loading state for button
     * @param {string} buttonId - Button element ID
     * @param {string} textId - Text element ID
     * @param {string} loadingId - Loading element ID
     */
    showLoading(buttonId, textId, loadingId) {
        const button = document.getElementById(buttonId);
        const text = document.getElementById(textId);
        const loading = document.getElementById(loadingId);

        if (button) button.disabled = true;
        if (text) text.classList.add('hidden');
        if (loading) loading.classList.remove('hidden');
    }

    /**
     * Hide loading state for button
     * @param {string} buttonId - Button element ID
     * @param {string} textId - Text element ID
     * @param {string} loadingId - Loading element ID
     */
    hideLoading(buttonId, textId, loadingId) {
        const button = document.getElementById(buttonId);
        const text = document.getElementById(textId);
        const loading = document.getElementById(loadingId);

        if (button) button.disabled = false;
        if (text) text.classList.remove('hidden');
        if (loading) loading.classList.add('hidden');
    }

    /**
     * Make AJAX request
     * @param {string} endpoint - API endpoint
     * @param {object} data - Request data
     * @returns {Promise<object>} Response data
     */
    async makeRequest(endpoint, data) {
        try {
            const response = await fetch(this.apiBase + endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            console.error('AJAX request error:', error);
            throw error;
        }
    }

    /**
     * Handle login
     * @param {object} credentials - Login credentials
     * @returns {Promise<object>} Login result
     */
    async login(credentials) {
        return await this.makeRequest('login.php', credentials);
    }

    /**
     * Handle registration
     * @param {object} userData - User registration data
     * @returns {Promise<object>} Registration result
     */
    async register(userData) {
        return await this.makeRequest('register.php', userData);
    }

    /**
     * Handle logout
     * @returns {Promise<object>} Logout result
     */
    async logout() {
        return await this.makeRequest('logout.php', {});
    }

    /**
     * Check password strength
     * @param {string} password - Password to check
     * @returns {object} Strength check result
     */
    checkPasswordStrength(password) {
        const requirements = [];
        
        if (password.length < 8) {
            requirements.push('at least 8 characters');
        }
        if (!/[A-Z]/.test(password)) {
            requirements.push('one uppercase letter');
        }
        if (!/[a-z]/.test(password)) {
            requirements.push('one lowercase letter');
        }
        if (!/[0-9]/.test(password)) {
            requirements.push('one number');
        }
        if (!/[^A-Za-z0-9]/.test(password)) {
            requirements.push('one special character');
        }
        
        return {
            valid: requirements.length === 0,
            requirements: requirements,
            message: requirements.length === 0 ? 
                'Password meets all requirements' : 
                `Password needs: ${requirements.join(', ')}`
        };
    }

    /**
     * Check if passwords match
     * @param {string} password - Original password
     * @param {string} confirmPassword - Confirmation password
     * @returns {object} Match check result
     */
    checkPasswordMatch(password, confirmPassword) {
        if (!confirmPassword) {
            return { valid: true, message: '' };
        }
        
        if (password !== confirmPassword) {
            return { valid: false, message: 'Passwords do not match' };
        }
        
        return { valid: true, message: 'Passwords match' };
    }

    /**
     * Validate email format
     * @param {string} email - Email to validate
     * @returns {boolean} Is valid email
     */
    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    /**
     * Sanitize input string
     * @param {string} input - Input to sanitize
     * @returns {string} Sanitized input
     */
    sanitizeInput(input) {
        return input.trim();
    }

    /**
     * Redirect to URL
     * @param {string} url - URL to redirect to
     * @param {number} delay - Delay in milliseconds
     */
    redirect(url, delay = 0) {
        if (delay > 0) {
            setTimeout(() => {
                window.location.href = url;
            }, delay);
        } else {
            window.location.href = url;
        }
    }

    /**
     * Get URL parameter
     * @param {string} name - Parameter name
     * @returns {string|null} Parameter value
     */
    getUrlParameter(name) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
    }

    /**
     * Clear form data
     * @param {string} formId - Form element ID
     */
    clearForm(formId) {
        const form = document.getElementById(formId);
        if (form) {
            form.reset();
        }
    }

    /**
     * Set up real-time password validation
     * @param {string} passwordId - Password input ID
     * @param {string} confirmPasswordId - Confirm password input ID
     * @param {string} strengthId - Password strength display ID
     * @param {string} matchId - Password match display ID
     */
    setupPasswordValidation(passwordId, confirmPasswordId, strengthId, matchId) {
        const passwordInput = document.getElementById(passwordId);
        const confirmPasswordInput = document.getElementById(confirmPasswordId);
        const strengthDisplay = document.getElementById(strengthId);
        const matchDisplay = document.getElementById(matchId);

        if (passwordInput) {
            passwordInput.addEventListener('input', () => {
                const password = passwordInput.value;
                const strength = this.checkPasswordStrength(password);
                
                if (strengthDisplay) {
                    strengthDisplay.innerHTML = strength.valid ? 
                        '<span class="text-green-600">✓ Password meets all requirements</span>' :
                        `<span class="text-red-600">Password needs: ${strength.requirements.join(', ')}</span>`;
                }
                
                if (confirmPasswordInput && confirmPasswordInput.value) {
                    const match = this.checkPasswordMatch(password, confirmPasswordInput.value);
                    if (matchDisplay) {
                        matchDisplay.innerHTML = match.valid ? 
                            '<span class="text-green-600">✓ Passwords match</span>' :
                            '<span class="text-red-600">Passwords do not match</span>';
                    }
                }
            });
        }

        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', () => {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                const match = this.checkPasswordMatch(password, confirmPassword);
                
                if (matchDisplay) {
                    matchDisplay.innerHTML = match.valid ? 
                        '<span class="text-green-600">✓ Passwords match</span>' :
                        '<span class="text-red-600">Passwords do not match</span>';
                }
            });
        }
    }
}

// Create global instance
window.authManager = new AuthManager();
