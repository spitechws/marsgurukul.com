<?php require_once 'header.php' ?>
<?php require_once 'menu.php' ?>



<section class="pt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12 pt-5">
                <?php
                foreach ($aCategory as $category => $category_name) {
                    $aContact = get_rows('contact', ['category' => $category]);
                    if (!empty($aContact) && is_array($aContact)) {
                ?>
                        <div class="abt-title">
                            <h2 class=""><?php echo $category_name; ?></h2>
                        </div>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>S.N.</th>
                                    <th>Department</th>
                                    <th>Name</th>
                                    <th>Mobile Number</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($aContact as $row) {
                                ?>
                                    <tr>
                                        <th><?php echo $i++ ?></th>
                                        <td><?php echo $row->department; ?></td>
                                        <td><?php echo $row->name; ?></td>
                                        <td><?php echo $row->mobile; ?></td>
                                    </tr>
                        <?php
                                }
                            }
                        }
                        ?>
                            </tbody>
                        </table>
            </div>

        </div>
    </div>
</section>
<?php require_once 'footer.php' ?>