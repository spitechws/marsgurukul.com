<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<!-- Page Banner (no background image) -->
<section class="gis-fac-banner" data-aos="fade-up">
    <div class="container">
        <div class="gis-fac-banner-inner">
            <span class="gis-fac-banner-badge"><?php echo $cms->page_title; ?></span>
            <h1><?php echo $aFacility->title; ?></h1>
            <p><?php echo $aFacility->short_content; ?></p>
        </div>
    </div>
</section>

<!-- Facility Section: Image + Content -->
<section class="gis-fac-section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <!-- Image Column -->
            <div class="col-md-5" data-aos="fade-right">
                <div class="gis-fac-img-card">
                    <?php if (!empty($aFacility->image)) { ?>
                        <img src="<?php echo mediaUrl($aFacility->image); ?>" alt="<?php echo $aFacility->title; ?>" class="gis-fac-img">
                    <?php } else { ?>
                        <div class="gis-fac-img-empty">
                            <i class="fa fa-image"></i>
                            <span>No Image</span>
                        </div>
                    <?php } ?>
                    <div class="gis-fac-img-tag">
                        <i class="fa fa-star"></i> GIS Facility
                    </div>
                </div>
            </div>

            <!-- Content Column -->
            <div class="col-md-7" data-aos="fade-left">
                <div class="gis-fac-content-wrap">
                    <div class="gis-fac-content-head">
                        <h2>About This Facility</h2>
                        <div class="gis-fac-line"></div>
                    </div>
                    <div class="gis-fac-content-body">
                        <?php echo $aFacility->long_content; ?>
                    </div>
                </div>

                <div class="gis-fac-back-wrap" data-aos="fade-up">
                    <a href="<?php echo base_url(); ?>" class="gis-fac-back-link">
                        <i class="fa fa-arrow-left"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* ===== BANNER (no bg image) ===== */
