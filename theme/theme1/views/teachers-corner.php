<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<!-- Page Banner -->
<section class="gis-page-banner" style="background-image: linear-gradient(135deg, rgba(5,38,78,0.92) 0%, rgba(3,26,54,0.88) 100%), url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="gis-banner-content" data-aos="fade-up">
            <span class="gis-banner-badge">For Educators</span>
            <h1>Teacher's Corner</h1>
            <p>Resources and tools for our dedicated teaching staff</p>
        </div>
    </div>
</section>

<!-- Teachers Resources -->
<section class="gis-teachers-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Header Card -->
                <div class="gis-tc-header-card" data-aos="fade-up">
                    <div class="gis-tc-header-icon">
                        <i class="fa fa-book"></i>
                    </div>
                    <div>
                        <h3>Important Links for Teachers</h3>
                        <p>Access CBSE resources, NCERT textbooks, and curriculum guidelines</p>
                    </div>
                </div>

                <!-- Resource Links -->
                <div class="gis-tc-links-grid">
                    <a href="https://cbseacademic.nic.in/manual.html" target="_blank" rel="noopener" class="gis-tc-link-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="gis-tc-link-icon">
                            <i class="fa fa-book-open"></i>
                        </div>
                        <div class="gis-tc-link-content">
                            <h5>CBSE Handbook</h5>
                            <span>cbseacademic.nic.in/manual.html</span>
                        </div>
                        <div class="gis-tc-link-arrow">
                            <i class="fa fa-external-link-alt"></i>
                        </div>
                    </a>

                    <a href="https://ncert.nic.in/textbook.php" target="_blank" rel="noopener" class="gis-tc-link-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="gis-tc-link-icon">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <div class="gis-tc-link-content">
                            <h5>NCERT Textbooks</h5>
                            <span>ncert.nic.in/textbook.php</span>
                        </div>
                        <div class="gis-tc-link-arrow">
                            <i class="fa fa-external-link-alt"></i>
                        </div>
                    </a>

                    <a href="https://cbseacademic.nic.in/curriculum_2027.html" target="_blank" rel="noopener" class="gis-tc-link-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="gis-tc-link-icon">
                            <i class="fa fa-calendar-check"></i>
                        </div>
                        <div class="gis-tc-link-content">
                            <h5>CBSE Curriculum 2027</h5>
                            <span>cbseacademic.nic.in/curriculum_2027.html</span>
                        </div>
                        <div class="gis-tc-link-arrow">
                            <i class="fa fa-external-link-alt"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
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

/* Teachers Section */
.gis-teachers-section {
    padding: 70px 0 80px;
    background: linear-gradient(180deg, #f8f9fa 0%, #fff 100%);
}

.gis-tc-header-card {
    display: flex;
    align-items: center;
    gap: 20px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    border-radius: 16px;
    padding: 30px 35px;
    margin-bottom: 35px;
    box-shadow: 0 8px 30px rgba(5,38,78,0.2);
}

.gis-tc-header-icon {
    width: 55px;
    height: 55px;
    min-width: 55px;
    border-radius: 14px;
    background: rgba(228,192,31,0.15);
    border: 1px solid rgba(228,192,31,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E4C01F;
    font-size: 24px;
}

.gis-tc-header-card h3 {
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 5px 0;
}

.gis-tc-header-card p {
    font-size: 14px;
    color: rgba(255,255,255,0.6);
    margin: 0;
}

/* Link Cards */
.gis-tc-links-grid {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.gis-tc-link-card {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #fff;
    border-radius: 16px;
    padding: 25px 30px;
    text-decoration: none !important;
    box-shadow: 0 6px 25px rgba(5,38,78,0.06);
    border: 1px solid rgba(5,38,78,0.05);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.gis-tc-link-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(180deg, #E4C01F 0%, #05264E 100%);
    transform: scaleY(0);
    transition: transform 0.3s ease;
}

.gis-tc-link-card:hover::before {
    transform: scaleY(1);
}

.gis-tc-link-card:hover {
    transform: translateX(8px);
    box-shadow: 0 12px 35px rgba(5,38,78,0.12);
    border-color: rgba(228,192,31,0.3);
}

.gis-tc-link-icon {
    width: 55px;
    height: 55px;
    min-width: 55px;
    border-radius: 14px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E4C01F;
    font-size: 22px;
    box-shadow: 0 4px 15px rgba(5,38,78,0.2);
}

.gis-tc-link-content {
    flex: 1;
}

.gis-tc-link-content h5 {
    font-size: 17px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 4px 0;
}

.gis-tc-link-content span {
    font-size: 13px;
    color: #999;
}

.gis-tc-link-arrow {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(228,192,31,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E4C01F;
    font-size: 14px;
    transition: all 0.3s ease;
}

.gis-tc-link-card:hover .gis-tc-link-arrow {
    background: #E4C01F;
    color: #05264E;
}

@media (max-width: 768px) {
    .gis-page-banner { padding: 70px 0 60px; }
    .gis-page-banner h1 { font-size: 30px; }
    .gis-teachers-section { padding: 50px 0; }
    .gis-tc-header-card { flex-direction: column; text-align: center; padding: 25px 20px; }
    .gis-tc-link-card { flex-direction: column; text-align: center; padding: 25px 20px; }
    .gis-tc-link-card:hover { transform: translateY(-5px); }
}
</style>

<?php require_once('footer.php') ?>
