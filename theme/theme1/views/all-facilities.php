<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<!-- Banner -->
<section class="gis-af-banner" data-aos="fade-up">
    <div class="container">
        <div class="gis-af-banner-inner">
            <span class="gis-af-banner-badge">Our Campus</span>
            <h1>All Facilities</h1>
            <p>Explore world-class infrastructure designed to nurture academic excellence and holistic development.</p>
        </div>
    </div>
</section>

<!-- Facilities Grid -->
<section class="gis-af-section">
    <div class="container">
        <div class="row g-4">
            <?php
            if (!empty($aAllFacilities)) {
                $i = 0;
                foreach ($aAllFacilities as $fac) {
                    $i++;
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo ($i % 3) * 100; ?>">
                <div class="gis-af-card">
                    <div class="gis-af-card-img">
                        <?php if (!empty($fac->image)) { ?>
                            <img src="<?php echo mediaUrl($fac->image); ?>" alt="<?php echo $fac->title; ?>">
                        <?php } else { ?>
                            <div class="gis-af-card-img-empty">
                                <i class="fa fa-image"></i>
                            </div>
                        <?php } ?>
                        <div class="gis-af-card-overlay">
                            <a href="<?php echo base_url('facilities-detail?category=' . url_title($fac->title, '-', true)); ?>" class="gis-af-overlay-btn">
                                <i class="fa fa-eye"></i> View Details
                            </a>
                        </div>
                    </div>
                    <div class="gis-af-card-body">
                        <h4><?php echo $fac->title; ?></h4>
                        <p><?php echo !empty($fac->short_content) ? $fac->short_content : 'Well-equipped facility for enhanced learning experience.'; ?></p>
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
            ?>
            <div class="col-12 text-center py-5">
                <i class="fa fa-building" style="font-size:60px;color:#ccc;"></i>
                <h4 class="mt-3" style="color:#999;">No facilities found</h4>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<style>
/* Banner */
.gis-af-banner {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    padding: 80px 0 70px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.gis-af-banner::before {
    content: '';
    position: absolute;
    width: 400px; height: 400px;
    border-radius: 50%;
    background: rgba(228,192,31,0.04);
    top: -200px; right: -100px;
}
.gis-af-banner-inner { position: relative; z-index: 2; }
.gis-af-banner-badge {
    display: inline-block;
    background: rgba(228,192,31,0.15);
    border: 1px solid rgba(228,192,31,0.3);
    color: #E4C01F;
    padding: 7px 20px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 16px;
}
.gis-af-banner h1 {
    font-size: 42px;
    font-weight: 800;
    color: #fff;
    margin: 0 0 12px 0;
}
.gis-af-banner p {
    font-size: 16px;
    color: rgba(255,255,255,0.65);
    margin: 0 auto;
    max-width: 550px;
    line-height: 1.6;
}

/* Section */
.gis-af-section {
    padding: 70px 0 80px;
    background: #f8f6f0;
}

/* Card */
.gis-af-card {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(5,38,78,0.08);
    transition: all 0.3s ease;
    height: 100%;
}
.gis-af-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 40px rgba(5,38,78,0.15);
}
.gis-af-card-img {
    position: relative;
    width: 100%;
    height: 220px;
    overflow: hidden;
}
.gis-af-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.gis-af-card:hover .gis-af-card-img img {
    transform: scale(1.08);
}
.gis-af-card-img-empty {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #e8e4d8, #d5cfc0);
    display: flex;
    align-items: center;
    justify-content: center;
}
.gis-af-card-img-empty i {
    font-size: 40px;
    color: #aaa;
}

/* Overlay on hover */
.gis-af-card-overlay {
    position: absolute;
    inset: 0;
    background: rgba(5,38,78,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.gis-af-card:hover .gis-af-card-overlay {
    opacity: 1;
}
.gis-af-overlay-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #E4C01F;
    color: #05264E;
    padding: 10px 24px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transform: translateY(10px);
    transition: all 0.3s ease;
}
.gis-af-card:hover .gis-af-overlay-btn {
    transform: translateY(0);
}
.gis-af-overlay-btn:hover {
    background: #fff;
    text-decoration: none;
}

/* Card Body */
.gis-af-card-body {
    padding: 22px 24px 26px;
}
.gis-af-card-body h4 {
    font-size: 20px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 10px 0;
}
.gis-af-card-body p {
    font-size: 14px;
    color: #777;
    line-height: 1.6;
    margin: 0;
}

/* Back button */
.gis-af-back {
    text-align: center;
    margin-top: 50px;
}
.gis-af-back-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #05264E;
    color: #fff;
    padding: 14px 32px;
    border-radius: 30px;
    text-decoration: none;
    font-size: 15px;
    font-weight: 700;
    transition: all 0.3s ease;
}
.gis-af-back-link:hover {
    background: #E4C01F;
    color: #05264E;
    text-decoration: none;
    transform: translateY(-3px);
}

@media (max-width: 768px) {
    .gis-af-banner { padding: 60px 0 50px; }
    .gis-af-banner h1 { font-size: 28px; }
    .gis-af-banner p { font-size: 14px; }
    .gis-af-section { padding: 40px 0 60px; }
    .gis-af-card-img { height: 180px; }
}
</style>

<!-- Back to Home -->
<div class="container">
    <div class="gis-af-back" data-aos="fade-up">
        <a href="<?php echo base_url(); ?>" class="gis-af-back-link">
            <i class="fa fa-arrow-left"></i> Back to Home
        </a>
    </div>
</div>

<?php require_once('footer.php') ?>
