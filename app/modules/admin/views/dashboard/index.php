<?php
// ---------- Dashboard data (safe queries with defaults) ----------
$ci = &get_instance();

$safeCount = function ($table, $where = []) use ($ci) {
    try {
        $ci->db->select('COUNT(*) AS c');
        $ci->db->from(tbl_prefix() . $table);
        if (!empty($where)) { $ci->db->where($where); }
        $r = $ci->db->get()->row();
        return isset($r->c) ? (int) $r->c : 0;
    } catch (Exception $e) { return 0; }
};

$contentCount = function ($moduleId, $extraWhere = []) use ($ci) {
    try {
        $ci->db->select('COUNT(*) AS c');
        $ci->db->from(tbl_prefix() . 'content');
        $ci->db->where('module_id', $moduleId);
        if (!empty($extraWhere)) { $ci->db->where($extraWhere); }
        $r = $ci->db->get()->row();
        return isset($r->c) ? (int) $r->c : 0;
    } catch (Exception $e) { return 0; }
};

$totalPosts        = $contentCount(MODULES[MODULE_POST]);
$totalGallery      = $contentCount(MODULES[MODULE_GALLERY], ['parent_id' => 0]);
$totalAnnouncements= $contentCount(MODULES[MODULE_ANNOUNCEMENT]);
$totalEvents       = $contentCount(MODULES[MODULE_EVENTS]);
$totalAchievements = $contentCount(MODULES[MODULE_ACHIEVEMENTS]);
$totalJobApplications = $safeCount('job_application');
$totalPages        = $safeCount('cms');
$totalSubscribers  = $safeCount('subscriber');

// Upcoming events (date >= today, next 5)
$aUpcomingEvents = [];
try {
    $today = date('Y-m-d');
    $ci->db->select('id, title, date');
    $ci->db->from(tbl_prefix() . 'content');
    $ci->db->where('module_id', MODULES[MODULE_EVENTS]);
    $ci->db->where('date >=', $today);
    $ci->db->order_by('date', 'ASC');
    $ci->db->limit(5);
    $aUpcomingEvents = $ci->db->get()->result();
} catch (Exception $e) { $aUpcomingEvents = []; }

// Recent content (any module, latest 6)
$aRecentContent = [];
try {
    $ci->db->select('c.id, c.title, c.created_date, c.module_id, m.title AS module_title, m.url AS module_url');
    $ci->db->from(tbl_prefix() . 'content c');
    $ci->db->join(tbl_prefix() . 'modules m', 'm.id = c.module_id', 'left');
    $ci->db->order_by('c.created_date', 'DESC');
    $ci->db->limit(6);
    $aRecentContent = $ci->db->get()->result();
} catch (Exception $e) { $aRecentContent = []; }

// Time-based greeting
$hour = (int) date('G');
if ($hour < 12)      { $greeting = 'Good morning'; $gIcon = 'fa-sun-o'; }
elseif ($hour < 17)  { $greeting = 'Good afternoon'; $gIcon = 'fa-sun-o'; }
elseif ($hour < 21)  { $greeting = 'Good evening'; $gIcon = 'fa-moon-o'; }
else                 { $greeting = 'Good night'; $gIcon = 'fa-moon-o'; }

$today_display = date('l, d F Y');
$siteName = $ci->config->item('site_name');
if (empty($siteName)) { $siteName = 'Mars Gurukul'; }
$adminName = isset($_SESSION['aUser']->name) ? $_SESSION['aUser']->name : 'Admin';
?>

<style>
/* ---------- Dashboard polish ---------- */
.dash-hero {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 55%, #12457f 100%);
    color: #fff;
    border-radius: 14px;
    padding: 26px 28px;
    margin-bottom: 22px;
    box-shadow: 0 8px 24px rgba(5, 38, 78, .22);
    position: relative;
    overflow: hidden;
}
.dash-hero::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 220px; height: 220px;
    background: radial-gradient(circle, rgba(228,192,31,.25), transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}
