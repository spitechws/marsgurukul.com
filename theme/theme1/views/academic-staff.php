<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<?php
// ===== Fetch staff data using staff_section + designation =====
$aAcademicIncharge = get_rows('contact', ['staff_section' => 'academic', 'designation' => 'academic_incharge']);
$aWingIncharge     = get_rows('contact', ['staff_section' => 'academic', 'designation' => 'wing_incharge']);
$aHODs             = get_rows('contact', ['staff_section' => 'academic', 'designation' => 'hod']);
$aFaculty          = get_rows('contact', ['staff_section' => 'academic', 'designation' => 'teacher']);
$aAdmin            = get_rows('contact', ['staff_section' => 'administration']);

// Group HODs and Faculty by department
$deptMap = [];
foreach ($aHODs as $h) {
    $dept = !empty($h->department) ? $h->department : 'general';
    $deptMap[$dept]['hods'][] = $h;
}
foreach ($aFaculty as $t) {
    $dept = !empty($t->department) ? $t->department : 'general';
    $deptMap[$dept]['faculty'][] = $t;
}
// Resolve department display labels using DEPARTMENT_LIST constant
$deptLabels = defined('DEPARTMENT_LIST') ? DEPARTMENT_LIST : [];
?>

<!-- Page Banner -->
<section class="gis-page-banner" style="background-image: linear-gradient(135deg, rgba(5,38,78,0.92) 0%, rgba(3,26,54,0.88) 100%), url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="gis-banner-content" data-aos="fade-up">
            <span class="gis-banner-badge">Our Team</span>
            <h1>Team Gurukul</h1>
            <p>Meet the dedicated educators and administrators behind Gurukul International School</p>
        </div>
    </div>
</section>

