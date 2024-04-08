<!-- Footer Start -->
<footer id="rs-footer" class="bg3 rs-footer">
    <div class="container">
        <!-- Footer Address -->
        <div>
            <div class="row footer-contact-desc">
                <div class="col-md-4">
                    <div class="contact-inner">
                        <i class="fa fa-map-marker"></i>
                        <h4 class="contact-title">Address</h4>
                        <p class="contact-desc">
                            <?php echo config_item('site_address'); ?>

                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-inner">
                        <i class="fa fa-phone"></i>
                        <h4 class="contact-title">Phone Number</h4>
                        <p class="contact-desc">
                            <a href="tel:<?php echo config_item('site_contact'); ?>"> <?php echo config_item('site_contact'); ?></a>
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-inner">
                        <i class="fa fa-map-marker"></i>
                        <h4 class="contact-title">Email Address</h4>
                        <p class="contact-desc">
                            <a href="Mailto: <?php echo config_item('site_email'); ?>"> <?php echo config_item('site_email'); ?></a> <br>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Top -->
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-12">
                    <div class="about-widget">
                        <img src="<?php echo $site_theme; ?>/dls/dls-logo.png" alt="Footer Logo" style="width: 100px;">
                        <p style="text-align: justify;">DLS Postgraduate College, established in the year 1997 in memory of Late Shri Dashrath Lal Sharma is run by “Parth Shikshan Samiti”. DLS Postgraduate College is a pioneering institution of education in Bilaspur, Chhattisgarh. NAAC B+ Accredited, DLS Postgraduate College was set up with a vision to revolutionize the education system through effective learning, research, and training. With sprawling green campus and industry-oriented academic learning,</p>
                        <div class="theme-btn">
                            <a href="<?php echo base_url('about-college'); ?>">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="footer-title">IMPORTANT LINKS</h5>
                    <ul class="sitemap-widget">
                        <?php
                        if (!empty($aLinks) && is_array($aLinks)) {
                            foreach ($aLinks as $row) {
                        ?>
                                <li>
                                    <a target="_blank" href="<?php echo $row->short_content; ?>">
                                        <i class="fa fa-angle-right" aria-hidden="true"></i><?php echo $row->title; ?>
                                    </a>
                                </li>
                        <?php
                            }
                        }
                        ?>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="footer-title">FACEBOOK</h5>
                    <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fprofile.php%3Fid%3D100064155396732%26ref%3Dembed_page&amp;tabs=timeline&amp;width=340&amp;height=400px&amp;small_header=true&amp;adapt_container_width=true&amp;hide_cover=false&amp;show_facepile=true&amp;appId" width="100%" height="500px" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
                </div>
                <!-- <div class="col-lg-3 col-md-12">
                    <h5 class="footer-title">QUICK LINKS</h5>
                    <ul class="sitemap-widget">
                        <li class="active"><a href="<?php echo base_url() ?>"><i class="fa fa-angle-right" aria-hidden="true"></i>Home</a></li>
                        <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i>About Us</a></li>
                        <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i>NAAC</a></li>
                        <li><a href="https://www.google.co.in/maps/@22.1062054,82.1593748,3a,80.9y,347.04h,101.52t/data=!3m6!1e1!3m4!1s6MOB-0U70TaRBNIZa01aEw!2e0!7i13312!8i6656?entry=ttu"><i class="fa fa-angle-right" aria-hidden="true"></i>360 View</a></li>
                        <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i>Skill Development</a></li>
                        <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i>Gallery</a></li>
                        <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i>Career</a></li>
                        <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i>About College</a></li>
                        <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i>Staff</a></li>
                        <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i>Contact</a></li>
                        <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i>Research & Development Cell</a></li>
                    </ul>
                </div> -->


            </div>

        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="footer-bottom">
                    <div class="container">
                        <div class="copyright">
                            <p>© 2023 <a href="#">Copyright DLS college </a> All Rights Reserved
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="footer-bottom">
                    <div class="container">
                        <div class="copyright">
                            <p>Devloped By <a href="http://spitech.in">SpiTech Web Services Pvt Ltd</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</footer>
<!-- Footer End -->

<!-- start scrollUp  -->
<div id="scrollUp">
    <i class="fa fa-angle-up"></i>
</div>



<!-- Search Modal Start -->
<div aria-hidden="true" class="modal fade search-modal" role="dialog" tabindex="-1">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true" class="fa fa-close"></span>
    </button>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="search-block clearfix">
                <form>
                    <div class="form-group">
                        <input class="form-control" placeholder="eg: Computer Technology" type="text">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Search Modal End -->
<!-- modernizr js -->
<script src="<?php echo $site_theme; ?>/js/modernizr-2.8.3.min.js"></script>
<!-- jquery latest version -->
<script src="<?php echo $site_theme; ?>/js/jquery.min.js"></script>
<!-- bootstrap js -->
<script src="<?php echo $site_theme; ?>/js/bootstrap.min.js"></script>
<!-- owl.carousel js -->
<script src="<?php echo $site_theme; ?>/js/owl.carousel.min.js"></script>
<!-- slick.min js -->
<script src="<?php echo $site_theme; ?>/js/slick.min.js"></script>
<!-- isotope.pkgd.min js -->
<script src="<?php echo $site_theme; ?>/js/isotope.pkgd.min.js"></script>
<!-- imagesloaded.pkgd.min js -->
<script src="<?php echo $site_theme; ?>/js/imagesloaded.pkgd.min.js"></script>
<!-- wow js -->
<script src="<?php echo $site_theme; ?>/js/wow.min.js"></script>
<!-- counter top js -->
<script src="<?php echo $site_theme; ?>/js/waypoints.min.js"></script>
<script src="<?php echo $site_theme; ?>/js/jquery.counterup.min.js"></script>
<!-- magnific popup -->
<script src="<?php echo $site_theme; ?>/js/jquery.magnific-popup.min.js"></script>
<!-- rsmenu js -->
<script src="<?php echo $site_theme; ?>/js/rsmenu-main.js"></script>
<!-- plugins js -->
<script src="<?php echo $site_theme; ?>/js/plugins.js"></script>
<!-- main js -->
<script src="<?php echo $site_theme; ?>/js/main.js"></script>
<script src="https://kit.fontawesome.com/dd6927e325.js" crossorigin="anonymous"></script>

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
            "brandName": "Welcome To DLS PG College",
            "brandSubTitle": "Typically replies within a day",
            "brandImg": "view-source:https://spitech.in/media/favicon.png",
            "welcomeText": "Hi there!\nHow can I help you?",
            "messageText": "Hello, I have a question about",
            "backgroundColor": " #502900",
            "ctaText": "Start Chat",
            "borderRadius": "25",
            "autoShow": false,
            "phoneNumber": "9926147137"
        }
    };
    s.onload = function() {
        CreateWhatsappChatWidget(options);
    };
    var x = document.getElementsByTagName('script')[0];
    x.parentNode.insertBefore(s, x);
</script>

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
                    items: 4
                }
            }
        })
    })
</script>
<script>
    $(document).ready(function() {
        $('.nss').owlCarousel({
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
                    items: 2
                }
            }
        })
    })
</script>
</body>

</html>