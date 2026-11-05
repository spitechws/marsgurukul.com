<!-- topbar__section__start -->
<div class="topbar-new">
    <div class="topbar-inner">
      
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
    justify-content: center;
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
    <?php
    $gis_school_name = config_item('site_name') ?: 'Gurukul International School';
    $gis_affiliation_no = config_item('affilation_no') ?: '3330060';
    $gis_school_tagline = config_item('school_tagline') ?: 'A Day Boarding, Co-Educational, English Medium School Affiliated to CBSE, New Delhi';
    ?>
    <!-- Identity row: logo (with school name) on the left, CBSE affiliation directly below, contact on the right -->
    <div class="header-identity-row">
        <div class="header-identity-inner">
            <div class="header-brand">
                <div class="header-logo">
                    <a href="<?php echo base_url() ?>">
                    <?php 
                    $site_logo = config_item('site_logo');
                    if (!empty($site_logo)) {
                        $logo_url = mediaUrl($site_logo, 'site_settings');
                        $logo_width = config_item('logo_width') ? config_item('logo_width') : '545';
                        $logo_height = config_item('logo_height') ? config_item('logo_height') : '120';
                        echo '<img src="' . $logo_url . '" alt="' . $gis_school_name . '" style="max-width: min(' . $logo_width . 'px, 100%); max-height: ' . $logo_height . 'px; width: auto; height: auto;">';
                    } else {
                        echo '<img src="' . siteAsset('img/gis.jpg') . '" alt="' . $gis_school_name . '" style="max-height: 120px; width: auto;">';
                    }
                    ?>
                    </a>
                </div>
            </div>
            <div class="header-contact">
                <a href="tel:<?php echo config_item('site_contact'); ?>" class="header-contact-item">
                    <i class="fa fa-phone"></i>
                    <span><small>Call us</small><?php echo config_item('site_contact'); ?></span>
                </a>
                <a href="mailto:<?php echo config_item('site_email'); ?>" class="header-contact-item">
                    <i class="fa fa-envelope"></i>
                    <span><small>Mail us</small><?php echo config_item('site_email'); ?></span>
                </a>
            </div>
        </div>
    </div>
    <!-- Navbar row (sticky) -->
    <div class="header-new">
        <div class="header-inner">
            <div class="header-menu">
                <nav>
                    <ul>
                        <li><a href="<?php echo base_url() ?>" class="active">Home</a></li>
                        <li class="has-dropdown">
                            <a href="#">Our School <i class="fa fa-chevron-down drop-icon"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="<?php echo base_url('about-us') ?>">About MARS Gurukul</a></li>
                                <li><a href="<?php echo base_url('director') ?>">Management Message</a></li>
                                <li><a href="<?php echo base_url('principal-message') ?>">Principal's Message</a></li>
                                <li><a href="<?php echo base_url('admin-message') ?>">Administrator Message</a></li>
                                <li><a href="<?php echo base_url('achievements') ?>">Achievements</a></li>
                                <li><a href="<?php echo base_url('academic-staff') ?>">Team Gurukul</a></li>
                            </ul>
                        </li>
                        <li class="has-dropdown">
                            <a href="#">Campus Review <i class="fa fa-chevron-down drop-icon"></i></a>
                            <ul class="dropdown-menu">
                                <!-- Associated Partners (external links) -->
                                <li class="has-dropdown-sub">
                                    <a href="#">Associated Partners <i class="fa fa-chevron-right drop-icon-sub"></i></a>
                                    <ul class="dropdown-sub">
                                        <li><a href="https://www.iitm.ac.in" target="_blank">IIT Madras</a></li>
                                        <li><a href="https://sathee.iitk.ac.in" target="_blank">IIT Kanpur - SATHEE</a></li>
                                    </ul>
                                </li>
                                <?php
                                if (!empty($aFacilities)) {
                                    foreach ($aFacilities as $row) {
                                ?>
                                <li class="<?php echo (!empty($row->children)) ? 'has-dropdown-sub' : ''; ?>">
                                    <a href="<?php echo base_url('facilities-detail?category=' . $row->slug) ?>" <?php echo (!empty($row->children)) ? 'onclick="return false;"' : ''; ?>>
                                        <?php echo $row->title; ?>
                                        <?php if (!empty($row->children)) { ?><i class="fa fa-chevron-right drop-icon-sub"></i><?php } ?>
                                    </a>
                                    <?php if (!empty($row->children)) { ?>
                                    <ul class="dropdown-sub">
                                        <?php foreach ($row->children as $child) { ?>
                                        <li><a href="<?php echo base_url('facilities-detail?category=' . $child->slug) ?>"><?php echo $child->title; ?></a></li>
                                        <?php } ?>
                                    </ul>
                                    <?php } ?>
                                </li>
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
                            <a href="#">Activities <i class="fa fa-chevron-down drop-icon"></i></a>
                            <ul class="dropdown-menu">
                                <?php foreach ($aActivities as $act) { ?>
                                <li><a href="<?php echo base_url('activity-detail?category=' . $act->slug) ?>"><?php echo $act->title; ?></a></li>
                                <?php } ?>
                            </ul>
                        </li>
                        <li class="has-dropdown">
                            <a href="#">Life at GIS <i class="fa fa-chevron-down drop-icon"></i></a>
                            <ul class="dropdown-menu">
                                <?php
                                if (!empty($aLifeAtGis)) {
                                    foreach ($aLifeAtGis as $row) {
                                ?>
                                <li class="<?php echo (!empty($row->children)) ? 'has-dropdown-sub' : ''; ?>">
                                    <a href="<?php echo base_url('life-detail?category=' . $row->slug) ?>" <?php echo (!empty($row->children)) ? 'onclick="return false;"' : ''; ?>>
                                        <?php echo $row->title; ?>
                                        <?php if (!empty($row->children)) { ?><i class="fa fa-chevron-right drop-icon-sub"></i><?php } ?>
                                    </a>
                                    <?php if (!empty($row->children)) { ?>
                                    <ul class="dropdown-sub">
                                        <?php foreach ($row->children as $child) { ?>
                                        <li><a href="<?php echo base_url('life-detail?category=' . $child->slug) ?>"><?php echo $child->title; ?></a></li>
                                        <?php } ?>
                                    </ul>
                                    <?php } ?>
                                </li>
                                <?php
                                    }
                                }
                                ?>
                            </ul>
                        </li>
                        <li class="has-dropdown">
                            <a href="<?php echo base_url('blog') ?>">Blogs <i class="fa fa-chevron-down drop-icon"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="<?php echo base_url('blog') ?>"><i class="fa fa-th-large" style="margin-right:6px;color:#E4C01F;"></i>All Blogs</a></li>
                                <?php if (!empty($aBlogs)) { foreach ($aBlogs as $blogCat) { ?>
                                <li><a href="<?php echo base_url('blog?category=' . $blogCat->slug) ?>"><?php echo $blogCat->title; ?></a></li>
                                <?php } } ?>
                            </ul>
                        </li>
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
                            // Mobile logo: desktop config (logo_width/height) intentionally NOT used here,
                            // otherwise the 460px desktop cap leaks onto phones.
                            // 180% lets the wide logo overflow its col-6 so it renders larger;
                            // max-height:52px is the real binding constraint (~236px wide at 4.54:1).
                            echo '<img src="' . $logo_url . '" alt="logo" style="max-width: 180%; max-height: 52px; width: auto; height: auto;">';
                        } else {
                            echo '<img src="' . siteAsset('img/gis.jpg') . '" alt="logo" style="max-width: 180%; max-height: 52px; width: auto; height: auto;">';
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
.header-identity-row {
    background: #fff;
    border-bottom: 1px solid #e8ecf1;
}
.header-identity-inner {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    padding: 14px 20px;
}
/* Desktop/laptop split: logo = col-6 (50%), phone+email = col-6 (50%)
   Each slot subtracts half of the parent's 20px gap, otherwise 50%+50%+20px = 100%+20px
   overflows the row and flex-wrap pushes the contact block onto its own line. */
.header-brand {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 18px;
    flex: 0 0 calc(50% - 10px);
    max-width: calc(50% - 10px);
    min-width: 0;
}
.header-identity {
    flex: 1 1 auto;
    min-width: 0;
}
.header-school-name {
    margin: 0 0 2px 0;
    font-size: 24px;
    font-weight: 800;
    color: #05264E;
    line-height: 1.2;
    letter-spacing: 0.2px;
}
.header-school-loc {
    font-size: 14px;
    font-weight: 600;
    color: #0a3a6b;
    margin: 0 0 4px 0;
    letter-spacing: 0.3px;
}
.header-affiliation {
    font-size: 15px;
    font-weight: 700;
    color: #0a3a6b;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-bottom: 0;
}
.header-affiliation span {
    color: #C9A227;
    font-weight: 800;
}
.header-tagline {
    margin: 0;
    font-size: 12.5px;
    color: #5a6b7d;
    line-height: 1.4;
}
.header-contact {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: nowrap;
    gap: 18px;
    flex: 0 0 calc(50% - 10px);
    max-width: calc(50% - 10px);
    min-width: 0;
}
.header-contact-item {
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    color: #05264E;
    white-space: nowrap;
    flex: 0 0 auto;
}
.header-contact-item i {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #05264E;
    color: #E4C01F;
    border-radius: 50%;
    font-size: 14px;
}
.header-contact-item span {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
    font-size: 13.5px;
    font-weight: 700;
}
.header-contact-item span small {
    font-size: 10.5px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #8a97a5;
    font-weight: 700;
}
.header-new {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    box-shadow: 0 2px 15px rgba(5, 38, 78, 0.25);
    position: sticky;
    top: 0;
    z-index: 999;
}
.header-new .header-inner {
    justify-content: center !important;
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
    color: #ffffff !important;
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
    color: #E4C01F;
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
/* Nested sub-dropdown */
.header-menu .has-dropdown-sub {
    position: relative !important;
}
.header-menu .dropdown-sub {
    display: block !important;
    position: absolute !important;
    top: 0 !important;
    left: 100% !important;
    min-width: 220px !important;
    background: #fff !important;
    box-shadow: 0 8px 30px rgba(5,38,78,0.12) !important;
    border-radius: 0 10px 10px 0 !important;
    border-top: none !important;
    border-left: 3px solid #E4C01F !important;
    padding: 8px 0 !important;
    opacity: 0 !important;
    visibility: hidden !important;
    transform: translateX(-8px) !important;
    transition: all 0.3s ease !important;
    z-index: 999 !important;
    list-style: none !important;
    margin: 0 !important;
}
.header-menu .has-dropdown-sub:hover > .dropdown-sub {
    opacity: 1 !important;
    visibility: visible !important;
    transform: translateX(0) !important;
}
.header-menu .dropdown-sub li {
    display: block !important;
    width: 100% !important;
}
.header-menu .dropdown-sub li a {
    display: block !important;
    padding: 9px 18px !important;
    font-size: 13px !important;
    color: #333 !important;
    text-decoration: none !important;
    transition: all 0.2s ease !important;
    border-left: 3px solid transparent !important;
    white-space: nowrap !important;
}
.header-menu .dropdown-sub li a:hover {
    background: #f8f9fa !important;
    color: #05264E !important;
    border-left-color: #E4C01F !important;
}
.drop-icon-sub {
    float: right !important;
    font-size: 10px !important;
    margin-left: 8px !important;
    margin-top: 3px !important;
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
    .header-new { display: none !important; }
    .header-menu { display: none !important; }
    .header-mobile-toggle { display: block !important; }
    .header-logo { display: none !important; }
}
@media (min-width: 993px) {
    .mob_menu_wrapper { display: none !important; }
}
@media (max-width: 992px) {
    .header-contact { display: none; }
    .header-identity-row .header-logo { display: none; }
    .header-brand { align-items: center; width: 100%; }
    .header-identity-inner {
        flex-direction: column;
        justify-content: center;
        text-align: center;
        gap: 10px;
        padding: 12px 16px;
        display: none;
    }
    .header-school-name { font-size: 19px; }
    .header-affiliation { font-size: 12px; }
    .header-tagline { font-size: 11.5px; }
}
</style>

<style>
/* ===== Mobile Sidebar Redesign ===== */
.mobile-off-canvas-active {
    position: fixed !important;
    top: 0 !important;
    right: -300px !important;
    width: 300px !important;
    height: 100vh !important;
    background: #fff !important;
    z-index: 99999 !important;
    overflow-y: auto !important;
    transition: right 0.4s ease !important;
}
@media (max-width: 767px) {
    .mobile-off-canvas-active { width: 280px !important; right: -280px !important; }
}
.mobile-off-canvas-active.inside {
    right: 0 !important;
}

.mobile-off-canvas-active .mobile-aside-close {
    width: 36px !important;
    height: 36px !important;
    line-height: 36px !important;
    background: #05264E !important;
    color: #fff !important;
    border-radius: 0 0 8px 0 !important;
    font-size: 16px !important;
    left: -36px !important;
    top: 0 !important;
}
.mobile-off-canvas-active .mobile-aside-close:hover {
    background: #E4C01F !important;
    color: #05264E !important;
}

.mobile-off-canvas-active .header-mobile-aside-wrap {
    padding: 0 !important;
    overflow-y: auto !important;
    height: 100% !important;
    box-shadow: none !important;
}

/* Sidebar Header */
.mob-sidebar-header {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    padding: 24px 20px 20px;
    text-align: center;
    border-bottom: 3px solid #E4C01F;
}
.mob-sidebar-logo {
    width: 70px;
    height: 70px;
    object-fit: contain;
    border-radius: 50%;
    background: #fff;
    padding: 4px;
    margin-bottom: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
.mob-sidebar-header h4 {
    color: #fff;
    font-size: 15px;
    font-weight: 700;
    margin: 0 0 4px 0;
    line-height: 1.3;
}
.mob-sidebar-header p {
    color: rgba(255,255,255,0.7);
    font-size: 12px;
    margin: 0;
}

/* Navigation Menu */
.mob-sidebar-menu {
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}
.mob-nav-list {
    list-style: none !important;
    margin: 0 !important;
    padding: 0 !important;
}
.mob-nav-list > li {
    border-bottom: 1px solid #f5f5f5;
}
.mob-nav-list > li > a {
       display: flex !important;
    align-items: center;
    gap: 12px;
    padding: 13px 80px !important;
    font-size: 14.5px !important;
    font-weight: 600 !important;
    color: #05264E !important;
    text-decoration: none !important;
    transition: all 0.2s ease !important;
}
.mob-nav-list > li > a:hover {
    background: #f0f4f8 !important;
    color: #05264E !important;
    padding-left: 26px !important;
}
.mob-nav-list > li > a i:first-child {
    width: 20px;
    text-align: center;
    color: #E4C01F;
    font-size: 15px;
}

/* Submenu Toggle */
.mob-sub-toggle {
    justify-content: space-between !important;
}
.mob-arrow {
    font-size: 11px !important;
    transition: transform 0.3s ease;
    color: #999 !important;
}
.mob-has-sub.open .mob-arrow {
    transform: rotate(180deg);
}

/* Sub Menu */
.mob-sub-menu {
    list-style: none !important;
    margin: 0 !important;
    padding: 0 !important;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.35s ease;
    background: #f8f9fa;
}
.mob-has-sub.open .mob-sub-menu {
    max-height: 500px;
}
.mob-sub-menu li a {
    display: block !important;
    padding: 11px 20px 11px 52px !important;
    font-size: 13.5px !important;
    color: #555 !important;
    text-decoration: none !important;
    transition: all 0.2s ease !important;
    border-left: 3px solid transparent !important;
}
.mob-sub-menu li a:hover {
    background: #eef2f7 !important;
    color: #05264E !important;
    border-left-color: #E4C01F !important;
    padding-left: 56px !important;
}

/* Quick Links */
.mob-sidebar-quick {
    padding: 16px 20px 24px;
}
.mob-sidebar-quick h5 {
    font-size: 12px;
    font-weight: 700;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 0 0 12px 0;
}
.mob-quick-link {
    display: flex !important;
    align-items: center;
    gap: 10px;
    padding: 10px 14px !important;
    margin-bottom: 6px;
    background: #f0f4f8;
    color: #05264E !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    border-radius: 8px;
    transition: all 0.2s ease !important;
}
.mob-quick-link i {
    color: #E4C01F;
    font-size: 14px;
    width: 18px;
    text-align: center;
}
.mob-quick-link:hover {
    background: #05264E !important;
    color: #fff !important;
    text-decoration: none !important;
    transform: translateX(4px);
}
.mob-quick-link:hover i {
    color: #E4C01F;
}
.mob-quick-link.highlight {
    background: linear-gradient(135deg, #E4C01F, #f0d040);
    color: #05264E !important;
    font-weight: 700 !important;
}
.mob-quick-link.highlight i {
    color: #05264E;
}
.mob-quick-link.highlight:hover {
    background: linear-gradient(135deg, #05264E, #0a3a6b);
    color: #E4C01F !important;
}
.mob-quick-link.highlight:hover i {
    color: #E4C01F;
}

/* ===== Mobile sidebar robust fixes: stack every level, fixed panel width, no clipping ===== */
.mobile-off-canvas-active {
    width: min(320px, 86vw) !important;
    right: calc(-1 * min(320px, 86vw)) !important;
}
.mobile-off-canvas-active.inside { right: 0 !important; }

/* force every nested list + item to stack vertically, full width */
.mob-sidebar-menu ul,
.mob-sidebar-menu li {
    display: block !important;
    width: 100% !important;
    float: none !important;
    list-style: none !important;
    margin: 0 !important;
    padding: 0 !important;
    clear: both !important;
}

/* submenu links: full width, text left, arrow right */
.mob-sub-menu li > a {
    display: flex !important;
    width: 100% !important;
    box-sizing: border-box !important;
    align-items: center !important;
    justify-content: space-between !important;
}
.mob-sub-toggle .mob-arrow { margin-left: auto; }

/* nested levels: background + progressive indent */
.mob-sub-menu .mob-sub-menu { background: #eef2f7; }
.mob-sub-menu .mob-sub-menu > li > a { padding-left: 68px !important; }
.mob-sub-menu .mob-sub-menu .mob-sub-menu > li > a { padding-left: 84px !important; }

/* let open nested lists grow so nothing is clipped */
.mob-has-sub.open > .mob-sub-menu { max-height: 2000px !important; }
.mob-sub-menu li { border-bottom: 1px solid #eceff3; }
</style>

<!-- Mobile Menu Start Here -->
<div class="mobile-off-canvas-active">
    <a class="mobile-aside-close"><i class="fa fa-times"></i></a>
    <div class="header-mobile-aside-wrap">

        <!-- Sidebar Header -->
        <div class="mob-sidebar-header">
            <?php 
            $site_logo = config_item('site_logo');
            $logo_url = !empty($site_logo) ? mediaUrl($site_logo, 'site_settings') : siteAsset('img/gis.jpg');
            ?>
            <img src="<?php echo $logo_url; ?>" alt="GIS Logo" class="mob-sidebar-logo">
            <h4>Gurukul International School</h4>
            <p>Janjgir, Chhattisgarh</p>
        </div>

        <!-- Navigation Menu -->
        <div class="mob-sidebar-menu">
            <nav>
                <ul class="mob-nav-list">
                    <li><a href="<?php echo base_url(); ?>"><i class="fa fa-home"></i> Home</a></li>

                    <li class="mob-has-sub">
                        <a href="#" class="mob-sub-toggle"><i class="fa fa-info-circle"></i> Our School <i class="fa fa-chevron-down mob-arrow"></i></a>
                        <ul class="mob-sub-menu">
                            <li><a href="<?php echo base_url('director'); ?>">Management Message</a></li>
                            <li><a href="<?php echo base_url('principal-message'); ?>">Principal's Message</a></li>
                            <li><a href="<?php echo base_url('admin-message'); ?>">Administrator Message</a></li>
                            <li><a href="<?php echo base_url('achievements'); ?>">Achievements</a></li>
                            <li><a href="<?php echo base_url('academic-staff'); ?>">Team Gurukul</a></li>
                        </ul>
                    </li>

                    <li class="mob-has-sub">
                        <a href="#" class="mob-sub-toggle"><i class="fa fa-graduation-cap"></i> Academics <i class="fa fa-chevron-down mob-arrow"></i></a>
                        <ul class="mob-sub-menu">
                            <li><a href="<?php echo base_url('online-admission'); ?>">Online Admission Form</a></li>
                            <li><a href="<?php echo base_url('admission-policy'); ?>">Admission Policy</a></li>
                            <li><a href="<?php echo mediaUrl(config_item('fees_structure'), 'site_settings'); ?>">Fees Structure</a></li>
                            <li><a href="<?php echo mediaUrl(config_item('mess_fees'), 'site_settings'); ?>">Mess Fees</a></li>
                            <li><a href="<?php echo mediaUrl(config_item('academic_calendar'), 'site_settings'); ?>" target="_blank">Academic Calendar</a></li>
                            <li><a href="<?php echo base_url('tc'); ?>">TC</a></li>
                            <li><a href="<?php echo base_url('download'); ?>">Download</a></li>
                        </ul>
                    </li>

                    <li class="mob-has-sub">
                        <a href="#" class="mob-sub-toggle"><i class="fa fa-building"></i> Campus Review <i class="fa fa-chevron-down mob-arrow"></i></a>
                        <ul class="mob-sub-menu">
                            <li class="mob-has-sub">
                                <a href="#" class="mob-sub-toggle"><i class="fa fa-handshake-o"></i> Associated Partners <i class="fa fa-chevron-down mob-arrow"></i></a>
                                <ul class="mob-sub-menu">
                                    <li><a href="https://www.iitm.ac.in" target="_blank"><i class="fa fa-external-link"></i> IIT Madras</a></li>
                                    <li><a href="https://sathee.iitk.ac.in" target="_blank"><i class="fa fa-external-link"></i> IIT Kanpur - SATHEE</a></li>
                                </ul>
                            </li>
                            <?php
                            if (!empty($aFacilities)) {
                                foreach ($aFacilities as $row) {
                            ?>
                            <li class="<?php echo (!empty($row->children)) ? 'mob-has-sub' : ''; ?>">
                                <?php if (!empty($row->children)) { ?>
                                <a href="#" class="mob-sub-toggle"><?php echo $row->title; ?> <i class="fa fa-chevron-down mob-arrow"></i></a>
                                <ul class="mob-sub-menu">
                                    <?php foreach ($row->children as $child) { ?>
                                    <li><a href="<?php echo base_url('facilities-detail?category=' . $child->slug); ?>"><?php echo $child->title; ?></a></li>
                                    <?php } ?>
                                </ul>
                                <?php } else { ?>
                                <a href="<?php echo base_url('facilities-detail?category=' . $row->slug); ?>"><?php echo $row->title; ?></a>
                                <?php } ?>
                            </li>
                            <?php
                                }
                            }
                            ?>
                        </ul>
                    </li>

                    <li><a href="<?php echo base_url('gallery'); ?>"><i class="fa fa-images"></i> Gallery</a></li>

                    <li class="mob-has-sub">
                        <a href="#" class="mob-sub-toggle"><i class="fa fa-trophy"></i> Activities <i class="fa fa-chevron-down mob-arrow"></i></a>
                        <ul class="mob-sub-menu">
                            <?php foreach ($aActivities as $act) { ?>
                            <li><a href="<?php echo base_url('activity-detail?category=' . $act->slug); ?>"><?php echo $act->title; ?></a></li>
                            <?php } ?>
                        </ul>
                    </li>

                    <li class="mob-has-sub">
                        <a href="#" class="mob-sub-toggle"><i class="fa fa-heart"></i> Life at GIS <i class="fa fa-chevron-down mob-arrow"></i></a>
                        <ul class="mob-sub-menu">
                            <?php
                            if (!empty($aLifeAtGis)) {
                                foreach ($aLifeAtGis as $row) {
                            ?>
                            <li class="<?php echo (!empty($row->children)) ? 'mob-has-sub' : ''; ?>">
                                <?php if (!empty($row->children)) { ?>
                                <a href="#" class="mob-sub-toggle"><?php echo $row->title; ?> <i class="fa fa-chevron-down mob-arrow"></i></a>
                                <ul class="mob-sub-menu">
                                    <?php foreach ($row->children as $child) { ?>
                                    <li><a href="<?php echo base_url('life-detail?category=' . $child->slug); ?>"><?php echo $child->title; ?></a></li>
                                    <?php } ?>
                                </ul>
                                <?php } else { ?>
                                <a href="<?php echo base_url('life-detail?category=' . $row->slug); ?>"><?php echo $row->title; ?></a>
                                <?php } ?>
                            </li>
                            <?php
                                }
                            }
                            ?>
                        </ul>
                    </li>

                    <li class="mob-has-sub">
                        <a href="<?php echo base_url('blog'); ?>" class="mob-sub-toggle"><i class="fa fa-pencil-square-o"></i> Blogs <i class="fa fa-chevron-down mob-arrow"></i></a>
                        <ul class="mob-sub-menu">
                            <li><a href="<?php echo base_url('blog'); ?>"><i class="fa fa-th-large"></i> All Blogs</a></li>
                            <?php if (!empty($aBlogs)) { foreach ($aBlogs as $blogCat) { ?>
                            <li><a href="<?php echo base_url('blog?category=' . $blogCat->slug); ?>"><?php echo $blogCat->title; ?></a></li>
                            <?php } } ?>
                        </ul>
                    </li>

                    <li class="mob-has-sub">
                        <a href="#" class="mob-sub-toggle"><i class="fa fa-envelope"></i> Contact <i class="fa fa-chevron-down mob-arrow"></i></a>
                        <ul class="mob-sub-menu">
                            <li><a href="<?php echo base_url('contact'); ?>">Contact Us</a></li>
                            <li><a href="<?php echo base_url('career'); ?>">Careers@GIS</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Quick Links -->
        <div class="mob-sidebar-quick">
            <h5>Quick Links</h5>
            <a href="<?php echo base_url(''); ?>" class="mob-quick-link"><i class="fa fa-file-text-o"></i> CBSE Disclosure</a>
            <a href="<?php echo mediaUrl(config_item('prospectus'), 'site_settings'); ?>" class="mob-quick-link"><i class="fa fa-download"></i> Prospectus</a>
            <a href="<?php echo base_url('online-admission'); ?>" class="mob-quick-link highlight"><i class="fa fa-edit"></i> Apply Online</a>
            <a href="<?php echo base_url('student-zone'); ?>" class="mob-quick-link"><i class="fa fa-user-graduate"></i> Student Zone</a>
            <a href="<?php echo base_url('parents-corner'); ?>" class="mob-quick-link"><i class="fa fa-users"></i> Parents' Corner</a>
            <a href="<?php echo base_url('teachers-corner'); ?>" class="mob-quick-link"><i class="fa fa-chalkboard-teacher"></i> Teacher's Corner</a>
        </div>

    </div>
</div>
<!-- Mobile Menu end Here -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    var subToggles = document.querySelectorAll('.mob-sub-toggle');
    subToggles.forEach(function(toggle) {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            var parent = this.parentElement;
            parent.classList.toggle('open');
        });
    });
});
</script>