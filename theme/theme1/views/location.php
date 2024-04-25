<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
                    <div class="breadcrumb__title">
                        <h2 class="heading">Location Map</h2>
                    </div>
                    <div class="breadcrumb__inner">
                        <ul>
                            <li><a href="<?php echo base_url()?>">Home</a></li>
                            <li>Location Map</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-12">
            <h1 class="text-center">Location Map</h1>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3698.912785815945!2d82.5478240747413!3d22.014652453189598!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a27c08f5aa50869%3A0x4198ac3a75b7009e!2sGurukul%20International%20School%20Janjgir!5e0!3m2!1sen!2sin!4v1708175317165!5m2!1sen!2sin" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>
<?php require_once('footer.php') ?>