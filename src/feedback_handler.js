/**
 * Customer Feedback Form Handler
 * Handles AJAX form submission for customer feedback
 */

document.addEventListener('DOMContentLoaded', function() {
    const feedbackForm = document.getElementById('feedbackForm');
    
    if (!feedbackForm) {
        console.warn('Feedback form not found');
        return;
    }

    feedbackForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form elements
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const btnLoader = document.getElementById('btnLoader');
        const feedbackMessage = document.getElementById('feedbackMessage');
        const feedbackAlert = document.getElementById('feedbackAlert');
        const feedbackText = document.getElementById('feedbackText');
        
        // Get form data
        const formData = new FormData(feedbackForm);
        
        // Disable submit button
        submitBtn.disabled = true;
        if (btnText) btnText.style.display = 'none';
        if (btnLoader) btnLoader.style.display = 'inline';
        
        // Hide previous messages
        if (feedbackMessage) feedbackMessage.style.display = 'none';
        
        // Send AJAX request
        fetch('api/submit_feedback.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            // Show message
            if (feedbackMessage && feedbackAlert && feedbackText) {
                feedbackText.textContent = data.message;
                
                if (data.success) {
                    feedbackAlert.style.backgroundColor = '#10b981';
                    feedbackAlert.style.color = '#ffffff';
                    feedbackForm.reset(); // Clear form on success
                } else {
                    feedbackAlert.style.backgroundColor = '#ef4444';
                    feedbackAlert.style.color = '#ffffff';
                    
                    // Show validation errors if any
                    if (data.data && data.data.errors) {
                        feedbackText.innerHTML = data.message + '<br><ul style="margin-top: 0.5rem; padding-left: 1.5rem;">';
                        data.data.errors.forEach(error => {
                            feedbackText.innerHTML += '<li>' + error + '</li>';
                        });
                        feedbackText.innerHTML += '</ul>';
                    }
                }
                
                feedbackMessage.style.display = 'block';
                
                // Scroll to message
                feedbackMessage.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                
                // Auto-hide success message after 5 seconds
                if (data.success) {
                    setTimeout(() => {
                        feedbackMessage.style.display = 'none';
                    }, 5000);
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            
            if (feedbackMessage && feedbackAlert && feedbackText) {
                feedbackText.textContent = 'An error occurred while submitting your feedback. Please try again later.';
                feedbackAlert.style.backgroundColor = '#ef4444';
                feedbackAlert.style.color = '#ffffff';
                feedbackMessage.style.display = 'block';
            }
        })
        .finally(() => {
            // Re-enable submit button
            submitBtn.disabled = false;
            if (btnText) btnText.style.display = 'inline';
            if (btnLoader) btnLoader.style.display = 'none';
        });
    });
});
