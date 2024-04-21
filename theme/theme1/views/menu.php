<!-- topbar__section__start -->
<div class="topbararea topbararea--2">
    <div class="">
        <div class="top-nav">
            <ul>
                <li><a href="<?php echo base_url() ?>"><i class="fa-solid fa-house"></i> Home</a></li>
                <li><a href="<?php echo base_url('disclosure') ?>" class="disclosure"> CBSE Mandatory Disclosure</a></li>
                <li><a href="#" class="phone"><i class="fa-solid fa-phone-volume"></i> +91-8184071000</a></li>
                <li><a href="#" class="whats"><i class="fa-brands fa-whatsapp"></i> +91-8184072000</a></li>
                <li><a href="#"><i class="fa-regular fa-envelope"></i> info@marsgurukul.com</a></li>
                <li><a href="#" class="primary">Primary Wing</a></li>
                <li><a href="online-admission.php" class="apply">Apply Online</a></li>
                <li>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                </li>
                <li>
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- topbar__section__end -->

<!-- headar section start -->
<header>
    <div class="headerarea headerarea__2 header__sticky header__area">
        <div class="container desktop__menu__wrapper">
            <div class="row">
                <div class="col-md-4">
                    <div class="headerarea__left">
                        <div class="headerarea__left__logo rounded mx-auto d-block">
                            <a href="index.php"><img class="img-fluid" style="width: 370px;" src="<?php echo siteAsset('img/gislogo.png') ?>" alt="logo"></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 main_menu_wrap">
                    <div class="headerarea__main__menu">
                        <nav>
                            <ul>
                                <li class="mega__menu position-static">
                                    <a class="headerarea__has__dropdown" href="index.php">Home </a>
                                </li>

                                <li><a class="headerarea__has__dropdown" href="">About Us
                                        <i class="icofont-rounded-down"></i>
                                    </a>
                                    <ul class="headerarea__submenu">
                                        <li><a href="<?php echo base_url('director.php') ?>">Meet Our Directors</a></li>
                                        <li><a href="<?php echo base_url('achievements.php') ?>">Achievements</a></li>
                                        <li><a href="#">Academic Staff</a></li>
                                    </ul>
                                </li>
                                <li class="headerarea__has__dropdown">
                                    <a class="headerarea__has__dropdown" href="index.php">Facilities
                                        <i class="icofont-rounded-down"></i></a>
                                    <ul class="headerarea__submenu">
                                        <li><a href="<?php echo base_url('campus.php') ?>">Campus Overview</a></li>
                                        <li><a href="<?php echo base_url('smart-class.php') ?>">Smart Classrooms</a></li>
                                        <li><a href="<?php echo base_url('labs.php') ?>">Labs</a></li>
                                        <li><a href="<?php echo base_url('library.php') ?>">Library</a></li>
                                        <li><a href="<?php echo base_url('transport.php') ?>">Transport</a></li>
                                        <li><a href="<?php echo base_url('sports.php') ?>">Sports</a></li>
                                    </ul>
                                </li>
                                <li><a class="headerarea__has__dropdown" href="">Academics
                                        <i class="icofont-rounded-down"></i>
                                    </a>
                                    <ul class="headerarea__submenu">
                                        <li><a href="<?php echo base_url('online-admission.php') ?>">Online Admission Form</a></li>
                                        <li><a href="<?php echo base_url('admission-policy.php') ?>">Admission Policy</a></li>
                                        <li><a href="<?php echo base_url('fees.php') ?>">Fees</a></li>
                                        <li><a href="<?php echo base_url('mess-fees.php') ?>">Mess fee</a></li>
                                        <li><a href=""><?php echo base_url('Fee Online') ?></a></li>
                                    </ul>
                                </li>
                                <li><a class="headerarea__has__dropdown" href="gallery.php">Gallery
                                    </a>
                                </li>
                                <li class="headerarea__has__dropdown">
                                    <a class="headerarea__has__dropdown" href="c<?php echo base_url('ontact.php') ?>">Contact Us
                                        <i class="icofont-rounded-down"></i></a>
                                    <ul class="headerarea__submenu">
                                        <li><a href="<?php echo base_url('location_map.php') ?>">Location Map</a></li>
                                        <li><a href="<?php echo base_url('career.php') ?>">Careers@GIS</a></li>
                                    </ul>

                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid mob_menu_wrapper">
            <div class="row align-items-center">
                <div class="col-6">
                    <div class="mobile-logo">
                        <a class="logo__dark" href="<?php echo base_url('index.php') ?>">
                            <img src="<?php echo siteAsset('img/gislogo.png') ?>" alt="logo">
                        </a>
                    </div>
                </div>
                <div class="col-6">
                    <div class="header-right-wrap">
                        <div class="headerarea__right">
                        </div>
                        <div class="mobile-off-canvas">
                            <a class="mobile-aside-button" href="#">
                                <i class="icofont-navigation-menu" style="color:#00a5db"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header section end -->

