<!-- footer__section__start -->
<footer class="gis-footer">
    <!-- Main Footer -->
    <div class="gis-footer-main">
        <div class="container">
            <!-- Top Row: School Info + Contact -->
            <div class="row g-4 gis-footer-top-row">
                <div class="col-lg-5 col-md-6" data-aos="fade-up">
                    <div class="gis-footer-brand">
                        <div class="gis-footer-logo">
                            <?php
                            $site_logo = config_item('site_logo');
                            if (!empty($site_logo)) {
                                $logo_url = mediaUrl($site_logo, 'site_settings');
                            } else {
                                $logo_url = siteAsset('img/gis.jpg');
                            }
                            ?>
                          
                            <div class="gis-footer-brand-text">
                                <h4>Gurukul International School</h4>
                                <span>Janjgir, Chhattisgarh</span>
                            </div>
                        </div>
                        <p class="gis-footer-desc">
                            Run by <strong>Mars Education Society</strong>, Janjgir — committed to value-based education, building future leaders with strong character and academic excellence.
                        </p>
                        <div class="gis-footer-social">
                            <a href="<?php echo config_item('facebook') ?>" target="_blank" class="gis-social-link" title="Facebook"><i class="fa fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/gurukul_international_school/" target="_blank" class="gis-social-link" title="Instagram"><i class="fa fa-instagram"></i></a>
                            <a href="<?php echo config_item('youtube') ?>" target="_blank" class="gis-social-link" title="YouTube"><i class="fa fa-youtube-play"></i></a>
                            <a href="#" class="gis-social-link" title="Twitter"><i class="fa fa-twitter"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="gis-footer-contact">
                        <h5 class="gis-footer-heading">Contact Info</h5>
                        <div class="gis-contact-item">
                            <div class="gis-contact-icon">
                                <i class="fa fa-map-marker-alt"></i>
                            </div>
                            <div class="gis-contact-text">
                                <span>Address</span>
                                <p><?php echo config_item('site_address'); ?></p>
                            </div>
                        </div>
                        <div class="gis-contact-item">
                            <div class="gis-contact-icon">
                                <i class="fa fa-phone-alt"></i>
                            </div>
                            <div class="gis-contact-text">
                                <span>Phone</span>
                                <a href="tel:<?php echo config_item('site_contact'); ?>"><?php echo config_item('site_contact'); ?></a>
                            </div>
                        </div>
                        <div class="gis-contact-item">
                            <div class="gis-contact-icon">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <div class="gis-contact-text">
                                <span>Email</span>
                                <a href="mailto:<?php echo config_item('site_email'); ?>"><?php echo config_item('site_email'); ?></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Links - RIGHT SIDE -->
                <div class="col-lg-4 col-md-12" data-aos="fade-up" data-aos-delay="200">
                    <div class="gis-footer-links-wrap">
                        <div class="gis-footer-links-col">
                            <h5 class="gis-footer-heading">Quick Links</h5>
                            <ul>
                                <li><a href="<?php echo base_url() ?>"><i class="fa fa-angle-right"></i> Home</a></li>
                                <li><a href="<?php echo base_url('about-us') ?>"><i class="fa fa-angle-right"></i> Our School</a></li>
                                <li><a href="<?php echo base_url('academic-staff') ?>"><i class="fa fa-angle-right"></i> Team Gurukul</a></li>
                                <li><a href="<?php echo base_url('gallery') ?>"><i class="fa fa-angle-right"></i> Gallery</a></li>
                                <li><a href="<?php echo base_url('achievements') ?>"><i class="fa fa-angle-right"></i> Achievements</a></li>
                            </ul>
                        </div>
                        <div class="gis-footer-links-col">
                            <h5 class="gis-footer-heading">Useful Links</h5>
                            <ul>
                                <li><a href="<?php echo base_url('online-admission') ?>"><i class="fa fa-angle-right"></i> Admission</a></li>
                                <li><a href="<?php echo base_url('fees') ?>"><i class="fa fa-angle-right"></i> Fees</a></li>
                                <li><a href="<?php echo base_url('career') ?>"><i class="fa fa-angle-right"></i> Career</a></li>
                                <li><a href="<?php echo base_url('principal-message') ?>"><i class="fa fa-angle-right"></i> Principal</a></li>
                                <li><a href="<?php echo base_url('contact') ?>"><i class="fa fa-angle-right"></i> Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="gis-footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="gis-copyright">&copy; <?php echo date('Y'); ?> <?php echo config_item('copyright_text'); ?></p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="gis-credit">Designed with <i class="fa fa-heart"></i> by <a href="https://spitech.in" target="_blank">SPI Tech</a></p>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- footer__section__end -->

