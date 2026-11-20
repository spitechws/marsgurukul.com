<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<?php
// Load Life at GIS media (images + youtube videos) from facility_media table
$aMedia = [];
if (!empty($aLifeItem->id)) {
    $ci = &get_instance();
    $ci->db->where('facility_id', (int) $aLifeItem->id);
    $ci->db->order_by('sort_order', 'ASC');
    $ci->db->order_by('id', 'ASC');
    $aMedia = $ci->db->get('facility_media')->result();
}
$aImages = array_values(array_filter($aMedia, function($m) { return $m->media_type === 'image'; }));
$aVideos = array_values(array_filter($aMedia, function($m) { return $m->media_type === 'youtube'; }));

// Load children if this is a parent section (e.g. Student Health)
$aChildren = [];
if (!empty($aLifeItem->id)) {
    $ci->db->where('module_id', MODULES[MODULE_LIFE_AT_GIS]);
    $ci->db->where('parent_id', (int) $aLifeItem->id);
    $ci->db->order_by('sort_order', 'ASC');
    $ci->db->order_by('id', 'ASC');
    $aChildren = $ci->db->get(tbl_prefix() . 'content')->result();
}
?>

<!-- Page Banner -->
<section class="gis-life-banner" data-aos="fade-up">
    <div class="container">
        <div class="gis-life-banner-inner">
            <span class="gis-life-banner-badge">Life at GIS</span>
            <h1><?php echo $aLifeItem->title; ?></h1>
            <p><?php echo $aLifeItem->short_content; ?></p>
        </div>
    </div>
</section>

