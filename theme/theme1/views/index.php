<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>
<?php require_once('slider.php') ?>
<?php require_once('popup.php') ?>

<!-- Modern Announcement Bar -->
<div class="modern-marquee">
    <div class="marquee-content">
        <span>Welcome To Gurukul International School | Janjgir, A Day Boarding Sr. Sec. English Medium School Run By Mars Education Society - Janjgir</span>
        <span class="marquee-separator">★</span>
        <span>Admissions Open for 2026-27</span>
        <span class="marquee-separator">★</span>
        <span>Excellence in Education Since Establishment</span>
    </div>
</div>

<main class="main_wrapper overflow-hidden">
   
    <!-- Welcome Section -->
    <section class="welcome-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="welcome-content">
                        <span class="section-badge">Welcome to GIS</span>
                        <h2 class="section-title">Gurukul International School, <span class="text-gold">Janjgir</span></h2>
                        <p class="section-description">
                            Gurukul International School, Janjgir is run by <strong>MARS EDUCATION SOCIETY</strong>, Janjgir with firm belief that children are valuable assets for our country and we need to invest in their future adequately. Invest not only monetarily however investment in terms of quality education, good habits and better understanding of the challenges upcoming in their future.
                        </p>
                        <p class="section-description">
                            We are committed to provide value based education to the children of our school. It is our school's vision that when the students pass out from the school, they should not be the one in the crowd, but they should stand out in the crowd they pass through.
                        </p>
                        <div class="welcome-buttons">
                            <a href="<?php echo base_url('about-us') ?>" class="btn btn-primary-custom">
                                <i class="fa fa-info-circle me-2"></i>Learn More
                            </a>
                            <a href="<?php echo base_url('online-admission') ?>" class="btn btn-secondary-custom">
                                <i class="fa fa-graduation-cap me-2"></i>Apply Now
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="welcome-image-wrapper">
                        <img src="<?php echo siteAsset('img/about.jpg') ?>" class="img-fluid rounded-4 shadow-lg" alt="GIS Campus">
                        <div class="image-decoration"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Information Cards Section -->
    <section class="info-section">
        <div class="container">
            
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="info-card">
                        <div class="info-card-header">
                            <i class="fa fa-bullhorn"></i>
                            <h4>Announcements</h4>
                        </div>
                        <div class="info-card-body">
                            <?php
                            if (!empty($aAnnouncement)) {
                                foreach ($aAnnouncement as $row) {
                            ?>
                                <a href="<?php echo base_url('announcement?id=' . $row->id); ?>" class="info-item">
                                    <div class="info-date">
                                        <i class="fa fa-calendar"></i>
                                        <?php echo date('d M Y', strtotime($row->date)) ?>
                                    </div>
                                    <div class="info-title"><?php echo $row->title; ?></div>
                                    <span class="info-read-more">Read More <i class="fa fa-arrow-right"></i></span>
                                </a>
                            <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="info-card">
                        <div class="info-card-header">
                            <i class="fa fa-calendar-alt"></i>
                            <h4>Upcoming Events</h4>
                        </div>
                        <div class="info-card-body">
                            <?php
                            if (!empty($aUpcomingEvents)) {
                                foreach ($aUpcomingEvents as $row) {
                            ?>
                                <a href="<?php echo base_url('event?id=' . $row->id); ?>" class="info-item">
                                    <div class="info-date">
                                        <i class="fa fa-calendar"></i>
                                        <?php echo date('d M Y', strtotime($row->date)) ?>
                                    </div>
                                    <div class="info-title"><?php echo $row->title; ?></div>
                                    <span class="info-read-more">Read More <i class="fa fa-arrow-right"></i></span>
                                </a>
                            <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="info-card">
                        <div class="info-card-header">
                            <i class="fa fa-award"></i>
                            <h4>Achievements</h4>
                        </div>
                        <div class="info-card-body">
                            <?php
                            if (!empty($aAchivements)) {
                                foreach ($aAchivements as $row) {
                            ?>
                                <a href="<?php echo base_url('achievement-detail?id=' . $row->id); ?>" class="info-item">
                                    <div class="info-date">
                                        <i class="fa fa-calendar"></i>
                                        <?php echo date('d M Y', strtotime($row->date)) ?>
                                    </div>
                                    <div class="info-title"><?php echo $row->title; ?></div>
                                    <span class="info-read-more">Read More <i class="fa fa-arrow-right"></i></span>
                                </a>
                            <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
  <!-- Quick Actions Section -->
    <!-- Leadership Messages Section -->
    <!-- <section class="leadership-section">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-badge">Leadership</span>
                <h2 class="section-title">Message From <span class="text-gold">Leadership</span></h2>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="leader-card">
                        <div class="leader-left">
                            <div class="leader-avatar-wrap">
                                <img src="<?php echo siteAsset('img/rajesh.jpg') ?>" alt="President" class="leader-avatar">
                            </div>
                            <h4 class="leader-name">The President</h4>
                            <span class="leader-role">Mars Education Society</span>
                        </div>
                        <div class="leader-right">
                            <div class="leader-quote-icon"><i class="fa fa-quote-left"></i></div>
                            <p class="leader-text">
                                Leading with vision and commitment to educational excellence, guiding the institution towards achieving new heights of success. The President's dedication to fostering a culture of innovation and academic rigor has been instrumental in shaping the future of our students...
                            </p>
                            <a href="<?php echo base_url('director') ?>" class="leader-show-more">
                                Read More <i class="fa fa-arrow-right"></i>
                            </a>
                          
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="leader-card">
                        <div class="leader-left">
                            <div class="leader-avatar-wrap">
                                <img src="<?php echo siteAsset('img/satish.jpg') ?>" alt="Vice President" class="leader-avatar">
                            </div>
                            <h4 class="leader-name">The Vice President</h4>
                            <span class="leader-role">Mars Education Society</span>
                        </div>
                        <div class="leader-right">
                            <div class="leader-quote-icon"><i class="fa fa-quote-left"></i></div>
                            <p class="leader-text">
                                Supporting the vision with dedication and strategic planning, ensuring smooth operations and continuous growth. The Vice President's commitment to excellence drives our institution forward with innovative approaches to education...
                            </p>
                            <a href="<?php echo base_url('director') ?>" class="leader-show-more">
                                Read More <i class="fa fa-arrow-right"></i>
                            </a>
                         
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <!-- Legacy / Stats Section -->
    <section class="gis-legacy-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <!-- Left: Content -->
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="gis-legacy-content">
                        <span class="gis-legacy-badge">Our Legacy</span>
                        <h2 class="gis-legacy-title">Achieved So Far</h2>
                        <p class="gis-legacy-desc">
                            Two decades of academic excellence, holistic growth and a vibrant campus life in the heart of Janjgir.
                        </p>
                        <div class="gis-legacy-location-card">
                            <div class="gis-location-icon">
                                <i class="fa fa-map-marker"></i>
                            </div>
                            <div class="gis-location-text">
                                <h5>Explore Our Inspiring Campus</h5>
                                <span>Janjgir, Chhattisgarh · CBSE Affiliated</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Stat Cards -->
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="row g-4">
                        <div class="col-md-4 col-sm-6">
                            <div class="gis-stat-card">
                                <div class="gis-stat-icon gis-stat-icon-navy">
                                    <i class="fa fa-award"></i>
                                </div>
                                <div class="gis-stat-number">20<span>+</span></div>
                                <div class="gis-stat-label">Years of Excellence</div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="gis-stat-card">
                                <div class="gis-stat-icon gis-stat-icon-green">
                                    <i class="fa fa-chalkboard-teacher"></i>
                                </div>
                                <div class="gis-stat-number">50<span>+</span></div>
                                <div class="gis-stat-label">Expert Faculty Members</div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="gis-stat-card">
                                <div class="gis-stat-icon gis-stat-icon-gold">
                                    <i class="fa fa-graduation-cap"></i>
                                </div>
                                <div class="gis-stat-number">1000<span>+</span></div>
                                <div class="gis-stat-label">Happy Students</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section class="gis-facilities-section">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="gis-fac-badge">Our Campus</span>
                <h2 class="gis-fac-title">Spaces for <span class="text-gold">Learning & Growth</span></h2>
                <p class="gis-fac-subtitle">Labs, library, sports and creative corners — thoughtfully designed to support every student's journey at GIS.</p>
            </div>

            <div class="gis-fac-carousel-wrapper" data-aos="fade-up" data-aos-delay="100">
                <button class="gis-fac-arrow gis-fac-arrow-left" id="facPrev"><i class="fa fa-chevron-left"></i></button>
                <div class="gis-fac-carousel-track" id="facTrack">
                    <?php
                    if (!empty($aFacilities)) {
                        foreach ($aFacilities as $fac) {
                    ?>
                    <div class="gis-fac-card">
                        <div class="gis-fac-card-img">
                            <?php if (!empty($fac->image)) { ?>
                                <img src="<?php echo mediaUrl($fac->image); ?>" alt="<?php echo $fac->title; ?>">
                            <?php } else { ?>
                                <div class="gis-fac-card-img-empty">
                                    <i class="fa fa-image"></i>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="gis-fac-card-body">
                            <h4><?php echo $fac->title; ?></h4>
                            <p><?php echo !empty($fac->short_content) ? $fac->short_content : 'Well-equipped facility for enhanced learning experience.'; ?></p>
                        </div>
                    </div>
                    <?php
                        }
                    }
                    ?>
                </div>
                <button class="gis-fac-arrow gis-fac-arrow-right" id="facNext"><i class="fa fa-chevron-right"></i></button>
            </div>

            <div class="gis-fac-cta text-center" data-aos="fade-up" data-aos-delay="200">
                <a href="<?php echo base_url('all-facilities'); ?>" class="gis-fac-btn">View All Facilities <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- Campus Tour Section -->
    <section class="campus-tour-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="tour-info">
                        <span class="section-badge">Virtual Tour</span>
                        <h2 class="tour-title">GIS Campus <span class="text-gold">Gallery</span></h2>
                        <p class="tour-desc">
                            Explore our state-of-the-art campus facilities designed to provide the best learning environment for our students.
                        </p>
                        <ul class="tour-features">
                            <li><i class="fa fa-check-circle"></i> Modern Classrooms & Labs</li>
                            <li><i class="fa fa-check-circle"></i> Sports & Recreation Areas</li>
                            <li><i class="fa fa-check-circle"></i> Library & Study Spaces</li>
                            <li><i class="fa fa-check-circle"></i> Safe & Green Campus</li>
                        </ul>
                        <a href="<?php echo base_url('gallery') ?>" class="tour-cta">
                            View Full Gallery <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="campus-carousel-wrapper">
                        <div class="campus-carousel">
                            <div class="carousel-track">
                                <div class="carousel-slide">
                                    <img src="<?php echo siteAsset('img/gallery/1.jpg') ?>" alt="Campus">
                                    <div class="slide-caption">Academic Block</div>
                                </div>
                                <div class="carousel-slide">
                                    <img src="<?php echo siteAsset('img/gallery/2.jpg') ?>" alt="Campus">
                                    <div class="slide-caption">Science Lab</div>
                                </div>
                                <div class="carousel-slide">
                                    <img src="<?php echo siteAsset('img/gallery/3.jpg') ?>" alt="Campus">
                                    <div class="slide-caption">Library</div>
                                </div>
                                <div class="carousel-slide">
                                    <img src="<?php echo siteAsset('img/gallery/4.jpg') ?>" alt="Campus">
                                    <div class="slide-caption">Sports Area</div>
                                </div>
                                <div class="carousel-slide">
                                    <img src="<?php echo siteAsset('img/gallery/5.jpg') ?>" alt="Campus">
                                    <div class="slide-caption">Computer Lab</div>
                                </div>
                                <div class="carousel-slide">
                                    <img src="<?php echo siteAsset('img/gallery/8.jpg') ?>" alt="Campus">
                                    <div class="slide-caption">Campus View</div>
                                </div>
                                <div class="carousel-slide">
                                    <img src="<?php echo siteAsset('img/gallery/9.jpg') ?>" alt="Campus">
                                    <div class="slide-caption">Main Building</div>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-btn carousel-prev"><i class="fa fa-chevron-left"></i></button>
                        <button class="carousel-btn carousel-next"><i class="fa fa-chevron-right"></i></button>
                        <div class="carousel-indicators">
                            <span class="indicator active"></span>
                            <span class="indicator"></span>
                            <span class="indicator"></span>
                            <span class="indicator"></span>
                            <span class="indicator"></span>
                            <span class="indicator"></span>
                            <span class="indicator"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
 

 
    <!-- Testimonials Section -->
    <section class="testimonial-section">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-badge">Testimonials</span>
                <h2 class="section-title">What People <span class="text-gold">Say</span></h2>
                <p class="section-subtitle">Hear from our students, parents, and community</p>
            </div>
            <div class="testimonial-carousel-wrapper" data-aos="fade-up" data-aos-delay="100">
                <div class="testimonial-carousel">
                    <div class="testimonial-track">
                        <?php
                        if (!empty($aTestimonial)) {
                            foreach ($aTestimonial as $testi) {
                                $initials = '';
                                $nameParts = explode(' ', trim($testi->title));
                                foreach ($nameParts as $np) {
                                    if (!empty($np)) $initials .= strtoupper($np[0]);
                                }
                                if (empty($initials)) $initials = 'G';
                                $role = !empty($testi->long_content) ? $testi->long_content : 'Parent';
                        ?>
                        <div class="testimonial-slide">
                            <div class="testimonial-card">
                                <div class="testimonial-stars">
                                    <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
                                </div>
                                <p class="testimonial-text">
                                    "<?php echo $testi->short_content; ?>"
                                </p>
                                <div class="testimonial-author">
                                    <?php if (!empty($testi->image)) { ?>
                                    <div class="author-avatar" style="overflow:hidden;">
                                        <img src="<?php echo mediaUrl($testi->image, 'content'); ?>" alt="<?php echo $testi->title; ?>" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                                    </div>
                                    <?php } else { ?>
                                    <div class="author-avatar"><?php echo $initials; ?></div>
                                    <?php } ?>
                                    <div class="author-info">
                                        <h5 class="author-name"><?php echo $testi->title; ?></h5>
                                        <span class="author-role"><?php echo $role; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } } ?>
                    </div>
                </div>
                <button class="testi-btn testi-prev"><i class="fa fa-chevron-left"></i></button>
                <button class="testi-btn testi-next"><i class="fa fa-chevron-right"></i></button>
                <div class="testi-dots">
                    <?php
                    $count = !empty($aTestimonial) ? count($aTestimonial) : 0;
                    for ($i = 0; $i < $count; $i++) {
                        echo '<span class="testi-dot' . ($i === 0 ? ' active' : '') . '"></span>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
/* Modern Marquee */
.modern-marquee {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    color: #fff;
    padding: 15px 0;
    overflow: hidden;
    position: relative;
}

.marquee-content {
    display: flex;
    animation: marquee 30s linear infinite;
    white-space: nowrap;
}

.marquee-content span {
    padding: 0 50px;
    font-size: 16px;
    font-weight: 500;
}

.marquee-separator {
    color: #E4C01F;
    font-size: 20px;
}

@keyframes marquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

/* Hero Stats Section */
.hero-stats-section {
    padding: 60px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 10px 30px rgba(5, 38, 78, 0.1);
    transition: all 0.3s ease;
    border-left: 4px solid #E4C01F;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(5, 38, 78, 0.15);
}

.stat-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.stat-icon i {
    font-size: 32px;
    color: #E4C01F;
}

.stat-content h3 {
    font-size: 32px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 5px 0;
}

.stat-content p {
    font-size: 14px;
    color: #666;
    margin: 0;
    font-weight: 500;
}

/* Welcome Section */
.welcome-section {
    padding: 80px 0;
    background: #fff;
}

.section-badge {
    display: inline-block;
    background: linear-gradient(135deg, #E4C01F 0%, #f0d040 100%);
    color: #05264E;
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.section-title {
   font-size: 30px;
    font-weight: 700;
    color: #05264E;
    margin-bottom: 25px;
    line-height: 1.2;
    font-family: sans-serif;
}

.text-gold {
    color: #E4C01F;
}

.section-description {
    font-size: 16px;
    line-height: 1.8;
    color: #555;
    margin-bottom: 20px;
    text-align: justify;
}

.welcome-buttons {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.btn-primary-custom {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    color: #fff;
    padding: 14px 32px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    box-shadow: 0 8px 20px rgba(5, 38, 78, 0.3);
}

.btn-primary-custom:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(5, 38, 78, 0.4);
    color: #fff;
}

.btn-secondary-custom {
    background: linear-gradient(135deg, #E4C01F 0%, #f0d040 100%);
    color: #05264E;
    padding: 14px 32px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    box-shadow: 0 8px 20px rgba(228, 192, 31, 0.3);
}

.btn-secondary-custom:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(228, 192, 31, 0.4);
    color: #05264E;
}

.welcome-image-wrapper {
    position: relative;
}

.welcome-image-wrapper img {
    position: relative;
    z-index: 2;
}

.image-decoration {
    position: absolute;
    top: 20px;
    right: -20px;
    width: 100%;
    height: 100%;
    border: 4px solid #E4C01F;
    border-radius: 16px;
    z-index: 1;
}

/* Quick Actions Section */
.quick-actions-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.action-card {
    background: #fff;
    border-radius: 16px;
    padding: 35px;
    height: 100%;
    box-shadow: 0 10px 30px rgba(5, 38, 78, 0.08);
    transition: all 0.3s ease;
    border-top: 4px solid #E4C01F;
}

.action-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(5, 38, 78, 0.15);
}

.action-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
}

.action-icon i {
    font-size: 36px;
    color: #E4C01F;
}

.action-title {
    font-size: 22px;
    font-weight: 700;
    color: #05264E;
    margin-bottom: 15px;
}

.info-card-header h4{
    color: #fff;
    margin: 0;
    font-weight: 700;
}
.action-description {
    font-size: 15px;
    color: #666;
    line-height: 1.7;
    margin-bottom: 20px;
}

.action-link {
    color: #E4C01F;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.action-link:hover {
    color: #05264E;
    gap: 12px;
}

/* Legacy / Stats Section */
.gis-legacy-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 50%, #0d4a8a 100%);
    position: relative;
    overflow: hidden;
}
.gis-legacy-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(228,192,31,0.06) 0%, transparent 70%);
    border-radius: 50%;
}
.gis-legacy-content {
    position: relative;
    z-index: 2;
}
.gis-legacy-badge {
    display: inline-block;
    background: rgba(228,192,31,0.15);
    border: 1px solid rgba(228,192,31,0.3);
    color: #E4C01F;
    padding: 8px 22px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 18px;
}
.gis-legacy-title {
    font-size: 40px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 18px;
    line-height: 1.2;
}
.gis-legacy-desc {
    font-size: 16px;
    color: rgba(255,255,255,0.75);
    line-height: 1.7;
    margin-bottom: 30px;
    max-width: 420px;
}
.gis-legacy-location-card {
    display: flex;
    align-items: center;
    gap: 16px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 16px;
    padding: 18px 22px;
    max-width: 420px;
}
.gis-location-icon {
    width: 48px;
    height: 48px;
    background: #E4C01F;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.gis-location-icon i {
    font-size: 20px;
    color: #05264E;
}
.gis-location-text h5 {
    font-size: 16px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 4px 0;
}
.gis-location-text span {
    font-size: 13px;
    color: rgba(255,255,255,0.6);
}
.gis-stat-card {
    background: #fff;
    border-radius: 18px;
    padding: 30px 20px;
    text-align: center;
    box-shadow: 0 10px 35px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
}
.gis-stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
}
.col-md-4:nth-child(1) .gis-stat-card::before { background: #E4C01F; }
.col-md-4:nth-child(2) .gis-stat-card::before { background: #4CAF50; }
.col-md-4:nth-child(3) .gis-stat-card::before { background: #05264E; }
.gis-stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.2);
}
.gis-stat-icon {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
}
.gis-stat-icon i {
    font-size: 24px;
    color: #fff;
}
.gis-stat-icon-navy { background: linear-gradient(135deg, #05264E, #0a3a6b); }
.gis-stat-icon-green { background: linear-gradient(135deg, #4CAF50, #66BB6A); }
.gis-stat-icon-gold { background: linear-gradient(135deg, #E4C01F, #f0d040); }
.gis-stat-icon-gold i { color: #05264E; }
.gis-stat-number {
    font-size: 36px;
    font-weight: 800;
    color: #05264E;
    line-height: 1;
    margin-bottom: 8px;
}
.gis-stat-number span {
    color: #E4C01F;
    font-size: 28px;
}
.gis-stat-label {
    font-size: 14px;
    color: #666;
    font-weight: 600;
    line-height: 1.4;
}

/* ===== Facilities Section ===== */
.gis-facilities-section {
    padding: 80px 0;
    background: #f8f6f0;
}
.gis-fac-badge {
    display: inline-block;
    background: rgba(5,38,78,0.08);
    border: 1px solid rgba(5,38,78,0.15);
    color: #05264E;
    padding: 8px 22px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 18px;
}
.gis-fac-title {
    font-size: 40px;
    font-weight: 800;
    color: #05264E;
    margin-bottom: 16px;
    line-height: 1.2;
}
.gis-fac-subtitle {
    font-size: 16px;
    color: #666;
    max-width: 600px;
    margin: 0 auto 40px;
    line-height: 1.7;
}
.gis-fac-carousel-wrapper {
    display: flex;
    align-items: center;
    gap: 16px;
    position: relative;
}
.gis-fac-carousel-track {
    display: flex;
    gap: 24px;
    overflow-x: auto;
    overflow-y: hidden;
    flex: 1;
    scroll-behavior: smooth;
    scrollbar-width: none;
    -ms-overflow-style: none;
    padding: 10px 0;
}
.gis-fac-carousel-track::-webkit-scrollbar {
    display: none;
}
.gis-fac-card {
    flex: 0 0 calc(33.333% - 16px);
    max-width: calc(33.333% - 16px);
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(5,38,78,0.08);
    transition: all 0.3s ease;
    flex-shrink: 0;
}
.gis-fac-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 40px rgba(5,38,78,0.14);
}
.gis-fac-card-img {
    width: 100%;
    height: 220px;
    overflow: hidden;
}
.gis-fac-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.gis-fac-card:hover .gis-fac-card-img img {
    transform: scale(1.05);
}
.gis-fac-card-img-empty {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #e8e4d8, #d5cfc0);
    display: flex;
    align-items: center;
    justify-content: center;
}
.gis-fac-card-img-empty i {
    font-size: 40px;
    color: #aaa;
}
.gis-fac-card-body {
    padding: 22px 24px 26px;
}
.gis-fac-card-body h4 {
    font-size: 20px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 10px 0;
}
.gis-fac-card-body p {
    font-size: 14px;
    color: #777;
    line-height: 1.6;
    margin: 0;
}
.gis-fac-arrow {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #05264E;
    color: #fff;
    border: none;
    font-size: 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(5,38,78,0.3);
    z-index: 2;
}
.gis-fac-arrow:hover {
    background: #E4C01F;
    color: #05264E;
    transform: scale(1.1);
}
.gis-fac-cta {
    margin-top: 40px;
}
.gis-fac-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #05264E;
    color: #fff;
    padding: 16px 36px;
    border-radius: 40px;
    text-decoration: none;
    font-size: 16px;
    font-weight: 700;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(5,38,78,0.25);
}
.gis-fac-btn:hover {
    background: #E4C01F;
    color: #05264E;
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(228,192,31,0.35);
    text-decoration: none;
}

/* Campus Tour Section */
.campus-tour-section {
    padding: 70px 0;
    background: #fff;
}

/* Left Info Panel */
.tour-info {
    padding-right: 20px;
}

.tour-info .section-badge {
    margin-bottom: 16px;
}

.tour-title {
    font-size: 36px;
    font-weight: 800;
    color: #05264E;
    margin-bottom: 16px;
    line-height: 1.2;
    font-family: 'Montserrat', sans-serif;
}

.tour-desc {
    font-size: 15px;
    color: #555;
    line-height: 1.7;
    margin-bottom: 24px;
}

.tour-features {
    list-style: none;
    padding: 0;
    margin: 0 0 28px 0;
}

.tour-features li {
    font-size: 15px;
    color: #333;
    padding: 8px 0;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #f0f0f0;
}

.tour-features li:last-child {
    border-bottom: none;
}

.tour-features li i {
    color: #E4C01F;
    font-size: 16px;
}

.tour-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #05264E, #0a3a6b);
    color: #fff;
    padding: 12px 26px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.tour-cta:hover {
    background: linear-gradient(135deg, #E4C01F, #f0d04a);
    color: #05264E;
    gap: 12px;
    text-decoration: none;
}

/* Right Carousel */
.campus-carousel-wrapper {
    position: relative;
}

.campus-carousel {
    overflow: hidden;
    border-radius: 16px;
    box-shadow: 0 15px 40px rgba(5, 38, 78, 0.12);
}

.carousel-track {
    display: flex;
    transition: transform 0.5s ease;
}

.carousel-slide {
    min-width: 100%;
    position: relative;
}

.carousel-slide img {
    width: 100%;
    height: 380px;
    object-fit: cover;
    display: block;
}

.slide-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 18px 22px;
    background: linear-gradient(transparent, rgba(5, 38, 78, 0.9));
    color: #fff;
    font-size: 17px;
    font-weight: 600;
    font-family: 'Montserrat', sans-serif;
}

.carousel-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 42px;
    height: 42px;
    border-radius: 50%;
    border: none;
    background: #fff;
    color: #05264E;
    font-size: 15px;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
    z-index: 5;
    display: flex;
    align-items: center;
    justify-content: center;
}

.carousel-btn:hover {
    background: #E4C01F;
    color: #05264E;
    transform: translateY(-50%) scale(1.1);
}

.carousel-prev {
    left: -20px;
}

.carousel-next {
    right: -20px;
}

.carousel-indicators {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 18px;
}

.indicator {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #ddd;
    cursor: pointer;
    transition: all 0.3s ease;
}

.indicator.active {
    background: #E4C01F;
    transform: scale(1.3);
}

@media (max-width: 992px) {
    .tour-info {
        padding-right: 0;
        margin-bottom: 30px;
    }
    .carousel-slide img {
        height: 300px;
    }
}

@media (max-width: 768px) {
    .tour-title {
        font-size: 28px;
    }
    .carousel-slide img {
        height: 240px;
    }
    .carousel-prev {
        left: 10px;
    }
    .carousel-next {
        right: 10px;
    }
    .carousel-btn {
        width: 36px;
        height: 36px;
        font-size: 13px;
    }
}

/* Leadership Section */
.leadership-section {
    padding: 70px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.section-header {
    margin-bottom: 40px;
}

.section-subtitle {
    font-size: 16px;
    color: #666;
    margin-top: 12px;
}

/* Leadership Cards - Split Design */
.leader-card {
    display: flex;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(5, 38, 78, 0.1);
    height: 100%;
    transition: all 0.3s ease;
    background: #fff;
}

.leader-card:hover {
    box-shadow: 0 14px 40px rgba(5, 38, 78, 0.16);
    transform: translateY(-4px);
}

/* Left Navy Panel */
.leader-left {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    padding: 35px 25px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 220px;
    text-align: center;
}

.leader-avatar-wrap {
    margin-bottom: 16px;
}

.leader-avatar {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #E4C01F;
    padding: 3px;
    background: rgba(255,255,255,0.1);
}

.leader-name {
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 6px;
    font-family: 'Montserrat', sans-serif;
}

.leader-role {
    font-size: 14px;
    color: #E4C01F;
    font-weight: 600;
    letter-spacing: 0.3px;
}

/* Right White Panel */
.leader-right {
    padding: 30px 28px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    flex: 1;
}

.leader-quote-icon {
    font-size: 24px;
    color: #E4C01F;
    margin-bottom: 14px;
    opacity: 0.6;
}

.leader-text {
    font-size: 15px;
    color: #444;
    line-height: 1.75;
    margin-bottom: 18px;
    flex: 1;
}

.leader-show-more {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #05264E;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    padding: 8px 20px;
    border-radius: 25px;
    background: rgba(228, 192, 31, 0.12);
    transition: all 0.3s ease;
    width: fit-content;
}

.leader-show-more:hover {
    background: #E4C01F;
    color: #05264E;
    gap: 10px;
    text-decoration: none;
}

.leader-footer {
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px solid #eee;
    font-size: 14px;
    color: #555;
}

.leader-footer strong {
    color: #05264E;
    font-weight: 700;
}

@media (max-width: 768px) {
    .leader-card {
        flex-direction: column;
    }
    .leader-left {
        min-width: auto;
        padding: 25px 20px;
    }
    .leader-avatar {
        width: 100px;
        height: 100px;
    }
    .leader-name {
        font-size: 18px;
    }
    .leader-right {
        padding: 22px 20px;
    }
}

/* Facilities Section */
.facilities-section {
    padding: 80px 0;
    background: #fff;
}

.facility-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(5, 38, 78, 0.08);
    transition: all 0.3s ease;
    height: 100%;
}

.facility-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(5, 38, 78, 0.15);
}

.facility-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.facility-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.facility-card:hover .facility-image img {
    transform: scale(1.1);
}

.facility-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(5, 38, 78, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.facility-card:hover .facility-overlay {
    opacity: 1;
}

.facility-overlay i {
    font-size: 40px;
    color: #E4C01F;
}

.facility-content {
    padding: 25px;
}

.facility-title {
    font-size: 18px;
    font-weight: 700;
    color: #05264E;
    margin-bottom: 10px;
}

.facility-description {
    font-size: 14px;
    color: #666;
    line-height: 1.6;
    margin: 0;
}

/* Info Section */
.info-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.info-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(5, 38, 78, 0.08);
    height: 100%;
    transition: all 0.3s ease;
}

.info-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(5, 38, 78, 0.15);
}

.info-card-header {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    padding: 25px;
    text-align: center;
    color: #fff;
}

.info-card-header i {
    font-size: 36px;
    color: #E4C01F;
    margin-bottom: 10px;
    display: block;
}

.info-card-header h4 {
    font-size: 20px;
    font-weight: 700;
    margin: 0;
}

.info-card-body {
    padding: 25px;
    max-height: 400px;
    overflow-y: auto;
}

.info-item {
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
    transition: all 0.3s ease;
    display: block;
    text-decoration: none;
    color: inherit;
    cursor: pointer;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item:hover {
    background: #f8f9fa;
    border-radius: 8px;
    text-decoration: none;
    color: inherit;
}

.info-read-more {
    display: inline-block;
    font-size: 12px;
    color: #E4C01F;
    font-weight: 600;
    margin-top: 6px;
    transition: all 0.3s ease;
}

.info-item:hover .info-read-more {
    color: #05264E;
}

.info-date {
    font-size: 13px;
    color: #E4C01F;
    font-weight: 600;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.info-title {
    font-size: 15px;
    color: #05264E;
    font-weight: 600;
    line-height: 1.5;
}

/* Testimonial Section */
.testimonial-section {
    padding: 70px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

/* Testimonial Carousel */
.testimonial-carousel-wrapper {
    position: relative;
    max-width: 100%;
    margin: 0;
    padding: 0 15px;
}

.testimonial-carousel {
    overflow: hidden;
    border-radius: 16px;
    margin: 0 auto;
    max-width: 1100px;
}

.testimonial-track {
    display: flex;
    transition: transform 0.5s ease;
}

.testimonial-slide {
    min-width: 50%;
    padding: 0 8px;
}

.testimonial-card {
    background: #fff;
    border-radius: 16px;
    padding: 35px 30px;
    box-shadow: 0 10px 30px rgba(5, 38, 78, 0.08);
    position: relative;
    border-top: 4px solid #E4C01F;
}

.testimonial-card::before {
    content: '\201C';
    position: absolute;
    top: 15px;
    right: 25px;
    font-size: 60px;
    color: rgba(228, 192, 31, 0.15);
    font-family: Georgia, serif;
    line-height: 1;
}

.testimonial-stars {
    margin-bottom: 16px;
}

.testimonial-stars i {
    color: #E4C01F;
    font-size: 16px;
    margin-right: 2px;
}

.testimonial-text {
    font-size: 15px;
    color: #444;
    line-height: 1.75;
    margin-bottom: 22px;
    font-style: italic;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 14px;
    padding-top: 18px;
    border-top: 1px solid #eee;
}

.author-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, #05264E, #0a3a6b);
    color: #E4C01F;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 700;
    flex-shrink: 0;
}

.author-name {
    font-size: 16px;
    font-weight: 700;
    color: #05264E;
    margin-bottom: 2px;
}

.author-role {
    font-size: 13px;
    color: #888;
}

.testi-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: #fff;
    color: #05264E;
    font-size: 14px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    transition: all 0.3s ease;
    z-index: 5;
    display: flex;
    align-items: center;
    justify-content: center;
}

.testi-btn:hover {
    background: #E4C01F;
    color: #05264E;
    transform: translateY(-50%) scale(1.1);
}

.testi-prev {
    left: -20px;
}

.testi-next {
    right: -20px;
}

.testi-dots {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 20px;
}

.testi-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #ccc;
    cursor: pointer;
    transition: all 0.3s ease;
}

.testi-dot.active {
    background: #E4C01F;
    transform: scale(1.3);
}

@media (max-width: 768px) {
    .testimonial-slide {
        min-width: 100%;
    }
    .testimonial-card {
        padding: 25px 20px;
    }
    .testi-prev {
        left: 5px;
    }
    .testi-next {
        right: 5px;
    }
    .testi-btn {
        width: 34px;
        height: 34px;
        font-size: 12px;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .section-title {
        font-size: 32px;
    }
    
    .stat-card {
        padding: 20px;
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
    }
    
    .stat-icon i {
        font-size: 28px;
    }
    
    .stat-content h3 {
        font-size: 24px;
    }
    
    .action-card, .facility-card, .info-card {
        padding: 25px;
    }
    
    .welcome-buttons {
        flex-direction: column;
    }
    
    .btn-primary-custom, .btn-secondary-custom {
        width: 100%;
        justify-content: center;
    }
    
    .gis-legacy-section {
        padding: 50px 0;
    }
    .gis-legacy-title {
        font-size: 28px;
    }
    .gis-legacy-desc {
        font-size: 14px;
    }
    .gis-stat-number {
        font-size: 28px;
    }
    .gis-stat-number span {
        font-size: 22px;
    }
    .gis-stat-icon {
        width: 48px;
        height: 48px;
    }
    .gis-stat-icon i {
        font-size: 20px;
    }
    
    .gis-facilities-section {
        padding: 50px 0;
    }
    .gis-fac-title {
        font-size: 28px;
    }
    .gis-fac-subtitle {
        font-size: 14px;
    }
    .gis-fac-card {
        flex: 0 0 100%;
        max-width: 100%;
    }
    .gis-fac-card-img {
        height: 180px;
    }
    .gis-fac-arrow {
        width: 40px;
        height: 40px;
        font-size: 14px;
    }
    .gis-fac-btn {
        padding: 14px 28px;
        font-size: 14px;
    }
}
</style>

<script>
(function() {
    const track = document.querySelector('.carousel-track');
    const slides = document.querySelectorAll('.carousel-slide');
    const indicators = document.querySelectorAll('.indicator');
    const prevBtn = document.querySelector('.carousel-prev');
    const nextBtn = document.querySelector('.carousel-next');
    let currentIndex = 0;
    const totalSlides = slides.length;
    let autoPlayInterval;

    function goToSlide(index) {
        currentIndex = (index + totalSlides) % totalSlides;
        track.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';
        indicators.forEach((ind, i) => {
            ind.classList.toggle('active', i === currentIndex);
        });
    }

    function nextSlide() {
        goToSlide(currentIndex + 1);
    }

    function prevSlide() {
        goToSlide(currentIndex - 1);
    }

    function startAutoPlay() {
        autoPlayInterval = setInterval(nextSlide, 4000);
    }

    function resetAutoPlay() {
        clearInterval(autoPlayInterval);
        startAutoPlay();
    }

    if (nextBtn) nextBtn.addEventListener('click', function() { nextSlide(); resetAutoPlay(); });
    if (prevBtn) prevBtn.addEventListener('click', function() { prevSlide(); resetAutoPlay(); });
    indicators.forEach((ind, i) => {
        ind.addEventListener('click', function() { goToSlide(i); resetAutoPlay(); });
    });

    startAutoPlay();
})();
</script>

<script>
(function() {
    const track = document.querySelector('.testimonial-track');
    const slides = document.querySelectorAll('.testimonial-slide');
    const dots = document.querySelectorAll('.testi-dot');
    const prevBtn = document.querySelector('.testi-prev');
    const nextBtn = document.querySelector('.testi-next');
    let currentIndex = 0;
    const totalSlides = slides.length;
    let autoPlayInterval;

    function goToSlide(index) {
        currentIndex = (index + totalSlides) % totalSlides;
        track.style.transform = 'translateX(-' + (currentIndex * 50) + '%)';
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === currentIndex);
        });
    }

    function nextSlide() { goToSlide(currentIndex + 1); }
    function prevSlide() { goToSlide(currentIndex - 1); }

    function startAutoPlay() {
        autoPlayInterval = setInterval(nextSlide, 5000);
    }

    function resetAutoPlay() {
        clearInterval(autoPlayInterval);
        startAutoPlay();
    }

    if (nextBtn) nextBtn.addEventListener('click', function() { nextSlide(); resetAutoPlay(); });
    if (prevBtn) prevBtn.addEventListener('click', function() { prevSlide(); resetAutoPlay(); });
    dots.forEach((dot, i) => {
        dot.addEventListener('click', function() { goToSlide(i); resetAutoPlay(); });
    });

    startAutoPlay();
})();
</script>

<script>
(function() {
    const track = document.getElementById('facTrack');
    const prevBtn = document.getElementById('facPrev');
    const nextBtn = document.getElementById('facNext');
    if (!track || !prevBtn || !nextBtn) return;

    function getScrollAmount() {
        const card = track.querySelector('.gis-fac-card');
        if (!card) return 300;
        return card.offsetWidth + 24;
    }

    prevBtn.addEventListener('click', function() {
        track.scrollBy({ left: -getScrollAmount(), behavior: 'smooth' });
    });
    nextBtn.addEventListener('click', function() {
        track.scrollBy({ left: getScrollAmount(), behavior: 'smooth' });
    });
})();
</script>

<!-- Social Media Feed Section -->
<section class="gis-social-feed-section">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <span class="gis-sf-badge">Stay Connected</span>
            <h2 class="gis-sf-title">Follow Us on <span class="text-gold">Social Media</span></h2>
            <p class="gis-sf-subtitle">Get latest updates, events, and moments from Gurukul International School</p>
        </div>

        <div class="row g-4">
            <!-- Instagram Feed -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="gis-sf-card gis-sf-instagram">
                    <div class="gis-sf-card-header">
                        <div class="gis-sf-platform-icon gis-sf-icon-insta">
                            <i class="fa-brands fa-instagram"></i>
                        </div>
                        <div class="gis-sf-platform-info">
                            <h4>Instagram</h4>
                            <span>@gurukul_international_school</span>
                        </div>
                        <a href="https://www.instagram.com/gurukul_international_school" target="_blank" class="gis-sf-follow-btn">Follow</a>
                    </div>
                    <div class="gis-sf-card-body">
                        <div class="gis-sf-insta-feed">
                            <a href="https://www.instagram.com/gurukul_international_school" target="_blank" class="gis-sf-insta-cta">
                                <i class="fa-brands fa-instagram"></i>
                                <span>Follow us on Instagram for latest photos & updates</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Facebook Feed -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="gis-sf-card gis-sf-facebook">
                    <div class="gis-sf-card-header">
                        <div class="gis-sf-platform-icon gis-sf-icon-fb">
                            <i class="fa fa-facebook-f"></i>
                        </div>
                        <div class="gis-sf-platform-info">
                            <h4>Facebook</h4>
                            <span>Gurukul International School</span>
                        </div>
                        <a href="https://www.facebook.com/share/1EfqEePpvq/" target="_blank" class="gis-sf-follow-btn">Follow</a>
                    </div>
                    <div class="gis-sf-card-body">
                        <div class="gis-sf-fb-feed">
                            <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fshare%2F1EfqEePpvq%2F&tabs=timeline&width=340&height=400&small_header=true&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" width="100%" height="400" style="border:none;overflow:hidden;" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <!-- YouTube Feed -->
            <div class="col-lg-4 col-md-12" data-aos="fade-up" data-aos-delay="300">
                <div class="gis-sf-card gis-sf-youtube">
                    <div class="gis-sf-card-header">
                        <div class="gis-sf-platform-icon gis-sf-icon-yt">
                            <i class="fa fa-youtube"></i>
                        </div>
                        <div class="gis-sf-platform-info">
                            <h4>YouTube</h4>
                            <span>Gurukul International School</span>
                        </div>
                        <a href="https://youtube.com/@gurukulinternationalschool1262" target="_blank" class="gis-sf-follow-btn">Subscribe</a>
                    </div>
                    <div class="gis-sf-card-body">
                        <div class="gis-sf-yt-feed">
                            <iframe src="https://www.youtube.com/embed/videoseries?list=UUgurukulinternationalschool1262" width="100%" height="200" style="border:none;border-radius:12px;" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                        <a href="https://youtube.com/@gurukulinternationalschool1262" target="_blank" class="gis-sf-yt-channel">
                            <i class="fa fa-play-circle"></i> Watch more videos on our channel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* ===== Social Media Feed Section ===== */
.gis-social-feed-section {
    padding: 80px 0;
    background: linear-gradient(180deg, #fff 0%, #f8f6f0 100%);
}
.gis-sf-badge {
    display: inline-block;
    background: rgba(5,38,78,0.08);
    border: 1px solid rgba(5,38,78,0.15);
    color: #05264E;
    padding: 8px 22px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 18px;
}
.gis-sf-title {
    font-size: 40px;
    font-weight: 800;
    color: #05264E;
    margin-bottom: 16px;
    line-height: 1.2;
}
.gis-sf-subtitle {
    font-size: 16px;
    color: #666;
    max-width: 550px;
    margin: 0 auto 50px;
    line-height: 1.7;
}

/* Card */
.gis-sf-card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(5,38,78,0.08);
    border: 1px solid rgba(5,38,78,0.06);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.gis-sf-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 50px rgba(5,38,78,0.14);
}

/* Card Header */
.gis-sf-card-header {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px 22px;
    border-bottom: 1px solid #f0ede5;
}
.gis-sf-platform-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: #fff;
    flex-shrink: 0;
}
.gis-sf-icon-insta { background: linear-gradient(135deg, #833AB4, #E1306C, #F77737); }
.gis-sf-icon-fb { background: #1877F2; }
.gis-sf-icon-yt { background: #FF0000; }

.gis-sf-platform-info { flex: 1; }
.gis-sf-platform-info h4 {
    font-size: 16px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 2px 0;
}
.gis-sf-platform-info span {
    font-size: 12px;
    color: #999;
    font-weight: 500;
}
.gis-sf-follow-btn {
    padding: 8px 20px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
    flex-shrink: 0;
}
.gis-sf-instagram .gis-sf-follow-btn {
    background: linear-gradient(135deg, #833AB4, #E1306C);
    color: #fff;
}
.gis-sf-facebook .gis-sf-follow-btn {
    background: #1877F2;
    color: #fff;
}
.gis-sf-youtube .gis-sf-follow-btn {
    background: #FF0000;
    color: #fff;
}
.gis-sf-follow-btn:hover {
    transform: scale(1.05);
    text-decoration: none;
    opacity: 0.9;
}

/* Card Body */
.gis-sf-card-body {
    padding: 16px;
    flex: 1;
    display: flex;
    flex-direction: column;
}
.gis-sf-iframe {
    width: 100%;
    border-radius: 12px;
}

/* Instagram Feed */
.gis-sf-insta-feed {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.gis-sf-insta-cta {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    padding: 30px 20px;
    background: linear-gradient(135deg, #f0e6f6, #fce4ec, #fff3e0);
    border-radius: 14px;
    text-decoration: none;
    transition: all 0.3s ease;
    text-align: center;
}
.gis-sf-insta-cta i {
    font-size: 36px;
    background: linear-gradient(135deg, #833AB4, #E1306C, #F77737);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.gis-sf-insta-cta span {
    font-size: 14px;
    font-weight: 600;
    color: #05264E;
    line-height: 1.5;
}
.gis-sf-insta-cta:hover {
    transform: scale(1.03);
    text-decoration: none;
    box-shadow: 0 8px 25px rgba(225,48,108,0.2);
}

/* Facebook Feed */
.gis-sf-fb-feed {
    flex: 1;
    border-radius: 12px;
    overflow: hidden;
}
.gis-sf-fb-feed iframe {
    width: 100%;
    height: 400px;
    border: none;
}

/* YouTube Feed */
.gis-sf-yt-feed {
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 14px;
}
.gis-sf-yt-feed iframe {
    width: 100%;
    height: 200px;
    border: none;
    border-radius: 12px;
}
.gis-sf-yt-channel {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px;
    background: #f8f6f0;
    border-radius: 10px;
    color: #05264E;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}
.gis-sf-yt-channel i {
    color: #FF0000;
    font-size: 16px;
}
.gis-sf-yt-channel:hover {
    background: #05264E;
    color: #fff;
    text-decoration: none;
}
.gis-sf-yt-channel:hover i {
    color: #E4C01F;
}

/* Responsive */
@media (max-width: 992px) {
    .gis-sf-card-body {
        min-height: 400px;
    }
}
@media (max-width: 768px) {
    .gis-social-feed-section {
        padding: 50px 0;
    }
    .gis-sf-title {
        font-size: 28px;
    }
    .gis-sf-subtitle {
        font-size: 14px;
    }
    .gis-sf-card-header {
        padding: 16px;
    }
    .gis-sf-platform-icon {
        width: 40px;
        height: 40px;
        font-size: 18px;
    }
    .gis-sf-follow-btn {
        padding: 6px 14px;
        font-size: 12px;
    }
}
</style>

<?php require_once('footer.php') ?>