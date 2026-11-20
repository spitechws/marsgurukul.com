<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<!-- Page Banner -->
<section class="gis-page-banner" style="background-image: linear-gradient(135deg, rgba(5,38,78,0.92) 0%, rgba(3,26,54,0.88) 100%), url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="gis-banner-content" data-aos="fade-up">
            <span class="gis-banner-badge">Admissions 2026-27</span>
            <h1>Online Admission</h1>
            <p>Begin your journey with Gurukul International School</p>
        </div>
    </div>
</section>

<!-- Admission Info Strip -->
<section class="gis-admission-info-strip">
    <div class="container">
        <div class="row g-3 justify-content-center">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="gis-info-strip-item">
                    <i class="fa fa-calendar-check"></i>
                    <div>
                        <span>Session</span>
                        <strong>2026-27</strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="gis-info-strip-item">
                    <i class="fa fa-users"></i>
                    <div>
                        <span>Classes</span>
                        <strong>Nursery to X</strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="gis-info-strip-item">
                    <i class="fa fa-clock"></i>
                    <div>
                        <span>Status</span>
                        <strong class="gis-open-tag">Admissions Open</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Admission Form Section -->
<section class="gis-admission-section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <!-- Form Column -->
            <div class="col-lg-7" data-aos="fade-right">
                <div class="gis-form-wrapper">
                    <div class="gis-form-header">
                        <div class="gis-form-header-icon">
                            <i class="fa fa-edit"></i>
                        </div>
                        <div>
                            <h3>Admission Form</h3>
                            <span>Fill the form below for session 2026-27</span>
                        </div>
                    </div>
                    <div class="gis-form-body">
                        <?php showMessage(); ?>

                        <form class="gis-admission-form" method="POST">
                            <!-- Personal Info -->
                            <div class="gis-form-section-title">
                                <i class="fa fa-user"></i> Personal Information
                            </div>
                            <div class="gis-form-grid">
                                <div class="gis-field">
                                    <label class="gis-label"><i class="fa fa-user"></i> Your Name</label>
                                    <input type="text" class="gis-input" name="name" value="<?php echo set_value('name') ?>" placeholder="Enter your full name">
                                </div>
                                <div class="gis-field">
                                    <label class="gis-label"><i class="fa fa-envelope"></i> Email Address</label>
                                    <input type="email" class="gis-input" name="email" value="<?php echo set_value('email') ?>" placeholder="your@email.com">
                                </div>
                                <div class="gis-field">
                                    <label class="gis-label"><i class="fa fa-phone"></i> Phone Number</label>
                                    <input type="text" class="gis-input" name="mobile" value="<?php echo set_value('mobile') ?>" placeholder="Your mobile number">
                                </div>
                                <div class="gis-field">
                                    <label class="gis-label"><i class="fa fa-graduation-cap"></i> Student Name</label>
                                    <input type="text" class="gis-input" name="student_name" value="<?php echo set_value('student_name') ?>" placeholder="Student's full name">
                                </div>
                            </div>

                            <!-- Academic Info -->
                            <div class="gis-form-section-title">
                                <i class="fa fa-school"></i> Academic Details
                            </div>
                            <div class="gis-form-grid">
                                <div class="gis-field">
                                    <label class="gis-label"><i class="fa fa-venus-mars"></i> Gender</label>
                                    <select class="gis-select" name="gender">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                                <div class="gis-field">
                                    <label class="gis-label"><i class="fa fa-chalkboard"></i> Class Applying For</label>
                                    <select class="gis-select" name="class">
                                        <option value="Nursery">Nursery</option>
                                        <option value="KG1">KG1</option>
                                        <option value="KG2">KG2</option>
                                        <option value="Class 1">Class 1</option>
                                        <option value="Class 2">Class 2</option>
                                        <option value="Class 3">Class 3</option>
                                        <option value="Class 4">Class 4</option>
                                        <option value="Class 5">Class 5</option>
                                        <option value="Class 6">Class 6</option>
                                        <option value="Class 7">Class 7</option>
                                        <option value="Class 8">Class 8</option>
                                        <option value="Class 9">Class 9</option>
                                        <option value="Class 10">Class 10</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Address & Query -->
                            <div class="gis-form-section-title">
                                <i class="fa fa-map-marker-alt"></i> Additional Info
                            </div>
                            <div class="gis-form-grid">
                                <div class="gis-field">
                                    <label class="gis-label"><i class="fa fa-home"></i> Address</label>
                                    <textarea class="gis-input gis-textarea" name="address" placeholder="Your full address"><?php echo set_value('address') ?></textarea>
                                </div>
                                <div class="gis-field">
                                    <label class="gis-label"><i class="fa fa-comment"></i> Query / Message</label>
                                    <textarea class="gis-input gis-textarea" name="message" placeholder="Any query or message..."><?php echo set_value('message') ?></textarea>
                                </div>
                            </div>

                            <button type="submit" name="submit" value="submit" class="gis-submit-btn">
                                <i class="fa fa-paper-plane"></i> Submit Application
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Side Info Column -->
            <div class="col-lg-5" data-aos="fade-left">
                <div class="gis-admission-sidebar">
                    <!-- Image Card -->
                    <div class="gis-side-image-card">
                        <img src="<?php echo siteAsset('img/gallery/12.JPG') ?>" alt="GIS Campus" class="gis-side-img">
                        <div class="gis-side-image-overlay">
                            <span>Gurukul International School</span>
                            <strong>Janjgir, Chhattisgarh</strong>
                        </div>
                    </div>

                    <!-- Quick Info Cards -->
                    <div class="gis-quick-info">
                        <div class="gis-quick-info-item">
                            <div class="gis-qi-icon"><i class="fa fa-book-open"></i></div>
                            <div>
                                <h6>Admission Process</h6>
                                <p>Fill the form &rarr; Document verification &rarr; Interaction &rarr; Confirmation</p>
                            </div>
                        </div>
                        <div class="gis-quick-info-item">
                            <div class="gis-qi-icon"><i class="fa fa-file-alt"></i></div>
                            <div>
                                <h6>Documents Required</h6>
                                <p>Transfer Certificate, Report Card, Birth Certificate, Passport Photos, Aadhaar Card</p>
                            </div>
                        </div>
                        <div class="gis-quick-info-item">
                            <div class="gis-qi-icon"><i class="fa fa-phone-alt"></i></div>
                            <div>
                                <h6>Need Help?</h6>
                                <p>Call us at <a href="tel:<?php echo config_item('site_contact'); ?>"><?php echo config_item('site_contact'); ?></a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* ===== PAGE BANNER ===== */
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