.gis-fac-banner {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    padding: 80px 0 70px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.gis-fac-banner::before {
    content: '';
    position: absolute;
    width: 400px; height: 400px;
    border-radius: 50%;
    background: rgba(228,192,31,0.04);
    top: -200px; right: -100px;
}
.gis-fac-banner::after {
    content: '';
    position: absolute;
    width: 300px; height: 300px;
    border-radius: 50%;
    background: rgba(228,192,31,0.03);
    bottom: -150px; left: -80px;
}
.gis-fac-banner-inner { position: relative; z-index: 2; }
.gis-fac-banner-badge {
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
.gis-fac-banner h1 {
    font-size: 38px;
    font-weight: 800;
    color: #fff;
    margin: 0 0 10px 0;
}
.gis-fac-banner p {
    font-size: 16px;
    color: rgba(255,255,255,0.65);
    margin: 0 auto;
    max-width: 550px;
    line-height: 1.6;
}

/* ===== SECTION ===== */
.gis-fac-section {
    padding: 60px 0 80px;
    background: linear-gradient(180deg, #f8f9fa 0%, #fff 100%);
}

/* Image Card */
.gis-fac-img-card {
    position: relative;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 12px 40px rgba(5,38,78,0.12);
}
.gis-fac-img {
    width: 100%;
    height: 380px;
    object-fit: cover;
    display: block;
}
.gis-fac-img-empty {
    width: 100%;
    height: 380px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
}
.gis-fac-img-empty i { font-size: 40px; color: rgba(228,192,31,0.3); }
.gis-fac-img-empty span { font-size: 13px; color: rgba(255,255,255,0.4); font-weight: 600; }

.gis-fac-img-tag {
    position: absolute;
    top: 14px; left: 14px;
    background: linear-gradient(135deg, #E4C01F 0%, #f0d040 100%);
    color: #05264E;
    padding: 7px 16px;
    border-radius: 25px;
    font-size: 11px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Content */
.gis-fac-content-wrap {
    background: #fff;
    border-radius: 18px;
    padding: 30px 35px;
    box-shadow: 0 8px 30px rgba(5,38,78,0.06);
    border: 1px solid rgba(5,38,78,0.05);
    border-top: 4px solid #E4C01F;
}
.gis-fac-content-head h2 {
    font-size: 24px;
    font-weight: 800;
    color: #05264E;
    margin: 0 0 12px 0;
}
.gis-fac-line {
    height: 3px;
    width: 60px;
    background: linear-gradient(90deg, #E4C01F, transparent);
    border-radius: 3px;
    margin-bottom: 5px;
}

.gis-fac-content-body {
    padding-top: 20px;
    font-size: 15px;
    color: #444;
    line-height: 1.9;
}
.gis-fac-content-body img {
    max-width: 100%;
    border-radius: 10px;
    margin: 15px 0;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06);
}
.gis-fac-content-body h1,
.gis-fac-content-body h2,
.gis-fac-content-body h3,
.gis-fac-content-body h4,
.gis-fac-content-body h5,
.gis-fac-content-body h6 {
    color: #05264E;
    font-weight: 700;
    margin: 20px 0 10px 0;
}
.gis-fac-content-body h3 {
    font-size: 19px;
    position: relative;
    padding-left: 16px;
}
.gis-fac-content-body h3::before {
    content: '';
    position: absolute;
    left: 0; top: 3px; bottom: 3px;
    width: 4px;
    background: #E4C01F;
    border-radius: 2px;
}
.gis-fac-content-body p { margin-bottom: 14px; }
.gis-fac-content-body ul,
.gis-fac-content-body ol {
    padding-left: 0;
    list-style: none;
    margin: 12px 0;
}
.gis-fac-content-body ul li,
.gis-fac-content-body ol li {
    padding: 7px 0 7px 26px;
    position: relative;
    border-bottom: 1px solid #f5f5f5;
}
.gis-fac-content-body ul li::before {
    content: '';
    position: absolute;
    left: 0; top: 15px;
    width: 8px; height: 8px;
    background: #E4C01F;
    border-radius: 50%;
}
.gis-fac-content-body a {
    color: #05264E;
    font-weight: 600;
    text-decoration: none;
    border-bottom: 2px solid #E4C01F;
    transition: all 0.2s ease;
}
.gis-fac-content-body a:hover { color: #E4C01F; }
.gis-fac-content-body table {
    width: 100%;
    border-collapse: collapse;
    margin: 15px 0;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}
.gis-fac-content-body table th {
    background: #05264E;
    color: #fff;
    padding: 12px 16px;
    font-size: 13px;
    font-weight: 600;
    text-align: left;
}
.gis-fac-content-body table td {
    padding: 10px 16px;
    border-bottom: 1px solid #f0f0f0;
    font-size: 14px;
    color: #555;
}
.gis-fac-content-body table tr:hover { background: #fafafa; }
.gis-fac-content-body blockquote {
    border-left: 4px solid #E4C01F;
    background: #fdfbf0;
    padding: 16px 22px;
    margin: 18px 0;
    border-radius: 0 8px 8px 0;
    font-style: italic;
    color: #555;
}

/* Back */
.gis-fac-back-wrap { margin-top: 25px; }
.gis-fac-back-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #05264E;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none !important;
    padding: 10px 24px;
    border: 2px solid #05264E;
    border-radius: 30px;
    transition: all 0.3s ease;
}
.gis-fac-back-link:hover {
    background: #05264E;
    color: #E4C01F;
}

@media (max-width: 768px) {
    .gis-fac-banner { padding: 60px 0 50px; }
    .gis-fac-banner h1 { font-size: 26px; }
    .gis-fac-banner p { font-size: 14px; }
    .gis-fac-section { padding: 40px 0 60px; }
    .gis-fac-img, .gis-fac-img-empty { height: 260px; }
    .gis-fac-content-wrap { padding: 25px 20px; }
}
</style>

<?php require_once('footer.php') ?>
