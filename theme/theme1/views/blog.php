<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<?php
// $aBlogCategory = the current category being viewed (null = all)
// $aBlogPosts = array of blog posts
// $aBlogs = all blog categories (from loadCommonData)
// Build category lookup for badges
$aCatLookup = [];
if (!empty($aBlogs)) { foreach ($aBlogs as $c) { $aCatLookup[$c->id] = $c->title; } }
?>

<!-- Page Banner -->
<section class="gis-blog-banner" data-aos="fade-up">
    <div class="container">
        <div class="gis-blog-banner-inner">
            <span class="gis-blog-banner-badge">Blogs</span>
            <h1><?php echo !empty($aBlogCategory->title) ? $aBlogCategory->title : 'Blog'; ?></h1>
            <p><?php echo !empty($aBlogCategory->short_content) ? $aBlogCategory->short_content : 'Latest articles and updates'; ?></p>
        </div>
    </div>
</section>

<!-- Category Tabs -->
<section class="gis-blog-tabs-section">
    <div class="container">
        <div class="gis-blog-tabs" data-aos="fade-up">
            <a href="<?php echo base_url('blog'); ?>" class="gis-blog-tab <?php echo empty($aBlogCategory) ? 'active' : ''; ?>">
                <i class="fa fa-th-large"></i> All
            </a>
            <?php if (!empty($aBlogs)) { foreach ($aBlogs as $cat) { ?>
            <a href="<?php echo base_url('blog?category=' . $cat->slug); ?>" class="gis-blog-tab <?php echo (!empty($aBlogCategory->id) && $aBlogCategory->id == $cat->id) ? 'active' : ''; ?>">
                <?php echo $cat->title; ?>
            </a>
            <?php } } ?>
        </div>
    </div>
</section>

<!-- Blog Posts Listing -->
<section class="gis-blog-list-section">
    <div class="container">
        <?php if (!empty($aBlogPosts)) { ?>
        <div class="row g-4">
            <?php foreach ($aBlogPosts as $post) { ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <a href="<?php echo base_url('blog-detail?id=' . $post->id); ?>" class="gis-blog-card">
                    <div class="gis-blog-card-img">
                        <?php if (!empty($post->image)) { ?>
                        <img src="<?php echo (strpos($post->image, 'http') === 0) ? $post->image : mediaUrl($post->image, 'content'); ?>" alt="<?php echo $post->title; ?>" loading="lazy">
                        <?php } else { ?>
                        <div class="gis-blog-card-img-empty"><i class="fa fa-newspaper-o"></i></div>
                        <?php } ?>
                        <?php if (!empty($post->date)) { ?>
                        <span class="gis-blog-card-date"><?php echo date('d M Y', strtotime($post->date)); ?></span>
                        <?php } ?>
                    </div>
                    <div class="gis-blog-card-body">
                        <?php if (empty($aBlogCategory) && !empty($post->parent_id) && isset($aCatLookup[$post->parent_id])) { ?>
                        <span class="gis-blog-card-cat"><?php echo $aCatLookup[$post->parent_id]; ?></span>
                        <?php } ?>
                        <h3 class="gis-blog-card-title"><?php echo $post->title; ?></h3>
                        <p class="gis-blog-card-excerpt"><?php echo $post->short_content; ?></p>
                        <span class="gis-blog-card-read">Read More <i class="fa fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>
            <?php } ?>
        </div>
        <?php } else { ?>
        <div class="gis-blog-empty">
            <i class="fa fa-pencil-square-o"></i>
            <h3>No blog posts yet</h3>
            <p>Articles will appear here once published by the school.</p>
        </div>
        <?php } ?>
    </div>
</section>

<!-- Back -->
<section class="gis-blog-back-section">
    <div class="container text-center">
        <a href="<?php echo base_url(); ?>" class="gis-blog-back-link">
            <i class="fa fa-arrow-left"></i> Back to Home
        </a>
    </div>
</section>

