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
$aTeachers = get_rows('contact', ['designation' => 'teacher', 'department !=' => '0']);
$aAdminMain = get_rows('contact', ['designation' => 'administrator']);
$aAdminStaff = get_rows('contact', ['designation' => 'teacher', 'department' => '0']);
?>

<!-- ==================== ACADEMIC STAFF ==================== -->
<section class="gis-academic-section">
    <div class="container">
        <!-- Section Title -->
        <div class="gis-sec-title" data-aos="fade-up">
            <div class="gis-sec-title-line"></div>
            <div>
                <span class="gis-sec-badge">Faculty</span>
                <h2>Academic Staff</h2>
            </div>
        </div>

        <!-- HODs -->
        <?php if (!empty($aHODs)) { ?>
        <div class="gis-hods-wrap">
            <div class="gis-sub-title" data-aos="fade-up">
                <i class="fa fa-user-tie"></i> Head of Departments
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
        </div>
        <?php } ?>

        <!-- Subject Teachers -->
        <?php if (!empty($aTeachers)) { ?>
        <div class="gis-teachers-wrap">
            <div class="gis-sub-title" data-aos="fade-up">
                <i class="fa fa-chalkboard-teacher"></i> Subject Teachers
            </div>
            <div class="row g-3">
                <?php foreach ($aTeachers as $teacher) { ?>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up">
                    <div class="gis-tchr-card">
                        <div class="gis-tchr-photo">
                            <?php showImage($teacher->photo, ['class' => 'gis-tchr-img'], 'contact') ?>
                        </div>
                        <div class="gis-tchr-info">
                            <h6><?php echo $teacher->name; ?></h6>
                            <span><?php echo !empty($teacher->subject) ? $teacher->subject : 'Teacher'; ?></span>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
        <?php } ?>

        <?php if (empty($aHODs) && empty($aTeachers)) { ?>
        <div class="gis-empty-state" data-aos="fade-up">
            <i class="fa fa-users"></i>
            <p>Academic staff details will be updated soon.</p>
        </div>
        <?php } ?>
    </div>
</section>

<!-- ==================== ADMIN STAFF ==================== -->
<section class="gis-admin-section">
    <div class="container">
        <!-- Section Title -->
        <div class="gis-sec-title" data-aos="fade-up">
            <div class="gis-sec-title-line"></div>
            <div>
                <span class="gis-sec-badge">Administration</span>
                <h2>Admin Staff</h2>
            </div>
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
        <?php if (!empty($aAdminStaff)) { ?>
        <div class="gis-admin-staff-wrap">
            <div class="gis-sub-title" data-aos="fade-up">
                <i class="fa fa-id-badge"></i> Administration Team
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
        </div>
        <?php } ?>

        <?php if (empty($aAdminMain) && empty($aAdminStaff)) { ?>
        <div class="gis-empty-state" data-aos="fade-up">
            <i class="fa fa-building"></i>
            <p>Admin staff details will be updated soon.</p>
        </div>
        <?php } ?>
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

/* ===== SECTION TITLES ===== */
.gis-sec-title { display: flex; align-items: center; gap: 18px; margin-bottom: 40px; }
.gis-sec-title-line { width: 4px; height: 50px; background: linear-gradient(180deg, #E4C01F, #05264E); border-radius: 4px; }
.gis-sec-badge { display: inline-block; background: linear-gradient(135deg, #E4C01F, #f0d040); color: #05264E; padding: 4px 14px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
.gis-sec-title h2 { font-size: 28px; font-weight: 800; color: #05264E; margin: 4px 0 0 0; }

.gis-sub-title { font-size: 16px; font-weight: 700; color: #05264E; margin-bottom: 25px; padding-bottom: 12px; border-bottom: 2px solid #f0f0f0; display: flex; align-items: center; gap: 10px; }
.gis-sub-title i { color: #E4C01F; font-size: 18px; }

/* ===== ACADEMIC SECTION ===== */
.gis-academic-section { padding: 70px 0; background: #fff; }

/* HOD Cards */
.gis-hods-wrap { margin-bottom: 50px; }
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

/* Teacher Cards */
.gis-teachers-wrap { margin-top: 10px; }
.gis-tchr-card {
    display: flex; align-items: center; gap: 14px;
    background: #fff; border-radius: 12px; padding: 14px 18px;
    box-shadow: 0 4px 15px rgba(5,38,78,0.05); border: 1px solid rgba(5,38,78,0.05);
    transition: all 0.3s ease; height: 100%;
}
.gis-tchr-card:hover { border-color: rgba(228,192,31,0.3); transform: translateY(-3px); box-shadow: 0 8px 25px rgba(5,38,78,0.1); }
.gis-tchr-photo { flex-shrink: 0; }
.gis-tchr-img { width: 55px; height: 55px; object-fit: cover; border-radius: 50%; border: 2px solid #E4C01F; }
.gis-tchr-info h6 { font-size: 14px; font-weight: 700; color: #05264E; margin: 0 0 3px 0; }
.gis-tchr-info span { font-size: 12px; color: #888; }

/* ===== ADMIN SECTION ===== */
.gis-admin-section { padding: 70px 0 80px; background: linear-gradient(180deg, #f8f9fa 0%, #fff 100%); }

/* Admin Main Card */
.gis-admin-main-card {
    display: flex; gap: 0; background: #fff; border-radius: 20px; overflow: hidden;
    box-shadow: 0 10px 40px rgba(5,38,78,0.08); border: 1px solid rgba(5,38,78,0.06);
    margin-bottom: 40px;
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

/* Admin Staff Cards */
.gis-admin-staff-wrap { margin-top: 10px; }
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
    .gis-admin-main-card { flex-direction: column; }
    .gis-admin-photo-col { width: 100%; padding: 30px; }
}
@media (max-width: 768px) {
    .gis-page-banner { padding: 70px 0 60px; }
    .gis-page-banner h1 { font-size: 30px; }
    .gis-academic-section, .gis-admin-section { padding: 50px 0; }
    .gis-sec-title h2 { font-size: 22px; }
    .gis-admin-message-col { padding: 25px 20px; }
}
</style>

<?php require_once('footer.php') ?>
