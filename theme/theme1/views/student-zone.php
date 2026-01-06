<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
                    <div class="breadcrumb__title">
                        <h2 class="heading">Student Zone</h2>
                    </div>
                    <div class="breadcrumb__inner">
                        <ul>
                            <li><a href="<?php echo base_url() ?>">Home</a></li>
                            <li>Student Zone</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Get class parameter from URL
$selectedClass = !empty($_GET['class']) ? $_GET['class'] : '';
$aClassList = getClassList();

// If no class selected, show class selection page
if (empty($selectedClass) || !array_key_exists($selectedClass, $aClassList)) {
    // Class Selection Page
    ?>
    <div class="tab-section pt-5 pb-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center mb-4">
                    <h3>Select Your Class</h3>
                    <p class="text-muted">Choose your class to view examination, assignments, and academic circulars</p>
                </div>
            </div>
            <div class="row">
                <?php
                foreach ($aClassList as $classValue => $className) {
                    $classUrl = base_url('student-zone?class=' . $classValue);
                ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm" style="border: 2px solid #e4c01f; border-radius: 12px; transition: all 0.3s ease; cursor: pointer;" 
                             onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'"
                             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.08)'"
                             onclick="window.location.href='<?php echo $classUrl; ?>'">
                            <div class="card-body text-center p-4">
                                <div style="font-size: 3rem; color: #e4c01f; margin-bottom: 1rem;">
                                    <i class="fa fa-graduation-cap"></i>
                                </div>
                                <h4 class="card-title mb-0" style="color: #333; font-weight: 600;"><?php echo $className; ?></h4>
                                <p class="text-muted mt-2 mb-0">Click to view</p>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <?php
} else {
    // Class Detail Page - Show 3 tabs with filtered data
    $className = getClassName($selectedClass);
    ?>
    <div class="tab-section pt-5 pb-5">
        <div class="container">
            <div class="row mb-3">
                <div class="col-md-12">
                    <a href="<?php echo base_url('student-zone'); ?>" class="btn btn-secondary mb-2">
                        <i class="fa fa-arrow-left"></i> Back to Classes
                    </a>
                    <h3 class="d-inline-block ms-3"><?php echo $className; ?> - Student Zone</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card" style="border: 1px solid #e4c01f;">
                        <!-- Main Tabs -->
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist" style="background: #e4c01f;">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-bold text-white" id="pills-examination-tab" data-bs-toggle="pill" data-bs-target="#pills-examination" type="button" role="tab" aria-controls="pills-examination" aria-selected="true">Examination</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-black" id="pills-assignment-tab" data-bs-toggle="pill" data-bs-target="#pills-assignment" type="button" role="tab" aria-controls="pills-assignment" aria-selected="false">Assignment</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-black" id="pills-academic-circulars-tab" data-bs-toggle="pill" data-bs-target="#pills-academic-circulars" type="button" role="tab" aria-controls="pills-academic-circulars" aria-selected="false">Academic Circulars</button>
                            </li>
                        </ul>
                        
                        <div class="tab-content" id="pills-tabContent">
                            <!-- Examination Tab -->
                            <div class="tab-pane fade show active" id="pills-examination" role="tabpanel" aria-labelledby="pills-examination-tab">
                                <div class="d-flex align-items-start" style="overflow: scroll;">
                                    <div class="nav flex-column nav-pills me-3" style="margin-left: 10px; min-width: 180px;" id="v-pills-examination-tab" role="tablist" aria-orientation="vertical">
                                        <button class="nav-link active" id="v-pills-timetable-tab" data-bs-toggle="pill" data-bs-target="#v-pills-timetable" type="button" role="tab" aria-controls="v-pills-timetable" aria-selected="true">Time Table</button>
                                        <button class="nav-link" id="v-pills-syllabus-tab" data-bs-toggle="pill" data-bs-target="#v-pills-syllabus" type="button" role="tab" aria-controls="v-pills-syllabus" aria-selected="false">Syllabus</button>
                                    </div>
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="tab-content" id="v-pills-examination-tabContent">
                                                    <!-- Time Table -->
                                                    <div class="tab-pane fade show active" id="v-pills-timetable" role="tabpanel" aria-labelledby="v-pills-timetable-tab">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="width:10px;" scope="col">SN</th>
                                                                        <th scope="col">Title</th>
                                                                        <th scope="col">Download</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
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
                                                                    $i = 1;
                                                                    if (!empty($pdfs)) {
                                                                        foreach ($pdfs as $row) {
                                                                    ?>
                                                                            <tr>
                                                                                <td><?php echo $i++ ?></td>
                                                                                <td><?php echo $row->title ?></td>
                                                                                <td><a href="<?php echo mediaUrl($row->file_name) ?>" target="_blank">Download</a></td>
                                                                            </tr>
                                                                    <?php
                                                                        }
                                                                    } else {
                                                                    ?>
                                                                        <tr>
                                                                            <td colspan="3" class="text-center text-muted">No time table available for this class</td>
                                                                        </tr>
                                                                    <?php } ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <!-- Syllabus -->
                                                    <div class="tab-pane fade" id="v-pills-syllabus" role="tabpanel" aria-labelledby="v-pills-syllabus-tab">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="width:10px;" scope="col">SN</th>
                                                                        <th scope="col">Title</th>
                                                                        <th scope="col">Download</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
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
                                                                    $i = 1;
                                                                    if (!empty($pdfs)) {
                                                                        foreach ($pdfs as $row) {
                                                                    ?>
                                                                            <tr>
                                                                                <td><?php echo $i++ ?></td>
                                                                                <td><?php echo $row->title ?></td>
                                                                                <td><a href="<?php echo mediaUrl($row->file_name) ?>" target="_blank">Download</a></td>
                                                                            </tr>
                                                                    <?php
                                                                        }
                                                                    } else {
                                                                    ?>
                                                                        <tr>
                                                                            <td colspan="3" class="text-center text-muted">No syllabus available for this class</td>
                                                                        </tr>
                                                                    <?php } ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Assignment Tab -->
                            <div class="tab-pane fade" id="pills-assignment" role="tabpanel" aria-labelledby="pills-assignment-tab">
                                <div class="d-flex align-items-start" style="overflow: scroll;">
                                    <div class="nav flex-column nav-pills me-3" style="margin-left: 20px; width: 341px;" id="v-pills-assignment-tab" role="tablist" aria-orientation="vertical">
                                        <button class="nav-link active" id="v-pills-weekly-tab" data-bs-toggle="pill" data-bs-target="#v-pills-weekly" type="button" role="tab" aria-controls="v-pills-weekly" aria-selected="true">Weekly Study Material</button>
                                        <button class="nav-link" id="v-pills-practice-tab" data-bs-toggle="pill" data-bs-target="#v-pills-practice" type="button" role="tab" aria-controls="v-pills-practice" aria-selected="false">Practice Sheet</button>
                                        <button class="nav-link" id="v-pills-term1-tab" data-bs-toggle="pill" data-bs-target="#v-pills-term1" type="button" role="tab" aria-controls="v-pills-term1" aria-selected="false">Term-I</button>
                                        <button class="nav-link" id="v-pills-term2-tab" data-bs-toggle="pill" data-bs-target="#v-pills-term2" type="button" role="tab" aria-controls="v-pills-term2" aria-selected="false">Term-II</button>
                                    </div>
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="tab-content" id="v-pills-assignment-tabContent">
                                                    <!-- Weekly Study Material -->
                                                    <div class="tab-pane fade show active" id="v-pills-weekly" role="tabpanel" aria-labelledby="v-pills-weekly-tab">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="width:10px;" scope="col">SN</th>
                                                                        <th scope="col">Title</th>
                                                                        <th scope="col">Download</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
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
                                                                    $i = 1;
                                                                    if (!empty($pdfs)) {
                                                                        foreach ($pdfs as $row) {
                                                                    ?>
                                                                            <tr>
                                                                                <td><?php echo $i++ ?></td>
                                                                                <td><?php echo $row->title ?></td>
                                                                                <td><a href="<?php echo mediaUrl($row->file_name) ?>" target="_blank">Download</a></td>
                                                                            </tr>
                                                                    <?php
                                                                        }
                                                                    } else {
                                                                    ?>
                                                                        <tr>
                                                                            <td colspan="3" class="text-center text-muted">No weekly study material available for this class</td>
                                                                        </tr>
                                                                    <?php } ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <!-- Practice Sheet -->
                                                    <div class="tab-pane fade" id="v-pills-practice" role="tabpanel" aria-labelledby="v-pills-practice-tab">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="width:10px;" scope="col">SN</th>
                                                                        <th scope="col">Title</th>
                                                                        <th scope="col">Download</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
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
                                                                    $i = 1;
                                                                    if (!empty($pdfs)) {
                                                                        foreach ($pdfs as $row) {
                                                                    ?>
                                                                            <tr>
                                                                                <td><?php echo $i++ ?></td>
                                                                                <td><?php echo $row->title ?></td>
                                                                                <td><a href="<?php echo mediaUrl($row->file_name) ?>" target="_blank">Download</a></td>
                                                                            </tr>
                                                                    <?php
                                                                        }
                                                                    } else {
                                                                    ?>
                                                                        <tr>
                                                                            <td colspan="3" class="text-center text-muted">No practice sheet available for this class</td>
                                                                        </tr>
                                                                    <?php } ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <!-- Term-I -->
                                                    <div class="tab-pane fade" id="v-pills-term1" role="tabpanel" aria-labelledby="v-pills-term1-tab">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="width:10px;" scope="col">SN</th>
                                                                        <th scope="col">Title</th>
                                                                        <th scope="col">Download</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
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
                                                                    $i = 1;
                                                                    if (!empty($pdfs)) {
                                                                        foreach ($pdfs as $row) {
                                                                    ?>
                                                                            <tr>
                                                                                <td><?php echo $i++ ?></td>
                                                                                <td><?php echo $row->title ?></td>
                                                                                <td><a href="<?php echo mediaUrl($row->file_name) ?>" target="_blank">Download</a></td>
                                                                            </tr>
                                                                    <?php
                                                                        }
                                                                    } else {
                                                                    ?>
                                                                        <tr>
                                                                            <td colspan="3" class="text-center text-muted">No Term-I material available for this class</td>
                                                                        </tr>
                                                                    <?php } ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <!-- Term-II -->
                                                    <div class="tab-pane fade" id="v-pills-term2" role="tabpanel" aria-labelledby="v-pills-term2-tab">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="width:10px;" scope="col">SN</th>
                                                                        <th scope="col">Title</th>
                                                                        <th scope="col">Download</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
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
                                                                    $i = 1;
                                                                    if (!empty($pdfs)) {
                                                                        foreach ($pdfs as $row) {
                                                                    ?>
                                                                            <tr>
                                                                                <td><?php echo $i++ ?></td>
                                                                                <td><?php echo $row->title ?></td>
                                                                                <td><a href="<?php echo mediaUrl($row->file_name) ?>" target="_blank">Download</a></td>
                                                                            </tr>
                                                                    <?php
                                                                        }
                                                                    } else {
                                                                    ?>
                                                                        <tr>
                                                                            <td colspan="3" class="text-center text-muted">No Term-II material available for this class</td>
                                                                        </tr>
                                                                    <?php } ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Academic Circulars Tab -->
                            <div class="tab-pane fade" id="pills-academic-circulars" role="tabpanel" aria-labelledby="pills-academic-circulars-tab">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th style="width:10px;" scope="col">SN</th>
                                                            <th scope="col">Title</th>
                                                            <th scope="col">Download</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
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
                                                        $i = 1;
                                                        if (!empty($pdfs)) {
                                                            foreach ($pdfs as $row) {
                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $i++ ?></td>
                                                                    <td><?php echo $row->title ?></td>
                                                                    <td><a href="<?php echo mediaUrl($row->file_name) ?>" target="_blank">Download</a></td>
                                                                </tr>
                                                        <?php
                                                            }
                                                        } else {
                                                        ?>
                                                            <tr>
                                                                <td colspan="3" class="text-center text-muted">No academic circulars available for this class</td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}
?>

<?php require_once('footer.php') ?>
