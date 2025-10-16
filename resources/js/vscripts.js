        // DOM Elements
        const darkModeToggle = document.getElementById('dark-mode-toggle');
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const mainContent = document.getElementById('main-content');
        const userMenuButton = document.getElementById('user-menu-button');
        const userDropdown = document.getElementById('user-dropdown');
        const logoutButton = document.getElementById('logout-button');
        const logoutModal = document.getElementById('logout-modal');
        const cancelLogout = document.getElementById('cancel-logout');
        const confirmLogout = document.getElementById('confirm-logout');
        const toast = document.getElementById('toast');
        const mobileOverlay = document.getElementById('mobile-overlay');

        // Dark Mode Toggle
        darkModeToggle.addEventListener('change', function() {
            document.body.classList.toggle('dark-mode');
            // Save preference to localStorage
            if (document.body.classList.contains('dark-mode')) {
                localStorage.setItem('darkMode', 'enabled');
            } else {
                localStorage.setItem('darkMode', 'disabled');
            }
        });

        // Check for saved dark mode preference
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.body.classList.add('dark-mode');
            darkModeToggle.checked = true;
        }

        // Mobile Menu Toggle
        mobileMenuButton.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            mobileOverlay.classList.toggle('show');
        });

        // Close sidebar when clicking on overlay
        mobileOverlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            mobileOverlay.classList.remove('show');
        });

        // Sidebar Toggle (Collapse/Expand)
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('collapsed');
            
            // Change icon based on state
            const icon = sidebarToggle.querySelector('i');
            if (sidebar.classList.contains('collapsed')) {
                icon.classList.remove('fa-chevron-left');
                icon.classList.add('fa-chevron-right');
            } else {
                icon.classList.remove('fa-chevron-right');
                icon.classList.add('fa-chevron-left');
            }
        });

        // User Dropdown Toggle
        userMenuButton.addEventListener('click', function() {
            userDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!userMenuButton.contains(event.target) && !userDropdown.contains(event.target)) {
                userDropdown.classList.remove('show');
            }
        });

        // Simplified Logout Process
        logoutButton.addEventListener('click', function() {
            logoutModal.classList.add('show');
        });

        cancelLogout.addEventListener('click', function() {
            logoutModal.classList.remove('show');
        });

        confirmLogout.addEventListener('click', function() {
            logoutModal.classList.remove('show');
            
            // Show toast notification
            toast.classList.remove('hidden');
            toast.classList.add('show');
            
            // Reset progress bar animation
            const progressBar = toast.querySelector('.toast-progress');
            progressBar.style.animation = 'none';
            void progressBar.offsetWidth; // Trigger reflow
            progressBar.style.animation = 'progress 3s linear';
            
            // Perform logout - simplified approach
            setTimeout(function() {
                // Create a form to submit logout request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('logout') }}";
                
                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = "{{ csrf_token() }}";
                form.appendChild(csrfToken);
                
                // Submit the form
                document.body.appendChild(form);
                form.submit();
            }, 1500);
        });

        // Close toast
        const toastClose = toast.querySelector('.toast-close');
        toastClose.addEventListener('click', function() {
            toast.classList.remove('show');
            setTimeout(function() {
                toast.classList.add('hidden');
            }, 300);
        });