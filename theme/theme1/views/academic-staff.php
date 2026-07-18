<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<!-- Page Banner -->
<section class="gis-page-banner" style="background-image: linear-gradient(135deg, rgba(5,38,78,0.92) 0%, rgba(3,26,54,0.88) 100%), url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="gis-banner-content" data-aos="fade-up">
            <span class="gis-banner-badge">Our Team</span>
            <h1>Staff Directory</h1>
            <p>Meet the dedicated team behind Gurukul International School</p>
        </div>
    </div>
</section>

<?php
// Fetch all staff
$aHODs = get_rows('contact', ['designation' => 'hod']);
$aAllTeachers = get_rows('contact', ['designation' => 'teacher', 'department !=' => '0']);
$aAdminMain = get_rows('contact', ['designation' => 'administrator']);
$aAdminStaff = get_rows('contact', ['designation' => 'teacher', 'department' => '0']);

// Group teachers by department
$aTeachersByDept = [];
foreach ($aAllTeachers as $t) {
    $dept = !empty($t->subject) ? $t->subject : ($t->department ?? 'Other');
    $aTeachersByDept[$dept][] = $t;
}
$firstDept = !empty($aTeachersByDept) ? array_key_first($aTeachersByDept) : '';
?>

<!-- Tab Section -->
<section class="gis-staff-tabs-section">
    <div class="container">
        <!-- Tab Navigation Cards -->
        <div class="gis-tab-nav" data-aos="fade-up">
            <button class="gis-tab-btn active" data-tab="hods">
                <div class="gis-tab-icon"><i class="fa fa-user-tie"></i></div>
                <div class="gis-tab-label">
                    <strong>HODs</strong>
                    <span>Head of Departments</span>
                </div>
                <div class="gis-tab-count"><?php echo count($aHODs); ?></div>
            </button>
            <button class="gis-tab-btn" data-tab="teachers">
                <div class="gis-tab-icon"><i class="fa fa-chalkboard-teacher"></i></div>
                <div class="gis-tab-label">
                    <strong>Subject Teachers</strong>
                    <span>Department-wise Teachers</span>
                </div>
                <div class="gis-tab-count"><?php echo count($aAllTeachers); ?></div>
            </button>
            <button class="gis-tab-btn" data-tab="admin">
                <div class="gis-tab-icon"><i class="fa fa-id-badge"></i></div>
                <div class="gis-tab-label">
                    <strong>Admin Staff</strong>
                    <span>Administration Team</span>
                </div>
                <div class="gis-tab-count"><?php echo count($aAdminStaff); ?></div>
            </button>
        </div>

        <!-- ==================== TAB: HODs ==================== -->
        <div class="gis-tab-panel active" id="panel-hods">
            <div class="gis-panel-header">
                <h3><i class="fa fa-user-tie"></i> Head of Departments</h3>
                <p>Meet our department heads leading academic excellence</p>
            </div>
            <div class="row g-4">
                <?php foreach ($aHODs as $hod) { ?>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up">
                    <div class="gis-hod-card">
                        <div class="gis-hod-photo-wrap">
                            <?php showImage($hod->photo, ['class' => 'gis-hod-img'], 'contact') ?>
                            <div class="gis-hod-photo-ring"></div>
                        </div>
                        <div class="gis-hod-details">
                            <h5><?php echo $hod->name; ?></h5>
                            <span class="gis-hod-dept"><?php echo !empty($hod->subject) ? $hod->subject : 'HOD'; ?></span>
                            <?php if (!empty($hod->qualification)) { ?>
                            <small><?php echo $hod->qualification; ?></small>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
            <?php if (empty($aHODs)) { ?>
            <div class="gis-empty-state"><i class="fa fa-users"></i><p>No HODs found.</p></div>
            <?php } ?>
        </div>

        <!-- ==================== TAB: Subject Teachers ==================== -->
        <div class="gis-tab-panel" id="panel-teachers">
            <div class="gis-panel-header">
                <h3><i class="fa fa-chalkboard-teacher"></i> Subject Teachers</h3>
                <p>Browse teachers by department</p>
            </div>

            <!-- Department Filter Pills -->
            <div class="gis-dept-pills">
                <?php foreach ($aTeachersByDept as $dept => $teachers) { ?>
                <button class="gis-dept-pill <?php echo ($dept === $firstDept) ? 'active' : ''; ?>" data-dept="<?php echo $dept; ?>">
                    <?php echo $dept; ?> <span>(<?php echo count($teachers); ?>)</span>
                </button>
                <?php } ?>
            </div>

            <!-- Teachers by Department -->
            <?php foreach ($aTeachersByDept as $dept => $teachers) { ?>
            <div class="gis-dept-group <?php echo ($dept === $firstDept) ? 'active' : ''; ?>" data-dept-group="<?php echo $dept; ?>">
                <div class="row g-3">
                    <?php foreach ($teachers as $teacher) { ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="gis-tchr-card">
                            <div class="gis-tchr-photo-wrap">
                                <?php showImage($teacher->photo, ['class' => 'gis-tchr-img'], 'contact') ?>
                                <div class="gis-tchr-photo-ring"></div>
                            </div>
                            <div class="gis-tchr-info">
                                <h6><?php echo $teacher->name; ?></h6>
                                <span><?php echo !empty($teacher->subject) ? $teacher->subject : 'Teacher'; ?></span>
                                <?php if (!empty($teacher->qualification)) { ?>
                                <small><?php echo $teacher->qualification; ?></small>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>

            <?php if (empty($aAllTeachers)) { ?>
            <div class="gis-empty-state"><i class="fa fa-users"></i><p>No teachers found.</p></div>
            <?php } ?>
        </div>

        <!-- ==================== TAB: Admin Staff ==================== -->
        <div class="gis-tab-panel" id="panel-admin">
            <div class="gis-panel-header">
                <h3><i class="fa fa-id-badge"></i> Admin Staff</h3>
                <p>Our administration team ensuring smooth operations</p>
            </div>

            <!-- Main Admin Message -->
            <?php foreach ($aAdminMain as $admin) { ?>
            <div class="gis-admin-main-card" data-aos="fade-up">
                <div class="gis-admin-photo-col">
                    <?php showImage($admin->photo, ['class' => 'gis-admin-main-photo'], 'contact') ?>
                    <div class="gis-admin-name-tag">
                        <strong><?php echo $admin->name; ?></strong>
                        <span>Administrator</span>
                    </div>
                </div>
                <div class="gis-admin-message-col">
                    <div class="gis-msg-quote"><i class="fa fa-quote-left"></i></div>
                    <p><?php echo $admin->message; ?></p>
                </div>
            </div>
            <?php } ?>

            <!-- Admin Staff Grid -->
            <div class="gis-admin-sub-title">
                <i class="fa fa-users"></i> Administration Team
            </div>
            <div class="row g-3">
                <?php foreach ($aAdminStaff as $staff) { ?>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up">
                    <div class="gis-staff-card">
                        <div class="gis-staff-card-photo">
                            <?php showImage($staff->photo, ['class' => 'gis-staff-card-img'], 'contact') ?>
                        </div>
                        <div class="gis-staff-card-info">
                            <h6><?php echo $staff->name; ?></h6>
                            <span><?php echo !empty($staff->subject) ? $staff->subject : 'Staff'; ?></span>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>

            <?php if (empty($aAdminMain) && empty($aAdminStaff)) { ?>
            <div class="gis-empty-state"><i class="fa fa-building"></i><p>No admin staff found.</p></div>
            <?php } ?>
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

/* ===== TAB SECTION ===== */
.gis-staff-tabs-section { padding: 60px 0 80px; background: linear-gradient(180deg, #f8f9fa 0%, #fff 100%); }

/* Tab Nav */
.gis-tab-nav { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 40px; }
.gis-tab-btn {
    display: flex; align-items: center; gap: 14px; padding: 22px 24px;
    background: #fff; border: 2px solid #e9ecef; border-radius: 16px;
    cursor: pointer; transition: all 0.3s ease; text-align: left;
    box-shadow: 0 4px 15px rgba(5,38,78,0.04);
}
.gis-tab-btn:hover { border-color: rgba(228,192,31,0.4); transform: translateY(-2px); box-shadow: 0 8px 25px rgba(5,38,78,0.08); }
.gis-tab-btn.active { border-color: #E4C01F; background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%); box-shadow: 0 8px 30px rgba(5,38,78,0.2); }

.gis-tab-icon {
    width: 50px; height: 50px; min-width: 50px; border-radius: 12px;
    background: rgba(228,192,31,0.1); display: flex; align-items: center; justify-content: center;
    color: #E4C01F; font-size: 22px; transition: all 0.3s ease;
}
.gis-tab-btn.active .gis-tab-icon { background: rgba(228,192,31,0.2); }

.gis-tab-label strong { display: block; font-size: 16px; font-weight: 700; color: #05264E; margin-bottom: 2px; transition: color 0.3s ease; }
.gis-tab-label span { font-size: 12px; color: #999; }
.gis-tab-btn.active .gis-tab-label strong { color: #fff; }
.gis-tab-btn.active .gis-tab-label span { color: rgba(255,255,255,0.6); }

.gis-tab-count {
    margin-left: auto; width: 36px; height: 36px; border-radius: 50%;
    background: rgba(5,38,78,0.06); display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 700; color: #05264E; transition: all 0.3s ease;
}
.gis-tab-btn.active .gis-tab-count { background: #E4C01F; color: #05264E; }

/* Tab Panels */
.gis-tab-panel { display: none; }
.gis-tab-panel.active { display: block; animation: gisFadeIn 0.3s ease; }
@keyframes gisFadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

/* Panel Header */
.gis-panel-header { margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #f0f0f0; }
.gis-panel-header h3 { font-size: 22px; font-weight: 800; color: #05264E; margin: 0 0 6px 0; display: flex; align-items: center; gap: 12px; }
.gis-panel-header h3 i { color: #E4C01F; font-size: 20px; }
.gis-panel-header p { font-size: 14px; color: #888; margin: 0; }

/* ===== HOD CARDS ===== */
.gis-hod-card {
    background: #fff; border-radius: 16px; padding: 30px 20px; text-align: center;
    box-shadow: 0 6px 25px rgba(5,38,78,0.06); border: 1px solid rgba(5,38,78,0.05);
    transition: all 0.3s ease; height: 100%;
}
.gis-hod-card:hover { transform: translateY(-8px); box-shadow: 0 14px 35px rgba(5,38,78,0.12); border-color: rgba(228,192,31,0.3); }
.gis-hod-photo-wrap { position: relative; display: inline-block; margin-bottom: 18px; }
.gis-hod-img { width: 110px; height: 110px; object-fit: cover; border-radius: 50%; border: 3px solid #E4C01F; }
.gis-hod-photo-ring { position: absolute; top: -5px; left: -5px; width: 120px; height: 120px; border: 2px dashed rgba(228,192,31,0.3); border-radius: 50%; }
.gis-hod-details h5 { font-size: 15px; font-weight: 700; color: #05264E; margin: 0 0 6px 0; }
.gis-hod-dept { display: inline-block; background: rgba(228,192,31,0.12); color: #b8960f; padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.gis-hod-details small { display: block; font-size: 11px; color: #999; margin-top: 6px; }

/* ===== DEPARTMENT PILLS ===== */
.gis-dept-pills { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 30px; }
.gis-dept-pill {
    padding: 8px 20px; border: 1.5px solid #e0e0e0; border-radius: 25px;
    background: #fff; font-size: 13px; font-weight: 600; color: #666;
    cursor: pointer; transition: all 0.3s ease;
}
.gis-dept-pill:hover { border-color: #E4C01F; color: #05264E; }
.gis-dept-pill.active { background: linear-gradient(135deg, #E4C01F, #f0d040); color: #05264E; border-color: #E4C01F; }
.gis-dept-pill span { font-weight: 400; opacity: 0.7; }

/* Department Groups */
.gis-dept-group { display: none; }
.gis-dept-group.active { display: block; animation: gisFadeIn 0.3s ease; }

/* Teacher Cards */
.gis-tchr-card {
    background: #fff; border-radius: 16px; padding: 30px 20px; text-align: center;
    box-shadow: 0 6px 25px rgba(5,38,78,0.06); border: 1px solid rgba(5,38,78,0.05);
    transition: all 0.3s ease; height: 100%;
}
.gis-tchr-card:hover { border-color: rgba(228,192,31,0.3); transform: translateY(-8px); box-shadow: 0 14px 35px rgba(5,38,78,0.12); }
.gis-tchr-photo-wrap { position: relative; display: inline-block; margin-bottom: 18px; }
.gis-tchr-img { width: 110px; height: 110px; object-fit: cover; border-radius: 50%; border: 3px solid #E4C01F; }
.gis-tchr-photo-ring { position: absolute; top: -5px; left: -5px; width: 120px; height: 120px; border: 2px dashed rgba(228,192,31,0.3); border-radius: 50%; }
.gis-tchr-info h6 { font-size: 15px; font-weight: 700; color: #05264E; margin: 0 0 6px 0; }
.gis-tchr-info span { display: inline-block; background: rgba(228,192,31,0.12); color: #b8960f; padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.gis-tchr-info small { display: block; font-size: 11px; color: #999; margin-top: 6px; }

/* ===== ADMIN ===== */
.gis-admin-main-card {
    display: flex; background: #fff; border-radius: 20px; overflow: hidden;
    box-shadow: 0 10px 40px rgba(5,38,78,0.08); border: 1px solid rgba(5,38,78,0.06);
    margin-bottom: 35px;
}
.gis-admin-photo-col {
    flex-shrink: 0; width: 280px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    padding: 35px 25px; text-align: center;
}
.gis-admin-main-photo { width: 150px; height: 180px; object-fit: cover; border-radius: 14px; border: 3px solid #E4C01F; box-shadow: 0 8px 25px rgba(0,0,0,0.2); margin-bottom: 15px; }
.gis-admin-name-tag strong { display: block; font-size: 16px; color: #fff; font-weight: 700; }
.gis-admin-name-tag span { font-size: 12px; color: #E4C01F; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
.gis-admin-message-col { flex: 1; padding: 40px 35px; position: relative; }
.gis-msg-quote { position: absolute; top: 20px; right: 25px; font-size: 40px; color: rgba(228,192,31,0.15); }
.gis-admin-message-col p { font-size: 15px; color: #555; line-height: 1.9; margin: 0; text-align: justify; }

.gis-admin-sub-title { font-size: 16px; font-weight: 700; color: #05264E; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid #f0f0f0; display: flex; align-items: center; gap: 10px; }
.gis-admin-sub-title i { color: #E4C01F; font-size: 18px; }

.gis-staff-card {
    background: #fff; border-radius: 14px; overflow: hidden;
    box-shadow: 0 6px 20px rgba(5,38,78,0.06); border: 1px solid rgba(5,38,78,0.05);
    transition: all 0.3s ease; height: 100%;
}
.gis-staff-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(5,38,78,0.12); border-color: rgba(228,192,31,0.3); }
.gis-staff-card-photo { height: 160px; overflow: hidden; background: linear-gradient(135deg, #f0f0f0, #e0e0e0); display: flex; align-items: center; justify-content: center; }
.gis-staff-card-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }
.gis-staff-card:hover .gis-staff-card-img { transform: scale(1.05); }
.gis-staff-card-info { padding: 14px; text-align: center; }
.gis-staff-card-info h6 { font-size: 14px; font-weight: 700; color: #05264E; margin: 0 0 4px 0; }
.gis-staff-card-info span { display: inline-block; background: rgba(5,38,78,0.06); color: #666; padding: 3px 12px; border-radius: 15px; font-size: 11px; font-weight: 600; }

/* Empty */
.gis-empty-state { text-align: center; padding: 50px 20px; color: #999; }
.gis-empty-state i { font-size: 40px; color: #ddd; display: block; margin-bottom: 12px; }
.gis-empty-state p { font-size: 15px; margin: 0; }

/* ===== RESPONSIVE ===== */
@media (max-width: 991px) {
    .gis-tab-nav { grid-template-columns: 1fr; }
    .gis-admin-main-card { flex-direction: column; }
    .gis-admin-photo-col { width: 100%; padding: 30px; }
}
@media (max-width: 768px) {
    .gis-page-banner { padding: 70px 0 60px; }
    .gis-page-banner h1 { font-size: 30px; }
    .gis-staff-tabs-section { padding: 40px 0 60px; }
    .gis-panel-header h3 { font-size: 18px; }
    .gis-admin-message-col { padding: 25px 20px; }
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

// Department pills
document.querySelectorAll('.gis-dept-pill').forEach(function(pill) {
    pill.addEventListener('click', function() {
        var parent = this.closest('.gis-tab-panel');
        parent.querySelectorAll('.gis-dept-pill').forEach(function(p) { p.classList.remove('active'); });
        parent.querySelectorAll('.gis-dept-group').forEach(function(g) { g.classList.remove('active'); });
        this.classList.add('active');
        parent.querySelector('[data-dept-group="' + this.dataset.dept + '"]').classList.add('active');
    });
});
</script>

<?php require_once('footer.php') ?>