<!-- Mobile Menu Start Here -->
<div class="mobile-off-canvas-active">
    <a class="mobile-aside-close"><i class="icofont  icofont-close-line"></i></a>
    <div class="header-mobile-aside-wrap">

        <div class="mobile-menu-wrap headerarea">

            <div class="mobile-navigation">
                <nav>
                    <ul class="mobile-menu">
                        <li class="menu-item-has-children"><a href="<?php echo base_url('index.php') ?>">Home</a>
                        </li>
                        <li class="menu-item-has-children "><a href="#">About Us</a>
                            <ul class="dropdown">
                                <li><a href="<?php echo base_url('director.php') ?>">Meet Our Directors</a></li>
                                <li><a href="<?php echo base_url('achievements.php') ?>">Achievements</a></li>
                                <li><a href="">Academic Staff</a></li>
                            </ul>
                        </li>
                        <li class="menu-item-has-children "><a href="#">Academics</a>
                            <ul class="dropdown">
                                <li class="menu-item-has-children">
                                <li><a href="<?php echo base_url('online-admission.php') ?>">Online Admission Form</a></li>
                                <li><a href="<?php echo base_url('admission-policy.php') ?>">Admission Policy</a></li>
                                <li><a href="<?php echo base_url('fees.php') ?>">Fees</a></li>
                                <li><a href="<?php echo base_url('mess-fees.php') ?>">Mess fee</a></li>
                                <li><a href="#">Fee Online</a></li>
                            </ul>
                        </li>
                        <li class="menu-item-has-children">
                            <a class="" href="<?php echo base_url('index.php') ?>">Facilities

                                <ul class="dropdown">
                                    <li><a href="<?php echo base_url('campus.php') ?>">Campus Overview</a></li>
                                    <li><a href="<?php echo base_url('smart-class.php') ?>">Smart Classrooms</a></li>
                                    <li><a href="<?php echo base_url('labs.php') ?>">Labs</a></li>
                                    <li><a href="l<?php echo base_url('ibrary.php') ?>">Library</a></li>
                                    <li><a href="<?php echo base_url('transport.php') ?>">Transport</a></li>
                                    <li><a href="<?php echo base_url('sports.php') ?>">Sports</a></li>
                                </ul>
                        </li>
                        <li class="menu-item-has-children"><a href="gallery.php">Gallery</a>
                        </li>
                        <li class="menu-item-has-children"><a href="contact.php">Contact Us</a>
                            <ul class="dropdown">
                                <li><a href="<?php echo base_url('location_map.php') ?>">Location Map</a></li>
                                <li><a href="<?php echo base_url('career.php') ?>">Careers@GIS</a></li>
                            </ul>
                        </li>
                    </ul>
                    </li>
                    </ul>
                </nav>

            </div>

        </div>
        <div class="mobile-curr-lang-wrap">

        </div>
        <div class="mobile-social-wrap">
            <a class="facebook" href="#"><i class="icofont icofont-facebook"></i></a>

            <a class="instagram" href="#"><i class="icofont icofont-instagram"></i></a>

        </div>
    </div>
</div>
<!-- Mobile Menu end Here -->