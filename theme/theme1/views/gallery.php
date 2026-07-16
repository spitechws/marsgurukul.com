<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<!-- Page Banner -->
<section class="gis-page-banner" style="background-image: linear-gradient(135deg, rgba(5,38,78,0.92) 0%, rgba(3,26,54,0.88) 100%), url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="gis-banner-content" data-aos="fade-up">
            <span class="gis-banner-badge">Memories</span>
            <h1>Gallery</h1>
            <p>Capturing moments that define our school spirit</p>
        </div>
    </div>
</section>

<?php
// Check if viewing a specific category
if (!empty($_GET['category']) || !empty($_GET['slug'])) {
    // Category Detail Page
    $categorySlug = !empty($_GET['category']) ? $_GET['category'] : $_GET['slug'];
    $aCategory = get_row('content', ['slug' => $categorySlug, 'parent_id' => 0, 'module_id' => MODULES[MODULE_GALLERY]]);
    
    if (!empty($aCategory->id)) {
        $ci = &get_instance();
        $ci->db->select('*');
        $ci->db->from(tbl_prefix() . 'content');
        $ci->db->where(['parent_id' => $aCategory->id, 'module_id' => MODULES[MODULE_GALLERY]]);
        $ci->db->order_by('id', 'DESC');
        $aCategoryImages = $ci->db->get()->result();
?>

<!-- Category Detail Section -->
<section class="gis-gallery-detail">
    <div class="container">
        <!-- Back Button & Category Title -->
        <div class="gis-gallery-detail-header" data-aos="fade-up">
            <a href="<?php echo base_url('gallery'); ?>" class="gis-back-btn">
                <i class="fa fa-arrow-left"></i> Back to Gallery
            </a>
            <div class="gis-category-title-bar">
                <div>
                    <h2><?php echo htmlspecialchars($aCategory->title); ?></h2>
                    <span><?php echo count($aCategoryImages); ?> Photos</span>
                </div>
                <div class="gis-category-title-icon">
                    <i class="fa fa-images"></i>
                </div>
            </div>
        </div>

        <!-- Images Grid -->
        <?php if (!empty($aCategoryImages)) { ?>
        <div class="gis-gallery-grid">
            <?php foreach ($aCategoryImages as $image) { 
                if (empty($image->image)) continue;
                $imageUrl = mediaUrl($image->image, 'content');
            ?>
            <div class="gis-gallery-item" data-aos="fade-up">
                <a href="<?php echo $imageUrl; ?>" data-lightbox="gallery-<?php echo $aCategory->id; ?>" data-title="<?php echo htmlspecialchars($image->title); ?>">
                    <img src="<?php echo $imageUrl; ?>" alt="<?php echo htmlspecialchars($image->title); ?>">
                    <div class="gis-gallery-item-overlay">
                        <div class="gis-gallery-item-icon">
                            <i class="fa fa-search-plus"></i>
                        </div>
                        <?php if (!empty($image->title)) { ?>
                        <span class="gis-gallery-item-title"><?php echo htmlspecialchars($image->title); ?></span>
                        <?php } ?>
                    </div>
                </a>
            </div>
            <?php } ?>
        </div>
        <?php } else { ?>
        <div class="gis-empty-state">
            <div class="gis-empty-icon">
                <i class="fa fa-image"></i>
            </div>
            <h4>No images yet</h4>
            <p>Images for this category will appear here once uploaded.</p>
        </div>
        <?php } ?>
    </div>
</section>

<?php
    } else {
        redirect(base_url('gallery'));
    }
} else {
    // Gallery Categories Grid Page
    if (!empty($aGallery)) {
?>

<!-- Gallery Categories Section -->
<section class="gis-gallery-categories">
    <div class="container">
        <div class="gis-section-intro text-center" data-aos="fade-up">
            <span class="gis-section-badge">Explore</span>
            <h2>Our Photo <span>Gallery</span></h2>
            <p>Browse through our collection of memorable moments</p>
        </div>

        <div class="row g-4">
            <?php
            foreach ($aGallery as $row) {
                $url = base_url('gallery?category=' . $row->slug);
                $imageCount = get_count('content', ['parent_id' => $row->id, 'module_id' => MODULES[MODULE_GALLERY]]);
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up">
                <a href="<?php echo $url; ?>" class="gis-gallery-category-card">
                    <div class="gis-category-image">
                        <?php if (!empty($row->image)) { ?>
                            <img src="<?php echo mediaUrl($row->image, 'content'); ?>" alt="<?php echo htmlspecialchars($row->title); ?>">
                        <?php } else { ?>
                            <div class="gis-category-placeholder">
                                <i class="fa fa-image"></i>
                            </div>
                        <?php } ?>
                        <div class="gis-category-overlay">
                            <div class="gis-category-view-btn">
                                <i class="fa fa-arrow-right"></i>
                            </div>
                        </div>
                        <div class="gis-category-count">
                            <i class="fa fa-images"></i> <?php echo $imageCount; ?>
                        </div>
                    </div>
                    <div class="gis-category-info">
                        <h4><?php echo htmlspecialchars($row->title); ?></h4>
                        <?php if (!empty($row->long_content)) { ?>
                        <p><?php echo htmlspecialchars($row->long_content); ?></p>
                        <?php } ?>
                        <span class="gis-category-link">View Gallery <i class="fa fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php
    } else {
?>

<!-- Empty State -->
<section class="gis-gallery-empty">
    <div class="container">
        <div class="gis-empty-state">
            <div class="gis-empty-icon">
                <i class="fa fa-image"></i>
            </div>
            <h4>No Gallery Categories Available</h4>
            <p>Gallery categories will appear here once they are added.</p>
        </div>
    </div>
</section>

<?php
    }
}
?>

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

/* ===== SECTION INTRO ===== */
.gis-section-intro {
    margin-bottom: 45px;
}
.gis-section-badge {
    display: inline-block;
    background: linear-gradient(135deg, #E4C01F 0%, #f0d040 100%);
    color: #05264E;
    padding: 7px 18px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 15px;
}
.gis-section-intro h2 {
    font-size: 30px;
    font-weight: 800;
    color: #05264E;
    margin: 0 0 10px 0;
}
.gis-section-intro h2 span { color: #E4C01F; }
.gis-section-intro p {
    font-size: 15px;
    color: #666;
    margin: 0;
}

/* ===== GALLERY CATEGORIES ===== */
.gis-gallery-categories {
    padding: 70px 0 80px;
    background: linear-gradient(180deg, #f8f9fa 0%, #fff 100%);
}

.gis-gallery-category-card {
    display: block;
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(5,38,78,0.07);
    border: 1px solid rgba(5,38,78,0.05);
    transition: all 0.3s ease;
    text-decoration: none !important;
    color: inherit !important;
    height: 100%;
}

.gis-gallery-category-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 18px 45px rgba(5,38,78,0.14);
    border-color: rgba(228,192,31,0.3);
}

.gis-category-image {
    position: relative;
    height: 240px;
    overflow: hidden;
}

.gis-category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.gis-gallery-category-card:hover .gis-category-image img {
    transform: scale(1.08);
}

.gis-category-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}

.gis-category-placeholder i {
    font-size: 50px;
    color: rgba(228,192,31,0.3);
}

.gis-category-overlay {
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
}

.gis-gallery-category-card:hover .gis-category-overlay {
    opacity: 1;
}

.gis-category-view-btn {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #E4C01F;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #05264E;
    font-size: 20px;
    transform: scale(0.5);
    transition: transform 0.3s ease;
}

.gis-gallery-category-card:hover .gis-category-view-btn {
    transform: scale(1);
}

.gis-category-count {
    position: absolute;
    top: 14px;
    right: 14px;
    background: rgba(255,255,255,0.95);
    color: #05264E;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    box-shadow: 0 3px 10px rgba(0,0,0,0.15);
    display: flex;
    align-items: center;
    gap: 6px;
    z-index: 2;
}

.gis-category-count i {
    color: #E4C01F;
}

.gis-category-info {
    padding: 22px;
}

.gis-category-info h4 {
    font-size: 18px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 8px 0;
}

.gis-category-info p {
    font-size: 13px;
    color: #777;
    line-height: 1.6;
    margin: 0 0 14px 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.gis-category-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #E4C01F;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.gis-gallery-category-card:hover .gis-category-link {
    gap: 12px;
    color: #05264E;
}

/* ===== GALLERY DETAIL (Category Images) ===== */
.gis-gallery-detail {
    padding: 50px 0 80px;
    background: #fff;
}

.gis-gallery-detail-header {
    margin-bottom: 35px;
}

.gis-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    color: #fff !important;
    padding: 10px 24px;
    border-radius: 30px;
    text-decoration: none !important;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(5,38,78,0.25);
    margin-bottom: 25px;
}

.gis-back-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(5,38,78,0.35);
    color: #E4C01F !important;
}

