<!-- topbar__section__start -->
<div class="topbar-new">
    <div class="topbar-inner">
        <div class="topbar-left">
            <a href="tel:<?php echo config_item('site_contact'); ?>" class="topbar-item">
                <i class="fa fa-phone"></i> <span><?php echo config_item('site_contact'); ?></span>
            </a>
            <a href="mailto:<?php echo config_item('site_email'); ?>" class="topbar-item">
                <i class="fa fa-envelope"></i> <span><?php echo config_item('site_email'); ?></span>
            </a>
        </div>
        <div class="topbar-right">
            <?php if (!empty(config_item('cbsc_mandatory_disclosure'))) { ?>
            <a href="<?php echo mediaUrl(config_item('cbsc_mandatory_disclosure'), 'site_settings') ?>" class="topbar-link">CBSE Disclosure</a>
            <?php } ?>
            <?php if (!empty(config_item('prospectus'))) { ?>
            <a href="<?php echo mediaUrl(config_item('prospectus'), 'site_settings') ?>" class="topbar-link">Prospectus</a>
            <?php } ?>
            <a href="<?php echo base_url('online-admission') ?>" class="topbar-link">Apply Online</a>
            <a href="<?php echo base_url('student-zone') ?>" class="topbar-link">Student Zone</a>
            <a href="<?php echo base_url('parents-corner') ?>" class="topbar-link">Parents' Corner</a>
            <a href="<?php echo base_url('teachers-corner') ?>" class="topbar-link">Teacher's Corner</a>
        </div>
    </div>
</div>
<!-- topbar__section__end -->

