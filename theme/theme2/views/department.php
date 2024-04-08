<?php require_once 'header.php' ?>
<?php require_once 'menu.php' ?>


<section>
    <style>
        .nav-tabs .nav-link:hover {
            background: red;
            color: white;
            border: 2px solid;
        }
    </style>
    <section>
        <!-- Courses Details Start -->
        <div class="rs-courses-details pt-5 pb-70">
            <div class="container">
                <div class="abt-title ">
                    <h2>Vision</h2>
                </div>
                <div class="vision">
                    <?php echo $aDepartment->vision; ?>
                </div>
                <div class="row mb-30">
                    <div class="row">
                        <div class="col-md-12">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Courses offered</button>
                                    <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Major Facilities</button>
                                    <button class="nav-link" id="nav-Faculties-tab" data-bs-toggle="tab" data-bs-target="#nav-Faculties" type="button" role="tab" aria-controls="nav-Faculties" aria-selected="false">Faculties</button>
                                </div>
                            </nav>
                            <div class="tab-content " id="nav-tabContent">
                                <div style="border: 1px solid #e41f05;  background: #f8f9fa; padding: 22px;" class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                    <?php echo $aDepartment->courses; ?>
                                </div>
                                <div style="border: 1px solid #e41f05;  background: #f8f9fa; padding: 22px;" class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                                    <?php echo $aDepartment->facilities; ?>
                                </div>
                                <div style=" border: 1px solid #e41f05;  background: #f8f9fa; padding: 22px;" class="tab-pane fade" id="nav-Faculties" role="tabpanel" aria-labelledby="nav-profile-tab">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>SN.</th>
                                                <th>Photo</th>
                                                <th>Name</th>
                                                <th>Qualification</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $aFaculty = get_rows('contact', ['department' => $aDepartment->name]);
                                            if (!empty($aFaculty) && is_array($aFaculty)) {
                                                $sn = 1;
                                                foreach ($aFaculty as $row) {
                                            ?>
                                                    <tr>
                                                        <td><?php echo $sn++; ?></td>
                                                        <td>
                                                            <?php
                                                            $attribute = array('width' => '50', 'height' => '50');
                                                            showImage($row->photo, $attribute, 'contact');
                                                            ?>
                                                        </td>
                                                        <td><?php echo $row->name ?></td>
                                                        <td><?php echo $row->qualification ?></td>
                                                    </tr>
                                            <?php }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- Courses Details End -->
    </section>


    <?php require_once 'footer.php' ?>