<style>
/* ===== FOOTER STYLES ===== */
.gis-footer {
    position: relative;
    overflow: hidden;
}

.gis-footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #E4C01F 0%, #05264E 50%, #E4C01F 100%);
    z-index: 2;
}

.gis-footer-main {
    background: linear-gradient(180deg, #05264E 0%, #031a36 100%);
    padding: 60px 0 40px;
    position: relative;
}

.gis-footer-main::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -80px;
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, rgba(228,192,31,0.07) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

.gis-footer-main::after {
    content: '';
    position: absolute;
    bottom: -60px;
    left: -60px;
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, rgba(228,192,31,0.04) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

/* Brand / Logo Section */
.gis-footer-brand {
    padding-right: 30px;
}

.gis-footer-logo {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.gis-footer-logo-img {
    width: 65px;
    height: 65px;
    border-radius: 12px;
    object-fit: contain;
    background: rgba(255,255,255,0.95);
    padding: 6px;
    border: 2px solid rgba(228,192,31,0.4);
    flex-shrink: 0;
}

.gis-footer-brand-text h4 {
    font-size: 17px;
    font-weight: 700;
    color: #fff;
    margin: 0;
    line-height: 1.3;
}

.gis-footer-brand-text span {
    font-size: 12px;
    color: #E4C01F;
    font-weight: 500;
    letter-spacing: 0.5px;
}

.gis-footer-desc {
    font-size: 14px;
    color: rgba(255,255,255,0.6);
    line-height: 1.8;
    margin-bottom: 22px;
}

/* Social Links */
.gis-footer-social {
    display: flex;
    gap: 10px;
}

.gis-social-link {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255,255,255,0.65);
    font-size: 15px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.gis-social-link:hover {
    background: #E4C01F;
    border-color: #E4C01F;
    color: #05264E;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(228,192,31,0.3);
}

/* Footer Headings */
.gis-footer-heading {
    font-size: 16px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 12px;
}

.gis-footer-heading::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 32px;
    height: 3px;
    background: #E4C01F;
    border-radius: 2px;
}

/* Footer Links - RIGHT SIDE two-column layout */
.gis-footer-links-wrap {
    display: flex;
    gap: 40px;
    justify-content: flex-end;
}

.gis-footer-links-col ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.gis-footer-links-col ul li {
    margin-bottom: 11px;
}

.gis-footer-links-col ul li a {
    color: rgba(255,255,255,0.6);
    text-decoration: none;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    padding: 2px 0;
}

.gis-footer-links-col ul li a i {
    font-size: 11px;
    color: #E4C01F;
    transition: transform 0.3s ease;
}

.gis-footer-links-col ul li a:hover {
    color: #E4C01F;
    transform: translateX(5px);
}

.gis-footer-links-col ul li a:hover i {
    transform: translateX(3px);
}

/* Contact Section */
.gis-footer-contact {
    padding-left: 10px;
}

.gis-contact-item {
    display: flex;
    gap: 14px;
    margin-bottom: 18px;
    align-items: flex-start;
}

.gis-contact-icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    border-radius: 10px;
    background: rgba(228,192,31,0.1);
    border: 1px solid rgba(228,192,31,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E4C01F;
    font-size: 15px;
}

.gis-contact-text span {
    display: block;
    font-size: 11px;
    color: rgba(255,255,255,0.4);
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
    margin-bottom: 2px;
}

.gis-contact-text p,
.gis-contact-text a {
    font-size: 14px;
    color: rgba(255,255,255,0.8);
    margin: 0;
    text-decoration: none;
    line-height: 1.5;
    transition: color 0.3s ease;
}

.gis-contact-text a:hover {
    color: #E4C01F;
}

/* Bottom Bar */
.gis-footer-bottom {
    background: #021529;
    padding: 16px 0;
    border-top: 1px solid rgba(255,255,255,0.06);
}

.gis-copyright,
.gis-credit {
    font-size: 13px;
    color: rgba(255,255,255,0.45);
    margin: 0;
}

.gis-credit a {
    color: #E4C01F;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.gis-credit a:hover {
    color: #fff;
}

.gis-credit i {
    color: #e74c3c;
    font-size: 12px;
}

/* Responsive */
@media (max-width: 991px) {
    .gis-footer-main {
        padding: 45px 0 30px;
    }
    .gis-footer-contact {
        padding-left: 0;
    }
    .gis-footer-links-wrap {
        justify-content: flex-start;
        gap: 30px;
    }
}

@media (max-width: 767px) {
    .gis-footer-main {
        padding: 35px 0 20px;
    }
    .gis-footer-heading {
        margin-bottom: 15px;
        padding-bottom: 10px;
        text-align: center;
    }
    .gis-footer-heading::after {
        left: 50%;
        transform: translateX(-50%);
    }
    .gis-footer-brand {
        text-align: center;
        padding-right: 0;
    }
    .gis-footer-logo {
        justify-content: center;
    }
    .gis-footer-social {
        justify-content: center;
    }
    .gis-footer-links-wrap {
        justify-content: center;
        gap: 25px;
    }
    .gis-footer-links-col ul {
        text-align: center;
    }
    .gis-footer-contact {
        text-align: center;
    }
    .gis-contact-item {
        justify-content: center;
    }
    .gis-footer-bottom {
        text-align: center;
    }
    .gis-footer-bottom .text-md-end {
        text-align: center !important;
    }
}
</style>

</main>

<!-- JS here -->
<?php
$css = [
    'js/vendor/modernizr-3.5.0.min.js',
    "js/vendor/jquery-3.6.0.min.js",
    "js/popper.min.js",
    "js/bootstrap.min.js",
    "js/owl.carousel.min.js",
    "js/isotope.pkgd.min.js",
    "js/slick.min.js",
    "js/jquery.meanmenu.min.js",
    "js/ajax-form.js",
    "js/wow.min.js",
    "js/jquery.scrollUp.min.js",
    "js/imagesloaded.pkgd.min.js",
    "js/jquery.magnific-popup.min.js",
    "js/waypoints.min.js",
    "js/jquery.counterup.min.js",
    "js/plugins.js",
    "js/swiper-bundle.min.js",
    "js/main.js",
];
foreach ($css as $link) {
?>
    <script src="<?php echo siteAsset($link) ?>"></script>
<?php
}
?>
<script type="text/javascript" src="<?php echo siteAsset('engine1/jquery.js') ?>"></script>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script src="https://kit.fontawesome.com/dd6927e325.js" crossorigin="anonymous"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    var swiper = new Swiper(".mySwiper", {
        slidesPerView: 3,
        spaceBetween: 30,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
    });
</script>

<script>
    var url = 'https://wati-integration-service.clare.ai/ShopifyWidget/shopifyWidget.js?95951';
    var s = document.createElement('script');
    s.type = 'text/javascript';
    s.async = true;
    s.src = url;
    var options = {
        "enabled": true,
        "chatButtonSetting": {
            "backgroundColor": "#4dc247",
            "ctaText": "",
            "borderRadius": "25",
            "marginLeft": "0",
            "marginBottom": "20",
            "marginRight": "10",
            "position": "right"
        },
        "brandSetting": {
            "brandName": "Welcome To Gurukul International School",
            "brandSubTitle": "Typically replies within a day",
            "brandImg": "view-source:https://spitech.in/media/favicon.png",
            "welcomeText": "Hi there!\nHow can I help you?",
            "messageText": "Hello, I have a question about",
            "backgroundColor": " #502900",
            "ctaText": "Start Chat",
            "borderRadius": "25",
            "autoShow": false,
            "phoneNumber": " 8184071000"
        }
    };
    s.onload = function() {
        CreateWhatsappChatWidget(options);
    };
    var x = document.getElementsByTagName('script')[0];
    x.parentNode.insertBefore(s, x);
</script>
<script>
    AOS.init({
        duration: 900,
    });
</script>
</body>

</html>
