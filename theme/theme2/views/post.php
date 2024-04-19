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

<div class="blog-page-area sec-spacer">
    <div class="container">
        <div class="col-md-9 col-12">
            <?php
            foreach ($aPost as $row) {
                $details_url = base_url('post/?id=' . $row->id);
            ?>
                <div class="row mb-50 blog-inner">
                    <div class="col-lg-6 col-md-12">
                        <div class="blog-images">
                            <a href="<?php echo $details_url; ?>">

                                <?php showImage($row->image, ["class" => "img-fluid"]); ?>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="blog-content">
                            <div class="date">
                                <i class="fa fa-calendar-check-o"></i> <?php echo configDate($row->date) ?>
                            </div>
                            <h4><a href="<?php echo $details_url; ?>"><?php echo $row->title ?></a></h4>
                            <ul class="blog-meta">
                                <li class="time">
                                    <a href="#">
                                        <i class="fa fa-user-o"></i> <?php echo config_item('site_name') ?>
                                    </a>
                                </li>
                            </ul>
                            <div>
                                <?php echo $row->short_content; ?>
                            </div>
                            <a class="primary-btn" href="<?php echo $details_url; ?>">Read More</a>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
        <div class="col-md-3 col-12">
            <?php require_once 'partials/post-sidebar.php'; ?>
        </div>
    </div>
</div>
<?php require_once 'footer.php' ?>