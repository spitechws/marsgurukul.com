<?php require_once 'header.php' ?>
<?php require_once 'menu.php' ?>


<div class="rs-team-single pt-5" style="background:#E8EAED;">
    <div class="container">
        <div class="row team">
            <div class="col-lg-4 col-md-12">
                <div class="team-photo pt-5 mobile-mb-40">
                    <?php
                    showImage($cms->image, ['class' => 'page-photo'])
                    ?>

                    <div class="page-short-content">
                        <?php echo $cms->short_content ?>
                    </div>


                </div>
            </div>
            <div class="col-lg-8 col-md-12">
                <div class="abt-title">
                    <h2><?php echo $cms->page_title ?></h2>
                </div>

                <div class="page-content">
                    <?php echo $cms->page_content ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php' ?>