/* ===== INFO STRIP ===== */
.gis-admission-info-strip {
    padding: 0;
    margin-top: -40px;
    position: relative;
    z-index: 10;
}

.gis-info-strip-item {
    background: #fff;
    border-radius: 14px;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 8px 30px rgba(5,38,78,0.1);
    border: 1px solid rgba(5,38,78,0.06);
    transition: all 0.3s ease;
}

.gis-info-strip-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(5,38,78,0.15);
}

.gis-info-strip-item i {
    font-size: 24px;
    color: #E4C01F;
    width: 45px;
    height: 45px;
    background: rgba(228,192,31,0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.gis-info-strip-item span {
    display: block;
    font-size: 11px;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
}

.gis-info-strip-item strong {
    font-size: 16px;
    color: #05264E;
    font-weight: 700;
}

.gis-open-tag {
    color: #28a745 !important;
}

/* ===== ADMISSION SECTION ===== */
.gis-admission-section {
    padding: 60px 0 80px;
    background: linear-gradient(180deg, #f8f9fa 0%, #fff 100%);
}

/* Form Wrapper */
.gis-form-wrapper {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(5,38,78,0.08);
    border: 1px solid rgba(5,38,78,0.06);
}

.gis-form-header {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    padding: 25px 30px;
    display: flex;
    align-items: center;
    gap: 16px;
}

.gis-form-header-icon {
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

.gis-form-header h3 {
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 3px 0;
}

.gis-form-header span {
    font-size: 13px;
    color: rgba(255,255,255,0.6);
}

.gis-form-body {
    padding: 30px;
}

.gis-form-section-title {
    font-size: 15px;
    font-weight: 700;
    color: #05264E;
    margin-bottom: 18px;
    margin-top: 10px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.gis-form-section-title i {
    color: #E4C01F;
    font-size: 14px;
}

.gis-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
    margin-bottom: 25px;
}

.gis-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.gis-label {
    font-size: 13px;
    font-weight: 600;
    color: #05264E;
    display: flex;
    align-items: center;
    gap: 8px;
}

.gis-label i {
    color: #E4C01F;
    font-size: 12px;
}

.gis-input,
.gis-select {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid #e0e0e0;
    border-radius: 10px;
    font-size: 14px;
    color: #333;
    background: #fafafa;
    outline: none;
    transition: all 0.3s ease;
}

.gis-input:focus,
.gis-select:focus {
    border-color: #E4C01F;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(228,192,31,0.1);
}

.gis-textarea {
    min-height: 90px;
    resize: vertical;
}

.gis-select {
    cursor: pointer;
    appearance: auto;
}

.gis-submit-btn {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(5,38,78,0.25);
    margin-top: 10px;
    letter-spacing: 0.5px;
}

.gis-submit-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(5,38,78,0.35);
    color: #E4C01F;
}

/* ===== SIDEBAR ===== */
.gis-admission-sidebar {
    position: sticky;
    top: 100px;
}

.gis-side-image-card {
    position: relative;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 35px rgba(5,38,78,0.12);
    margin-bottom: 25px;
}

.gis-side-img {
    width: 100%;
    height: 320px;
    object-fit: cover;
    display: block;
}

.gis-side-image-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 25px;
    background: linear-gradient(to top, rgba(5,38,78,0.9), transparent);
    color: #fff;
}

.gis-side-image-overlay span {
    display: block;
    font-size: 12px;
    color: #E4C01F;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.gis-side-image-overlay strong {
    font-size: 18px;
    font-weight: 700;
}

/* Quick Info */
.gis-quick-info {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.gis-quick-info-item {
    background: #fff;
    border-radius: 14px;
    padding: 20px;
    display: flex;
    gap: 15px;
    align-items: flex-start;
    box-shadow: 0 4px 15px rgba(5,38,78,0.06);
    border: 1px solid rgba(5,38,78,0.05);
    transition: all 0.3s ease;
}

.gis-quick-info-item:hover {
    border-color: rgba(228,192,31,0.3);
    transform: translateX(5px);
}

.gis-qi-icon {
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

.gis-quick-info-item h6 {
    font-size: 14px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 5px 0;
}

.gis-quick-info-item p {
    font-size: 13px;
    color: #666;
    line-height: 1.6;
    margin: 0;
}

.gis-quick-info-item p a {
    color: #05264E;
    font-weight: 600;
    text-decoration: none;
}

.gis-quick-info-item p a:hover {
    color: #E4C01F;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 991px) {
    .gis-admission-sidebar {
        position: static;
    }
}

@media (max-width: 768px) {
    .gis-page-banner { padding: 70px 0 60px; }
    .gis-page-banner h1 { font-size: 30px; }
    .gis-admission-info-strip { margin-top: 20px; }
    .gis-form-grid { grid-template-columns: 1fr; }
    .gis-form-body { padding: 20px; }
    .gis-side-img { height: 250px; }
}
</style>

<?php require_once('footer.php') ?>
