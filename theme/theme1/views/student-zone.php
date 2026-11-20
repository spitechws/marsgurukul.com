<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<!-- Page Banner -->
<section class="gis-page-banner" style="background-image: linear-gradient(135deg, rgba(5,38,78,0.92) 0%, rgba(3,26,54,0.88) 100%), url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="gis-banner-content" data-aos="fade-up">
            <span class="gis-banner-badge">For Students</span>
            <h1>Student Zone</h1>
            <p>Access your exams, assignments, and academic resources</p>
        </div>
    </div>
</section>

<?php
// Get class parameter from URL
$selectedClass = !empty($_GET['class']) ? $_GET['class'] : '';
$aClassList = getClassList();

// If no class selected, show class selection page
if (empty($selectedClass) || !array_key_exists($selectedClass, $aClassList)) {
?>

<!-- Class Selection -->
<section class="gis-sz-section">
    <div class="container">
        <div class="gis-sz-intro text-center" data-aos="fade-up">
            <span class="gis-section-badge">Select Class</span>
            <h2>Choose Your <span>Class</span></h2>
            <p>Select your class to view examination, assignments, and academic circulars</p>
        </div>
        <div class="row g-4">
            <?php
            foreach ($aClassList as $classValue => $className) {
                $classUrl = base_url('student-zone?class=' . $classValue);
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up">
                <a href="<?php echo $classUrl; ?>" class="gis-class-card">
                    <div class="gis-class-card-icon">
                        <i class="fa fa-graduation-cap"></i>
                    </div>
                    <h4><?php echo $className; ?></h4>
                    <span>Click to view resources</span>
                    <div class="gis-class-card-arrow">
                        <i class="fa fa-arrow-right"></i>
                    </div>
                </a>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php
} else {
    // Class Detail Page
    $className = getClassName($selectedClass);
?>

<!-- Class Detail Section -->
<section class="gis-sz-detail">
    <div class="container">
        <!-- Back & Title -->
        <div class="gis-sz-detail-header" data-aos="fade-up">
            <a href="<?php echo base_url('student-zone'); ?>" class="gis-back-btn">
                <i class="fa fa-arrow-left"></i> Back to Classes
            </a>
            <div class="gis-sz-class-title">
                <div>
                    <h2><?php echo $className; ?> — Student Zone</h2>
                    <span>Access your academic resources below</span>
                </div>
                <div class="gis-sz-class-badge">
                    <i class="fa fa-graduation-cap"></i>
                    <span><?php echo $className; ?></span>
                </div>
            </div>
        </div>

        <!-- Main Tabs -->
        <div class="gis-sz-tabs-wrapper" data-aos="fade-up">
            <div class="gis-sz-main-tabs">
                <button class="gis-sz-tab active" data-tab="examination">
                    <i class="fa fa-clipboard-list"></i> Examination
                </button>
                <button class="gis-sz-tab" data-tab="assignment">
                    <i class="fa fa-tasks"></i> Assignment
                </button>
                <button class="gis-sz-tab" data-tab="circulars">
                    <i class="fa fa-bullhorn"></i> Academic Circulars
                </button>
            </div>

            <!-- Tab Content -->
            <div class="gis-sz-tab-content">
                <!-- Examination Tab -->
                <div class="gis-sz-tab-panel active" id="tab-examination">
                    <div class="gis-sz-sub-tabs">
                        <button class="gis-sz-sub-tab active" data-subtab="timetable">Time Table</button>
                        <button class="gis-sz-sub-tab" data-subtab="syllabus">Syllabus</button>
                    </div>
                    <div class="gis-sz-sub-panel active" id="subtab-timetable">
                        <?php
                        $ci = &get_instance();
                        $ci->db->select('*');
                        $ci->db->from(tbl_prefix() . 'uploads');
                        $ci->db->where('category', 'exam_time_table');
                        $ci->db->group_start();
                        $ci->db->where('class', $selectedClass);
                        $ci->db->or_where('class', NULL);
                        $ci->db->group_end();
                        $ci->db->order_by('created_date', 'DESC');
                        $pdfs = $ci->db->get()->result();
                        renderFileTable($pdfs, 'No time table available for this class');
                        ?>
                    </div>
                    <div class="gis-sz-sub-panel" id="subtab-syllabus">
                        <?php
                        $ci->db->select('*');
                        $ci->db->from(tbl_prefix() . 'uploads');
                        $ci->db->where('category', 'syllabus');
                        $ci->db->group_start();
                        $ci->db->where('class', $selectedClass);
                        $ci->db->or_where('class', NULL);
                        $ci->db->group_end();
                        $ci->db->order_by('created_date', 'DESC');
                        $pdfs = $ci->db->get()->result();
                        renderFileTable($pdfs, 'No syllabus available for this class');
                        ?>
                    </div>
                </div>

                <!-- Assignment Tab -->
                <div class="gis-sz-tab-panel" id="tab-assignment">
                    <div class="gis-sz-sub-tabs">
                        <button class="gis-sz-sub-tab active" data-subtab="weekly">Weekly Study Material</button>
                        <button class="gis-sz-sub-tab" data-subtab="practice">Practice Sheet</button>
                        <button class="gis-sz-sub-tab" data-subtab="term1">Term-I</button>
                        <button class="gis-sz-sub-tab" data-subtab="term2">Term-II</button>
                    </div>
                    <div class="gis-sz-sub-panel active" id="subtab-weekly">
                        <?php
                        $ci->db->select('*');
                        $ci->db->from(tbl_prefix() . 'uploads');
                        $ci->db->where('category', 'weekly_study_material');
                        $ci->db->group_start();
                        $ci->db->where('class', $selectedClass);
                        $ci->db->or_where('class', NULL);
                        $ci->db->group_end();
                        $ci->db->order_by('created_date', 'DESC');
                        $pdfs = $ci->db->get()->result();
                        renderFileTable($pdfs, 'No weekly study material available for this class');
                        ?>
                    </div>
                    <div class="gis-sz-sub-panel" id="subtab-practice">
                        <?php
                        $ci->db->select('*');
                        $ci->db->from(tbl_prefix() . 'uploads');
                        $ci->db->where('category', 'practice_sheet');
                        $ci->db->group_start();
                        $ci->db->where('class', $selectedClass);
                        $ci->db->or_where('class', NULL);
                        $ci->db->group_end();
                        $ci->db->order_by('created_date', 'DESC');
                        $pdfs = $ci->db->get()->result();
                        renderFileTable($pdfs, 'No practice sheet available for this class');
                        ?>
                    </div>
                    <div class="gis-sz-sub-panel" id="subtab-term1">
                        <?php
                        $ci->db->select('*');
                        $ci->db->from(tbl_prefix() . 'uploads');
                        $ci->db->where('category', 'term_i');
                        $ci->db->group_start();
                        $ci->db->where('class', $selectedClass);
                        $ci->db->or_where('class', NULL);
                        $ci->db->group_end();
                        $ci->db->order_by('created_date', 'DESC');
                        $pdfs = $ci->db->get()->result();
                        renderFileTable($pdfs, 'No Term-I material available for this class');
                        ?>
                    </div>
                    <div class="gis-sz-sub-panel" id="subtab-term2">
                        <?php
                        $ci->db->select('*');
                        $ci->db->from(tbl_prefix() . 'uploads');
                        $ci->db->where('category', 'term_ii');
                        $ci->db->group_start();
                        $ci->db->where('class', $selectedClass);
                        $ci->db->or_where('class', NULL);
                        $ci->db->group_end();
                        $ci->db->order_by('created_date', 'DESC');
                        $pdfs = $ci->db->get()->result();
                        renderFileTable($pdfs, 'No Term-II material available for this class');
                        ?>
                    </div>
                </div>

                <!-- Academic Circulars Tab -->
                <div class="gis-sz-tab-panel" id="tab-circulars">
                    <?php
                    $ci->db->select('*');
                    $ci->db->from(tbl_prefix() . 'uploads');
                    $ci->db->where('category', 'academic_calendar');
                    $ci->db->group_start();
                    $ci->db->where('class', $selectedClass);
                    $ci->db->or_where('class', NULL);
                    $ci->db->group_end();
                    $ci->db->order_by('created_date', 'DESC');
                    $pdfs = $ci->db->get()->result();
                    renderFileTable($pdfs, 'No academic circulars available for this class');
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
}

// Helper function to render file table
function renderFileTable($pdfs, $emptyMsg) {
?>
<div class="gis-sz-table-wrap">
    <table class="gis-sz-table">
        <thead>
            <tr>
                <th>SN</th>
                <th>Title</th>
                <th>Download</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($pdfs)) {
                $i = 1;
                foreach ($pdfs as $row) {
            ?>
            <tr>
                <td><span class="gis-sn-num"><?php echo $i++; ?></span></td>
                <td class="gis-file-title"><?php echo $row->title; ?></td>
                <td>
                    <a href="<?php echo mediaUrl($row->file_name); ?>" target="_blank" class="gis-download-btn">
                        <i class="fa fa-download"></i> Download
                    </a>
                </td>
            </tr>
            <?php
                }
            } else {
            ?>
            <tr>
                <td colspan="3" class="gis-empty-row">
                    <i class="fa fa-folder-open"></i> <?php echo $emptyMsg; ?>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php
}
?>

<style>
.gis-page-banner {
    padding: 100px 0 80px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.gis-page-banner::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: url(<?php echo siteAsset('img/counter.jpg') ?>) center/cover no-repeat;
    z-index: -1;
}
.gis-banner-content { position: relative; z-index: 2; }
.gis-banner-badge {
    display: inline-block;
    background: rgba(228,192,31,0.15);
    border: 1px solid rgba(228,192,31,0.3);
    color: #E4C01F;
    padding: 8px 22px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 18px;
}
.gis-banner-content h1 { font-size: 42px; font-weight: 800; color: #fff; margin: 0 0 12px 0; }
.gis-banner-content p { font-size: 16px; color: rgba(255,255,255,0.7); margin: 0 auto; max-width: 500px; }
.gis-section-badge {
    display: inline-block;
    background: linear-gradient(135deg, #E4C01F 0%, #f0d040 100%);
    color: #05264E;
    padding: 7px 18px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 15px;
}

/* Class Selection */
.gis-sz-section {
    padding: 70px 0 80px;
    background: linear-gradient(180deg, #f8f9fa 0%, #fff 100%);
}
.gis-sz-intro { margin-bottom: 45px; }
.gis-sz-intro h2 { font-size: 30px; font-weight: 800; color: #05264E; margin: 0 0 10px 0; }
.gis-sz-intro h2 span { color: #E4C01F; }
.gis-sz-intro p { font-size: 15px; color: #666; margin: 0; }

.gis-class-card {
    display: block;
    background: #fff;
    border-radius: 16px;
    padding: 30px 20px;
    text-align: center;
    text-decoration: none !important;
    box-shadow: 0 6px 25px rgba(5,38,78,0.06);
    border: 2px solid rgba(228,192,31,0.15);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}
.gis-class-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 14px 40px rgba(5,38,78,0.14);
    border-color: #E4C01F;
}
.gis-class-card-icon {
    width: 60px; height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 15px;
    box-shadow: 0 6px 18px rgba(5,38,78,0.2);
}
.gis-class-card-icon i { font-size: 24px; color: #E4C01F; }
.gis-class-card h4 { font-size: 18px; font-weight: 700; color: #05264E; margin: 0 0 5px 0; }
.gis-class-card > span { font-size: 12px; color: #999; }
.gis-class-card-arrow {
    position: absolute; bottom: 12px; right: 14px;
    color: rgba(228,192,31,0.3); font-size: 14px;
    transition: all 0.3s ease;
}
.gis-class-card:hover .gis-class-card-arrow { color: #E4C01F; transform: translateX(4px); }

/* Class Detail */
.gis-sz-detail {
    padding: 50px 0 80px;
    background: linear-gradient(180deg, #f8f9fa 0%, #fff 100%);
}
.gis-sz-detail-header { margin-bottom: 30px; }
.gis-back-btn {
    display: inline-flex; align-items: center; gap: 10px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    color: #fff !important; padding: 10px 24px; border-radius: 30px;
    text-decoration: none !important; font-size: 14px; font-weight: 600;
    transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(5,38,78,0.25);
    margin-bottom: 20px;
}
.gis-back-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(5,38,78,0.35); color: #E4C01F !important; }

.gis-sz-class-title {
    display: flex; align-items: center; justify-content: space-between;
    background: #fff; border-radius: 16px; padding: 25px 30px;
    box-shadow: 0 6px 25px rgba(5,38,78,0.06);
    border: 1px solid rgba(5,38,78,0.05);
    border-left: 4px solid #E4C01F;
}
.gis-sz-class-title h2 { font-size: 22px; font-weight: 700; color: #05264E; margin: 0 0 4px 0; }
.gis-sz-class-title span { font-size: 13px; color: #888; }
.gis-sz-class-badge {
    display: flex; align-items: center; gap: 10px;
    background: linear-gradient(135deg, #E4C01F 0%, #f0d040 100%);
    color: #05264E; padding: 10px 20px; border-radius: 30px;
    font-weight: 700; font-size: 14px;
}

/* Tabs */
.gis-sz-tabs-wrapper {
    background: #fff; border-radius: 20px; overflow: hidden;
    box-shadow: 0 10px 40px rgba(5,38,78,0.08);
    border: 1px solid rgba(5,38,78,0.06);
}
.gis-sz-main-tabs {
    display: flex; background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    padding: 0; overflow-x: auto;
}
.gis-sz-tab {
    flex: 1; padding: 18px 20px; border: none; background: transparent;
    color: rgba(255,255,255,0.6); font-size: 14px; font-weight: 600;
    cursor: pointer; transition: all 0.3s ease;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    border-bottom: 3px solid transparent;
    white-space: nowrap;
}
.gis-sz-tab:hover { color: #fff; background: rgba(255,255,255,0.05); }
.gis-sz-tab.active {
    color: #E4C01F; border-bottom-color: #E4C01F;
    background: rgba(228,192,31,0.08);
}
.gis-sz-tab i { font-size: 16px; }

.gis-sz-tab-content { padding: 0; }
.gis-sz-tab-panel { display: none; }
.gis-sz-tab-panel.active { display: block; }

/* Sub Tabs */
.gis-sz-sub-tabs {
    display: flex; gap: 0; background: #f8f9fa;
    border-bottom: 1px solid #e9ecef; padding: 0 20px; overflow-x: auto;
}
.gis-sz-sub-tab {
    padding: 14px 20px; border: none; background: transparent;
    color: #666; font-size: 13px; font-weight: 600;
    cursor: pointer; transition: all 0.3s ease;
    border-bottom: 3px solid transparent;
    white-space: nowrap;
}
.gis-sz-sub-tab:hover { color: #05264E; }
.gis-sz-sub-tab.active {
    color: #05264E; border-bottom-color: #E4C01F;
    background: #fff;
}

.gis-sz-sub-panel { display: none; padding: 25px; }
.gis-sz-sub-panel.active { display: block; }

/* Table */
.gis-sz-table-wrap { overflow-x: auto; }
.gis-sz-table {
    width: 100%; border-collapse: separate; border-spacing: 0;
    border-radius: 12px; overflow: hidden;
    border: 1px solid #e9ecef;
}
.gis-sz-table thead th {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    color: #fff; font-size: 13px; font-weight: 600;
    padding: 14px 18px; text-transform: uppercase;
    letter-spacing: 0.5px; border: none;
}
.gis-sz-table tbody td {
    padding: 14px 18px; font-size: 14px; color: #333;
    border-bottom: 1px solid #f0f0f0; vertical-align: middle;
}
.gis-sz-table tbody tr:last-child td { border-bottom: none; }
.gis-sz-table tbody tr:hover { background: #f8f9fa; }

.gis-sn-num {
    display: inline-flex; align-items: center; justify-content: center;
    width: 28px; height: 28px; border-radius: 50%;
    background: rgba(5,38,78,0.08); color: #05264E;
    font-size: 12px; font-weight: 700;
}
.gis-file-title { font-weight: 600; color: #05264E; }

.gis-download-btn {
    display: inline-flex; align-items: center; gap: 6px;
    background: linear-gradient(135deg, #E4C01F 0%, #f0d040 100%);
    color: #05264E !important; padding: 6px 16px; border-radius: 20px;
    font-size: 13px; font-weight: 600; text-decoration: none !important;
    transition: all 0.3s ease;
}
.gis-download-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(228,192,31,0.3);
}

.gis-empty-row {
    text-align: center !important; padding: 35px !important;
    color: #999; font-style: italic;
}
.gis-empty-row i { color: #E4C01F; margin-right: 6px; }

/* Tab panel without sub-tabs (circulars) */
#tab-circulars { padding: 25px; }

@media (max-width: 768px) {
    .gis-page-banner { padding: 70px 0 60px; }
    .gis-page-banner h1 { font-size: 30px; }
    .gis-sz-intro h2 { font-size: 24px; }
    .gis-sz-class-title { flex-direction: column; gap: 15px; text-align: center; }
    .gis-sz-tab { padding: 14px 12px; font-size: 12px; }
    .gis-sz-tab span { display: none; }
    .gis-sz-sub-tabs { padding: 0 10px; }
    .gis-sz-sub-tab { padding: 12px 14px; font-size: 12px; }
    .gis-sz-sub-panel, #tab-circulars { padding: 15px; }
}
</style>

<script>
// Main tabs
document.querySelectorAll('.gis-sz-tab').forEach(function(tab) {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.gis-sz-tab').forEach(function(t) { t.classList.remove('active'); });
        document.querySelectorAll('.gis-sz-tab-panel').forEach(function(p) { p.classList.remove('active'); });
        this.classList.add('active');
        document.getElementById('tab-' + this.dataset.tab).classList.add('active');
    });
});
// Sub tabs
document.querySelectorAll('.gis-sz-sub-tab').forEach(function(tab) {
    tab.addEventListener('click', function() {
        var parent = this.closest('.gis-sz-tab-panel');
        parent.querySelectorAll('.gis-sz-sub-tab').forEach(function(t) { t.classList.remove('active'); });
        parent.querySelectorAll('.gis-sz-sub-panel').forEach(function(p) { p.classList.remove('active'); });
        this.classList.add('active');
        parent.querySelector('#subtab-' + this.dataset.subtab).classList.add('active');
    });
});
</script>

<?php require_once('footer.php') ?>
