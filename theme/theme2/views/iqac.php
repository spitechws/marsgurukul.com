<?php require_once 'header.php' ?>
<?php require_once 'menu.php' ?>

<?php
function iqacFiles($category)
{
    return get_rows('uploads', ['module' => 'iqac', 'category' => $category]);
}
?>

<section class="pb-5 mt-3">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="abt-title">
                    <h2>Internal Quality Assessment Cell</h2>
                </div>
            </div>
            <p>The IQAC of our institution was established on dated 1st January 2015 and is committed to achieve academic and administrative excellence. It is an integral part of the academic institution for catering quality education to students for their holistic development.</p>
            <div class="pb-5">
                <p style="font-weight: bold;">Objectives:</p>
                <ul>
                    <?php
                    $objectives = [
                        'To ensure excellence in academic and administrative performance of the college.',
                        'To promote teachers and staff quality by implementing quality culture & best practices and ensure coordination among various activities.',
                        'Ensuring effective resource mobilization with financial team.',
                        'Promote ICT based teaching and learning practices.',
                        'Implantation of modern LMS (learning Management System).',
                        'Ensure effective student support and progression',
                        'Initiate inter-college linkage and industrial and social MOUs for student and faculties to ensure efficient academic output.'
                    ];
                    foreach ($objectives as $item) {
                    ?>
                        <li><i class="fa fa-hand-o-right text-danger"></i><?php echo $item; ?></li>
                    <?php
                    }
                    ?>
                </ul>
            </div>
            <div>
                <p style="font-weight:bold;">Functions:</p>
                <ul>
                    <?php
                    $functions = [
                        'Drafting quality benchmarks for academic and administrative work of the college so that they meet quality parameters of higher education.',
                        'Facilitating the quality education to students and evaluate their support and progression',
                        'Collection, analysis of student, alumni, parent and employee feedback and to take necessary action.',
                        'Organization of workshops, seminars, conferences, symposia and in-house programme/activity to quality of staff (teaching and non-teaching) with proper documentation.',
                        'Monitoring of Management information System and ensure organized of documentation & internal communication',
                        'Preparation and submission of the Annual Quality Assurance Report (AQAR) report each year as per the NAAC guidelines.'
                    ];
                    foreach ($functions as $item) {
                    ?>
                        <li><i class="fa fa-hand-o-right text-danger"></i><?php echo $item; ?></li>
                    <?php
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="abt-title">
                    <h2 class="">No of Meeting – 2 to 4 yearly</h2>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>

                            <th>IQAC Composition</th>
                            <th>No of Meeting</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($aMeeting) && is_array($aMeeting)) {
                            foreach ($aMeeting as $row) {
                        ?>
                                <tr>
                                    <td><?php echo $row->composition ?></td>
                                    <td><?php echo $row->no_of_meeting ?></td>
                                </tr>
                        <?php
                            }
                        }
                        ?>

                        <?php
                        $files = iqacFiles('iqac_composition');
                        foreach ($files as $item) {
                            $url = base_url(MEDIA_IQAC . $item->file_name);
                        ?>
                            <tr>
                                <td><?php echo $item->title; ?></td>
                                <td>
                                    <a style="color:red !important;" href="<?php echo $url; ?>">View</a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>


        </div>
    </div>
</section>

<div class="container">
    <h3>Link to the document</h3>
</div>

<section class="pb-5">
    <div class="card-1">
        <div class="container">
            <div class="row">
                <div class="col-md-2">
                    <p style="font-weight: bold;">AQAR Link</p>
                    <ul>
                        <?php
                        $files = iqacFiles('aqar_link');
                        foreach ($files as $item) {
                        ?>
                            <li>
                                <i class="fa fa-hand-o-right text-danger"></i>
                                <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                                    <?php echo $item->title; ?>
                                </a>
                            </li>
                        <?php
                        }
                        ?>
                    </ul>
                </div>
                <div class="col-md-3">
                    <p style="font-weight: bold;">Student Satisfaction Survey</p>
                    <ul>
                        <?php
                        $files = iqacFiles('student_satisfaction_survey');
                        foreach ($files as $item) { ?>
                            <li>
                                <i class="fa fa-hand-o-right text-danger"></i>
                                <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                                    <?php echo $item->title; ?>
                                </a>
                            </li>
                        <?php
                        }
                        ?>
                    </ul>
                </div>
                <div class="col-md-2">
                    <p style="font-weight: bold;">Procedure and Policies</p>
                    <ul>
                        <?php
                        $files = iqacFiles('procedure_and_policies');
                        foreach ($files as $item) { ?>
                            <li>
                                <i class="fa fa-hand-o-right text-danger"></i>
                                <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                                    <?php echo $item->title; ?>
                                </a>
                            </li>
                        <?php
                        }
                        ?>
                    </ul>
                </div>
                <div class="col-md-2">
                    <p style="font-weight: bold;">Best Practices</p>
                    <ul>
                        <?php
                        $files = iqacFiles('best-practices');
                        foreach ($files as $item) { ?>
                            <li>
                                <i class="fa fa-hand-o-right text-danger"></i>
                                <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                                    <?php echo $item->title; ?>
                                </a>
                            </li>
                        <?php
                        }
                        ?>
                    </ul>
                </div>

                <div class="col-md-2">
                    <p style="font-weight: bold;">Distinctiveness</p>
                    <ul>
                        <?php
                        $files = iqacFiles('distinctiveness');
                        foreach ($files as $item) { ?>
                            <li>
                                <i class="fa fa-hand-o-right text-danger"></i>
                                <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                                    <?php echo $item->title; ?>
                                </a>
                            </li>
                        <?php
                        }
                        ?>
                    </ul>
                </div>
            </div>

        </div>
    </div>

</section>

<section class="pb-5">
    <div class="container">
        <div class="card-1">
            <div class="abt-title">
                <h2 class="">Programme Outcome and Course Outcome </h2>
            </div>
            <div class="row">
                <?php
                $files = iqacFiles('programme_outcome_and_course_outcome');
                foreach ($files as $item) { ?>
                    <div class="col-md-3 col-12">
                        <i class="fa fa-hand-o-right text-danger"></i>
                        <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                            <?php echo $item->title; ?>
                        </a>
                    </div>
                <?php
                }
                ?>

            </div>
        </div>
    </div>
</section>

<section class="pb-5">
    <div class=" container">
        <div class="row">
            <div class="col-md-12">
                <div class="abt-title">
                    <h2>List of Cells and Committees of the College </h2>
                </div>
                <p>(a) Anti-ragging Cell: Dr. Pratap Pandey, Coordinator (Contact on 9300311237)</p>
                <p>(b) Grievance Redressal Cell: Mr. Vijay Vaishnav, Coordinator (Contact on 9907119384)</p>
                <p>(c) Women Cell (Shakti): Dr. Geeta Tiwari, Coordinator (Contact on 9131660016)</p>
            </div>
            <div class="col-md-12">
                <div class="card-1">
                    <div class="abt-title">
                        <h2 class="">Feedback: </h2>
                    </div>
                    <ul>
                        <?php
                        $files = iqacFiles('feedback');
                        foreach ($files as $item) { ?>

                            <li>
                                <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                                    <i class="fa fa-hand-o-right text-danger"></i> <?php echo $item->title; ?>
                                </a>
                            </li>
                        <?php
                        }
                        ?>
                    </ul>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card-1">
                    <div class="abt-title">
                        <h2 class="">Audit : </h2>
                    </div>
                    <ul>
                        <?php
                        $files = iqacFiles('audit');
                        foreach ($files as $item) {
                        ?>
                            <li>
                                <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                                    <i class="fa fa-hand-o-right text-danger"></i> <?php echo $item->title; ?>
                                </a>
                            </li>
                        <?php
                        }
                        ?>
                    </ul>
                </div>
            </div>
            <div class="col-md-12">
                <div class="abt-title">
                    <h2>Facilities for Divyangjan : </h2>
                </div>
                <div class="card-1">
                    <?php
                    $files = iqacFiles('facilities_for_divyangjan');
                    foreach ($files as $item) { ?>

                        <i class="fa fa-hand-o-right text-danger"></i>
                        <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                            <?php echo $item->title; ?>
                        </a>

                    <?php
                    }
                    ?>
                </div>
            </div>
            <div class="col-md-12">
                <div class="abt-title">
                    <h2>Annual Reports:</h2>
                </div>
                <div class="card-1">
                    <?php
                    $files = iqacFiles('annual_reports');
                    foreach ($files as $item) { ?>

                        <i class="fa fa-hand-o-right text-danger"></i>
                        <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                            <?php echo $item->title; ?>
                        </a>

                    <?php
                    }
                    ?>
                </div>
            </div>
            <div class="col-md-12">
                <div class="abt-title">
                    <h2>Women Cell:</h2>
                </div>
                <div class="card-1">
                    <?php
                    $files = iqacFiles('women_cell');
                    foreach ($files as $item) {
                    ?>
                        <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                            <i class="fa fa-hand-o-right text-danger"></i><?php echo $item->title; ?>
                        </a>

                    <?php
                    }
                    ?>
                </div>
            </div>

            <div class="col-md-12">
                <div class="abt-title">
                    <h2>Policies:</h2>
                </div>
                <div class="card-1">
                    <?php
                    $files = iqacFiles('policies');
                    foreach ($files as $item) {
                    ?>
                        <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                            <i class="fa fa-hand-o-right text-danger"></i><?php echo $item->title; ?>
                        </a>

                    <?php
                    }
                    ?>
                </div>
            </div>

            <div class="col-md-12">
                <div class="abt-title">
                    <h2>Library:</h2>
                </div>
                <div class="card-1">
                    <?php
                    $files = iqacFiles('library');
                    foreach ($files as $item) {
                    ?>
                        <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                            <i class="fa fa-hand-o-right text-danger"></i><?php echo $item->title; ?>
                        </a>

                    <?php
                    }
                    ?>
                </div>
            </div>

            <div class="col-md-12">
                <div class="abt-title">
                    <h2>Miscellaneous:</h2>
                </div>
                <div class="card-1">
                    <?php
                    $files = iqacFiles('miscellaneous');
                    foreach ($files as $item) {
                    ?>
                        <a href="<?php echo base_url(MEDIA_IQAC . $item->file_name); ?>">
                            <i class="fa fa-hand-o-right text-danger"></i><?php echo $item->title; ?>
                        </a>

                    <?php
                    }
                    ?>
                </div>
            </div>

        </div>
    </div>
</section>



<?php require_once 'footer.php' ?>