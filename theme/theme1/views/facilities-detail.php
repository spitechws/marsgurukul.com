<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<?php
// Load facility media (images + youtube videos)
$aMedia = [];
if (!empty($aFacility->id)) {
    $ci = &get_instance();
    $ci->db->where('facility_id', (int) $aFacility->id);
    $ci->db->order_by('sort_order', 'ASC');
    $ci->db->order_by('id', 'ASC');
    $aMedia = $ci->db->get('facility_media')->result();
}
$aImages = array_values(array_filter($aMedia, function($m) { return $m->media_type === 'image'; }));
$aVideos = array_values(array_filter($aMedia, function($m) { return $m->media_type === 'youtube'; }));
?>

<!-- Page Banner -->
<section class="gis-fac-banner" data-aos="fade-up">
    <div class="container">
        <div class="gis-fac-banner-inner">
            <span class="gis-fac-banner-badge">Campus Review</span>
            <h1><?php echo $aFacility->title; ?></h1>
            <p><?php echo $aFacility->short_content; ?></p>
        </div>
    </div>
</section>

<!-- Main Content: Text + Image side by side -->
<section class="gis-fac-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <!-- Left: Description -->
            <div class="col-lg-6 col-md-6" data-aos="fade-right">
                <div class="gis-fac-text">
                    <h2 class="gis-fac-title"><?php echo $aFacility->title; ?></h2>
                    <div class="gis-fac-body">
                        <?php echo !empty($aFacility->long_content) ? $aFacility->long_content : '<p class="text-muted">Details coming soon.</p>'; ?>
                    </div>
                    <?php if (!empty($aFacility->external_link)) { ?>
                    <div class="gis-fac-extlink">
                        <a href="<?php echo htmlspecialchars($aFacility->external_link); ?>" target="_blank" rel="noopener noreferrer" class="gis-fac-extlink-btn">
                            <i class="fa fa-external-link"></i> Open <?php echo $aFacility->title; ?> Portal
                        </a>
                        <span class="gis-fac-extlink-url"><?php echo htmlspecialchars($aFacility->external_link); ?></span>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <!-- Right: Hero Image -->
            <div class="col-lg-6 col-md-6" data-aos="fade-left">
                <?php if (!empty($aFacility->image)) { ?>
                <div class="gis-fac-hero">
                    <img src="<?php echo (strpos($aFacility->image, 'http') === 0) ? $aFacility->image : mediaUrl($aFacility->image, 'content'); ?>" alt="<?php echo $aFacility->title; ?>" class="gis-fac-hero-img">
                    <div class="gis-fac-hero-tag"><i class="fa fa-star"></i> <?php echo $aFacility->title; ?></div>
                </div>
                <?php } else { ?>
                <div class="gis-fac-hero gis-fac-hero-empty">
                    <i class="fa fa-image"></i>
                    <p>No image available</p>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<!-- Photo Gallery Carousel -->
<?php if (!empty($aImages)) { ?>
<section class="gis-fac-gallery-section">
    <div class="container">
        <h2 class="gis-fac-section-title" data-aos="fade-up"><i class="fa fa-camera"></i> Photo Gallery</h2>
        <div class="swiper gis-gallery-swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php foreach ($aImages as $img) { ?>
                <div class="swiper-slide">
                    <div class="gis-gallery-slide">
                        <img src="<?php echo (strpos($img->value, 'http') === 0) ? $img->value : mediaUrl($img->value, 'content'); ?>" alt="<?php echo $img->caption ?: $aFacility->title; ?>" loading="lazy">
                        <?php if (!empty($img->caption)) { ?>
                        <div class="gis-gallery-slide-caption"><?php echo $img->caption; ?></div>
                        <?php } ?>
                    </div>
                </div>
                <?php } ?>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>
</section>
<?php } ?>

<!-- Video Section -->
<?php if (!empty($aVideos)) { ?>
<section class="gis-fac-video-section">
    <div class="container">
        <h2 class="gis-fac-section-title" data-aos="fade-up"><i class="fa fa-play-circle"></i> Video Tour</h2>

        <?php if (count($aVideos) === 1) { ?>
        <!-- Single Video: Large -->
        <div class="gis-video-single" data-aos="fade-up">
            <div class="gis-video-embed">
                <iframe src="https://www.youtube.com/embed/<?php echo $aVideos[0]->value; ?>" title="<?php echo $aVideos[0]->caption ?: $aFacility->title; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <?php if (!empty($aVideos[0]->caption)) { ?><p class="gis-video-caption"><?php echo $aVideos[0]->caption; ?></p><?php } ?>
        </div>

        <?php } else { ?>
        <!-- Multiple Videos: Carousel -->
        <div class="swiper gis-video-swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php foreach ($aVideos as $video) { ?>
                <div class="swiper-slide">
                    <div class="gis-video-card">
                        <div class="gis-video-embed">
                            <iframe src="https://www.youtube.com/embed/<?php echo $video->value; ?>" title="<?php echo $video->caption ?: $aFacility->title; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                        </div>
                        <?php if (!empty($video->caption)) { ?><p class="gis-video-caption"><?php echo $video->caption; ?></p><?php } ?>
                    </div>
                </div>
                <?php } ?>
            </div>
            <div class="swiper-pagination gis-video-pagination"></div>
            <div class="swiper-button-prev gis-video-prev"></div>
            <div class="swiper-button-next gis-video-next"></div>
        </div>
        <?php } ?>

    </div>
</section>
<?php } ?>

