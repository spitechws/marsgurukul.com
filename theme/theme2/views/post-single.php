<?php require_once 'header.php' ?>
<?php require_once 'menu.php' ?>

<!-- Breadcrumbs Start -->
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">Recent Activity</h1>
                    <ul>
                        <li>
                            <a class="active" href="<?php echo base_url(); ?>">Home</a>
                        </li>
                        <li>Recent Activity</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<section style="padding-top: 50px;">
    <div class="container">
        <div class="row">
            <div class="col-md-9 col-12">
                <div class="single-image ">
                    <?php showImage($aContentInfo->image, ["class" => "img-fluid rounded mx-auto d-block"]); ?>
                </div>

                <h5 class="top-title pt-4"><?php echo $aContentInfo->title; ?></h5>
                <div>
                    <?php echo $aContentInfo->long_content; ?>
                </div>
            </div>
            <div class="col-md-3 col-12">
                <?php require_once 'partials/post-sidebar.php'; ?>
            </div>
        </div>
    </div>
</section>
<?php require_once 'footer.php' ?>