<!-- Section Tabs: Academic | Administration -->
<section class="gis-staff-tabs-section">
    <div class="container">
        <div class="gis-tab-nav gis-tab-nav-2" data-aos="fade-up">
            <button class="gis-tab-btn active" data-tab="academic">
                <div class="gis-tab-icon"><i class="fa fa-graduation-cap"></i></div>
                <div class="gis-tab-label">
                    <strong>Academic</strong>
                    <span>Incharge, HODs & Faculty</span>
                </div>
                <div class="gis-tab-count"><?php echo count($aAcademicIncharge) + count($aWingIncharge) + count($aHODs) + count($aFaculty); ?></div>
            </button>
            <button class="gis-tab-btn" data-tab="admin">
                <div class="gis-tab-icon"><i class="fa fa-building"></i></div>
                <div class="gis-tab-label">
                    <strong>Administration</strong>
                    <span>Admin & Support Team</span>
                </div>
                <div class="gis-tab-count"><?php echo count($aAdmin); ?></div>
            </button>
        </div>

        <!-- ==================== TAB: Academic ==================== -->
        <div class="gis-tab-panel active" id="panel-academic">

            <!-- Academic Incharge -->
            <div class="gis-sub-section">
                <div class="gis-panel-header">
                    <h3><i class="fa fa-star"></i> Academic Incharge</h3>
                </div>
                <div class="row g-4">
                    <?php foreach ($aAcademicIncharge as $staff) { ?>
                    <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up">
                        <div class="gis-hod-card">
                            <div class="gis-hod-photo-wrap">
                                <?php showImage($staff->photo, ['class' => 'gis-hod-img'], 'contact') ?>
                                <div class="gis-hod-photo-ring"></div>
                            </div>
                            <div class="gis-hod-details">
                                <h5><?php echo $staff->name; ?></h5>
                                <span class="gis-hod-dept">Academic Incharge</span>
                                <?php if (!empty($staff->qualification)) { ?><small><?php echo $staff->qualification; ?></small><?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
                <?php if (empty($aAcademicIncharge)) { ?><div class="gis-empty-state"><p>Academic Incharge will be announced soon.</p></div><?php } ?>
            </div>

            <!-- Wing Incharge -->
            <div class="gis-sub-section">
                <div class="gis-panel-header">
                    <h3><i class="fa fa-sitemap"></i> Wing Incharge</h3>
                </div>
                <div class="row g-4">
                    <?php foreach ($aWingIncharge as $staff) { ?>
                    <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up">
                        <div class="gis-hod-card">
                            <div class="gis-hod-photo-wrap">
                                <?php showImage($staff->photo, ['class' => 'gis-hod-img'], 'contact') ?>
                                <div class="gis-hod-photo-ring"></div>
                            </div>
                            <div class="gis-hod-details">
                                <h5><?php echo $staff->name; ?></h5>
                                <span class="gis-hod-dept">Wing Incharge</span>
                                <?php if (!empty($staff->qualification)) { ?><small><?php echo $staff->qualification; ?></small><?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
                <?php if (empty($aWingIncharge)) { ?><div class="gis-empty-state"><p>Wing Incharge details will be announced soon.</p></div><?php } ?>
            </div>

            <!-- HODs & Department Faculty -->
            <div class="gis-sub-section">
                <div class="gis-panel-header">
                    <h3><i class="fa fa-user-tie"></i> HODs & Faculty by Department</h3>
                    <p>Department-wise heads and their teaching teams</p>
                </div>

                <?php if (!empty($deptMap)) { foreach ($deptMap as $deptKey => $group) { ?>
                <div class="gis-dept-block">
                    <div class="gis-dept-block-header">
                        <h4><i class="fa fa-book"></i> <?php echo isset($deptLabels[$deptKey]) ? $deptLabels[$deptKey] : strtoupper(str_replace('_', ' ', $deptKey)); ?></h4>
                    </div>
                    <div class="row g-4">
                        <!-- HODs for this department -->
                        <?php if (!empty($group['hods'])) { foreach ($group['hods'] as $hod) { ?>
                        <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up">
                            <div class="gis-hod-card gis-hod-highlight">
                                <div class="gis-hod-photo-wrap">
                                    <?php showImage($hod->photo, ['class' => 'gis-hod-img'], 'contact') ?>
                                    <div class="gis-hod-photo-ring"></div>
                                </div>
                                <div class="gis-hod-details">
                                    <span class="gis-role-badge">HOD</span>
                                    <h5><?php echo $hod->name; ?></h5>
                                    <?php if (!empty($hod->qualification)) { ?><small><?php echo $hod->qualification; ?></small><?php } ?>
                                </div>
                            </div>
                        </div>
                        <?php } } ?>
                        <!-- Faculty for this department -->
                        <?php if (!empty($group['faculty'])) { foreach ($group['faculty'] as $teacher) { ?>
                        <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up">
                            <div class="gis-tchr-card">
                                <div class="gis-tchr-photo-wrap">
                                    <?php showImage($teacher->photo, ['class' => 'gis-tchr-img'], 'contact') ?>
                                    <div class="gis-tchr-photo-ring"></div>
                                </div>
                                <div class="gis-tchr-info">
                                    <h6><?php echo $teacher->name; ?></h6>
                                    <span><?php echo !empty($teacher->subject) ? $teacher->subject : 'Faculty'; ?></span>
                                    <?php if (!empty($teacher->qualification)) { ?><small><?php echo $teacher->qualification; ?></small><?php } ?>
                                </div>
                            </div>
                        </div>
                        <?php } } ?>
                    </div>
                </div>
                <?php } } else { ?>
                <div class="gis-empty-state"><i class="fa fa-users"></i><p>No department faculty found.</p></div>
                <?php } ?>
            </div>
        </div>

        <!-- ==================== TAB: Administration ==================== -->
        <div class="gis-tab-panel" id="panel-admin">
            <div class="gis-panel-header">
                <h3><i class="fa fa-id-badge"></i> Administration Team</h3>
                <p>Our dedicated administrative staff ensuring smooth operations</p>
            </div>
            <div class="row g-4">
                <?php foreach ($aAdmin as $staff) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6" data-aos="fade-up">
                    <div class="gis-admin-card">
                        <div class="gis-admin-card-photo">
                            <?php showImage($staff->photo, ['class' => 'gis-admin-card-img'], 'contact') ?>
                        </div>
                        <div class="gis-admin-card-info">
                            <h6><?php echo $staff->name; ?></h6>
                            <span class="gis-admin-role"><?php echo isset(CONSTACT_DESIGNATION_LIST[$staff->designation]) ? CONSTACT_DESIGNATION_LIST[$staff->designation] : ($staff->subject ?: 'Staff'); ?></span>
                            <?php if (!empty($staff->message)) { ?><p class="gis-admin-profile"><?php echo $staff->message; ?></p><?php } ?>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
            <?php if (empty($aAdmin)) { ?><div class="gis-empty-state"><i class="fa fa-building"></i><p>No administration staff found.</p></div><?php } ?>
        </div>
    </div>
</section>

<style>
/* ===== BANNER ===== */
.gis-page-banner { padding: 100px 0 80px; text-align: center; position: relative; overflow: hidden; }
.gis-page-banner::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: url(<?php echo siteAsset('img/counter.jpg') ?>) center/cover no-repeat; z-index: -1; }
.gis-banner-content { position: relative; z-index: 2; }
.gis-banner-badge { display: inline-block; background: rgba(228,192,31,0.15); border: 1px solid rgba(228,192,31,0.3); color: #E4C01F; padding: 8px 22px; border-radius: 30px; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 18px; }
.gis-banner-content h1 { font-size: 42px; font-weight: 800; color: #fff; margin: 0 0 12px 0; }
.gis-banner-content p { font-size: 16px; color: rgba(255,255,255,0.7); margin: 0 auto; max-width: 500px; }

/* ===== TABS ===== */
.gis-staff-tabs-section { padding: 60px 0 80px; background: linear-gradient(180deg, #f8f9fa 0%, #fff 100%); }
.gis-tab-nav { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 40px; }
.gis-tab-nav-2 { grid-template-columns: repeat(2, 1fr); }
.gis-tab-btn { display: flex; align-items: center; gap: 14px; padding: 22px 24px; background: #fff; border: 2px solid #e9ecef; border-radius: 16px; cursor: pointer; transition: all 0.3s ease; text-align: left; box-shadow: 0 4px 15px rgba(5,38,78,0.04); }
.gis-tab-btn:hover { border-color: rgba(228,192,31,0.4); transform: translateY(-2px); box-shadow: 0 8px 25px rgba(5,38,78,0.08); }
.gis-tab-btn.active { border-color: #E4C01F; background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%); box-shadow: 0 8px 30px rgba(5,38,78,0.2); }
.gis-tab-icon { width: 50px; height: 50px; min-width: 50px; border-radius: 12px; background: rgba(228,192,31,0.1); display: flex; align-items: center; justify-content: center; color: #E4C01F; font-size: 22px; }
.gis-tab-btn.active .gis-tab-icon { background: rgba(228,192,31,0.2); }
.gis-tab-label strong { display: block; font-size: 16px; font-weight: 700; color: #05264E; margin-bottom: 2px; }
.gis-tab-label span { font-size: 12px; color: #999; }
.gis-tab-btn.active .gis-tab-label strong { color: #fff; }
.gis-tab-btn.active .gis-tab-label span { color: rgba(255,255,255,0.6); }
.gis-tab-count { margin-left: auto; width: 36px; height: 36px; border-radius: 50%; background: rgba(5,38,78,0.06); display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; color: #05264E; }
.gis-tab-btn.active .gis-tab-count { background: #E4C01F; color: #05264E; }

/* Tab Panels */
.gis-tab-panel { display: none; }
.gis-tab-panel.active { display: block; animation: gisFadeIn 0.3s ease; }
@keyframes gisFadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

/* Sub sections */
.gis-sub-section { margin-bottom: 50px; }
.gis-panel-header { margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid #f0f0f0; }
.gis-panel-header h3 { font-size: 20px; font-weight: 800; color: #05264E; margin: 0 0 4px 0; display: flex; align-items: center; gap: 10px; }
.gis-panel-header h3 i { color: #E4C01F; font-size: 18px; }
.gis-panel-header p { font-size: 14px; color: #888; margin: 0; }

/* Department blocks */
.gis-dept-block { margin-bottom: 35px; padding: 24px; background: #fafbfc; border-radius: 16px; border: 1px solid #e9ecef; }
.gis-dept-block-header h4 { font-size: 16px; font-weight: 700; color: #05264E; margin: 0 0 18px 0; display: flex; align-items: center; gap: 8px; }
.gis-dept-block-header h4 i { color: #E4C01F; }

/* Role badge */
.gis-role-badge { display: inline-block; background: #E4C01F; color: #05264E; font-size: 10px; font-weight: 700; padding: 2px 10px; border-radius: 10px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; }

/* ===== STAFF CARDS ===== */
.gis-hod-card, .gis-tchr-card { background: #fff; border-radius: 16px; padding: 30px 20px; text-align: center; box-shadow: 0 6px 25px rgba(5,38,78,0.06); border: 1px solid rgba(5,38,78,0.05); transition: all 0.3s ease; height: 100%; }
.gis-hod-card:hover, .gis-tchr-card:hover { transform: translateY(-8px); box-shadow: 0 14px 35px rgba(5,38,78,0.12); border-color: rgba(228,192,31,0.3); }
.gis-hod-highlight { border: 2px solid rgba(228,192,31,0.3); }
.gis-hod-photo-wrap, .gis-tchr-photo-wrap { position: relative; display: inline-block; margin-bottom: 18px; }
.gis-hod-img, .gis-tchr-img { width: 110px; height: 110px; object-fit: cover; border-radius: 50%; border: 3px solid #E4C01F; }
.gis-hod-photo-ring, .gis-tchr-photo-ring { position: absolute; top: -5px; left: -5px; width: 120px; height: 120px; border: 2px dashed rgba(228,192,31,0.3); border-radius: 50%; }
.gis-hod-details h5 { font-size: 15px; font-weight: 700; color: #05264E; margin: 0 0 6px 0; }
.gis-hod-dept { display: inline-block; background: rgba(228,192,31,0.12); color: #b8960f; padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.gis-hod-details small { display: block; font-size: 11px; color: #999; margin-top: 6px; }
.gis-tchr-info h6 { font-size: 15px; font-weight: 700; color: #05264E; margin: 0 0 6px 0; }
.gis-tchr-info span { display: inline-block; background: rgba(228,192,31,0.12); color: #b8960f; padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.gis-tchr-info small { display: block; font-size: 11px; color: #999; margin-top: 6px; }

/* ===== ADMIN CARDS ===== */
.gis-admin-card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 6px 25px rgba(5,38,78,0.06); border: 1px solid rgba(5,38,78,0.05); transition: all 0.3s ease; height: 100%; }
.gis-admin-card:hover { transform: translateY(-6px); box-shadow: 0 12px 35px rgba(5,38,78,0.12); border-color: rgba(228,192,31,0.3); }
.gis-admin-card-photo { height: 180px; overflow: hidden; background: linear-gradient(135deg, #f0f4f8, #e2e8f0); display: flex; align-items: center; justify-content: center; }
.gis-admin-card-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }
.gis-admin-card:hover .gis-admin-card-img { transform: scale(1.05); }
.gis-admin-card-info { padding: 18px 16px; text-align: center; }
.gis-admin-card-info h6 { font-size: 15px; font-weight: 700; color: #05264E; margin: 0 0 6px 0; }
.gis-admin-role { display: inline-block; background: rgba(5,38,78,0.06); color: #05264E; padding: 4px 14px; border-radius: 15px; font-size: 12px; font-weight: 600; }
.gis-admin-profile { font-size: 13px; color: #666; margin-top: 10px; line-height: 1.6; max-height: 80px; overflow: hidden; text-overflow: ellipsis; }

/* Empty */
.gis-empty-state { text-align: center; padding: 40px 20px; color: #999; }
.gis-empty-state i { font-size: 40px; color: #ddd; display: block; margin-bottom: 12px; }
.gis-empty-state p { font-size: 14px; margin: 0; }

/* ===== RESPONSIVE ===== */
@media (max-width: 991px) {
    .gis-tab-nav, .gis-tab-nav-2 { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
    .gis-page-banner { padding: 70px 0 60px; }
    .gis-page-banner h1 { font-size: 30px; }
    .gis-staff-tabs-section { padding: 40px 0 60px; }
    .gis-panel-header h3 { font-size: 18px; }
    .gis-dept-block { padding: 16px; }
}
</style>

<script>
// Main tabs
document.querySelectorAll('.gis-tab-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.gis-tab-btn').forEach(function(b) { b.classList.remove('active'); });
        document.querySelectorAll('.gis-tab-panel').forEach(function(p) { p.classList.remove('active'); });
        this.classList.add('active');
        document.getElementById('panel-' + this.dataset.tab).classList.add('active');
    });
});
</script>

<?php require_once('footer.php') ?>
