<?php require_once 'header.php' ?>
<?php require_once 'menu.php' ?>

<section class="pt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="abt-title">
                    <h2 class="">Academic Calendar University</h2>
                </div>
                <table class="table table-bordered">
                    <tbody>
                        <?php
                        if (!empty($aPDF) && is_array($aPDF)) {
                            foreach ($aPDF as $row) {
                                $url =  media_download_url($row->file_name, 'academic_calendar');
                                if ($url) {

                        ?>
                                    <tr>
                                        <td><?php echo $row->title ?></td>
                                        <td><a class="text-danger" href="<?php echo $url; ?>">Download</a></td>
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