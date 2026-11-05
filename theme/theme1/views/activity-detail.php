<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<?php
// Load activity media (images + youtube videos) from facility_media table
$aMedia = [];
if (!empty($aActivity->id)) {
    $ci = &get_instance();
    $ci->db->where('facility_id', (int) $aActivity->id);
    $ci->db->order_by('sort_order', 'ASC');
    $ci->db->order_by('id', 'ASC');
    $aMedia = $ci->db->get('facility_media')->result();
}
$aImages = array_values(array_filter($aMedia, function($m) { return $m->media_type === 'image'; }));
$aVideos = array_values(array_filter($aMedia, function($m) { return $m->media_type === 'youtube'; }));
?>

<!-- Page Banner -->
<section class="gis-act-banner" data-aos="fade-up">
    <div class="container">
        <div class="gis-act-banner-inner">
            <span class="gis-act-banner-badge">Activities</span>
            <h1><?php echo $aActivity->title; ?></h1>
            <p><?php echo $aActivity->short_content; ?></p>
        </div>
    </div>
</section>

<!-- Main Content: Text + Image side by side -->
<section class="gis-act-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <!-- Left: Description -->
            <div class="col-lg-6 col-md-6" data-aos="fade-right">
                <div class="gis-act-text">
                    <h2 class="gis-act-title"><?php echo $aActivity->title; ?></h2>
                    <div class="gis-act-body">
                        <?php echo !empty($aActivity->long_content) ? $aActivity->long_content : '<p class="text-muted">Details coming soon.</p>'; ?>
                    </div>
                </div>
            </div>
            <!-- Right: Hero Image -->
            <div class="col-lg-6 col-md-6" data-aos="fade-left">
                <?php if (!empty($aActivity->image)) { ?>
                <div class="gis-act-hero">
                    <img src="<?php echo mediaUrl($aActivity->image, 'content'); ?>" alt="<?php echo $aActivity->title; ?>" class="gis-act-hero-img">
                    <div class="gis-act-hero-tag"><i class="fa fa-trophy"></i> <?php echo $aActivity->title; ?></div>
                </div>
                <?php } else { ?>
                <div class="gis-act-hero gis-act-hero-empty">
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
<section class="gis-act-gallery-section">
    <div class="container">
        <h2 class="gis-act-section-title" data-aos="fade-up"><i class="fa fa-camera"></i> Photo Gallery</h2>
        <div class="swiper gis-act-gallery-swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php foreach ($aImages as $img) { ?>
                <div class="swiper-slide">
                    <div class="gis-act-gallery-slide">
                        <img src="<?php echo mediaUrl($img->value, 'content'); ?>" alt="<?php echo $img->caption ?: $aActivity->title; ?>" loading="lazy">
                        <?php if (!empty($img->caption)) { ?>
                        <div class="gis-act-gallery-caption"><?php echo $img->caption; ?></div>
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
<section class="gis-act-video-section">
    <div class="container">
        <h2 class="gis-act-section-title" data-aos="fade-up"><i class="fa fa-play-circle"></i> Video Gallery</h2>

        <?php if (count($aVideos) === 1) { ?>
        <div class="gis-act-video-single" data-aos="fade-up">
            <div class="gis-act-video-embed">
                <iframe src="https://www.youtube.com/embed/<?php echo $aVideos[0]->value; ?>" title="<?php echo $aVideos[0]->caption ?: $aActivity->title; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <?php if (!empty($aVideos[0]->caption)) { ?><p class="gis-act-video-caption"><?php echo $aVideos[0]->caption; ?></p><?php } ?>
        </div>
        <?php } else { ?>
        <div class="swiper gis-act-video-swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php foreach ($aVideos as $video) { ?>
                <div class="swiper-slide">
                    <div class="gis-act-video-card">
                        <div class="gis-act-video-embed">
                            <iframe src="https://www.youtube.com/embed/<?php echo $video->value; ?>" title="<?php echo $video->caption ?: $aActivity->title; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                        </div>
                        <?php if (!empty($video->caption)) { ?><p class="gis-act-video-caption"><?php echo $video->caption; ?></p><?php } ?>
                    </div>
                </div>
                <?php } ?>
            </div>
            <div class="swiper-pagination gis-act-video-pagination"></div>
            <div class="swiper-button-prev gis-act-video-prev"></div>
            <div class="swiper-button-next gis-act-video-next"></div>
        </div>
        <?php } ?>
    </div>
</section>
<?php } ?>