.dash-hero-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    position: relative;
    z-index: 1;
}
.dash-hero-left { display: flex; align-items: center; gap: 18px; flex: 1 1 auto; min-width: 260px; }
.dash-avatar {
    width: 60px; height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #E4C01F, #f0d04a);
    color: #05264E;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem; font-weight: 700;
    box-shadow: 0 4px 12px rgba(0,0,0,.2);
    flex-shrink: 0;
}
.dash-greeting { font-size: 0.85rem; color: #fff !important; margin: 0 0 4px 0; letter-spacing: .3px; }
.dash-greeting i { color: #E4C01F; margin-right: 6px; }
.dash-name { font-size: 1.35rem; font-weight: 700; color: #fff !important; margin: 0 0 4px 0; }
.dash-tagline { font-size: 0.82rem; color: #fff !important; opacity: .9; margin: 0; }
.dash-hero-right { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
.dash-date-chip {
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.18);
    color: #fff;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 0.82rem;
    display: inline-flex; align-items: center; gap: 8px;
}
.dash-date-chip i { color: #E4C01F; }
.dash-view-site {
    background: #E4C01F;
    color: #05264E;
    padding: 9px 18px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.85rem;
    text-decoration: none;
    display: inline-flex; align-items: center; gap: 8px;
    transition: transform .12s ease, box-shadow .12s ease;
}
.dash-view-site:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(0,0,0,.2);
    color: #05264E;
}

.dash-section-title {
    color: #05264E;
    font-weight: 600;
    font-size: 0.95rem;
    margin: 0 0 14px 0;
    display: flex; align-items: center; gap: 8px;
}
.dash-section-title i { color: #E4C01F; }

.dash-stat-link { text-decoration: none; color: inherit; display: block; height: 100%; }

/* Two-column widgets */
.dash-widget {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,.07);
    overflow: hidden;
    height: 100%;
    display: flex; flex-direction: column;
}
.dash-widget-header {
    background: linear-gradient(135deg, #05264E, #0a3a6b);
    color: #fff;
    padding: 12px 18px;
    font-size: 0.9rem;
    font-weight: 600;
    display: flex; align-items: center; justify-content: space-between;
}
.dash-widget-header i { color: #E4C01F; margin-right: 8px; }
.dash-widget-header .widget-link {
    color: rgba(255,255,255,.85);
    font-size: 0.75rem;
    text-decoration: none;
    font-weight: 500;
}
.dash-widget-header .widget-link:hover { color: #E4C01F; }
.dash-widget-body { padding: 14px 16px; flex: 1 1 auto; }

.dash-list-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 10px 8px;
    border-bottom: 1px solid #f0f2f5;
    text-decoration: none;
    color: inherit;
    transition: background .12s ease;
}
.dash-list-item:last-child { border-bottom: none; }
.dash-list-item:hover { background: #f8f9fb; }
.dash-list-item .item-icon {
    width: 40px; height: 40px;
    border-radius: 8px;
    background: #eef3fb;
    color: #05264E;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}
.dash-list-item .item-icon.event { background: #fff4d6; color: #a07700; }
.dash-list-item .item-body { flex: 1 1 auto; min-width: 0; }
.dash-list-item .item-title {
    font-size: 0.85rem;
    font-weight: 600;
    color: #05264E;
    margin: 0 0 3px 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.dash-list-item .item-meta {
    font-size: 0.72rem;
    color: #718096;
    display: flex; align-items: center; gap: 8px;
}
.dash-list-item .item-meta .badge-mod {
    background: #eef3fb;
    color: #05264E;
    padding: 1px 8px;
    border-radius: 999px;
    font-weight: 500;
}
.dash-empty {
    padding: 30px 12px;
    text-align: center;
    color: #999;
    font-size: 0.85rem;
}
.dash-empty i { font-size: 2rem; color: #d5dae2; display: block; margin-bottom: 8px; }

@media (max-width: 575.98px) {
    .dash-hero { padding: 20px 18px; }
    .dash-name { font-size: 1.1rem; }
    .dash-avatar { width: 48px; height: 48px; font-size: 1.3rem; }
}
</style>

<!-- Welcome Hero -->
<div class="dash-hero">
    <div class="dash-hero-row">
        <div class="dash-hero-left">
            <div class="dash-avatar"><?php echo strtoupper(substr($adminName, 0, 1)); ?></div>
            <div>
                <p class="dash-greeting"><i class="fa <?php echo $gIcon; ?>"></i><?php echo $greeting; ?>, <?php echo htmlspecialchars($adminName); ?> 👋</p>
                <h2 class="dash-name">Welcome to <?php echo htmlspecialchars($siteName); ?> Admin</h2>
                <p class="dash-tagline">Here's what's happening at your school today.</p>
            </div>
        </div>
        <div class="dash-hero-right">
            <span class="dash-date-chip"><i class="fa fa-calendar"></i><?php echo $today_display; ?></span>
            <a href="<?php echo base_url(); ?>" target="_blank" class="dash-view-site">
                <i class="fa fa-external-link"></i> View Site
            </a>
        </div>
    </div>
</div>

<!-- Statistics -->
<h4 class="dash-section-title"><i class="fa fa-bar-chart"></i> Overview</h4>
<div class="row mb-4">
    <div class="col-md-6 col-lg-2 mb-3">
        <a class="dash-stat-link" href="<?php echo base_url('admin_post'); ?>">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon"><i class="bi bi-newspaper"></i></div>
                <div class="stat-number"><?php echo $totalPosts; ?></div>
                <div class="stat-label">Total Posts</div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-2 mb-3">
        <a class="dash-stat-link" href="<?php echo base_url('admin_gallery'); ?>">
            <div class="stat-card stat-card-info">
                <div class="stat-icon"><i class="bi bi-images"></i></div>
                <div class="stat-number"><?php echo $totalGallery; ?></div>
                <div class="stat-label">Gallery Albums</div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-2 mb-3">
        <a class="dash-stat-link" href="<?php echo base_url('admin_announcement'); ?>">
            <div class="stat-card stat-card-success">
                <div class="stat-icon"><i class="bi bi-megaphone"></i></div>
                <div class="stat-number"><?php echo $totalAnnouncements; ?></div>
                <div class="stat-label">Announcements</div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-2 mb-3">
        <a class="dash-stat-link" href="<?php echo base_url('admin_events'); ?>">
            <div class="stat-card stat-card-warning">
                <div class="stat-icon"><i class="bi bi-calendar-event"></i></div>
                <div class="stat-number"><?php echo $totalEvents; ?></div>
                <div class="stat-label">Events</div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-2 mb-3">
        <a class="dash-stat-link" href="<?php echo base_url('admin_achievements'); ?>">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon"><i class="bi bi-trophy"></i></div>
                <div class="stat-number"><?php echo $totalAchievements; ?></div>
                <div class="stat-label">Achievements</div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-2 mb-3">
        <a class="dash-stat-link" href="<?php echo base_url('admin_job_application'); ?>">
            <div class="stat-card stat-card-success">
                <div class="stat-icon"><i class="bi bi-briefcase"></i></div>
                <div class="stat-number"><?php echo $totalJobApplications; ?></div>
                <div class="stat-label">Job Applications</div>
            </div>
        </a>
    </div>
</div>

<!-- Two-column widgets -->
<div class="row mb-4">
    <div class="col-lg-6 mb-4">
        <div class="dash-widget">
            <div class="dash-widget-header">
                <span><i class="fa fa-calendar-check-o"></i>Upcoming Events</span>
                <a href="<?php echo base_url('admin_events'); ?>" class="widget-link">View all <i class="fa fa-angle-right"></i></a>
            </div>
            <div class="dash-widget-body">
                <?php if (!empty($aUpcomingEvents)) { foreach ($aUpcomingEvents as $ev) {
                    $dateStr = !empty($ev->date) ? date('d M Y', strtotime($ev->date)) : '';
                ?>
                    <a class="dash-list-item" href="<?php echo base_url('admin_events/add/' . $ev->id); ?>">
                        <div class="item-icon event"><i class="fa fa-calendar"></i></div>
                        <div class="item-body">
                            <p class="item-title"><?php echo htmlspecialchars($ev->title); ?></p>
                            <div class="item-meta"><i class="fa fa-clock-o"></i> <?php echo $dateStr; ?></div>
                        </div>
                    </a>
                <?php } } else { ?>
                    <div class="dash-empty">
                        <i class="fa fa-calendar-o"></i>
                        No upcoming events. Add one from the Events module.
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="dash-widget">
            <div class="dash-widget-header">
                <span><i class="fa fa-history"></i>Recently Added Content</span>
            </div>
            <div class="dash-widget-body">
                <?php if (!empty($aRecentContent)) { foreach ($aRecentContent as $rc) {
                    $when = !empty($rc->created_date) ? date('d M Y', strtotime($rc->created_date)) : '';
                    $modUrl = !empty($rc->module_url) ? base_url($rc->module_url . '/add/' . $rc->id) : '#';
                ?>
                    <a class="dash-list-item" href="<?php echo $modUrl; ?>">
                        <div class="item-icon"><i class="fa fa-file-text-o"></i></div>
                        <div class="item-body">
                            <p class="item-title"><?php echo htmlspecialchars($rc->title); ?></p>
                            <div class="item-meta">
                                <span class="badge-mod"><?php echo htmlspecialchars($rc->module_title); ?></span>
                                <span><i class="fa fa-clock-o"></i> <?php echo $when; ?></span>
                            </div>
                        </div>
                    </a>
                <?php } } else { ?>
                    <div class="dash-empty">
                        <i class="fa fa-inbox"></i>
                        No content added yet.
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Access -->
<h4 class="dash-section-title"><i class="fa fa-bolt"></i> Quick Access</h4>
<div class="row">
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_gallery'); ?>" class="quick-access-card quick-access-card-primary">
            <div class="icon-wrapper"><i class="bi bi-images"></i></div>
            <div class="card-title">Gallery</div>
            <div class="card-subtitle">Manage gallery images</div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_banner'); ?>" class="quick-access-card quick-access-card-info">
            <div class="icon-wrapper"><i class="bi bi-image"></i></div>
            <div class="card-title">Banner</div>
            <div class="card-subtitle">Manage site banners</div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_announcement'); ?>" class="quick-access-card quick-access-card-success">
            <div class="icon-wrapper"><i class="bi bi-megaphone"></i></div>
            <div class="card-title">Announcement</div>
            <div class="card-subtitle">Manage announcements</div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_achievements'); ?>" class="quick-access-card quick-access-card-warning">
            <div class="icon-wrapper"><i class="bi bi-trophy"></i></div>
            <div class="card-title">Achievements</div>
            <div class="card-subtitle">Manage achievements</div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_events'); ?>" class="quick-access-card quick-access-card-info">
            <div class="icon-wrapper"><i class="bi bi-calendar-event"></i></div>
            <div class="card-title">Events</div>
            <div class="card-subtitle">Manage school events</div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_activities'); ?>" class="quick-access-card quick-access-card-success">
            <div class="icon-wrapper"><i class="bi bi-activity"></i></div>
            <div class="card-title">Activities</div>
            <div class="card-subtitle">Manage school activities</div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_uploads/?action=merit_list'); ?>" class="quick-access-card quick-access-card-danger">
            <div class="icon-wrapper"><i class="bi bi-award"></i></div>
            <div class="card-title">Merit List</div>
            <div class="card-subtitle">Manage merit lists</div>
        </a>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
        <a href="<?php echo base_url('admin_uploads/?action=academic_calendar'); ?>" class="quick-access-card quick-access-card-secondary">
            <div class="icon-wrapper"><i class="bi bi-calendar3"></i></div>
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
