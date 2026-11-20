<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<?php
// Set page info based on detail type
$typeConfig = [
    'announcement' => ['badge' => 'Notice', 'title' => 'Announcement', 'icon' => 'fa-bullhorn', 'color' => '#E4C01F'],
    'event'        => ['badge' => 'Event', 'title' => 'Upcoming Event', 'icon' => 'fa-calendar-alt', 'color' => '#E4C01F'],
    'achievement'  => ['badge' => 'Pride', 'title' => 'Achievement', 'icon' => 'fa-trophy', 'color' => '#E4C01F'],
];
$config = $typeConfig[$detailType] ?? $typeConfig['announcement'];
?>

<!-- Page Banner -->
<section class="gis-detail-banner">
    <div class="container">
        <div class="gis-detail-banner-content" data-aos="fade-up">
            <span class="gis-detail-badge"><?php echo $config['badge']; ?></span>
            <h1><?php echo $config['title']; ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="gis-detail-breadcrumb">
                    <li><a href="<?php echo base_url(); ?>">Home</a></li>
                    <li class="active"><?php echo $config['title']; ?></li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- Detail Section -->
<section class="gis-detail-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <?php if (!empty($aDetail)) { ?>
                <article class="gis-detail-card" data-aos="fade-up">
                    <!-- Date Strip -->
                    <div class="gis-detail-date-strip">
                        <div class="gis-detail-date-box">
                            <span class="gis-detail-day"><?php echo date('d', strtotime($aDetail->date)); ?></span>
                            <span class="gis-detail-month"><?php echo date('M Y', strtotime($aDetail->date)); ?></span>
                        </div>
                        <div class="gis-detail-type-tag">
                            <i class="fa <?php echo $config['icon']; ?>"></i>
                            <?php echo $config['title']; ?>
                        </div>
                    </div>

                    <!-- Title -->
                    <h2 class="gis-detail-title"><?php echo $aDetail->title; ?></h2>

                    <!-- Divider -->
                    <div class="gis-detail-divider"></div>

                    <!-- Image -->
                    <?php if (!empty($aDetail->image)) { ?>
                    <div class="gis-detail-image-wrap">
                        <img src="<?php echo mediaUrl($aDetail->image, 'content'); ?>" alt="<?php echo $aDetail->title; ?>" class="gis-detail-image">
                    </div>
                    <?php } ?>

                    <!-- Content -->
                    <div class="gis-detail-body">
                        <?php if (!empty($aDetail->short_content)) { ?>
                        <div class="gis-detail-content">
                            <?php echo nl2br($aDetail->short_content); ?>
                        </div>
                        <?php } ?>

                        <?php if (!empty($aDetail->long_content)) { ?>
                        <div class="gis-detail-content gis-detail-content-extra">
                            <?php echo nl2br($aDetail->long_content); ?>
                        </div>
                        <?php } ?>
                    </div>

                    <!-- Footer -->
                    <div class="gis-detail-footer">
                        <a href="<?php echo $backUrl; ?>" class="gis-detail-back-btn">
                            <i class="fa fa-arrow-left"></i>
                            Back to <?php echo $detailType === 'achievement' ? 'Achievements' : 'Home'; ?>
                        </a>
                        <div class="gis-detail-share">
                            <span>Share:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo current_url(); ?>" target="_blank" class="gis-share-btn" title="Facebook"><i class="fa fa-facebook-f"></i></a>
                            <a href="https://wa.me/?text=<?php echo urlencode($aDetail->title . ' - ' . current_url()); ?>" target="_blank" class="gis-share-btn" title="WhatsApp"><i class="fa fa-whatsapp"></i></a>
                        </div>
                    </div>
                </article>
                <?php } else { ?>
                <div class="gis-detail-empty" data-aos="fade-up">
                    <div class="gis-detail-empty-icon">
                        <i class="fa <?php echo $config['icon']; ?>"></i>
                    </div>
                    <h3><?php echo $config['title']; ?> Not Found</h3>
                    <p>The <?php echo strtolower($config['title']); ?> you are looking for does not exist or has been removed.</p>
                    <a href="<?php echo $backUrl; ?>" class="gis-detail-back-btn">
                        <i class="fa fa-arrow-left"></i>
                        Go Back
                    </a>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<style>
/* ===== DETAIL BANNER ===== */
.gis-detail-banner {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 50%, #0d4a8a 100%);
    padding: 80px 0 60px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.gis-detail-banner::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(228,192,31,0.08) 0%, transparent 70%);
    border-radius: 50%;
}
.gis-detail-banner::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -10%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(228,192,31,0.05) 0%, transparent 70%);
    border-radius: 50%;
}
.gis-detail-banner-content {
    position: relative;
    z-index: 2;
}
.gis-detail-badge {
    display: inline-block;
    background: rgba(228,192,31,0.15);
    border: 1px solid rgba(228,192,31,0.3);
    color: #E4C01F;
    padding: 6px 20px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 16px;
}
.gis-detail-banner-content h1 {
    font-size: 38px;
    font-weight: 800;
    color: #fff;
    margin: 0 0 16px 0;
}
.gis-detail-breadcrumb {
    display: flex;
    justify-content: center;
    gap: 8px;
    list-style: none;
    padding: 0;
    margin: 0;
    font-size: 14px;
}
.gis-detail-breadcrumb li a {
    color: rgba(255,255,255,0.6);
    text-decoration: none;
    transition: color 0.3s;
}
.gis-detail-breadcrumb li a:hover {
    color: #E4C01F;
}
.gis-detail-breadcrumb li.active {
    color: #E4C01F;
}
.gis-detail-breadcrumb li + li::before {
    content: '/';
    color: rgba(255,255,255,0.3);
    margin-right: 8px;
}

