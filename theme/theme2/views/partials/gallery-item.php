<div class="rs-gallery-4  rs-gallery sec-spacer">

    <?php
    if (!empty($aGallery) && is_array($aGallery)) {
        foreach ($aGallery as $gallery) {
    ?>
            <div class="row">
                <h2><?php echo $gallery->title; ?></h2>
                <div>
                    <?php echo $gallery->long_content; ?>
                </div>
            </div>
            <div class="row">
                <?php
                if (!empty($gallery->aImage) && is_array($gallery->aImage)) {
                    foreach ($gallery->aImage as $image) {
                ?>

                        <div class="col-lg-3 col-md-6">
                            <div class="gallery-item">
                                <?php showImage($image->image) ?>
                                <div class="gallery-desc">
                                    <h3><a href="#"><?php echo $image->title; ?></a></h3>
                                    <a class="image-popup" href="<?php echo base_url('media/content/' . $image->image) ?>" title="<?php echo $image->title; ?>">
                                        <i class="fa fa-search"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                <?php
                    }
                } ?>
            </div>
    <?php
        }
    }
    ?>


</div>