<!-- Back -->
<section class="gis-fac-back-section">
    <div class="container text-center">
        <a href="<?php echo base_url('all-facilities'); ?>" class="gis-fac-back-link">
            <i class="fa fa-arrow-left"></i> Back to All Facilities
        </a>
    </div>
</section>

<style>
/* Banner */
.gis-fac-banner { background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%); padding: 80px 0 70px; text-align: center; position: relative; overflow: hidden; }
.gis-fac-banner::before { content: ''; position: absolute; width: 400px; height: 400px; border-radius: 50%; background: rgba(228,192,31,0.04); top: -200px; right: -100px; }
.gis-fac-banner-inner { position: relative; z-index: 2; }
.gis-fac-banner-badge { display: inline-block; background: rgba(228,192,31,0.15); border: 1px solid rgba(228,192,31,0.3); color: #E4C01F; padding: 7px 20px; border-radius: 25px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 16px; }
.gis-fac-banner h1 { font-size: 38px; font-weight: 800; color: #fff; margin: 0 0 10px 0; }
.gis-fac-banner p { font-size: 16px; color: rgba(255,255,255,0.65); margin: 0 auto; max-width: 550px; line-height: 1.6; }

/* Main Section */
.gis-fac-section { padding: 70px 0; background: #fff; }
.gis-fac-text { padding-right: 20px; }
.gis-fac-title { font-size: 28px; font-weight: 800; color: #05264E; margin-bottom: 20px; position: relative; padding-bottom: 12px; }
.gis-fac-title::after { content: ''; position: absolute; bottom: 0; left: 0; width: 50px; height: 3px; background: #E4C01F; border-radius: 2px; }
.gis-fac-body { font-size: 15px; color: #444; line-height: 1.9; }
.gis-fac-body h3 { font-size: 18px; color: #05264E; font-weight: 700; margin: 22px 0 10px; }
.gis-fac-body ul { padding-left: 0; list-style: none; margin: 10px 0; }
.gis-fac-body ul li { padding: 5px 0 5px 22px; position: relative; }
.gis-fac-body ul li::before { content: ''; position: absolute; left: 0; top: 13px; width: 8px; height: 8px; background: #E4C01F; border-radius: 50%; }
.gis-fac-body img { max-width: 100%; border-radius: 10px; margin: 15px 0; }

/* External Link Button */
.gis-fac-extlink { margin-top: 24px; }
.gis-fac-extlink-btn { display: inline-flex; align-items: center; gap: 10px; background: linear-gradient(135deg, #E4C01F, #f0d040); color: #05264E; font-weight: 700; font-size: 15px; padding: 13px 28px; border-radius: 30px; text-decoration: none !important; box-shadow: 0 8px 24px rgba(228,192,31,0.35); transition: all 0.3s ease; }
.gis-fac-extlink-btn:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(228,192,31,0.5); }
.gis-fac-extlink-btn i { font-size: 16px; }
.gis-fac-extlink-url { display: block; margin-top: 8px; font-size: 12px; color: #888; word-break: break-all; }

/* Hero Image */
.gis-fac-hero { position: relative; border-radius: 18px; overflow: hidden; box-shadow: 0 12px 40px rgba(5,38,78,0.15); }
.gis-fac-hero-img { width: 100%; height: 380px; object-fit: cover; display: block; }
.gis-fac-hero-tag { position: absolute; top: 14px; left: 14px; background: linear-gradient(135deg, #E4C01F, #f0d040); color: #05264E; padding: 7px 16px; border-radius: 25px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
.gis-fac-hero-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 380px; background: #f0f0f0; color: #aaa; }
.gis-fac-hero-empty i { font-size: 50px; margin-bottom: 10px; }

/* Section Title */
.gis-fac-section-title { font-size: 24px; font-weight: 800; color: #05264E; margin-bottom: 30px; display: flex; align-items: center; gap: 10px; }
.gis-fac-section-title i { color: #E4C01F; }

/* Gallery Carousel */
.gis-fac-gallery-section { padding: 60px 0; background: #f8f6f0; }
.gis-gallery-swiper { padding-bottom: 50px; }
.gis-gallery-swiper .swiper-slide { width: 350px; }
.gis-gallery-slide { border-radius: 14px; overflow: hidden; position: relative; box-shadow: 0 6px 25px rgba(5,38,78,0.1); }
.gis-gallery-slide img { width: 100%; height: 250px; object-fit: cover; display: block; }
.gis-gallery-slide-caption { position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(5,38,78,0.85)); color: #fff; padding: 30px 14px 12px; font-size: 13px; font-weight: 500; }
.gis-gallery-swiper .swiper-button-prev,
.gis-gallery-swiper .swiper-button-next { color: #05264E; background: rgba(255,255,255,0.9); width: 40px; height: 40px; border-radius: 50%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.gis-gallery-swiper .swiper-button-prev::after,
.gis-gallery-swiper .swiper-button-next::after { font-size: 16px; font-weight: 700; }
.gis-gallery-swiper .swiper-pagination-bullet-active { background: #E4C01F; }

/* Video Section */
.gis-fac-video-section { padding: 60px 0; background: #fff; }
.gis-video-single { max-width: 800px; margin: 0 auto; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 40px rgba(5,38,78,0.12); }
.gis-video-embed { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; background: #000; }
.gis-video-embed iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; }
.gis-video-caption { padding: 12px 16px; font-size: 13px; color: #666; margin: 0; background: #f8f9fa; }
.gis-video-card { border-radius: 14px; overflow: hidden; box-shadow: 0 6px 25px rgba(5,38,78,0.1); background: #fff; }
.gis-video-swiper { padding-bottom: 50px; }
.gis-video-swiper .swiper-slide { width: 500px; }
.gis-video-swiper .swiper-button-prev,
.gis-video-swiper .swiper-button-next { color: #05264E; background: rgba(255,255,255,0.9); width: 40px; height: 40px; border-radius: 50%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.gis-video-swiper .swiper-button-prev::after,
.gis-video-swiper .swiper-button-next::after { font-size: 16px; font-weight: 700; }
.gis-video-swiper .swiper-pagination-bullet-active { background: #E4C01F; }

/* Back */
.gis-fac-back-section { padding: 40px 0 70px; background: #f8f6f0; }
.gis-fac-back-link { display: inline-flex; align-items: center; gap: 10px; color: #05264E; font-weight: 600; font-size: 14px; text-decoration: none !important; padding: 12px 28px; border: 2px solid #05264E; border-radius: 30px; transition: all 0.3s ease; }
.gis-fac-back-link:hover { background: #05264E; color: #E4C01F; }

/* Responsive */
@media (max-width: 991px) {
    .gis-fac-text { padding-right: 0; margin-bottom: 30px; }
    .gis-fac-hero-img { height: 300px; }
    .gis-video-swiper .swiper-slide { width: 100%; }
}
@media (max-width: 768px) {
    .gis-fac-banner { padding: 60px 0 50px; }
    .gis-fac-banner h1 { font-size: 26px; }
    .gis-fac-section { padding: 40px 0; }
    .gis-fac-hero-img { height: 240px; }
    .gis-gallery-swiper .swiper-slide { width: 280px; }
    .gis-gallery-slide img { height: 190px; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gallery Swiper
    var galleryEl = document.querySelector('.gis-gallery-swiper');
    if (galleryEl) {
        new Swiper(galleryEl, {
            slidesPerView: 'auto',
            spaceBetween: 16,
            centeredSlides: false,
            loop: galleryEl.querySelectorAll('.swiper-slide').length > 3,
            grabCursor: true,
            pagination: { el: galleryEl.querySelector('.swiper-pagination'), clickable: true },
            navigation: { nextEl: galleryEl.querySelector('.swiper-button-next'), prevEl: galleryEl.querySelector('.swiper-button-prev') }
        });
    }
    // Video Swiper (only if multiple)
    var videoEl = document.querySelector('.gis-video-swiper');
    if (videoEl) {
        new Swiper(videoEl, {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: videoEl.querySelectorAll('.swiper-slide').length > 1,
            grabCursor: true,
            breakpoints: { 768: { slidesPerView: 1.5 }, 1100: { slidesPerView: 2 } },
            pagination: { el: videoEl.querySelector('.gis-video-pagination'), clickable: true },
            navigation: { nextEl: videoEl.querySelector('.gis-video-next'), prevEl: videoEl.querySelector('.gis-video-prev') }
        });
    }
});
</script>

<?php require_once('footer.php') ?>
