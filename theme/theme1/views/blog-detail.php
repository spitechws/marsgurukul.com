<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<?php
// $aBlogPost = the individual blog post
// $aBlogTrending = trending/recent posts from all categories (from controller)
// Get category info
$ci = &get_instance();
$aCategory = null;
if (!empty($aBlogPost->parent_id)) {
    $ci->db->where('id', (int) $aBlogPost->parent_id);
    $aCategory = $ci->db->get(tbl_prefix() . 'content')->row();
}

// Build category lookup for sidebar badges
$aCatNames = [];
if (!empty($aBlogs)) { foreach ($aBlogs as $c) { $aCatNames[$c->id] = $c->title; } }

// Use trending from controller, fallback to same-category if empty
$aSidebarPosts = !empty($aBlogTrending) ? $aBlogTrending : [];
?>

<!-- Page Banner -->
<section class="gis-bd-banner" data-aos="fade-up">
    <div class="container">
        <div class="gis-bd-banner-inner">
            <?php if (!empty($aCategory)) { ?>
            <a href="<?php echo base_url('blog?category=' . $aCategory->slug); ?>" class="gis-bd-category-badge"><i class="fa fa-folder-o"></i> <?php echo $aCategory->title; ?></a>
            <?php } ?>
            <h1><?php echo $aBlogPost->title; ?></h1>
            <?php if (!empty($aBlogPost->date)) { ?>
            <p class="gis-bd-meta"><i class="fa fa-calendar-o"></i> <?php echo date('d F, Y', strtotime($aBlogPost->date)); ?></p>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Blog Content -->
<section class="gis-bd-content-section">
    <div class="container">
        <div class="row g-4">
            <!-- Main Content -->
            <div class="col-lg-8" data-aos="fade-up">
                <article class="gis-bd-article">
                    <?php if (!empty($aBlogPost->image)) { ?>
                    <div class="gis-bd-hero-img">
                        <img src="<?php echo (strpos($aBlogPost->image, 'http') === 0) ? $aBlogPost->image : mediaUrl($aBlogPost->image, 'content'); ?>" alt="<?php echo $aBlogPost->title; ?>">
                    </div>
                    <?php } ?>
                    <div class="gis-bd-body">
                        <?php echo !empty($aBlogPost->long_content) ? $aBlogPost->long_content : '<p>' . $aBlogPost->short_content . '</p>'; ?>
                    </div>
                </article>


            </div>

            <!-- Sidebar -->
            <div class="col-lg-4" data-aos="fade-left">
                <div class="gis-bd-sidebar">
                    <!-- Trending / You Might Also Like -->
                    <div class="gis-bd-sidebar-box gis-bd-sidebar-header">
                        <h4><i class="fa fa-fire"></i> You Might Also Like</h4>
                    </div>
                    <?php if (!empty($aSidebarPosts)) { ?>
                    <?php foreach ($aSidebarPosts as $rel) { ?>
                    <a href="<?php echo base_url('blog-detail?id=' . $rel->id); ?>" class="gis-bd-related-card">
                        <?php if (!empty($rel->image)) { ?>
                        <img src="<?php echo (strpos($rel->image, 'http') === 0) ? $rel->image : mediaUrl($rel->image, 'content'); ?>" alt="<?php echo $rel->title; ?>">
                        <?php } else { ?>
                        <div class="gis-bd-related-noimg"><i class="fa fa-file-text-o"></i></div>
                        <?php } ?>
                        <div class="gis-bd-related-body">
                            <h5><?php echo $rel->title; ?></h5>
                            <div class="gis-bd-related-meta">
                                <?php if (!empty($rel->parent_id) && isset($aCatNames[$rel->parent_id])) { ?><span class="gis-bd-related-cat"><?php echo $aCatNames[$rel->parent_id]; ?></span><?php } ?>
                                <?php if (!empty($rel->date)) { ?><small><i class="fa fa-calendar-o"></i> <?php echo date('d M', strtotime($rel->date)); ?></small><?php } ?>
                            </div>
                        </div>
                    </a>
                    <?php } ?>
                    <?php } else { ?>
                    <div class="gis-bd-sidebar-box">
                        <p style="color:#888;font-size:13px;margin:0;">No other posts yet. Check back soon!</p>
                    </div>
                    <?php } ?>

                    <!-- All Categories -->
                    <div class="gis-bd-sidebar-box gis-bd-sidebar-header" style="margin-top:20px;">
                        <h4><i class="fa fa-folder-open-o"></i> Browse by Category</h4>
                    </div>
                    <div class="gis-bd-cat-list">
                        <a href="<?php echo base_url('blog'); ?>" class="gis-bd-cat-item">All Blogs</a>
                        <?php if (!empty($aBlogs)) { foreach ($aBlogs as $cat) { ?>
                        <a href="<?php echo base_url('blog?category=' . $cat->slug); ?>" class="gis-bd-cat-item <?php echo (!empty($aCategory) && $aCategory->id == $cat->id) ? 'active' : ''; ?>"><?php echo $cat->title; ?></a>
                        <?php } } ?>
                    </div>

                    <div style="margin-top:20px;">
                        <a href="<?php echo base_url('blog' . (!empty($aCategory) ? '?category=' . $aCategory->slug : '')); ?>" class="gis-bd-back-cat">
                            <i class="fa fa-list"></i> All Posts in <?php echo !empty($aCategory) ? $aCategory->title : 'Blog'; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Back -->
<section class="gis-bd-back-section">
    <div class="container text-center">
        <a href="<?php echo base_url(); ?>" class="gis-bd-back-link">
            <i class="fa fa-arrow-left"></i> Back to Home
        </a>
    </div>
</section>

<style>
.gis-bd-banner { background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%); padding: 80px 0 60px; text-align: center; }
.gis-bd-banner-inner { position: relative; z-index: 2; }
.gis-bd-category-badge { display: inline-block; background: rgba(228,192,31,0.15); border: 1px solid rgba(228,192,31,0.3); color: #E4C01F; padding: 6px 18px; border-radius: 25px; font-size: 12px; font-weight: 600; text-decoration: none !important; margin-bottom: 14px; transition: all 0.3s ease; }
.gis-bd-category-badge:hover { background: rgba(228,192,31,0.25); }
.gis-bd-banner h1 { font-size: 32px; font-weight: 800; color: #fff; margin: 0 0 10px 0; line-height: 1.3; }
.gis-bd-meta { font-size: 13px; color: rgba(255,255,255,0.6); margin: 0; }
.gis-bd-meta i { margin-right: 6px; color: #E4C01F; }

/* Content */
.gis-bd-content-section { padding: 60px 0; background: #fff; }
.gis-bd-article { background: #fff; }
.gis-bd-hero-img { border-radius: 16px; overflow: hidden; margin-bottom: 30px; box-shadow: 0 8px 30px rgba(5,38,78,0.1); }
.gis-bd-hero-img img { width: 100%; height: 400px; object-fit: cover; display: block; }
.gis-bd-body { font-size: 15px; color: #444; line-height: 2; }
.gis-bd-body h3, .gis-bd-body h4 { color: #05264E; font-weight: 700; margin: 24px 0 12px; }
.gis-bd-body p { margin-bottom: 16px; }
.gis-bd-body img { max-width: 100%; border-radius: 12px; margin: 16px 0; }
.gis-bd-body ul, .gis-bd-body ol { padding-left: 24px; margin: 12px 0; }
.gis-bd-body li { margin-bottom: 6px; }



/* Sidebar */
.gis-bd-sidebar { position: sticky; top: 80px; }
.gis-bd-sidebar-box { background: #f8f6f0; border-radius: 12px; padding: 18px; margin-bottom: 16px; }
.gis-bd-sidebar-box h4 { font-size: 15px; font-weight: 700; color: #05264E; margin: 0; }
.gis-bd-sidebar-header { background: #05264E; border-radius: 12px 12px 0 0; margin-bottom: 0; padding: 14px 18px; }
.gis-bd-sidebar-header h4 { color: #fff; font-size: 14px; }
.gis-bd-sidebar-header h4 i { color: #E4C01F; margin-right: 6px; }
.gis-bd-related-card { display: flex; gap: 12px; background: #f8f9fa; border-radius: 12px; padding: 12px; margin-bottom: 12px; text-decoration: none !important; transition: all 0.3s ease; border: 1px solid #eee; }
.gis-bd-related-card:hover { background: #f0f4f8; transform: translateX(4px); }
.gis-bd-related-card img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; flex-shrink: 0; }
.gis-bd-related-noimg { width: 60px; height: 60px; border-radius: 8px; background: #e8edf3; display: flex; align-items: center; justify-content: center; color: #aaa; flex-shrink: 0; }
.gis-bd-related-noimg i { font-size: 20px; }
.gis-bd-related-body h5 { font-size: 13px; font-weight: 600; color: #05264E; margin: 0 0 4px 0; line-height: 1.3; }
.gis-bd-related-body small { font-size: 11px; color: #999; }
.gis-bd-related-body small i { margin-right: 3px; }
.gis-bd-related-meta { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.gis-bd-related-cat { font-size: 10px; font-weight: 700; color: #b8860b; background: #fef9e7; padding: 2px 8px; border-radius: 8px; }
.gis-bd-back-cat { display: inline-flex; align-items: center; gap: 8px; color: #05264E; font-size: 13px; font-weight: 600; text-decoration: none !important; padding: 10px 18px; background: #f0f4f8; border-radius: 8px; transition: all 0.3s ease; }
.gis-bd-back-cat:hover { background: #05264E; color: #E4C01F; }
.gis-bd-cat-list { background: #f8f9fa; border: 1px solid #eee; border-top: none; border-radius: 0 0 12px 12px; padding: 8px 0; margin-bottom: 16px; }
.gis-bd-cat-item { display: block; padding: 9px 18px; font-size: 13px; font-weight: 500; color: #444; text-decoration: none !important; transition: all 0.2s ease; border-left: 3px solid transparent; }
.gis-bd-cat-item:hover { background: #eef2f7; color: #05264E; border-left-color: #E4C01F; padding-left: 22px; }
.gis-bd-cat-item.active { color: #05264E; font-weight: 700; background: #e8edf3; border-left-color: #05264E; }

/* Back */
.gis-bd-back-section { padding: 40px 0 70px; background: #f8f6f0; }
.gis-bd-back-link { display: inline-flex; align-items: center; gap: 10px; color: #05264E; font-weight: 600; font-size: 14px; text-decoration: none !important; padding: 12px 28px; border: 2px solid #05264E; border-radius: 30px; transition: all 0.3s ease; }
.gis-bd-back-link:hover { background: #05264E; color: #E4C01F; }

@media (max-width: 991px) {
    .gis-bd-sidebar { position: relative; top: 0; margin-top: 40px; }
    .gis-bd-hero-img img { height: 280px; }
}
@media (max-width: 768px) {
    .gis-bd-banner { padding: 60px 0 40px; }
    .gis-bd-banner h1 { font-size: 24px; }
    .gis-bd-content-section { padding: 40px 0; }
    .gis-bd-hero-img img { height: 220px; }

}
</style>



<?php require_once('footer.php') ?>
