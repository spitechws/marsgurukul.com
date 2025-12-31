<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
                    <div class="breadcrumb__title">
                        <h2 class="heading">Gallery</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Check if viewing a specific category
if (!empty($_GET['category']) || !empty($_GET['slug'])) {
    // Category Detail Page - Show only images, no category header
    $categorySlug = !empty($_GET['category']) ? $_GET['category'] : $_GET['slug'];
    $aCategory = get_row('content', ['slug' => $categorySlug, 'parent_id' => 0, 'module_id' => MODULES[MODULE_GALLERY]]);
    
    if (!empty($aCategory->id)) {
        $aCategoryImages = get_rows('content', ['parent_id' => $aCategory->id, 'module_id' => MODULES[MODULE_GALLERY]]);
        ?>
        <div class="container mt-5 mb-5">
            <!-- Back Button Only -->
            <div class="row mb-4">
                <div class="col-12">
                    <a href="<?php echo base_url('gallery'); ?>" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Back to Gallery
                    </a>
                </div>
            </div>

            <!-- Category Images Grid Only -->
            <?php if (!empty($aCategoryImages)) { ?>
                <div class="row">
                    <?php foreach ($aCategoryImages as $image) { 
                        if (empty($image->image)) continue; // Skip if no image
                        $imageUrl = mediaUrl($image->image, 'content');
                    ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="gallery-item position-relative">
                                <a href="<?php echo $imageUrl; ?>" data-lightbox="gallery-<?php echo $aCategory->id; ?>" data-title="<?php echo htmlspecialchars($image->title); ?>">
                                    <img src="<?php echo $imageUrl; ?>" 
                                         class="img-fluid rounded shadow-sm" 
                                         alt="<?php echo htmlspecialchars($image->title); ?>"
                                         style="width: 100%; height: 250px; object-fit: cover; cursor: pointer; transition: transform 0.3s ease;"
                                         onmouseover="this.style.transform='scale(1.05)'"
                                         onmouseout="this.style.transform='scale(1)'">
                                </a>
                                <?php if (!empty($image->title)) { ?>
                                    <div class="gallery-caption p-2 bg-white rounded-bottom">
                                        <small class="text-muted"><?php echo htmlspecialchars($image->title); ?></small>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="text-center py-5">
                    <i class="fa fa-image fa-4x text-muted mb-3"></i>
                    <p class="text-muted">No images in this category yet.</p>
                </div>
            <?php } ?>
        </div>
        <?php
    } else {
        // Category not found, redirect to gallery
        redirect(base_url('gallery'));
    }
} else {
    // Gallery Categories Grid Page
    if (!empty($aGallery)) {
    ?>
        <div class="container mt-5 mb-5">
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <h3 class="mb-3">Our Gallery</h3>
                    <p class="text-muted">Browse through our collection of images</p>
                </div>
            </div>

            <div class="row">
                <?php
                foreach ($aGallery as $row) {
                    $url = base_url('gallery?category=' . $row->slug);
                    $imageCount = get_count('content', ['parent_id' => $row->id, 'module_id' => MODULES[MODULE_GALLERY]]);
                ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card gallery-category-card h-100 shadow-sm" style="border: none; border-radius: 12px; overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease;" 
                             onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)'"
                             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.08)'">
                            <a href="<?php echo $url; ?>" style="text-decoration: none; color: inherit;">
                                <div class="position-relative" style="height: 250px; overflow: hidden;">
                                    <?php 
                                    if (!empty($row->image)) {
                                        $categoryImage = mediaUrl($row->image, 'content');
                                        echo '<img src="' . $categoryImage . '" class="img-fluid" alt="' . htmlspecialchars($row->title) . '" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;"/>';
                                    } else {
                                        echo '<div class="bg-gradient-primary d-flex align-items-center justify-content-center h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                            <i class="fa fa-image fa-4x text-white"></i>
                                        </div>';
                                    }
                                    ?>
                                    <div class="position-absolute top-0 end-0 m-3">
                                        <span class="badge bg-white text-dark" style="font-size: 0.9rem; padding: 0.5rem 0.75rem;">
                                            <i class="fa fa-images"></i> <?php echo $imageCount; ?>
                                        </span>
                                    </div>
                                    <div class="position-absolute bottom-0 start-0 end-0 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
                                        <h5 class="text-white mb-0"><?php echo htmlspecialchars($row->title); ?></h5>
                                    </div>
                                </div>
                                <div class="card-body p-3">
                                    <?php if (!empty($row->long_content)) { ?>
                                        <p class="card-text text-muted small mb-2" style="display: -webkit-box; -webkit-line-clamp: 2; line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                            <?php echo htmlspecialchars($row->long_content); ?>
                                        </p>
                                    <?php } ?>
                                    <div class="d-flex align-items-center">
                                        <span class="text-primary" style="font-weight: 500;">View Gallery <i class="fa fa-arrow-right ms-1"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php
    } else {
    ?>
        <div class="container mt-5 mb-5">
            <div class="text-center py-5">
                <i class="fa fa-image fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No Gallery Categories Available</h4>
                <p class="text-muted">Gallery categories will appear here once they are added.</p>
            </div>
        </div>
    <?php
    }
}
?>

<?php require_once('footer.php') ?>