<style>
.gis-blog-banner { background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%); padding: 80px 0 60px; text-align: center; position: relative; overflow: hidden; }
.gis-blog-banner::before { content: ''; position: absolute; width: 400px; height: 400px; border-radius: 50%; background: rgba(228,192,31,0.04); top: -200px; right: -100px; }
.gis-blog-banner-inner { position: relative; z-index: 2; }
.gis-blog-banner-badge { display: inline-block; background: rgba(228,192,31,0.15); border: 1px solid rgba(228,192,31,0.3); color: #E4C01F; padding: 7px 20px; border-radius: 25px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 16px; }
.gis-blog-banner h1 { font-size: 36px; font-weight: 800; color: #fff; margin: 0 0 10px 0; }
.gis-blog-banner p { font-size: 16px; color: rgba(255,255,255,0.65); margin: 0 auto; max-width: 550px; }

/* Tabs */
.gis-blog-tabs-section { padding: 30px 0; background: #fff; border-bottom: 1px solid #eee; position: sticky; top: 60px; z-index: 50; }
.gis-blog-tabs { display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; }
.gis-blog-tab { padding: 10px 22px; border-radius: 25px; font-size: 13px; font-weight: 600; color: #555; text-decoration: none !important; background: #f0f4f8; transition: all 0.3s ease; border: 2px solid transparent; }
.gis-blog-tab:hover { background: #e8edf3; color: #05264E; }
.gis-blog-tab.active { background: #05264E; color: #E4C01F; border-color: #05264E; }

/* Cards */
.gis-blog-list-section { padding: 60px 0; background: #f8f6f0; }
.gis-blog-card { display: block; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 6px 25px rgba(5,38,78,0.07); text-decoration: none !important; transition: all 0.3s ease; height: 100%; }
.gis-blog-card:hover { transform: translateY(-6px); box-shadow: 0 14px 45px rgba(5,38,78,0.14); }
.gis-blog-card-img { position: relative; height: 200px; overflow: hidden; }
.gis-blog-card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
.gis-blog-card:hover .gis-blog-card-img img { transform: scale(1.05); }
.gis-blog-card-img-empty { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #e8edf3, #f0f4f8); color: #aaa; }
.gis-blog-card-img-empty i { font-size: 42px; }
.gis-blog-card-date { position: absolute; top: 14px; left: 14px; background: rgba(5,38,78,0.85); color: #fff; padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.gis-blog-card-body { padding: 22px; }
.gis-blog-card-cat { display: inline-block; background: #fef9e7; color: #b8860b; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 12px; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
.gis-blog-card-title { font-size: 16px; font-weight: 700; color: #05264E; margin: 0 0 10px 0; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.gis-blog-card-excerpt { font-size: 13px; color: #666; line-height: 1.6; margin: 0 0 14px 0; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.gis-blog-card-read { font-size: 12px; font-weight: 700; color: #E4C01F; display: inline-flex; align-items: center; gap: 6px; }
.gis-blog-card-read i { font-size: 10px; transition: transform 0.3s ease; }
.gis-blog-card:hover .gis-blog-card-read i { transform: translateX(4px); }

/* Empty */
.gis-blog-empty { text-align: center; padding: 80px 20px; }
.gis-blog-empty i { font-size: 60px; color: #ddd; margin-bottom: 20px; }
.gis-blog-empty h3 { font-size: 22px; color: #05264E; margin-bottom: 10px; }
.gis-blog-empty p { color: #888; font-size: 14px; }

/* Back */
.gis-blog-back-section { padding: 40px 0 70px; background: #fff; }
.gis-blog-back-link { display: inline-flex; align-items: center; gap: 10px; color: #05264E; font-weight: 600; font-size: 14px; text-decoration: none !important; padding: 12px 28px; border: 2px solid #05264E; border-radius: 30px; transition: all 0.3s ease; }
.gis-blog-back-link:hover { background: #05264E; color: #E4C01F; }

@media (max-width: 768px) {
    .gis-blog-banner { padding: 60px 0 40px; }
    .gis-blog-banner h1 { font-size: 26px; }
    .gis-blog-tabs-section { top: auto; position: relative; }
    .gis-blog-tab { padding: 8px 16px; font-size: 12px; }
    .gis-blog-card-img { height: 170px; }
}
</style>

<?php require_once('footer.php') ?>
