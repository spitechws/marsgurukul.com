<nav class="navbar navbar-expand-lg admin-topbar">
    <div class="container-fluid">
        <button class="btn btn-link text-white d-lg-none me-2 sidebar-toggle" type="button" aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>
        <a class="navbar-brand" href="<?php echo base_url('admin_dashboard') ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url() ?>" target="_blank">
                        <i class="bi bi-eye"></i> View Site
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('admin_cms') ?>">
                        <i class="bi bi-file-text"></i> Pages
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('admin_post') ?>">
                        <i class="bi bi-newspaper"></i> Posts
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('admin_custom') ?>">
                        <i class="bi bi-code-slash"></i> Custom HTML
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('admin_dashboard/app_settings') ?>">
                        <i class="bi bi-gear"></i> Settings
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i>
                        <span><?php echo $_SESSION['aUser']->name; ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li>
                            <a class="dropdown-item" href="<?php echo base_url('admin_dashboard/profile') ?>">
                                <i class="bi bi-person"></i> Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="<?php echo base_url('admin_dashboard/change_password') ?>">
                                <i class="bi bi-key"></i> Change Password
                            </a>
                        </li>
                        <?php if (isAdmin() || isSuperadmin()) { ?>
                            <li>
                                <a class="dropdown-item" href="<?php echo base_url('admin_dashboard/app_settings') ?>">
                                    <i class="bi bi-gear"></i> Settings
                                </a>
                            </li>
                        <?php } ?>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="<?php echo base_url('admin/logout') ?>">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
