<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
                    <div class="breadcrumb__title">
                        <h2 class="heading">Gallery</h2>
                    </div>
                    <div class="breadcrumb__inner">
                        <ul>
                            <li><a href="<?php echo base_url() ?>">Home</a></li>
                            <li>Gallery</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
if (!empty($aGallery)) {
?>
    <div class="container mt-5">
        <?php
        foreach ($aGallery as $row) {
            $url = base_url('gallery?category=' . $row->slug)
        ?>
            <div class="row">
                <div>
                    <a href="<?php echo $url; ?>" class=" text-white gallery-name btn btn-danger filter-button" data-filter="hdpe">
                        <?php echo $row->title; ?>
                    </a>
                </div>
                <div class="gallery-images">
                    <div class="row">
                        <?php
                        $aGalleryImages = get_rows('content', ['parent_id' => $row->id]);
                        if (!empty($aGalleryImages)) {
                            foreach ($aGalleryImages as $image) {
                        ?>
                                <div class="gallery_product col-md-4 col-sm-4  filter sprinkle">
                                    <a href="<?php echo mediaUrl($image->image) ?>" data-lightbox="mygallery">
                                        <img src="<?php echo mediaUrl($image->image) ?>" class="img-responsive">
                                    </a>
                                </div>
                        <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php
}
?>
</div>
</section>
<?php require_once('footer.php') ?>