/* ===== DETAIL SECTION ===== */
.gis-detail-section {
    padding: 60px 0 80px;
    background: linear-gradient(180deg, #f8f9fa 0%, #fff 40%, #f8f9fa 100%);
}

/* ===== DETAIL CARD ===== */
.gis-detail-card {
    background: #fff;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(5,38,78,0.08);
    border: 1px solid rgba(5,38,78,0.05);
}

/* Date Strip */
.gis-detail-date-strip {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 24px;
}
.gis-detail-date-box {
    display: flex;
    align-items: baseline;
    gap: 6px;
    background: linear-gradient(135deg, #05264E, #0a3a6b);
    padding: 10px 18px;
    border-radius: 12px;
}
.gis-detail-day {
    font-size: 28px;
    font-weight: 800;
    color: #E4C01F;
    line-height: 1;
}
.gis-detail-month {
    font-size: 13px;
    font-weight: 600;
    color: rgba(255,255,255,0.8);
    text-transform: uppercase;
    letter-spacing: 1px;
}
.gis-detail-type-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(228,192,31,0.1);
    color: #b8960f;
    padding: 8px 16px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: 600;
}
.gis-detail-type-tag i {
    font-size: 14px;
    color: #E4C01F;
}

/* Title */
.gis-detail-title {
    font-size: 28px;
    font-weight: 800;
    color: #05264E;
    line-height: 1.3;
    margin: 0 0 16px 0;
}

/* Divider */
.gis-detail-divider {
    width: 60px;
    height: 4px;
    background: linear-gradient(90deg, #E4C01F, #05264E);
    border-radius: 3px;
    margin-bottom: 28px;
}

/* Image */
.gis-detail-image-wrap {
    margin-bottom: 28px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(5,38,78,0.1);
}
.gis-detail-image {
    width: 100%;
    height: auto;
    max-height: 400px;
    object-fit: cover;
    display: block;
}

/* Content */
.gis-detail-body {
    margin-bottom: 30px;
}
.gis-detail-content {
    font-size: 16px;
    color: #444;
    line-height: 1.85;
    text-align: justify;
}
.gis-detail-content-extra {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px dashed #e0e0e0;
}

/* Footer */
.gis-detail-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 24px;
    border-top: 2px solid #f0f0f0;
    flex-wrap: wrap;
    gap: 16px;
}
.gis-detail-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #05264E, #0a3a6b);
    color: #fff;
    padding: 12px 28px;
    border-radius: 30px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(5,38,78,0.2);
}
.gis-detail-back-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(5,38,78,0.3);
    color: #fff;
    text-decoration: none;
}
.gis-detail-share {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    color: #888;
    font-weight: 600;
}
.gis-share-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(5,38,78,0.06);
    color: #05264E;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 14px;
}
.gis-share-btn:hover {
    background: #E4C01F;
    color: #05264E;
    transform: translateY(-2px);
    text-decoration: none;
}

/* ===== EMPTY STATE ===== */
.gis-detail-empty {
    text-align: center;
    padding: 80px 40px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(5,38,78,0.08);
}
.gis-detail-empty-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: rgba(228,192,31,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
}
.gis-detail-empty-icon i {
    font-size: 32px;
    color: #E4C01F;
}
.gis-detail-empty h3 {
    font-size: 24px;
    font-weight: 700;
    color: #05264E;
    margin-bottom: 12px;
}
.gis-detail-empty p {
    font-size: 15px;
    color: #888;
    margin-bottom: 28px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .gis-detail-banner { padding: 60px 0 40px; }
    .gis-detail-banner-content h1 { font-size: 26px; }
    .gis-detail-card { padding: 24px 20px; }
    .gis-detail-title { font-size: 22px; }
    .gis-detail-date-strip { flex-wrap: wrap; gap: 12px; }
    .gis-detail-footer { flex-direction: column; align-items: flex-start; }
    .gis-detail-content { font-size: 15px; }
}
</style>

<?php require_once('footer.php') ?>