<!-- Main Content: Text + Image side by side -->
<section class="gis-life-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <!-- Left: Description -->
            <div class="col-lg-6 col-md-6" data-aos="fade-right">
                <div class="gis-life-text">
                    <h2 class="gis-life-title"><?php echo $aLifeItem->title; ?></h2>
                    <div class="gis-life-body">
                        <?php echo !empty($aLifeItem->long_content) ? $aLifeItem->long_content : '<p class="text-muted">Details coming soon.</p>'; ?>
                    </div>
                </div>
            </div>
            <!-- Right: Hero Image -->
            <div class="col-lg-6 col-md-6" data-aos="fade-left">
                <?php if (!empty($aLifeItem->image)) { ?>
                <div class="gis-life-hero">
                    <img src="<?php echo mediaUrl($aLifeItem->image, 'content'); ?>" alt="<?php echo $aLifeItem->title; ?>" class="gis-life-hero-img">
                    <div class="gis-life-hero-tag"><i class="fa fa-heart"></i> <?php echo $aLifeItem->title; ?></div>
                </div>
                <?php } else { ?>
                <div class="gis-life-hero gis-life-hero-empty">
                    <i class="fa fa-image"></i>
                    <p>No image available</p>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<!-- Sub-Sections (children like MI Room, Water Filter, Health Check-Up) -->
<?php if (!empty($aChildren)) { ?>
<section class="gis-life-sub-section">
    <div class="container">
        <h2 class="gis-life-section-title" data-aos="fade-up"><i class="fa fa-th-large"></i> Sub Sections</h2>
        <div class="row g-4">
            <?php foreach ($aChildren as $child) { ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?php echo array_search($child, $aChildren) * 100; ?>">
                <a href="<?php echo base_url('life-detail?category=' . $child->slug); ?>" class="gis-life-sub-card">
                    <?php if (!empty($child->image)) { ?>
                    <div class="gis-life-sub-img">
                        <img src="<?php echo mediaUrl($child->image, 'content'); ?>" alt="<?php echo $child->title; ?>">
                    </div>
                    <?php } else { ?>
                    <div class="gis-life-sub-img gis-life-sub-img-empty">
                        <i class="fa fa-picture-o"></i>
                    </div>
                    <?php } ?>
                    <div class="gis-life-sub-body">
                        <h4><?php echo $child->title; ?></h4>
                        <p><?php echo $child->short_content; ?></p>
                        <span class="gis-life-sub-link">View Details <i class="fa fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php } ?>

<!-- Photo Gallery Carousel -->
<?php if (!empty($aImages)) { ?>
<section class="gis-life-gallery-section">
    <div class="container">
        <h2 class="gis-life-section-title" data-aos="fade-up"><i class="fa fa-camera"></i> Photo Gallery</h2>
        <div class="swiper gis-life-gallery-swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php foreach ($aImages as $img) { ?>
                <div class="swiper-slide">
                    <div class="gis-life-gallery-slide">
                        <img src="<?php echo mediaUrl($img->value, 'content'); ?>" alt="<?php echo $img->caption ?: $aLifeItem->title; ?>" loading="lazy">
                        <?php if (!empty($img->caption)) { ?>
                        <div class="gis-life-gallery-caption"><?php echo $img->caption; ?></div>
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
<section class="gis-life-video-section">
    <div class="container">
        <h2 class="gis-life-section-title" data-aos="fade-up"><i class="fa fa-play-circle"></i> Video Gallery</h2>

        <?php if (count($aVideos) === 1) { ?>
        <div class="gis-life-video-single" data-aos="fade-up">
            <div class="gis-life-video-embed">
                <iframe src="https://www.youtube.com/embed/<?php echo $aVideos[0]->value; ?>" title="<?php echo $aVideos[0]->caption ?: $aLifeItem->title; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <?php if (!empty($aVideos[0]->caption)) { ?><p class="gis-life-video-caption"><?php echo $aVideos[0]->caption; ?></p><?php } ?>
        </div>
        <?php } else { ?>
        <div class="swiper gis-life-video-swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php foreach ($aVideos as $video) { ?>
                <div class="swiper-slide">
                    <div class="gis-life-video-card">
                        <div class="gis-life-video-embed">
                            <iframe src="https://www.youtube.com/embed/<?php echo $video->value; ?>" title="<?php echo $video->caption ?: $aLifeItem->title; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                        </div>
                        <?php if (!empty($video->caption)) { ?><p class="gis-life-video-caption"><?php echo $video->caption; ?></p><?php } ?>
                    </div>
                </div>
                <?php } ?>
            </div>
            <div class="swiper-pagination gis-life-video-pagination"></div>
            <div class="swiper-button-prev gis-life-video-prev"></div>
            <div class="swiper-button-next gis-life-video-next"></div>
        </div>
        <?php } ?>
    </div>
</section>
<?php } ?>

<!-- Back -->
<section class="gis-life-back-section">
    <div class="container text-center">
        <a href="<?php echo base_url(); ?>" class="gis-life-back-link">
            <i class="fa fa-arrow-left"></i> Back to Home
        </a>
    </div>
</section>

<style>
/* Banner */
.gis-life-banner { background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%); padding: 80px 0 70px; text-align: center; position: relative; overflow: hidden; }
.gis-life-banner::before { content: ''; position: absolute; width: 400px; height: 400px; border-radius: 50%; background: rgba(228,192,31,0.04); top: -200px; right: -100px; }
.gis-life-banner-inner { position: relative; z-index: 2; }
.gis-life-banner-badge { display: inline-block; background: rgba(228,192,31,0.15); border: 1px solid rgba(228,192,31,0.3); color: #E4C01F; padding: 7px 20px; border-radius: 25px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 16px; }
.gis-life-banner h1 { font-size: 38px; font-weight: 800; color: #fff; margin: 0 0 10px 0; }
.gis-life-banner p { font-size: 16px; color: rgba(255,255,255,0.65); margin: 0 auto; max-width: 550px; line-height: 1.6; }

/* Main Section */
.gis-life-section { padding: 70px 0; background: #fff; }
.gis-life-text { padding-right: 20px; }
.gis-life-title { font-size: 28px; font-weight: 800; color: #05264E; margin-bottom: 20px; position: relative; padding-bottom: 12px; }
.gis-life-title::after { content: ''; position: absolute; bottom: 0; left: 0; width: 50px; height: 3px; background: #E4C01F; border-radius: 2px; }
.gis-life-body { font-size: 15px; color: #444; line-height: 1.9; }
.gis-life-body h3 { font-size: 18px; color: #05264E; font-weight: 700; margin: 22px 0 10px; }
.gis-life-body ul { padding-left: 0; list-style: none; margin: 10px 0; }
.gis-life-body ul li { padding: 5px 0 5px 22px; position: relative; }
.gis-life-body ul li::before { content: ''; position: absolute; left: 0; top: 13px; width: 8px; height: 8px; background: #E4C01F; border-radius: 50%; }

/* Hero Image */
.gis-life-hero { position: relative; border-radius: 18px; overflow: hidden; box-shadow: 0 12px 40px rgba(5,38,78,0.15); }
.gis-life-hero-img { width: 100%; height: 380px; object-fit: cover; display: block; }
.gis-life-hero-tag { position: absolute; top: 14px; left: 14px; background: linear-gradient(135deg, #E4C01F, #f0d040); color: #05264E; padding: 7px 16px; border-radius: 25px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
.gis-life-hero-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 380px; background: #f0f0f0; color: #aaa; }
.gis-life-hero-empty i { font-size: 50px; margin-bottom: 10px; }

/* Section Title */
.gis-life-section-title { font-size: 24px; font-weight: 800; color: #05264E; margin-bottom: 30px; display: flex; align-items: center; gap: 10px; }
.gis-life-section-title i { color: #E4C01F; }

/* Sub Section Cards */
.gis-life-sub-section { padding: 60px 0; background: #f8f6f0; }
.gis-life-sub-card { display: block; background: #fff; border-radius: 14px; overflow: hidden; box-shadow: 0 6px 25px rgba(5,38,78,0.08); text-decoration: none !important; transition: all 0.3s ease; }
.gis-life-sub-card:hover { transform: translateY(-5px); box-shadow: 0 12px 40px rgba(5,38,78,0.15); }
.gis-life-sub-img { height: 160px; overflow: hidden; }
.gis-life-sub-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
.gis-life-sub-card:hover .gis-life-sub-img img { transform: scale(1.05); }
.gis-life-sub-img-empty { display: flex; align-items: center; justify-content: center; background: #e9ecef; color: #aaa; }
.gis-life-sub-img-empty i { font-size: 36px; }
.gis-life-sub-body { padding: 18px; }
.gis-life-sub-body h4 { font-size: 16px; font-weight: 700; color: #05264E; margin: 0 0 8px 0; }
.gis-life-sub-body p { font-size: 13px; color: #666; line-height: 1.5; margin: 0 0 12px 0; }
.gis-life-sub-link { font-size: 12px; font-weight: 600; color: #E4C01F; display: inline-flex; align-items: center; gap: 6px; }
.gis-life-sub-link i { font-size: 10px; transition: transform 0.3s ease; }
.gis-life-sub-card:hover .gis-life-sub-link i { transform: translateX(4px); }

/* Gallery */
.gis-life-gallery-section { padding: 60px 0; background: #fff; }
.gis-life-gallery-swiper { padding-bottom: 50px; }
.gis-life-gallery-swiper .swiper-slide { width: 350px; }
.gis-life-gallery-slide { border-radius: 14px; overflow: hidden; position: relative; box-shadow: 0 6px 25px rgba(5,38,78,0.1); }
.gis-life-gallery-slide img { width: 100%; height: 250px; object-fit: cover; display: block; }
.gis-life-gallery-caption { position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(5,38,78,0.85)); color: #fff; padding: 30px 14px 12px; font-size: 13px; font-weight: 500; }
.gis-life-gallery-swiper .swiper-button-prev,
.gis-life-gallery-swiper .swiper-button-next { color: #05264E; background: rgba(255,255,255,0.9); width: 40px; height: 40px; border-radius: 50%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.gis-life-gallery-swiper .swiper-button-prev::after,
.gis-life-gallery-swiper .swiper-button-next::after { font-size: 16px; font-weight: 700; }
.gis-life-gallery-swiper .swiper-pagination-bullet-active { background: #E4C01F; }

/* Video */
.gis-life-video-section { padding: 60px 0; background: #f8f6f0; }
.gis-life-video-single { max-width: 800px; margin: 0 auto; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 40px rgba(5,38,78,0.12); }
.gis-life-video-embed { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; background: #000; }
.gis-life-video-embed iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; }
.gis-life-video-caption { padding: 12px 16px; font-size: 13px; color: #666; margin: 0; background: #fff; }
.gis-life-video-card { border-radius: 14px; overflow: hidden; box-shadow: 0 6px 25px rgba(5,38,78,0.1); background: #fff; }
.gis-life-video-swiper { padding-bottom: 50px; }
.gis-life-video-swiper .swiper-slide { width: 500px; }
.gis-life-video-swiper .swiper-button-prev,
.gis-life-video-swiper .swiper-button-next { color: #05264E; background: rgba(255,255,255,0.9); width: 40px; height: 40px; border-radius: 50%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.gis-life-video-swiper .swiper-button-prev::after,
.gis-life-video-swiper .swiper-button-next::after { font-size: 16px; font-weight: 700; }
.gis-life-video-swiper .swiper-pagination-bullet-active { background: #E4C01F; }

/* Back */
.gis-life-back-section { padding: 40px 0 70px; background: #fff; }
.gis-life-back-link { display: inline-flex; align-items: center; gap: 10px; color: #05264E; font-weight: 600; font-size: 14px; text-decoration: none !important; padding: 12px 28px; border: 2px solid #05264E; border-radius: 30px; transition: all 0.3s ease; }
.gis-life-back-link:hover { background: #05264E; color: #E4C01F; }

/* Responsive */
@media (max-width: 991px) {
    .gis-life-text { padding-right: 0; margin-bottom: 30px; }
    .gis-life-hero-img { height: 300px; }
    .gis-life-video-swiper .swiper-slide { width: 100%; }
}
@media (max-width: 768px) {
    .gis-life-banner { padding: 60px 0 50px; }
    .gis-life-banner h1 { font-size: 26px; }
    .gis-life-section { padding: 40px 0; }
    .gis-life-hero-img { height: 240px; }
    .gis-life-gallery-swiper .swiper-slide { width: 280px; }
    .gis-life-gallery-slide img { height: 190px; }
    .gis-life-sub-section .col-md-4 { margin-bottom: 16px; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var galleryEl = document.querySelector('.gis-life-gallery-swiper');
    if (galleryEl) {
        new Swiper(galleryEl, {
            slidesPerView: 'auto', spaceBetween: 16, centeredSlides: false,
            loop: galleryEl.querySelectorAll('.swiper-slide').length > 3, grabCursor: true,
            pagination: { el: galleryEl.querySelector('.swiper-pagination'), clickable: true },
            navigation: { nextEl: galleryEl.querySelector('.swiper-button-next'), prevEl: galleryEl.querySelector('.swiper-button-prev') }
        });
    }
    var videoEl = document.querySelector('.gis-life-video-swiper');
    if (videoEl) {
        new Swiper(videoEl, {
            slidesPerView: 1, spaceBetween: 20,
            loop: videoEl.querySelectorAll('.swiper-slide').length > 1, grabCursor: true,
            breakpoints: { 768: { slidesPerView: 1.5 }, 1100: { slidesPerView: 2 } },
            pagination: { el: videoEl.querySelector('.gis-life-video-pagination'), clickable: true },
            navigation: { nextEl: videoEl.querySelector('.gis-life-video-next'), prevEl: videoEl.querySelector('.gis-life-video-prev') }
        });
    }
});
</script>

<?php require_once('footer.php') ?>