<!-- Back -->
<section class="gis-act-back-section">
    <div class="container text-center">
        <a href="<?php echo base_url(); ?>" class="gis-act-back-link">
            <i class="fa fa-arrow-left"></i> Back to Home
        </a>
    </div>
</section>

<style>
/* Banner */
.gis-act-banner { background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%); padding: 80px 0 70px; text-align: center; position: relative; overflow: hidden; }
.gis-act-banner::before { content: ''; position: absolute; width: 400px; height: 400px; border-radius: 50%; background: rgba(228,192,31,0.04); top: -200px; right: -100px; }
.gis-act-banner-inner { position: relative; z-index: 2; }
.gis-act-banner-badge { display: inline-block; background: rgba(228,192,31,0.15); border: 1px solid rgba(228,192,31,0.3); color: #E4C01F; padding: 7px 20px; border-radius: 25px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 16px; }
.gis-act-banner h1 { font-size: 38px; font-weight: 800; color: #fff; margin: 0 0 10px 0; }
.gis-act-banner p { font-size: 16px; color: rgba(255,255,255,0.65); margin: 0 auto; max-width: 550px; line-height: 1.6; }

/* Main Section */
.gis-act-section { padding: 70px 0; background: #fff; }
.gis-act-text { padding-right: 20px; }
.gis-act-title { font-size: 28px; font-weight: 800; color: #05264E; margin-bottom: 20px; position: relative; padding-bottom: 12px; }
.gis-act-title::after { content: ''; position: absolute; bottom: 0; left: 0; width: 50px; height: 3px; background: #E4C01F; border-radius: 2px; }
.gis-act-body { font-size: 15px; color: #444; line-height: 1.9; }
.gis-act-body h3 { font-size: 18px; color: #05264E; font-weight: 700; margin: 22px 0 10px; }
.gis-act-body ul { padding-left: 0; list-style: none; margin: 10px 0; }
.gis-act-body ul li { padding: 5px 0 5px 22px; position: relative; }
.gis-act-body ul li::before { content: ''; position: absolute; left: 0; top: 13px; width: 8px; height: 8px; background: #E4C01F; border-radius: 50%; }

/* Hero Image */
.gis-act-hero { position: relative; border-radius: 18px; overflow: hidden; box-shadow: 0 12px 40px rgba(5,38,78,0.15); }
.gis-act-hero-img { width: 100%; height: 380px; object-fit: cover; display: block; }
.gis-act-hero-tag { position: absolute; top: 14px; left: 14px; background: linear-gradient(135deg, #E4C01F, #f0d040); color: #05264E; padding: 7px 16px; border-radius: 25px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
.gis-act-hero-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 380px; background: #f0f0f0; color: #aaa; }
.gis-act-hero-empty i { font-size: 50px; margin-bottom: 10px; }

/* Section Title */
.gis-act-section-title { font-size: 24px; font-weight: 800; color: #05264E; margin-bottom: 30px; display: flex; align-items: center; gap: 10px; }
.gis-act-section-title i { color: #E4C01F; }

/* Gallery */
.gis-act-gallery-section { padding: 60px 0; background: #f8f6f0; }
.gis-act-gallery-swiper { padding-bottom: 50px; }
.gis-act-gallery-swiper .swiper-slide { width: 350px; }
.gis-act-gallery-slide { border-radius: 14px; overflow: hidden; position: relative; box-shadow: 0 6px 25px rgba(5,38,78,0.1); }
.gis-act-gallery-slide img { width: 100%; height: 250px; object-fit: cover; display: block; }
.gis-act-gallery-caption { position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(5,38,78,0.85)); color: #fff; padding: 30px 14px 12px; font-size: 13px; font-weight: 500; }
.gis-act-gallery-swiper .swiper-button-prev,
.gis-act-gallery-swiper .swiper-button-next { color: #05264E; background: rgba(255,255,255,0.9); width: 40px; height: 40px; border-radius: 50%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.gis-act-gallery-swiper .swiper-button-prev::after,
.gis-act-gallery-swiper .swiper-button-next::after { font-size: 16px; font-weight: 700; }
.gis-act-gallery-swiper .swiper-pagination-bullet-active { background: #E4C01F; }

/* Video */
.gis-act-video-section { padding: 60px 0; background: #fff; }
.gis-act-video-single { max-width: 800px; margin: 0 auto; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 40px rgba(5,38,78,0.12); }
.gis-act-video-embed { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; background: #000; }
.gis-act-video-embed iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; }
.gis-act-video-caption { padding: 12px 16px; font-size: 13px; color: #666; margin: 0; background: #f8f9fa; }
.gis-act-video-card { border-radius: 14px; overflow: hidden; box-shadow: 0 6px 25px rgba(5,38,78,0.1); background: #fff; }
.gis-act-video-swiper { padding-bottom: 50px; }
.gis-act-video-swiper .swiper-slide { width: 500px; }
.gis-act-video-swiper .swiper-button-prev,
.gis-act-video-swiper .swiper-button-next { color: #05264E; background: rgba(255,255,255,0.9); width: 40px; height: 40px; border-radius: 50%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.gis-act-video-swiper .swiper-button-prev::after,
.gis-act-video-swiper .swiper-button-next::after { font-size: 16px; font-weight: 700; }
.gis-act-video-swiper .swiper-pagination-bullet-active { background: #E4C01F; }

/* Back */
.gis-act-back-section { padding: 40px 0 70px; background: #f8f6f0; }
.gis-act-back-link { display: inline-flex; align-items: center; gap: 10px; color: #05264E; font-weight: 600; font-size: 14px; text-decoration: none !important; padding: 12px 28px; border: 2px solid #05264E; border-radius: 30px; transition: all 0.3s ease; }
.gis-act-back-link:hover { background: #05264E; color: #E4C01F; }

/* Responsive */
@media (max-width: 991px) {
    .gis-act-text { padding-right: 0; margin-bottom: 30px; }
    .gis-act-hero-img { height: 300px; }
    .gis-act-video-swiper .swiper-slide { width: 100%; }
}
@media (max-width: 768px) {
    .gis-act-banner { padding: 60px 0 50px; }
    .gis-act-banner h1 { font-size: 26px; }
    .gis-act-section { padding: 40px 0; }
    .gis-act-hero-img { height: 240px; }
    .gis-act-gallery-swiper .swiper-slide { width: 280px; }
    .gis-act-gallery-slide img { height: 190px; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var galleryEl = document.querySelector('.gis-act-gallery-swiper');
    if (galleryEl) {
        new Swiper(galleryEl, {
            slidesPerView: 'auto', spaceBetween: 16, centeredSlides: false,
            loop: galleryEl.querySelectorAll('.swiper-slide').length > 3, grabCursor: true,
            pagination: { el: galleryEl.querySelector('.swiper-pagination'), clickable: true },
            navigation: { nextEl: galleryEl.querySelector('.swiper-button-next'), prevEl: galleryEl.querySelector('.swiper-button-prev') }
        });
    }
    var videoEl = document.querySelector('.gis-act-video-swiper');
    if (videoEl) {
        new Swiper(videoEl, {
            slidesPerView: 1, spaceBetween: 20,
            loop: videoEl.querySelectorAll('.swiper-slide').length > 1, grabCursor: true,
            breakpoints: { 768: { slidesPerView: 1.5 }, 1100: { slidesPerView: 2 } },
            pagination: { el: videoEl.querySelector('.gis-act-video-pagination'), clickable: true },
            navigation: { nextEl: videoEl.querySelector('.gis-act-video-next'), prevEl: videoEl.querySelector('.gis-act-video-prev') }
        });
    }
});
</script>

<?php require_once('footer.php') ?>
