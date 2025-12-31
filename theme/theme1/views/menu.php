<!-- topbar__section__start -->
<div class="topbararea topbararea--2">
    <div class="">
        <div class="top-nav ">
            <ul class="">
                <li class=""><a href="<?php echo mediaUrl(config_item('cbsc_mandatory_disclosure'), 'site_settings') ?>" class="disclosure"> CBSE Mandatory Disclosure</a></li>
                <li class=""><a href="<?php echo mediaUrl(config_item('prospectus'), 'site_settings') ?>" class="disclosure"> Prospectus Download</a></li>
                <li class=""><a style="font-family: math;" href="tel:<?php echo config_item('site_contact'); ?>" class="phone"><i class="fa-solid fa-phone-volume"></i> <?php echo config_item('site_contact'); ?></a></li>
                <li class=""><a style="font-family: math;" href="mailto:<?php echo config_item('site_email'); ?>"><i class="fa-regular fa-envelope"></i> <?php echo config_item('site_email'); ?></a></li>
                <li class=""><a href="<?php echo base_url('online-admission') ?>" class="disclosure"> Apply Online</a></li>
                <li class=""><a href="<?php echo base_url('student-zone') ?>" class="disclosure"> Student Zone</a></li>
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
                            <a href="<?php echo base_url() ?>">
                                <?php 
                                $site_logo = config_item('site_logo');
                                if (!empty($site_logo)) {
                                    $logo_url = mediaUrl($site_logo, 'site_settings');
                                    $logo_width = config_item('logo_width') ? config_item('logo_width') : '150';
                                    $logo_height = config_item('logo_height') ? config_item('logo_height') : '80';
                                    echo '<img class="img-fluid" src="' . $logo_url . '" alt="logo" style="max-width: ' . $logo_width . 'px; max-height: ' . $logo_height . 'px;">';
                                } else {
                                    echo '<img class="img-fluid" src="' . siteAsset('img/gis.jpg') . '" alt="logo">';
                                }
                                ?>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 main_menu_wrap">
                    <div class="headerarea__main__menu">
                        <nav>
                            <ul>
                                <li class="mega__menu position-static">
                                    <a class="headerarea__has__dropdown" href="<?php echo base_url() ?>">Home </a>
                                </li>

                                <li><a class="headerarea__has__dropdown" href="">About Us
                                        <i class="icofont-rounded-down"></i>
                                    </a>
                                    <ul class="headerarea__submenu" style="width: 250px;">
                                        <li><a href="<?php echo base_url('about-us') ?>">About MARS Gurukul</a></li>
                                        <li><a href="<?php echo base_url('director') ?>">Meet Our Directors</a></li>
                                        <li><a href="<?php echo base_url('achievements') ?>">Achievements</a></li>
                                        <li><a href="<?php echo base_url('academic-staff') ?>">Academic Staff</a></li>
                                    </ul>
                                </li>
                                <li class="headerarea__has__dropdown">
                                    <a class="headerarea__has__dropdown" href="#">Facilities
                                        <i class="icofont-rounded-down"></i></a>
                                    <ul class="headerarea__submenu">
                                        <?php
                                        if (!empty($aFacilities)) {
                                            foreach ($aFacilities as $row) {
                                        ?>
                                                <li><a href="<?php echo base_url('facilities?category=' . $row->slug) ?>"><?php echo $row->title; ?></a></li>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </ul>
                                </li>
                                <li><a class="headerarea__has__dropdown" href="">Academics
                                        <i class="icofont-rounded-down"></i>
                                    </a>
                                    <ul class="headerarea__submenu">
                                        <li><a style="font-size: 13px;" href="<?php echo base_url('online-admission') ?>">Online Admission Form</a></li>
                                        <li><a style="font-size: 13px;" href="<?php echo base_url('admission-policy') ?>">Admission Policy</a></li>
                                        <li><a style="font-size: 13px;" href="<?php echo mediaUrl(config_item('fees_structure'), 'site_settings') ?> " target="_blank">Fees</a></li>
                                        <li><a style="font-size: 13px;" href="<?php echo mediaUrl(config_item('mess_fees'), 'site_settings') ?>">Mess Fees</a></li>
                                        <li><a style="font-size: 13px;" href="<?php echo mediaUrl(config_item('academic_calendar'), 'site_settings') ?>" target="_blank">Academic Calendar</a></li>
                                        <li><a style="font-size: 13px;" href="<?php echo base_url('tc') ?>">TC</a></li>
                                        <li><a style="font-size: 13px;" href="<?php echo base_url('download') ?>">Download</a></li>
                                    </ul>
                                </li>

                                <li class="mega__menu position-static">
                                    <a class="headerarea__has__dropdown" href="<?php echo base_url('gallery') ?>">Gallery</a>
                                </li>

                                <li class="headerarea__has__dropdown">
                                    <a class="headerarea__has__dropdown" href="<?php echo base_url('contact') ?>">Contact
                                        <i class="icofont-rounded-down"></i></a>
                                    <ul class="headerarea__submenu">
                                        <li><a href="<?php echo base_url('contact') ?>">Contact Us</a></li>
                                        <li><a href="<?php echo base_url('career') ?>">Careers@GIS</a></li>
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
                        <a class="logo__dark" href="<?php echo base_url('') ?>">
                            <?php 
                            $site_logo = config_item('site_logo');
                            if (!empty($site_logo)) {
                                $logo_url = mediaUrl($site_logo, 'site_settings');
                                $logo_width = config_item('logo_width') ? config_item('logo_width') : '150';
                                $logo_height = config_item('logo_height') ? config_item('logo_height') : '80';
                                echo '<img src="' . $logo_url . '" alt="logo" style="max-width: ' . $logo_width . 'px; max-height: ' . $logo_height . 'px;">';
                            } else {
                                echo '<img src="' . siteAsset('img/gis.jpg') . '" alt="logo">';
                            }
                            ?>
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
                        <li class="menu-item-has-children"><a href="<?php echo base_url('<?php echo base_url()?>') ?>">Home</a>
                        </li>
                        <li class="menu-item-has-children "><a href="#">About Us</a>
                            <ul class="dropdown">

                                <li><a href="<?php echo base_url('director') ?>">Meet Our Directors</a></li>
                                <li><a href="<?php echo base_url('achievements') ?>">Achievements</a></li>
                                <li><a href="<?php echo base_url('academic-staff') ?>">Academic Staff</a></li>
                            </ul>
                        </li>
                        <li class="menu-item-has-children "><a href="#">Academics</a>
                            <ul class="dropdown">
                                <li><a style="font-size: 13px;" href="<?php echo base_url('online-admission') ?>">Online Admission Form</a></li>
                                <li><a style="font-size: 13px;" href="<?php echo base_url('admission-policy') ?>">Admission Policy</a></li>
                                <li><a style="font-size: 13px;" href="<?php echo mediaUrl(config_item('fees_structure'), 'site_settings') ?>">Fees</a></li>
                                <li><a style="font-size: 13px;" href="<?php echo mediaUrl(config_item('mess_fees'), 'site_settings') ?>">Mess Fees</a></li>
                                <li><a style="font-size: 13px;" href="<?php echo mediaUrl(config_item('academic_calendar'), 'site_settings') ?>" target="_blank">Academic Calendar</a></li>
                                <li><a style="font-size: 13px;" href="<?php echo base_url('tc') ?>">TC</a></li>
                                <li><a style="font-size: 13px;" href="<?php echo base_url('download') ?>">Download</a></li>
                            </ul>
                        </li>
                        <li class="menu-item-has-children">
                            <a class="" href="#">Facilities

                                <ul class="dropdown">
                                    <?php
                                    if (!empty($aFacilities)) {
                                        foreach ($aFacilities as $row) {
                                    ?>
                                            <li><a href="<?php echo base_url('facilities?category=' . $row->slug) ?>"><?php echo $row->title; ?></a></li>
                                    <?php
                                        }
                                    }
                                    ?>
                                </ul>
                        </li>
                        <li class="menu-item-has-children"><a href="<?php echo base_url('gallery') ?>">Gallery</a>
                        </li>
                        <li class="menu-item-has-children"><a href="<?php echo base_url('contact') ?>">Contact Us</a>
                            <ul class="dropdown">
                                <li><a href="<?php echo base_url('location_map.php') ?>">Location Map</a></li>
                                <li><a href="<?php echo base_url('career.php') ?>">Careers@GIS</a></li>
                            </ul>
                        </li>
                        <ul class="">

                            <li style="  background: #ffc107; padding: 10px;border-radius: 13px;margin-bottom: 5px;" class=""><a href="<?php echo base_url('') ?>" class="disclosure"> CBSE Mandatory Disclosure</a></li>
                            <li style="  background: #ffc107; padding: 10px;border-radius: 13px;margin-bottom: 5px;" class=""><a href="<?php echo mediaUrl(config_item('prospectus'), 'site_settings') ?>" class="disclosure"> Prospectus Download</a></li>
                            <li style="  background: #ffc107; padding: 10px;border-radius: 13px;margin-bottom: 5px;" class=""><a href="<?php echo base_url('online-admission') ?>" class="disclosure"> Apply Online</a></li>
                            <li style="  background: #ffc107; padding: 10px;border-radius: 13px;margin-bottom: 5px;" class=""><a href="<?php echo base_url('student-zone') ?>" class="disclosure"> Student Zone</a></li>

                        </ul>

                    </ul>
                    </li>
                    </ul>
                </nav>

            </div>

        </div>
        <div class="mobile-curr-lang-wrap"></div>
        <!-- <div class="mobile-social-wrap">
            <a class="facebook" href="#"><i class="icofont icofont-facebook"></i></a>

            <a class="instagram" href="#"><i class="icofont icofont-instagram"></i></a>

        </div> -->
    </div>
</div>
<!-- Mobile Menu end Here -->