.gis-category-title-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 16px;
    padding: 25px 30px;
    border-left: 4px solid #E4C01F;
}

.gis-category-title-bar h2 {
    font-size: 24px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 4px 0;
}

.gis-category-title-bar span {
    font-size: 13px;
    color: #888;
    font-weight: 500;
}

.gis-category-title-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E4C01F;
    font-size: 22px;
}

/* Gallery Grid - Masonry-like */
.gis-gallery-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.gis-gallery-item {
    position: relative;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(5,38,78,0.08);
    transition: all 0.3s ease;
    aspect-ratio: 1;
}

.gis-gallery-item:nth-child(5n+1) {
    grid-column: span 2;
    grid-row: span 2;
}

.gis-gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
    display: block;
}

.gis-gallery-item:hover img {
    transform: scale(1.08);
}

.gis-gallery-item-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to top, rgba(5,38,78,0.8) 0%, rgba(5,38,78,0.2) 50%, transparent 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gis-gallery-item:hover .gis-gallery-item-overlay {
    opacity: 1;
}

.gis-gallery-item-icon {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: rgba(228,192,31,0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #05264E;
    font-size: 18px;
    transform: scale(0.5);
    transition: transform 0.3s ease;
}

.gis-gallery-item:hover .gis-gallery-item-icon {
    transform: scale(1);
}

.gis-gallery-item-title {
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    text-align: center;
    padding: 0 15px;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* ===== EMPTY STATE ===== */
.gis-gallery-empty {
    padding: 80px 0;
    background: #fff;
}

.gis-empty-state {
    text-align: center;
    padding: 60px 20px;
}

.gis-empty-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: rgba(228,192,31,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.gis-empty-icon i {
    font-size: 35px;
    color: #E4C01F;
}

.gis-empty-state h4 {
    font-size: 20px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 8px 0;
}

.gis-empty-state p {
    font-size: 14px;
    color: #888;
    margin: 0;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 991px) {
    .gis-gallery-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .gis-page-banner { padding: 70px 0 60px; }
    .gis-page-banner h1 { font-size: 30px; }
    .gis-gallery-categories { padding: 50px 0; }
    .gis-section-intro h2 { font-size: 24px; }
    
    .gis-gallery-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    
    .gis-gallery-item:nth-child(5n+1) {
        grid-column: span 1;
        grid-row: span 1;
    }
    
    .gis-category-title-bar {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .gis-category-image { height: 200px; }
}

@media (max-width: 480px) {
    .gis-gallery-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
}
</style>

<?php require_once('footer.php') ?>
