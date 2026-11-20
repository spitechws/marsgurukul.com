<?php
// ---------- Topbar helpers ----------
$tbUserName  = isset($_SESSION['aUser']->name) ? $_SESSION['aUser']->name : 'Admin';
$tbUserInitial = strtoupper(substr(trim($tbUserName), 0, 1));
$tbUserRole  = 'Administrator';
if (function_exists('isSuperadmin') && isSuperadmin()) { $tbUserRole = 'Super Admin'; }
elseif (function_exists('isAdmin') && isAdmin()) { $tbUserRole = 'Admin'; }

// Current controller detection for active nav state
$cur = strtolower($this->uri->segment(1) ?: 'admin_dashboard');
$curSeg2 = strtolower($this->uri->segment(2) ?: '');
$isActive = function ($match) use ($cur) {
    if ($match === 'admin_dashboard') {
        return $cur === 'admin_dashboard';
    }
    return strpos($cur, $match) === 0;
};
?>
<nav class="navbar navbar-expand-lg admin-topbar">
    <style>
    /* ---------- Refined topbar ---------- */
    .admin-topbar { padding: 0.5rem 1.1rem !important; }
    .admin-topbar::after {
        content: '';
        position: absolute;
        left: 0; right: 0; bottom: 0;
        height: 2px;
        background: linear-gradient(90deg, rgba(228,192,31,.55) 0%, rgba(228,192,31,0) 60%);
        pointer-events: none;
    }

    /* Brand block */
    .tb-brand { display: flex; align-items: center; gap: 10px; margin-right: 22px; }
    .tb-brand:hover { opacity: 1 !important; }
    .tb-brand-icon {
        width: 34px; height: 34px;
        display: inline-flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #E4C01F 0%, #c9a915 100%);
        color: #05264E;
        border-radius: 9px;
        font-size: 15px;
        box-shadow: 0 2px 6px rgba(228,192,31,.35);
        transition: transform .25s ease;
    }
    .tb-brand:hover .tb-brand-icon { transform: rotate(-8deg) scale(1.05); }
    .tb-brand-text { display: flex; flex-direction: column; line-height: 1.1; }
    .tb-brand-title {
        color: #E4C01F !important;
        font-weight: 700; font-size: 1rem; letter-spacing: .3px;
    }
    .tb-brand-sub {
        color: rgba(255,255,255,.55);
        font-size: 10.5px; font-weight: 500; letter-spacing: .8px; text-transform: uppercase;
    }

    /* Nav pill links */
    .admin-topbar .navbar-nav .nav-link {
        padding: 6px 14px !important;
        border-radius: 999px;
        font-size: 0.82rem !important;
        color: rgba(255,255,255,.82) !important;
        background: transparent;
        border: 1px solid transparent;
        transition: all .22s ease;
        gap: 7px;
    }
    .admin-topbar .navbar-nav .nav-link:hover {
        background: rgba(255,255,255,.10);
        color: #fff !important;
        border-color: rgba(255,255,255,.15);
        transform: translateY(-1px);
    }
    .admin-topbar .navbar-nav .nav-link.tb-active {
        background: rgba(228,192,31,.16);
        color: #E4C01F !important;
        border-color: rgba(228,192,31,.35);
        font-weight: 600;
    }
    .admin-topbar .navbar-nav .nav-link i { font-size: 0.95rem; }

    /* Right-side quick actions */
    .tb-quick { display: flex; align-items: center; gap: 6px; margin-right: 8px; }
    .tb-icon-btn {
        width: 34px; height: 34px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        color: rgba(255,255,255,.85);
        border: 1px solid rgba(255,255,255,.12);
        font-size: 14px;
        cursor: pointer;
        transition: all .22s ease;
        text-decoration: none;
        position: relative;
    }
    .tb-icon-btn:hover {
        background: rgba(228,192,31,.20);
        color: #E4C01F;
        border-color: rgba(228,192,31,.45);
        transform: translateY(-1px);
    }
    .tb-badge {
        position: absolute; top: -2px; right: -2px;
        min-width: 16px; height: 16px; padding: 0 4px;
        background: #dc3545; color: #fff;
        font-size: 10px; font-weight: 700; line-height: 16px;
        border-radius: 999px; text-align: center;
        border: 2px solid #05264E;
    }

    /* User chip */
    .tb-user-chip {
        display: flex; align-items: center; gap: 10px;
        padding: 4px 12px 4px 4px;
        background: rgba(255,255,255,.08);
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 999px;
        color: #fff !important;
        cursor: pointer;
        transition: all .22s ease;
        text-decoration: none;
    }
    .tb-user-chip:hover, .tb-user-chip[aria-expanded="true"] {
        background: rgba(228,192,31,.14);
        border-color: rgba(228,192,31,.40);
    }
    .tb-avatar {
        width: 30px; height: 30px;
        display: inline-flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #E4C01F 0%, #d4af1a 100%);
        color: #05264E;
        border-radius: 50%;
        font-weight: 700; font-size: 13px;
        box-shadow: 0 1px 3px rgba(0,0,0,.25);
    }
    .tb-user-meta { display: flex; flex-direction: column; line-height: 1.15; }
    .tb-user-name { font-size: 12.5px; font-weight: 600; color: #fff; }
    .tb-user-role { font-size: 10px; color: rgba(255,255,255,.55); letter-spacing: .5px; text-transform: uppercase; }
    .tb-caret { font-size: 10px; color: rgba(255,255,255,.6); margin-left: 2px; }
    .tb-user-chip::after { display: none !important; margin: 0 !important; }

    /* Dropdown polish */
    .admin-topbar .dropdown-menu { min-width: 230px; padding: 6px; border-radius: 10px; }
    .admin-topbar .dropdown-menu .dropdown-item {
        border-radius: 6px; padding: 8px 12px; font-size: 13px;
    }
    .admin-topbar .dropdown-menu .dropdown-item i { color: #6c757d; width: 18px; }
    .admin-topbar .dropdown-menu .dropdown-item:hover i { color: var(--brand-dark); }

    @media (max-width: 991px) {
        .tb-brand-sub { display: none; }
        .tb-user-meta { display: none; }
        .tb-user-chip { padding: 4px; }
    }
    </style>

    <div class="container-fluid">
        <button class="btn btn-link text-white d-lg-none me-2 sidebar-toggle" type="button" aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>

        <a class="navbar-brand tb-brand" href="<?php echo base_url('admin_dashboard') ?>">
            <span class="tb-brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
            <span class="tb-brand-text">
                <span class="tb-brand-title">Dashboard</span>
                <span class="tb-brand-sub">Admin Panel</span>
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $isActive('admin_cms') ? 'tb-active' : ''; ?>" href="<?php echo base_url('admin_cms') ?>">
                        <i class="bi bi-file-text"></i> Pages
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $isActive('admin_post') ? 'tb-active' : ''; ?>" href="<?php echo base_url('admin_post') ?>">
                        <i class="bi bi-newspaper"></i> Posts
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($cur === 'admin_dashboard' && $curSeg2 === 'app_settings') ? 'tb-active' : ''; ?>" href="<?php echo base_url('admin_dashboard/app_settings') ?>">
                        <i class="bi bi-sliders"></i> Configuration
                    </a>
                </li>
            </ul>

            <div class="tb-quick">
                <a class="tb-icon-btn" href="<?php echo base_url('admin_dashboard') ?>" title="Refresh dashboard" onclick="location.reload();return false;">
                    <i class="bi bi-arrow-clockwise"></i>
                </a>
                <a class="tb-icon-btn" href="<?php echo base_url('admin_dashboard/profile') ?>" title="My profile">
                    <i class="bi bi-person-lines-fill"></i>
                </a>
            </div>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle tb-user-chip" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="tb-avatar"><?php echo htmlspecialchars($tbUserInitial); ?></span>
                        <span class="tb-user-meta">
                            <span class="tb-user-name"><?php echo htmlspecialchars($tbUserName); ?></span>
                            <span class="tb-user-role"><?php echo htmlspecialchars($tbUserRole); ?></span>
                        </span>
                        <i class="bi bi-chevron-down tb-caret"></i>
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
                                    <i class="bi bi-sliders"></i> Configuration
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
