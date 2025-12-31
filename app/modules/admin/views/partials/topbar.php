<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo base_url('admin_dashboard') ?>">Dashboard</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo base_url() ?>" target="_blank">View Site</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo base_url('admin_cms') ?>">Page</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo base_url('admin_post') ?>">Post</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo base_url('admin_custom') ?>">Custom HTML</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo base_url('admin_dashboard/app_settings') ?>">Settings</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo $_SESSION['aUser']->name; ?>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown" style="    margin-left: -79px;">
                        <li><a class="dropdown-item" href="<?php echo base_url('admin_dashboard/profile') ?>">Profile</a></li>
                        <li><a class="dropdown-item" href="<?php echo base_url('admin_dashboard/change_password') ?>">Change Password</a></li>
                        <?php if (isAdmin() || isSuperadmin()) { ?>
                            <li><a class="dropdown-item" href="<?php echo base_url('admin_dashboard/app_settings') ?>">Settings</a></li>
                        <?php } ?>
                        <li><a class="dropdown-item" href="<?php echo base_url('admin/logout') ?>">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<style>
    nav-link {
        color: white !important;
    }
</style>