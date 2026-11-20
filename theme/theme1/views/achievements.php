<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<!-- Page Banner -->
<section class="gis-page-banner" style="background-image: linear-gradient(135deg, rgba(5,38,78,0.92) 0%, rgba(3,26,54,0.88) 100%), url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="gis-banner-content" data-aos="fade-up">
            <span class="gis-banner-badge">Our Pride</span>
            <h1>Achievements</h1>
            <p>Celebrating excellence and milestones of our institution</p>
        </div>
    </div>
</section>

<!-- Achievements Section -->
<section class="gis-achievements-section">
    <div class="container">
        <div class="row">
            <?php
            $index = 0;
            foreach ($aAchievements as $row) {
                // Skip "Strength of Janjgir" entry
                if (stripos($row->title, 'Strength') !== false && stripos($row->title, 'Janjgir') !== false) continue;
                $isEven = $index % 2 === 0;
            ?>
            <div class="col-12" data-aos="<?php echo $isEven ? 'fade-right' : 'fade-left'; ?>">
                <a href="<?php echo base_url('achievement-detail?id=' . $row->id); ?>" style="text-decoration:none;color:inherit;">
                <div class="gis-achievement-card <?php echo $isEven ? '' : 'gis-reverse'; ?>" style="cursor:pointer;">
                    <div class="gis-achievement-image">
                        <img src="<?php echo mediaUrl($row->image); ?>" alt="<?php echo $row->title; ?>">
                        <div class="gis-achievement-overlay">
                            <div class="gis-achievement-icon">
                                <i class="fa fa-trophy"></i>
                            </div>
                        </div>
                    </div>
                    <div class="gis-achievement-content">
                        <span class="gis-achievement-number"><?php echo str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?></span>
                        <h3><?php echo $row->title; ?></h3>
                        <div class="gis-achievement-divider"></div>
                        <p><?php echo $row->short_content; ?></p>
                    </div>
                </div>
                </a>
            </div>
            <?php
                $index++;
            }
            ?>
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

/* ===== ACHIEVEMENTS SECTION ===== */
.gis-achievements-section {
    padding: 80px 0;
    background: linear-gradient(180deg, #f8f9fa 0%, #fff 50%, #f8f9fa 100%);
}

.gis-achievement-card {
    display: flex;
    gap: 35px;
    align-items: center;
    background: #fff;
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 35px;
    box-shadow: 0 8px 30px rgba(5,38,78,0.07);
    border: 1px solid rgba(5,38,78,0.05);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.gis-achievement-card::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #E4C01F 0%, #05264E 100%);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}

.gis-achievement-card:hover::after {
    transform: scaleX(1);
}

.gis-achievement-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 45px rgba(5,38,78,0.13);
}

.gis-achievement-card.gis-reverse {
    flex-direction: row-reverse;
}

/* Image */
.gis-achievement-image {
    position: relative;
    flex-shrink: 0;
    width: 280px;
    border-radius: 14px;
    overflow: hidden;
}

.gis-achievement-image img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 14px;
    transition: transform 0.4s ease;
}

.gis-achievement-card:hover .gis-achievement-image img {
    transform: scale(1.05);
}

.gis-achievement-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(5,38,78,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    border-radius: 14px;
}

.gis-achievement-card:hover .gis-achievement-overlay {
    opacity: 1;
}

.gis-achievement-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: rgba(228,192,31,0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #05264E;
    font-size: 22px;
}

/* Content */
.gis-achievement-content {
    flex: 1;
    position: relative;
}

.gis-achievement-number {
    position: absolute;
    top: -10px;
    right: 0;
    font-size: 48px;
    font-weight: 900;
    color: rgba(228,192,31,0.1);
    line-height: 1;
    pointer-events: none;
}

.gis-achievement-card.gis-reverse .gis-achievement-number {
    right: auto;
    left: 0;
}

.gis-achievement-content h3 {
    font-size: 20px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 10px 0;
    padding-right: 40px;
}

.gis-achievement-divider {
    width: 40px;
    height: 3px;
    background: #E4C01F;
    border-radius: 2px;
    margin-bottom: 14px;
}

.gis-achievement-content p {
    font-size: 14px;
    color: #555;
    line-height: 1.8;
    margin: 0;
    text-align: justify;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .gis-page-banner { padding: 70px 0 60px; }
    .gis-page-banner h1 { font-size: 30px; }
    .gis-achievements-section { padding: 50px 0; }
    
    .gis-achievement-card,
    .gis-achievement-card.gis-reverse {
        flex-direction: column;
        text-align: center;
        padding: 20px;
        gap: 20px;
    }
    
    .gis-achievement-image {
        width: 100%;
    }
    
    .gis-achievement-image img {
        height: 220px;
    }
    
    .gis-achievement-content h3 {
        font-size: 18px;
        padding-right: 0;
    }
    
    .gis-achievement-number {
        display: none;
    }
    
    .gis-achievement-divider {
        margin: 0 auto 14px;
    }
    
    .gis-achievement-content p {
        text-align: center;
    }
}
</style>

<?php require_once('footer.php') ?>
