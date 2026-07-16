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

    <!-- Leadership Messages Section -->
    <section class="leadership-section">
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
 





    <!-- Information Cards Section -->
    <section class="info-section">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-badge">Stay Updated</span>
                <h2 class="section-title">Our <span class="text-gold">Information</span></h2>
                <p class="section-subtitle">Latest updates, events, and achievements</p>
            </div>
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
                                <div class="info-item">
                                    <div class="info-date">
                                        <i class="fa fa-calendar"></i>
                                        <?php echo date('d M Y', strtotime($row->date)) ?>
                                    </div>
                                    <div class="info-title"><?php echo $row->title; ?></div>
                                </div>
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
                                <div class="info-item">
                                    <div class="info-date">
                                        <i class="fa fa-calendar"></i>
                                        <?php echo date('d M Y', strtotime($row->date)) ?>
                                    </div>
                                    <div class="info-title"><?php echo $row->title; ?></div>
                                </div>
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
                                <div class="info-item">
                                    <div class="info-date">
                                        <i class="fa fa-calendar"></i>
                                        <?php echo date('d M Y', strtotime($row->date)) ?>
                                    </div>
                                    <div class="info-title"><?php echo $row->title; ?></div>
                                </div>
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
                        <div class="testimonial-slide">
                            <div class="testimonial-card">
                                <div class="testimonial-stars">
                                    <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
                                </div>
                                <p class="testimonial-text">
                                    "Gurukul International School has transformed my child's learning experience. The teachers are dedicated and the environment is nurturing. We are extremely happy with the progress."
                                </p>
                                <div class="testimonial-author">
                                    <div class="author-avatar">RS</div>
                                    <div class="author-info">
                                        <h5 class="author-name">Rajesh Sharma</h5>
                                        <span class="author-role">Parent of Class VIII Student</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-slide">
                            <div class="testimonial-card">
                                <div class="testimonial-stars">
                                    <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
                                </div>
                                <p class="testimonial-text">
                                    "The school provides excellent facilities and a perfect blend of academics and extracurricular activities. My daughter loves going to school every day. Highly recommended!"
                                </p>
                                <div class="testimonial-author">
                                    <div class="author-avatar">PK</div>
                                    <div class="author-info">
                                        <h5 class="author-name">Priya Kumari</h5>
                                        <span class="author-role">Parent of Class V Student</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-slide">
                            <div class="testimonial-card">
                                <div class="testimonial-stars">
                                    <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
                                </div>
                                <p class="testimonial-text">
                                    "As an alumnus, I can proudly say that Gurukul shaped my career and personality. The values and education I received here are the foundation of my success today."
                                </p>
                                <div class="testimonial-author">
                                    <div class="author-avatar">AV</div>
                                    <div class="author-info">
                                        <h5 class="author-name">Amit Verma</h5>
                                        <span class="author-role">Alumni, Batch 2018</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-slide">
                            <div class="testimonial-card">
                                <div class="testimonial-stars">
                                    <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
                                </div>
                                <p class="testimonial-text">
                                    "The smart classrooms, modern labs, and experienced faculty make Gurukul the best choice for quality education in Janjgir. My son has excelled in both studies and sports."
                                </p>
                                <div class="testimonial-author">
                                    <div class="author-avatar">SG</div>
                                    <div class="author-info">
                                        <h5 class="author-name">Sunita Gupta</h5>
                                        <span class="author-role">Parent of Class X Student</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="testi-btn testi-prev"><i class="fa fa-chevron-left"></i></button>
                <button class="testi-btn testi-next"><i class="fa fa-chevron-right"></i></button>
                <div class="testi-dots">
                    <span class="testi-dot active"></span>
                    <span class="testi-dot"></span>
                    <span class="testi-dot"></span>
                    <span class="testi-dot"></span>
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
}

.info-item:last-child {
    border-bottom: none;
}

.info-item:hover {
    background: #f8f9fa;
    border-radius: 8px;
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

<?php require_once('footer.php') ?>