<?php require_once 'header.php' ?>
<?php require_once 'menu.php' ?>


<section>
    <section class="pt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="abt-title">
                        <h2 class="">Teaching Staff List</h2>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>S.N.</th>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Department/Program</th>
                                <th>Mobile Number</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            if (!empty($aFaculty) && is_array($aFaculty)) {
                                $sn = 1;
                                foreach ($aFaculty as $row) {
                                    $thumbnail = mediaUrl($row->photo, 'contact');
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
                                        <td><?php echo Department_model::DEPARTMENT_LIST[$row->department] ?></td>
                                        <td><?php echo $row->mobile ?></td>
                                    </tr>
                            <?php }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </section>

</section>
<?php require_once 'footer.php' ?>