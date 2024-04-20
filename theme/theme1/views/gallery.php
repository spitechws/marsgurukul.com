<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<div class="breadcrumbarea" style="background:url('img/counter.jpg');">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
                    <div class="breadcrumb__title">
                        <h2 class="heading">Gallery</h2>
                    </div>
                    <div class="breadcrumb__inner">
                        <ul>
                            <li><a href="index.html">Home</a></li>
                            <li>Gallery</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

 <div class="container mt-5">
        <div class="row">
        <div align="center">
            <button class="btn btn-default filter-button" data-filter="all">All</button>
            <button class="btn btn-default filter-button" data-filter="hdpe">School Fest</button>
            <button class="btn btn-default filter-button" data-filter="sprinkle">Rangoli Celebration</button>
            <button class="btn btn-default filter-button" data-filter="spray">Diwali Fest</button>
            <button class="btn btn-default filter-button" data-filter="irrigation">Cultural Events</button>
        </div>
        <br/>



            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter sprinkle">
            <a href="img/Achievement1.jpg" data-lightbox="mygallery"><img src="<?php echo siteAsset('img/Achievement1.jpg')?>" class="img-responsive"></a>
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter sprinkle">
            <a href="img/dir.jpg" data-lightbox="mygallery"><img src="<?php echo siteAsset('img/dir.jpg')?>" class="img-responsive"></a>
            </div>
            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter spray">
            <a href="img/transport5.jpg" data-lightbox="mygallery"><img src="<?php echo siteAsset('img/transport5.jpg')?>" class="img-responsive"></a>
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter spray">
            <a href="img/lab1.jpg" data-lightbox="mygallery"><img src="<?php echo siteAsset('img/lab1.jpg')?>" class="img-responsive"></a>
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter irrigation">
            <a href="img/lab2.jpg" data-lightbox="mygallery"><img src="<?php echo siteAsset('img/lab2.jpg')?>" class="img-responsive"></a>
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter hdpe">
            <a href="img/lab5.jpg" data-lightbox="mygallery"><img src="<?php echo siteAsset('img/lab5.jpg')?>" class="img-responsive"></a>
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter hdpe">
            <a href="img/lib1.jpg" data-lightbox="mygallery"><img src="<?php echo siteAsset('img/lib1.jpg')?>" class="img-responsive"></a>
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter irrigation">
            <a href="img/lib2.jpg" data-lightbox="mygallery"><img src="<?php echo siteAsset('img/lib2.jpg')?>" class="img-responsive"></a>
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter spray">
            <a href="img/mess.jpg" data-lightbox="mygallery"><img src="<?php echo siteAsset('img/mess.jpg')?>" class="img-responsive"></a>
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter hdpe">
            <a href="img/lab1-1.jpg" data-lightbox="mygallery"><img src="<?php echo siteAsset('img/lab1-1.jpg')?>" class="img-responsive"></a>
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter hdpe">
            <a href="img/lab4-1.jpg" data-lightbox="mygallery"><img src="<?php echo siteAsset('img/lab4-1.jpg')?>" class="img-responsive"></a>
            </div>

            <div class="gallery_product col-lg-4 col-md-4 col-sm-4 col-xs-6 filter hdpe">
            <a href="img/sport4.jpg" data-lightbox="mygallery"><img src="<?php echo siteAsset('img/sport4.jpg')?>" class="img-responsive"></a>
            </div>
        </div>
    </div>
</section>

<?php require_once('footer.php') ?>