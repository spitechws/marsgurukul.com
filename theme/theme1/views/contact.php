<?php require 'header.php' ?>
<?php require 'menu.php' ?>

<!-- Page Banner -->
<section class="gis-page-banner" style="background-image: linear-gradient(135deg, rgba(5,38,78,0.92) 0%, rgba(3,26,54,0.88) 100%), url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="gis-banner-content" data-aos="fade-up">
            <span class="gis-banner-badge">Get In Touch</span>
            <h1>Contact Us</h1>
            <p>We'd love to hear from you. Reach out to us anytime.</p>
        </div>
    </div>
</section>

<!-- Contact Info Cards -->
<section class="gis-contact-info-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="gis-contact-card">
                    <div class="gis-contact-card-icon">
                        <i class="fa fa-map-marker-alt"></i>
                    </div>
                    <h5>Our Address</h5>
                    <p>Village - Banari, Janjgir Road,<br>Janjgir, Dist. Janjgir Champa-495668,<br>Chhattisgarh</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="gis-contact-card">
                    <div class="gis-contact-card-icon">
                        <i class="fa fa-phone-alt"></i>
                    </div>
                    <h5>Phone Number</h5>
                    <p><a href="tel:<?php echo config_item('site_contact'); ?>"><?php echo config_item('site_contact'); ?></a></p>
                    <span class="gis-contact-sub">Mon - Sat, 8:00 AM - 4:00 PM</span>
                </div>
            </div>
            <div class="col-lg-4 col-md-12" data-aos="fade-up" data-aos-delay="300">
                <div class="gis-contact-card">
                    <div class="gis-contact-card-icon">
                        <i class="fa fa-envelope"></i>
                    </div>
                    <h5>Email Address</h5>
                    <p><a href="mailto:<?php echo config_item('site_email'); ?>"><?php echo config_item('site_email'); ?></a></p>
                    <span class="gis-contact-sub">We reply within 24 hours</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Map -->
<section class="gis-map-section">
    <div class="container">
        <div class="gis-map-wrapper" data-aos="fade-up">
            <div class="gis-map-header">
                <div class="gis-map-header-icon">
                    <i class="fa fa-location-arrow"></i>
                </div>
                <div>
                    <h4>Find Us on Map</h4>
                    <p>Gurukul International School, Janjgir, Chhattisgarh</p>
                </div>
            </div>
            <div class="gis-map-frame">
                <iframe src="<?php echo config_item('google_map') ?>" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

<style>
/* ===== PAGE BANNER ===== */
.gis-page-banner {
    padding: 100px 0 80px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.gis-page-banner::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url(<?php echo siteAsset('img/counter.jpg') ?>) center/cover no-repeat;
    z-index: -1;
}

.gis-banner-content {
    position: relative;
    z-index: 2;
}

.gis-banner-badge {
    display: inline-block;
    background: rgba(228,192,31,0.15);
    border: 1px solid rgba(228,192,31,0.3);
    color: #E4C01F;
    padding: 8px 22px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 18px;
}

.gis-banner-content h1 {
    font-size: 42px;
    font-weight: 800;
    color: #fff;
    margin: 0 0 12px 0;
    text-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

.gis-banner-content p {
    font-size: 16px;
    color: rgba(255,255,255,0.7);
    margin: 0;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

/* ===== CONTACT INFO CARDS ===== */
.gis-contact-info-section {
    padding: 80px 0;
    background: #f8f9fa;
    position: relative;
}

.gis-contact-info-section::before {
    content: '';
    position: absolute;
    top: -40px;
    left: 0;
    width: 100%;
    height: 40px;
    background: #f8f9fa;
    clip-path: ellipse(55% 100% at 50% 100%);
}

.gis-contact-card {
    background: #fff;
    border-radius: 16px;
    padding: 35px 28px;
    text-align: center;
    box-shadow: 0 8px 30px rgba(5,38,78,0.08);
    transition: all 0.3s ease;
    border: 1px solid rgba(5,38,78,0.06);
    height: 100%;
    position: relative;
    overflow: hidden;
}

.gis-contact-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #05264E, #E4C01F);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.gis-contact-card:hover::before {
    transform: scaleX(1);
}

.gis-contact-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 40px rgba(5,38,78,0.14);
}

.gis-contact-card-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 8px 20px rgba(5,38,78,0.25);
}

.gis-contact-card-icon i {
    font-size: 28px;
    color: #E4C01F;
}

.gis-contact-card h5 {
    font-size: 18px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 12px 0;
}

.gis-contact-card p {
    font-size: 14px;
    color: #555;
    line-height: 1.7;
    margin: 0 0 8px 0;
}

.gis-contact-card p a {
    color: #05264E;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: color 0.3s ease;
}

.gis-contact-card p a:hover {
    color: #E4C01F;
}

.gis-contact-sub {
    display: block;
    font-size: 12px;
    color: #999;
    margin-top: 5px;
    font-style: italic;
}

/* ===== MAP SECTION ===== */
.gis-map-section {
    padding: 60px 0 80px;
    background: #fff;
}

.gis-map-wrapper {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 12px 40px rgba(5,38,78,0.1);
    border: 1px solid rgba(5,38,78,0.08);
}

.gis-map-header {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    padding: 25px 30px;
    display: flex;
    align-items: center;
    gap: 18px;
}

.gis-map-header-icon {
    width: 50px;
    height: 50px;
    min-width: 50px;
    border-radius: 12px;
    background: rgba(228,192,31,0.15);
    border: 1px solid rgba(228,192,31,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E4C01F;
    font-size: 22px;
}

.gis-map-header h4 {
    font-size: 18px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 4px 0;
}

.gis-map-header p {
    font-size: 13px;
    color: rgba(255,255,255,0.6);
    margin: 0;
}

.gis-map-frame {
    position: relative;
    overflow: hidden;
}

.gis-map-frame iframe {
    display: block;
    width: 100%;
    height: 450px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .gis-page-banner {
        padding: 70px 0 60px;
    }
    .gis-banner-content h1 {
        font-size: 30px;
    }
    .gis-contact-info-section {
        padding: 50px 0;
    }
    .gis-map-frame iframe {
        height: 300px;
    }
    .gis-map-header {
        flex-direction: column;
        text-align: center;
        gap: 12px;
    }
}
</style>

<?php require 'footer.php' ?>
