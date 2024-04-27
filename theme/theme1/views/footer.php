<!-- footer__section__start -->
<div class="footerarea">
    <div class="container">
        <div class="footerarea__wrapper footerarea__wrapper__2">
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="fade-up">
                    <div class="footerarea__inner footerarea__about__us">
                        <div class="footerarea__heading">
                            <h3>About us</h3>
                        </div>
                        <div class="footerarea__content">
                            <p>Gurukul International School, Janjgir is run by MARS EDUCATION SOCIETY, Janjgir with firm belief that children are valuable assets for our country and we need to invest in their future adequately. <a href="#">Read More</a></p>
                        </div>
                        <div class="footerarea__icon footerarea__icon__2" style="text-align:start;">
                            <ul>
                                <?php
                                if (config_item('facebook')) {
                                ?>
                                    <li><a href="<?php echo config_item('facebook'); ?>"><i class="icofont-facebook"></i></a></li>
                                <?php
                                }
                                ?>
                                <?php
                                if (config_item('linkedin')) {
                                ?>
                                    <li><a href="<?php echo config_item('instragram'); ?>"><i class="icofont-linkedin"></i></a></li>
                                <?php
                                }
                                ?>

                            </ul>
                        </div>

                    </div>
                </div>
                <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6" data-aos="fade-up">
                    <div class="footerarea__inner">
                        <div class="footerarea__heading">
                            <h3>Mars Gurukul</h3>
                        </div>
                        <div class="footerarea__list">
                            <ul>
                                <li>
                                    <a class="text-white" href="">Home</a>
                                </li>

                                <li>
                                    <a class="text-white" href="<?php echo base_url('academic-staff') ?>">Academics</a>
                                </li>
                                <li>
                                    <a class="text-white" href="<?php echo base_url('gallery') ?>">Gallery</a>
                                </li>
                                <li>
                                    <a class="text-white" href="<?php echo base_url('career') ?>">career</a>
                                </li>
                                <li>
                                    <a class="text-white" href="<?php echo base_url('contact') ?>">Contact Us</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6" data-aos="fade-up">
                    <div class="footerarea__inner">
                        <div class="footerarea__heading">
                            <h3>Quick Links</h3>
                        </div>
                        <div class="footerarea__list">
                            <ul>


                                <li>
                                    <a class="text-white" href="<?php echo base_url('directors') ?> ">Meet Our Directors</a>
                                </li>
                                <li>
                                    <a class="text-white" href="<?php echo base_url('achievements') ?>">Achievements</a>
                                </li>

                                <li>
                                    <a class="text-white" href="<?php echo base_url('fees') ?>">Fees</a>
                                </li>
                                <li><a class="text-white" href="<?php echo base_url('privacy-policy') ?>">Privacy Policy</a></li>
                                <li> <a class="text-white" href="<?php echo base_url('terms-condition') ?>">Terms & Condition</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12" data-aos="fade-up">
                    <div class="footerarea__right__wraper footerarea__inner">
                        <div class="footerarea__heading">
                            <h3>Contact Us</h3>
                        </div>
                        <div class="footerarea__right__list">
                            <div class="aboutarea__list__2">
                                <ul>
                                    <li>
                                        <a class="text-white" href="tel:<?php echo config_item('site_contact'); ?>" style="font-family: math;"> <i class="bi bi-telephone-fill"></i><?php echo config_item('site_contact'); ?></a>
                                    </li>
                                    <li>
                                        <a class="text-white" href="mailto:<?php echo config_item('site_email'); ?>"><i class="bi bi-envelope"></i> <?php echo config_item('site_email'); ?></a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footerarea__copyright__wrapper footerarea__copyright__wrapper__2">
            <div class="col-md-12">
                <div class="footerarea__copyright__content footerarea__copyright__content__2 text-center">
                    <p>&copy; <?php echo config_item('copyright_text'); ?> </p>
                </div>
            </div>


        </div>
    </div>

</div>
</div>
<!-- footer__section__end -->

</main>





<!-- JS here -->
<?php
$css = [
    'js/vendor/modernizr-3.5.0.min.js',
    "js/vendor/jquery-3.6.0.min.js",
    "js/popper.min.js",
    "js/bootstrap.min.js",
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
    "js/owl.carousel.min.js",
    "js/custom.js"
];
foreach ($css as $link) {
?>
    <script src="<?php echo siteAsset($link) ?>"></script>
<?php
}
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<script>
    $(document).ready(function() {
        $('.owl-carousel').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                }
            }
        })
    })
</script>


<script>
    $(document).ready(function() {
        $('.schoolgallery').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                }
            }
        })
    })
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
</body>

</html>