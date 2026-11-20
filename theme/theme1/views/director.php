<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<!-- Page Banner -->
<section class="gis-page-banner" style="background-image: linear-gradient(135deg, rgba(5,38,78,0.92) 0%, rgba(3,26,54,0.88) 100%), url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="gis-banner-content" data-aos="fade-up">
            <span class="gis-banner-badge">Our Management</span>
            <h1>Management Message</h1>
            <p>Guided by vision, driven by excellence</p>
        </div>
    </div>
</section>

<!-- Management Messages -->
<section class="gis-management-section">
    <div class="container">
        <?php
        $designations = [
            ['key' => 'president', 'icon' => 'fa-crown'],
            ['key' => 'vice_president', 'icon' => 'fa-star'],
            ['key' => 'Secretary', 'icon' => 'fa-pen-fancy'],
            ['key' => 'tresurer', 'icon' => 'fa-coins'],
            ['key' => 'director', 'icon' => 'fa-user-tie'],
        ];
        $cardIndex = 0;
        foreach ($designations as $des) {
            $aContact = get_rows('contact', ['designation' => $des['key']]);
            foreach ($aContact as $row) {
                $isEven = $cardIndex % 2 === 0;
        ?>
        <div class="gis-leader-card <?php echo $isEven ? '' : 'gis-reverse'; ?>" data-aos="<?php echo $isEven ? 'fade-right' : 'fade-left'; ?>">
            <div class="gis-leader-photo">
                <?php showImage($row->photo, ['class' => 'gis-leader-img'], 'contact') ?>
                <div class="gis-leader-badge">
                    <i class="fa <?php echo $des['icon']; ?>"></i>
                </div>
            </div>
            <div class="gis-leader-info">
                <span class="gis-leader-role"><?php echo CONSTACT_DESIGNATION_LIST[$des['key']]; ?></span>
                <h3><?php echo $row->name; ?></h3>
                <div class="gis-leader-divider"></div>
                <div class="gis-leader-message">
                    <?php echo $row->message; ?>
                </div>
            </div>
        </div>
        <?php
                $cardIndex++;
            }
        }
        ?>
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

/* ===== MANAGEMENT SECTION ===== */
.gis-management-section {
    padding: 80px 0;
    background: linear-gradient(180deg, #f8f9fa 0%, #fff 100%);
}

.gis-leader-card {
    display: flex;
    gap: 40px;
    align-items: center;
    background: #fff;
    border-radius: 20px;
    padding: 40px;
    margin-bottom: 40px;
    box-shadow: 0 10px 40px rgba(5,38,78,0.08);
    border: 1px solid rgba(5,38,78,0.06);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.gis-leader-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 5px;
    height: 100%;
    background: linear-gradient(180deg, #E4C01F 0%, #05264E 100%);
}

.gis-leader-card.gis-reverse {
    flex-direction: row-reverse;
}

.gis-leader-card.gis-reverse::before {
    left: auto;
    right: 0;
}

.gis-leader-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 50px rgba(5,38,78,0.14);
}

.gis-leader-photo {
    position: relative;
    flex-shrink: 0;
    width: 220px;
}

.gis-leader-img {
    width: 220px;
    height: 260px;
    object-fit: cover;
    border-radius: 16px;
    border: 3px solid #E4C01F;
    box-shadow: 0 8px 25px rgba(5,38,78,0.15);
}

.gis-leader-badge {
    position: absolute;
    bottom: -10px;
    right: -10px;
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E4C01F;
    font-size: 18px;
    box-shadow: 0 4px 15px rgba(5,38,78,0.3);
    border: 2px solid rgba(228,192,31,0.3);
}

.gis-leader-info {
    flex: 1;
}

.gis-leader-role {
    display: inline-block;
    background: linear-gradient(135deg, #E4C01F 0%, #f0d040 100%);
    color: #05264E;
    padding: 5px 16px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 12px;
}

.gis-leader-info h3 {
    font-size: 24px;
    font-weight: 800;
    color: #05264E;
    margin: 0 0 12px 0;
}

.gis-leader-divider {
    width: 50px;
    height: 3px;
    background: #E4C01F;
    border-radius: 2px;
    margin-bottom: 18px;
}

.gis-leader-message {
    font-size: 15px;
    color: #555;
    line-height: 1.85;
    text-align: justify;
}

.gis-leader-message p {
    margin-bottom: 12px;
}

.gis-leader-message p:last-child {
    margin-bottom: 0;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .gis-page-banner { padding: 70px 0 60px; }
    .gis-page-banner h1 { font-size: 30px; }
    .gis-management-section { padding: 50px 0; }
    .gis-leader-card {
        flex-direction: column !important;
        text-align: center;
        padding: 30px 20px;
        gap: 25px;
    }
    .gis-leader-card::before,
    .gis-leader-card.gis-reverse::before {
        width: 100%;
        height: 4px;
        top: 0;
        left: 0;
        right: auto;
    }
    .gis-leader-photo { width: 100%; }
    .gis-leader-img {
        width: 180px;
        height: 220px;
        margin: 0 auto;
    }
    .gis-leader-badge {
        bottom: -8px;
        right: calc(50% - 100px);
    }
    .gis-leader-info h3 { font-size: 20px; }
    .gis-leader-divider { margin: 0 auto 18px; }
    .gis-leader-message { text-align: center; }
}
</style>

<?php require_once('footer.php') ?>
