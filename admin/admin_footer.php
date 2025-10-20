            </div> <!-- End admin-content -->
        </div> <!-- End admin-main -->
    </div> <!-- End admin-container -->
    
    <!-- Mobile Overlay -->
    <div class="admin-overlay" id="adminOverlay" onclick="closeSidebar()"></div>
    
    <style>
        /* Force SweetAlert2 buttons to be visible */
        .swal2-popup .swal2-actions {
            display: flex !important;
            justify-content: center !important;
            gap: 10px !important;
            margin-top: 20px !important;
        }
        
        .swal2-popup .swal2-confirm,
        .swal2-popup .swal2-cancel {
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
            margin: 0 5px !important;
            padding: 10px 20px !important;
            border: none !important;
            border-radius: 4px !important;
            font-size: 14px !important;
            font-weight: 500 !important;
            cursor: pointer !important;
        }
        
        .swal2-popup .swal2-confirm {
            background-color: #EF4444 !important;
            color: white !important;
        }
        
        .swal2-popup .swal2-cancel {
            background-color: #6B7280 !important;
            color: white !important;
        }
        
        .swal2-popup .swal2-confirm:hover,
        .swal2-popup .swal2-cancel:hover {
            opacity: 0.9 !important;
        }
        
        /* Mobile Responsive Styles for SweetAlert2 */
        @media (max-width: 768px) {
            .swal2-popup {
                width: 90% !important;
                max-width: 400px !important;
                margin: 0 auto !important;
            }
            
            .swal2-popup .swal2-title {
                font-size: 18px !important;
            }
            
            .swal2-popup .swal2-content {
                font-size: 14px !important;
            }
            
            .swal2-popup .swal2-actions {
                flex-direction: column !important;
                gap: 10px !important;
            }
            
            .swal2-popup .swal2-confirm,
            .swal2-popup .swal2-cancel {
                width: 100% !important;
                margin: 0 !important;
                padding: 12px 20px !important;
                font-size: 14px !important;
            }
        }
        
        @media (max-width: 480px) {
            .swal2-popup {
                width: 95% !important;
                max-width: 350px !important;
            }
            
            .swal2-popup .swal2-title {
                font-size: 16px !important;
            }
            
            .swal2-popup .swal2-content {
                font-size: 13px !important;
            }
            
            .swal2-popup .swal2-confirm,
            .swal2-popup .swal2-cancel {
                padding: 10px 16px !important;
                font-size: 13px !important;
            }
        }
    </style>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminOverlay');
            const toggle = document.querySelector('.admin-mobile-toggle');
            
            // Only handle mobile sidebar toggle on smaller screens
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('open');
                
                // Update button state
                if (sidebar.classList.contains('open')) {
                    toggle.classList.remove('pulse');
                    // Main toggle button will fade out via CSS
                } else {
                    // Add pulse animation when sidebar is closed
                    setTimeout(() => {
                        toggle.classList.add('pulse');
                    }, 300);
                }
            }
        }
        
        function closeSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminOverlay');
            const toggle = document.querySelector('.admin-mobile-toggle');
            
            // Only handle mobile sidebar close on smaller screens
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('open');
                overlay.classList.remove('open');
                
                // Add pulse animation when sidebar is closed
                setTimeout(() => {
                    toggle.classList.add('pulse');
                }, 300);
            }
        }
        
        // Logout confirmation with SweetAlert2
        function confirmLogout() {
            Swal.fire({
                title: 'Are you sure?',
                text: "You will be logged out of the system.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Yes, logout!',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                focusConfirm: false,
                focusCancel: false,
                allowOutsideClick: true,
                allowEscapeKey: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Logging out...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Perform logout
                    fetch('../api/auth/logout.php', {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Logged out!',
                                text: data.message,
                                timer: 1500,
                                timerProgressBar: true,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = data.redirect;
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message,
                                confirmButtonColor: '#EF4444'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Logout error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Connection Error',
                            text: 'An error occurred during logout. Please try again.',
                            confirmButtonColor: '#EF4444'
                        });
                    });
                }
            });
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('adminSidebar');
            const toggle = document.querySelector('.admin-mobile-toggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                !toggle.contains(event.target) && 
                sidebar.classList.contains('open')) {
                closeSidebar();
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });
        
        // Initialize mobile toggle button
        document.addEventListener('DOMContentLoaded', function() {
            const toggle = document.querySelector('.admin-mobile-toggle');
            const sidebar = document.getElementById('adminSidebar');
            
            // Add pulse animation on mobile when sidebar is closed
            if (window.innerWidth <= 768 && !sidebar.classList.contains('open')) {
                toggle.classList.add('pulse');
            }
        });
    </script>
</body>
</html>