<style>
.topbar-new {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    padding: 0;
    border-bottom: 2px solid #E4C01F;
}
.topbar-inner {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 20px;
    flex-wrap: wrap;
    gap: 8px;
}
.topbar-left {
    display: flex;
    align-items: center;
    gap: 20px;
}
.topbar-item {
    color: rgba(255,255,255,0.9);
    font-size: 13px;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: color 0.3s ease;
}
.topbar-item:hover {
    color: #E4C01F;
}
.topbar-item i {
    color: #E4C01F;
    font-size: 12px;
}
.topbar-right {
    display: flex;
    align-items: center;
    gap: 6px;
}
.topbar-link {
    color: rgba(255,255,255,0.9);
    font-size: 12.5px;
    font-weight: 500;
    text-decoration: none;
    padding: 5px 10px;
    transition: all 0.3s ease;
    position: relative;
}
.topbar-link:not(:last-child)::after {
    content: '|';
    position: absolute;
    right: -2px;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(255,255,255,0.3);
    font-size: 12px;
}
.topbar-link:hover {
    color: #E4C01F;
}
.topbar-btn {
    background: linear-gradient(135deg, #E4C01F, #f0d04a);
    color: #05264E;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    padding: 6px 16px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}
.topbar-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(228, 192, 31, 0.4);
    color: #05264E;
}
@media (max-width: 768px) {
    .topbar-new { display: none; }
}
</style>

<!-- headar section start -->
<header>
    <div class="header-new">
        <div class="header-inner">
            <div class="header-logo">
                <a href="<?php echo base_url() ?>">
                    <?php 
                    $site_logo = config_item('site_logo');
                    if (!empty($site_logo)) {
                        $logo_url = mediaUrl($site_logo, 'site_settings');
                        $logo_width = config_item('logo_width') ? config_item('logo_width') : '150';
                        $logo_height = config_item('logo_height') ? config_item('logo_height') : '70';
                        echo '<img src="' . $logo_url . '" alt="logo" style="max-width: ' . $logo_width . 'px; max-height: ' . $logo_height . 'px;">';
                    } else {
                        echo '<img src="' . siteAsset('img/gis.jpg') . '" alt="logo">';
                    }
                    ?>
                </a>
            </div>
            <div class="header-menu">
                <nav>
                    <ul>
                        <li><a href="<?php echo base_url() ?>" class="active">Home</a></li>
                        <li class="has-dropdown">
                            <a href="#">About Us <i class="fa fa-chevron-down drop-icon"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="<?php echo base_url('about-us') ?>">About MARS Gurukul</a></li>
                                <li><a href="<?php echo base_url('director') ?>">Management Message</a></li>
                                <li><a href="<?php echo base_url('principal-message') ?>">Principal's Message</a></li>
                                <li><a href="<?php echo base_url('achievements') ?>">Achievements</a></li>
                                <li><a href="<?php echo base_url('academic-staff') ?>">Academic Staff</a></li>
                            </ul>
                        </li>
                        <li class="has-dropdown">
                            <a href="#">Facilities <i class="fa fa-chevron-down drop-icon"></i></a>
                            <ul class="dropdown-menu">
                                <?php
                                if (!empty($aFacilities)) {
                                    foreach ($aFacilities as $row) {
                                ?>
                                    <li><a href="<?php echo base_url('facilities-detail?category=' . $row->slug) ?>"><?php echo $row->title; ?></a></li>
                                <?php
                                    }
                                }
                                ?>
                            </ul>
                        </li>
                        <li class="has-dropdown">
                            <a href="#">Academics <i class="fa fa-chevron-down drop-icon"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="<?php echo base_url('online-admission') ?>">Online Admission Form</a></li>
                                <li><a href="<?php echo base_url('admission-policy') ?>">Admission Policy</a></li>
                                <li><a href="<?php echo mediaUrl(config_item('fees_structure'), 'site_settings') ?>" target="_blank">Fees Structure</a></li>
                                <li><a href="<?php echo mediaUrl(config_item('mess_fees'), 'site_settings') ?>">Mess Fees</a></li>
                                <li><a href="<?php echo mediaUrl(config_item('academic_calendar'), 'site_settings') ?>" target="_blank">Academic Calendar</a></li>
                                <li><a href="<?php echo base_url('tc') ?>">TC</a></li>
                                <li><a href="<?php echo base_url('download') ?>">Download</a></li>
                            </ul>
                        </li>
                        <li><a href="<?php echo base_url('gallery') ?>">Gallery</a></li>
                        <li class="has-dropdown">
                            <a href="<?php echo base_url('contact') ?>">Contact <i class="fa fa-chevron-down drop-icon"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="<?php echo base_url('contact') ?>">Contact Us</a></li>
                                <li><a href="<?php echo base_url('career') ?>">Careers@GIS</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="header-mobile-toggle">
                <a class="mobile-aside-button" href="#"><i class="fa fa-bars"></i></a>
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
                    <div class="headerarea__right"></div>
                    <div class="mobile-off-canvas">
                        <a class="mobile-aside-button" href="#">
                            <i class="icofont-navigation-menu" style="color:#00a5db"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header section end -->

<style>
.header-new {
    background: #fff;
    box-shadow: 0 2px 15px rgba(5, 38, 78, 0.08);
    position: sticky;
    top: 0;
    z-index: 999;
    display: none !important;
}
.header-inner {
    max-width: 1200px;
    margin: 0 auto;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 0 20px;
}
.header-logo {
    flex-shrink: 0;
}
.header-logo img {
    display: block !important;
}
.header-menu {
    display: block !important;
}
.header-menu nav ul {
    display: flex !important;
    list-style: none !important;
    margin: 0 !important;
    padding: 0 !important;
    align-items: center !important;
}
.header-menu nav ul > li {
    position: relative !important;
    display: block !important;
}
.header-menu nav ul > li > a {
    display: block !important;
    padding: 22px 16px !important;
    font-size: 14.5px !important;
    font-weight: 600 !important;
    color: #05264E !important;
    text-decoration: none !important;
    transition: all 0.3s ease !important;
    position: relative !important;
}
.header-menu nav ul > li > a::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 3px;
    background: #E4C01F;
    border-radius: 2px;
    transition: width 0.3s ease;
}
.header-menu nav ul > li:hover > a,
.header-menu nav ul > li > a.active {
    color: #05264E;
}
.header-menu nav ul > li:hover > a::after,
.header-menu nav ul > li > a.active::after {
    width: 60%;
}
.drop-icon {
    font-size: 10px !important;
    margin-left: 3px;
}
.header-menu .dropdown-menu {
    position: absolute !important;
    top: 100% !important;
    left: 0 !important;
    min-width: 220px !important;
    width: auto !important;
    background: #fff !important;
    box-shadow: 0 8px 30px rgba(5, 38, 78, 0.12) !important;
    border-radius: 0 0 10px 10px !important;
    border-top: 3px solid #E4C01F !important;
    padding: 8px 0 !important;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s ease;
    list-style: none !important;
    z-index: 100 !important;
    display: block !important;
}
.header-menu .has-dropdown:hover .dropdown-menu {
    opacity: 1 !important;
    visibility: visible !important;
    transform: translateY(0) !important;
}
.header-menu .dropdown-menu li {
    display: block !important;
    width: 100% !important;
    float: none !important;
}
.header-menu .dropdown-menu li a {
    display: block !important;
    padding: 10px 20px !important;
    font-size: 13.5px !important;
    color: #333 !important;
    text-decoration: none !important;
    transition: all 0.3s ease !important;
    border-left: 3px solid transparent !important;
    white-space: nowrap !important;
}
.header-menu .dropdown-menu li a:hover {
    background: #f8f9fa !important;
    color: #05264E !important;
    border-left-color: #E4C01F !important;
    padding-left: 24px !important;
}
.header-mobile-toggle {
    display: none;
}
.header-mobile-toggle a {
    font-size: 24px;
    color: #05264E;
    text-decoration: none;
}
@media (max-width: 992px) {
    .header-menu { display: none !important; }
    .header-mobile-toggle { display: block !important; }
    .header-logo { display: none !important; }
}
@media (min-width: 993px) {
    .mob_menu_wrapper { display: none !important; }
}
</style>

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

                                <li><a href="<?php echo base_url('director') ?>">Management Message</a></li>
                                <li><a href="<?php echo base_url('principal-message') ?>">Principal's Message</a></li>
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
                                            <li><a href="<?php echo base_url('facilities-detail?category=' . $row->slug) ?>"><?php echo $row->title; ?></a></li>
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
                            <li style="  background: #ffc107; padding: 10px;border-radius: 13px;margin-bottom: 5px;" class=""><a href="<?php echo base_url('parents-corner') ?>" class="disclosure"> Parents' Corner</a></li>
                            <li style="  background: #ffc107; padding: 10px;border-radius: 13px;margin-bottom: 5px;" class=""><a href="<?php echo base_url('teachers-corner') ?>" class="disclosure"> Teacher's Corner</a></li>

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