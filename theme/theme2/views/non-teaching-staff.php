<?php require_once 'header.php' ?>
<?php require_once 'menu.php' ?>


<section>
    <section class="pt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="abt-title">
                        <h2 class="">Non-Teaching Staff</h2>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>S.N.</th>
                                <th>Name</th>
                                <th>Mobile Number</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($aFaculty) && is_array($aFaculty)) {
                                $sn = 1;
                                foreach ($aFaculty as $row) {
                            ?>
                                    <tr>
                                        <td><?php echo $sn++; ?></td>
                                        <td><?php echo $row->name ?></td>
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