<?php require_once('header-admin.php'); ?>
<!doctype html>
<html lang="en">

<body>
    <?php require_once('topbar.php'); ?>
    <div class="sidebar-backdrop"></div>
    <?php require_once('sidebar.php'); ?>
    <div class="content-wrapper">
        <?php require_once(modulePath('admin') . $view_name); ?>
    </div>
    <?php require_once('footer-admin.php'); ?>
    
    <script>
        // Sidebar toggle for mobile
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.querySelector('.admin-sidebar');
            const sidebarToggle = document.querySelector('.sidebar-toggle');
            const backdrop = document.querySelector('.sidebar-backdrop');
            
            function toggleSidebar() {
                if (window.innerWidth < 992) {
                    sidebar.classList.toggle('show');
                    if (backdrop) {
                        backdrop.classList.toggle('show');
                    }
                }
            }
            
            if (sidebarToggle && sidebar) {
                sidebarToggle.addEventListener('click', toggleSidebar);
            }
            
            // Close sidebar when clicking backdrop
            if (backdrop) {
                backdrop.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    backdrop.classList.remove('show');
                });
            }
            
            // Close sidebar when clicking outside on mobile
            if (sidebar) {
                document.addEventListener('click', function(event) {
                    if (window.innerWidth < 992) {
                        const isClickInsideSidebar = sidebar.contains(event.target);
                        const isClickOnToggler = sidebarToggle && sidebarToggle.contains(event.target);
                        
                        if (!isClickInsideSidebar && !isClickOnToggler && sidebar.classList.contains('show')) {
                            sidebar.classList.remove('show');
                            if (backdrop) {
                                backdrop.classList.remove('show');
                            }
                        }
                    }
                });
            }
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    sidebar.classList.remove('show');
                    if (backdrop) {
                        backdrop.classList.remove('show');
                    }
                }
            });
        });
    </script>
</body>

</html>
