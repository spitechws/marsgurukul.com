<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<!-- Page Banner -->
<section class="gis-page-banner" style="background-image: linear-gradient(135deg, rgba(5,38,78,0.92) 0%, rgba(3,26,54,0.88) 100%), url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="gis-banner-content" data-aos="fade-up">
            <span class="gis-banner-badge">For Parents</span>
            <h1>Parents' Corner</h1>
            <p>Important information and resources for parents</p>
        </div>
    </div>
</section>

<!-- Parents Corner Content -->
<section class="gis-parents-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Coming Soon Card -->
                <div class="gis-parents-card" data-aos="fade-up">
                    <div class="gis-parents-card-header">
                        <div class="gis-parents-header-icon">
                            <i class="fa fa-users"></i>
                        </div>
                        <div>
                            <h3>Parents' Corner</h3>
                            <span>Resources & updates for parents</span>
                        </div>
                    </div>
                    <div class="gis-parents-card-body">
                        <div class="gis-coming-soon-wrap">
                            <div class="gis-coming-soon-icon">
                                <i class="fa fa-hourglass-half"></i>
                            </div>
                            <h4>Content Coming Soon</h4>
                            <p>We are preparing important information and resources for parents. Please check back later for updates.</p>
                            <div class="gis-coming-soon-features">
                                <div class="gis-csf-item">
                                    <i class="fa fa-bell"></i>
                                    <span>Notifications & Alerts</span>
                                </div>
                                <div class="gis-csf-item">
                                    <i class="fa fa-calendar"></i>
                                    <span>Event Updates</span>
                                </div>
                                <div class="gis-csf-item">
                                    <i class="fa fa-file-alt"></i>
                                    <span>Important Documents</span>
                                </div>
                                <div class="gis-csf-item">
                                    <i class="fa fa-comments"></i>
                                    <span>Parent-Teacher Meetings</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Contact -->
                <div class="gis-parent-contact" data-aos="fade-up" data-aos-delay="100">
                    <div class="gis-pc-item">
                        <div class="gis-pc-icon"><i class="fa fa-phone-alt"></i></div>
                        <div>
                            <span>Call Us</span>
                            <a href="tel:<?php echo config_item('site_contact'); ?>"><?php echo config_item('site_contact'); ?></a>
                        </div>
                    </div>
                    <div class="gis-pc-item">
                        <div class="gis-pc-icon"><i class="fa fa-envelope"></i></div>
                        <div>
                            <span>Email Us</span>
                            <a href="mailto:<?php echo config_item('site_email'); ?>"><?php echo config_item('site_email'); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.gis-page-banner {
    padding: 100px 0 80px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.gis-page-banner::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: url(<?php echo siteAsset('img/counter.jpg') ?>) center/cover no-repeat;
    z-index: -1;
}
.gis-banner-content { position: relative; z-index: 2; }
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
}
.gis-banner-content p {
    font-size: 16px;
    color: rgba(255,255,255,0.7);
    margin: 0 auto;
    max-width: 500px;
}

/* Parents Section */
.gis-parents-section {
    padding: 70px 0 80px;
    background: linear-gradient(180deg, #f8f9fa 0%, #fff 100%);
}

.gis-parents-card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(5,38,78,0.08);
    border: 1px solid rgba(5,38,78,0.06);
    margin-bottom: 25px;
}

.gis-parents-card-header {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    padding: 25px 30px;
    display: flex;
    align-items: center;
    gap: 16px;
}

.gis-parents-header-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    border-radius: 12px;
    background: rgba(228,192,31,0.15);
    border: 1px solid rgba(228,192,31,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E4C01F;
    font-size: 20px;
}

.gis-parents-card-header h3 {
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 3px 0;
}

.gis-parents-card-header span {
    font-size: 13px;
    color: rgba(255,255,255,0.6);
}

.gis-parents-card-body {
    padding: 40px 35px;
}

/* Coming Soon */
.gis-coming-soon-wrap {
    text-align: center;
}

.gis-coming-soon-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: rgba(228,192,31,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.gis-coming-soon-icon i {
    font-size: 35px;
    color: #E4C01F;
}

.gis-coming-soon-wrap h4 {
    font-size: 22px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 10px 0;
}

.gis-coming-soon-wrap > p {
    font-size: 15px;
    color: #666;
    line-height: 1.7;
    margin: 0 0 30px 0;
    max-width: 450px;
    margin-left: auto;
    margin-right: auto;
}

.gis-coming-soon-features {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    max-width: 400px;
    margin: 0 auto;
}

.gis-csf-item {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 12px 16px;
    transition: all 0.3s ease;
}

.gis-csf-item:hover {
    border-color: rgba(228,192,31,0.3);
    background: #fffdf5;
}

.gis-csf-item i {
    color: #E4C01F;
    font-size: 16px;
}

.gis-csf-item span {
    font-size: 13px;
    font-weight: 600;
    color: #05264E;
}

/* Quick Contact */
.gis-parent-contact {
    display: flex;
    gap: 16px;
}

.gis-pc-item {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 14px;
    background: #fff;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(5,38,78,0.06);
    border: 1px solid rgba(5,38,78,0.05);
    transition: all 0.3s ease;
}

.gis-pc-item:hover {
    border-color: rgba(228,192,31,0.3);
    transform: translateY(-3px);
}

.gis-pc-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    border-radius: 10px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E4C01F;
    font-size: 16px;
}

.gis-pc-item span {
    display: block;
    font-size: 11px;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
}

.gis-pc-item a {
    font-size: 14px;
    color: #05264E;
    font-weight: 600;
    text-decoration: none;
}

.gis-pc-item a:hover {
    color: #E4C01F;
}

@media (max-width: 768px) {
    .gis-page-banner { padding: 70px 0 60px; }
    .gis-page-banner h1 { font-size: 30px; }
    .gis-parents-section { padding: 50px 0; }
    .gis-parents-card-body { padding: 30px 20px; }
    .gis-coming-soon-features { grid-template-columns: 1fr; }
    .gis-parent-contact { flex-direction: column; }
}
</style>

<?php require_once('footer.php') ?>
