<?php
// Get statistics with error handling
$ci = &get_instance();
$totalJobApplications = 0;
$totalPosts = 0;
$totalGallery = 0;
$totalMessages = 0;

try {
    // Get total job applications
    $totalJobApplications = get_count('job_application');
} catch (Exception $e) {
    $totalJobApplications = 0;
}

try {
    // Posts are stored in content table with module_id = MODULE_POST (25)
    $totalPosts = get_count('content', ['module_id' => MODULES[MODULE_POST]]);
} catch (Exception $e) {
    $totalPosts = 0;
}

try {
    // Gallery items are stored in content table with module_id = MODULE_GALLERY (31)
    // Count gallery albums (parent_id = 0)
    $ci->db->select('count(*) as count');
    $ci->db->from(tbl_prefix() . 'content');
    $ci->db->where('module_id', MODULES[MODULE_GALLERY]);
    $ci->db->where('parent_id', 0);
    $galleryResult = $ci->db->get()->row();
    $totalGallery = isset($galleryResult->count) ? $galleryResult->count : 0;
} catch (Exception $e) {
    $totalGallery = 0;
}

try {
    // Get contact messages count
    $totalMessages = get_count('contact');
} catch (Exception $e) {
    $totalMessages = 0;
}
?>

<!-- Welcome Section -->
<div class="welcome-section">
    <h2 class="text-white">Welcome back, <?php echo $_SESSION['aUser']->name; ?>! 👋</h2>
    <p class="text-white">Here's what's happening with your site today.</p>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-12">
        <h4 class="mb-3" style="color: #05264E; font-weight: 600; font-size: 0.95rem;">Overview</h4>
    </div>
    <div class="col-md-6 col-lg-3 mb-4">
        <a href="<?php echo base_url('admin_job_application'); ?>" style="text-decoration: none; color: inherit;">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon">
                    <i class="bi bi-briefcase"></i>
                </div>
                <div class="stat-number"><?php echo $totalJobApplications; ?></div>
                <div class="stat-label">Job Applications</div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-3 mb-4">
        <div class="stat-card stat-card-success">
            <div class="stat-icon">
                <i class="bi bi-newspaper"></i>
            </div>
            <div class="stat-number"><?php echo $totalPosts; ?></div>
            <div class="stat-label">Total Posts</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-4">
        <div class="stat-card stat-card-info">
            <div class="stat-icon">
                <i class="bi bi-images"></i>
            </div>
            <div class="stat-number"><?php echo $totalGallery; ?></div>
            <div class="stat-label">Gallery Items</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-4">
        <div class="stat-card stat-card-warning">
            <div class="stat-icon">
                <i class="bi bi-envelope"></i>
            </div>
            <div class="stat-number"><?php echo $totalMessages; ?></div>
            <div class="stat-label">Messages</div>
        </div>
    </div>
</div>

<!-- Quick Access Cards -->
<div class="row">
    <div class="col-12">
        <h4 class="mb-3" style="color: #05264E; font-weight: 600; font-size: 0.95rem;">Quick Access</h4>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_gallery'); ?>" class="quick-access-card quick-access-card-primary">
            <div class="icon-wrapper">
                <i class="bi bi-images"></i>
            </div>
            <div class="card-title">Gallery</div>
            <div class="card-subtitle">Manage gallery images</div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_banner'); ?>" class="quick-access-card quick-access-card-info">
            <div class="icon-wrapper">
                <i class="bi bi-image"></i>
            </div>
            <div class="card-title">Banner</div>
            <div class="card-subtitle">Manage site banners</div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_announcement'); ?>" class="quick-access-card quick-access-card-success">
            <div class="icon-wrapper">
                <i class="bi bi-megaphone"></i>
            </div>
            <div class="card-title">Announcement</div>
            <div class="card-subtitle">Manage announcements</div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_achievements'); ?>" class="quick-access-card quick-access-card-warning">
            <div class="icon-wrapper">
                <i class="bi bi-trophy"></i>
            </div>
            <div class="card-title">Achievements</div>
            <div class="card-subtitle">Manage achievements</div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_uploads/?action=merit_list'); ?>" class="quick-access-card quick-access-card-danger">
            <div class="icon-wrapper">
                <i class="bi bi-award"></i>
            </div>
            <div class="card-title">Merit List</div>
            <div class="card-subtitle">Manage merit lists</div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_uploads/?action=academic_calendar'); ?>" class="quick-access-card quick-access-card-secondary">
            <div class="icon-wrapper">
                <i class="bi bi-calendar-event"></i>
            </div>
            <div class="card-title">Academic Calendar</div>
            <div class="card-subtitle">Manage academic calendar</div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_uploads?action=examination'); ?>" class="quick-access-card" style="background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);">
            <div class="icon-wrapper" style="background: rgba(228, 192, 31, 0.2);">
                <i class="bi bi-mortarboard" style="color: #E4C01F;"></i>
            </div>
            <div class="card-title" style="color: white;">Student Zone</div>
            <div class="card-subtitle" style="color: rgba(255, 255, 255, 0.9);">Manage student zone content</div>
        </a>
    </div>
</div>
