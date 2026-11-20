<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<!-- Page Banner -->
<section class="gis-page-banner" style="background-image: linear-gradient(135deg, rgba(5,38,78,0.92) 0%, rgba(3,26,54,0.88) 100%), url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="gis-banner-content" data-aos="fade-up">
            <span class="gis-banner-badge">From The Desk Of</span>
            <h1>Principal's Message</h1>
            <p>A vision for excellence in education</p>
        </div>
    </div>
</section>

<!-- Principal Message Content -->
<section class="gis-principal-section">
    <div class="container">
        <?php
        // Prepare CMS content - strip all HTML boilerplate
        $cmsContent = '';
        $cmsShortContent = '';
        $cmsRemainingContent = '';
        $hasMoreContent = false;
        if (isset($cms) && !empty($cms->page_content)) {
            $cmsContent = $cms->page_content;
            $cmsContent = preg_replace('/<\?xml[^?]*\?>/i', '', $cmsContent);
            $cmsContent = preg_replace('/<!DOCTYPE[^>]*>/i', '', $cmsContent);
            $cmsContent = preg_replace('/<html[^>]*>/i', '', $cmsContent);
            $cmsContent = preg_replace('/<\/html>/i', '', $cmsContent);
            $cmsContent = preg_replace('/<head[^>]*>.*?<\/head>/is', '', $cmsContent);
            $cmsContent = preg_replace('/<meta[^>]*>/i', '', $cmsContent);
            $cmsContent = preg_replace('/<title[^>]*>.*?<\/title>/is', '', $cmsContent);
            $cmsContent = preg_replace('/<body[^>]*>/i', '', $cmsContent);
            $cmsContent = preg_replace('/<\/body>/i', '', $cmsContent);
            $cmsContent = preg_replace('/&lt;meta[^&]*&gt;/', '', $cmsContent);
            $cmsContent = preg_replace('/&lt;\?xml[^&]*\?&gt;/', '', $cmsContent);
            $cmsContent = preg_replace('/&lt;!DOCTYPE[^&]*&gt;/', '', $cmsContent);
            $cmsContent = preg_replace('/&lt;html[^&]*&gt;/', '', $cmsContent);
            $cmsContent = preg_replace('/&lt;\/html&gt;/', '', $cmsContent);
            $cmsContent = preg_replace('/&lt;head[^&]*&gt;.*?&lt;\/head&gt;/is', '', $cmsContent);
            $cmsContent = preg_replace('/&lt;title[^&]*&gt;.*?&lt;\/title&gt;/is', '', $cmsContent);
            $cmsContent = preg_replace('/&lt;body[^&]*&gt;/', '', $cmsContent);
            $cmsContent = preg_replace('/&lt;\/body&gt;/', '', $cmsContent);
            $cmsContent = trim($cmsContent);

            // Remove "Principal's Message" heading from CMS content
            $cmsContent = preg_replace('/<h[1-6][^>]*>\s*Principal\'?s?\s*Message\s*<\/h[1-6]>/i', '', $cmsContent);
            $cmsContent = preg_replace('/<h[1-6][^>]*>\s*Principal\'?s?\s*Message\s*<br\s*\/?>\s*<\/h[1-6]>/i', '', $cmsContent);
            $cmsContent = trim($cmsContent);

            // Split content at paragraph boundaries (~100 words)
            $paragraphs = preg_split('/<\/p>\s*/i', $cmsContent);
            $totalWords = 0;
            $splitIndex = -1;
            foreach ($paragraphs as $idx => $para) {
                $paraText = strip_tags($para);
                $paraWords = str_word_count($paraText);
                $totalWords += $paraWords;
                if ($totalWords >= 100 && $splitIndex === -1) {
                    $splitIndex = $idx;
                }
            }

            if ($splitIndex > 0 && $splitIndex < count($paragraphs) - 1) {
                $hasMoreContent = true;
                $shortParts = array_slice($paragraphs, 0, $splitIndex + 1);
                $remainingParts = array_slice($paragraphs, $splitIndex + 1);
                $cmsShortContent = implode('</p>', $shortParts) . '</p>';
                $cmsRemainingContent = implode('</p>', $remainingParts);
                if (!empty($remainingParts)) {
                    $cmsRemainingContent .= '</p>';
                }
            } else {
                $cmsShortContent = $cmsContent;
            }
        }

        // Get principal name from contact table
        $principalName = '';
        $designation = 'principal';
        $aContact = get_rows('contact', ['designation' => $designation]);
        $principalRow = !empty($aContact) ? $aContact[0] : null;
        if ($principalRow) {
            $principalName = $principalRow->name;
        }

        // Get image - prioritize CMS image, fallback to contact table
        $photoSrc = '';
        if (isset($cms) && !empty($cms->image)) {
            $cmsImagePath = config_item('media_path') . DIRECTORY_SEPARATOR . 'content' . DIRECTORY_SEPARATOR . $cms->image;
            if (file_exists($cmsImagePath)) {
                $photoSrc = config_item('media_url') . 'content/' . $cms->image;
            }
        }
        if (empty($photoSrc) && $principalRow && !empty($principalRow->photo)) {
            $contactPhotoPath = config_item('media_path') . DIRECTORY_SEPARATOR . 'contact' . DIRECTORY_SEPARATOR . $principalRow->photo;
            if (file_exists($contactPhotoPath)) {
                $photoSrc = config_item('media_url') . 'contact/' . $principalRow->photo;
            }
        }
        if (empty($photoSrc)) {
            $photoSrc = config_item('media_url') . 'default/no-image.jpg';
        }
        ?>

        <?php if (!empty($cmsContent) || !empty($photoSrc)) { ?>
        <div class="row g-5 align-items-start">
            <!-- Principal Photo Column -->
            <div class="col-lg-4" data-aos="fade-right">
                <div class="gis-principal-photo-card">
                    <div class="gis-photo-frame">
                        <img src="<?php echo $photoSrc; ?>" alt="Principal" />
                    </div>
                    <?php if (!empty($principalName)) { ?>
                    <div class="gis-principal-identity">
                        <h4><?php echo $principalName; ?></h4>
                        <span><?php echo CONSTACT_DESIGNATION_LIST[$designation] ?? 'Principal'; ?></span>
                    </div>
                    <?php } ?>
                    <div class="gis-photo-decoration"></div>
                </div>
            </div>

            <!-- Message Content Column -->
            <div class="col-lg-8" data-aos="fade-left">
                <div class="gis-principal-message-card">
                    <div class="gis-message-quote">
                        <i class="fa fa-quote-left"></i>
                    </div>
                    <div class="gis-message-content" id="principalContent">
                        <?php if (!empty($cmsShortContent)) { ?>
                            <?php echo $cmsShortContent; ?>
                            <span id="principalRemaining" style="display:none;"><?php echo $cmsRemainingContent; ?></span>
                        <?php } ?>
                    </div>
                    <?php if ($hasMoreContent) { ?>
                    <div class="gis-message-actions">
                        <button type="button" id="seeMoreBtn" onclick="toggleContent()">
                            <span id="seeMoreText">Read More</span>
                            <i class="fa fa-chevron-down" id="seeMoreIcon"></i>
                        </button>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php } else { ?>
        <div class="row">
            <div class="col-md-12 text-center py-5">
                <div class="gis-coming-soon">
                    <i class="fa fa-hourglass-half"></i>
                    <h4>Content coming soon...</h4>
                </div>
            </div>
        </div>
        <?php } ?>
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

/* ===== PRINCIPAL SECTION ===== */
.gis-principal-section {
    padding: 80px 0;
    background: linear-gradient(180deg, #f8f9fa 0%, #fff 100%);
}

/* Photo Card */
.gis-principal-photo-card {
    position: sticky;
    top: 100px;
    text-align: center;
}

.gis-photo-frame {
    position: relative;
    display: inline-block;
    padding: 8px;
    background: linear-gradient(135deg, #E4C01F 0%, #05264E 100%);
    border-radius: 20px;
    box-shadow: 0 12px 40px rgba(5,38,78,0.2);
}

.gis-photo-frame img {
    width: 100%;
    max-width: 280px;
    height: auto;
    border-radius: 14px;
    object-fit: cover;
    display: block;
}

.gis-principal-identity {
    margin-top: 22px;
    padding: 18px;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(5,38,78,0.08);
    border: 1px solid rgba(228,192,31,0.2);
}

.gis-principal-identity h4 {
    font-size: 18px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 5px 0;
}

.gis-principal-identity span {
    font-size: 12px;
    font-weight: 600;
    color: #E4C01F;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    background: rgba(228,192,31,0.1);
    padding: 4px 14px;
    border-radius: 20px;
}

.gis-photo-decoration {
    position: absolute;
    top: 15px;
    right: -15px;
    width: 100%;
    height: 100%;
    border: 3px solid rgba(228,192,31,0.3);
    border-radius: 20px;
    z-index: -1;
    max-width: 280px;
    margin: 0 auto;
}

/* Message Card */
.gis-principal-message-card {
    background: #fff;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(5,38,78,0.08);
    border: 1px solid rgba(5,38,78,0.06);
    position: relative;
    overflow: hidden;
}

.gis-principal-message-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 5px;
    height: 100%;
    background: linear-gradient(180deg, #E4C01F 0%, #05264E 100%);
}

.gis-message-quote {
    position: absolute;
    top: 20px;
    right: 25px;
    font-size: 50px;
    color: rgba(228,192,31,0.12);
    line-height: 1;
}

.gis-message-content {
    position: relative;
    z-index: 2;
    font-size: 15px;
    line-height: 1.9;
    color: #444;
}

.gis-message-content p {
    margin-bottom: 16px;
    text-align: justify;
}

.gis-message-content p:last-child {
    margin-bottom: 0;
}

.gis-message-content h1,
.gis-message-content h2,
.gis-message-content h3,
.gis-message-content h4,
.gis-message-content h5,
.gis-message-content h6 {
    color: #05264E;
    font-weight: 700;
    margin-top: 20px;
    margin-bottom: 10px;
}

.gis-message-content h3 { font-size: 1.2rem; }

.gis-message-content ul,
.gis-message-content ol {
    padding-left: 25px;
    margin-bottom: 16px;
}

.gis-message-content li { margin-bottom: 6px; }

.gis-message-content a {
    color: #05264E;
    text-decoration: underline;
    font-weight: 500;
}

.gis-message-content a:hover { color: #E4C01F; }

.gis-message-content img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    margin: 15px 0;
}

.gis-message-content strong,
.gis-message-content b {
    color: #05264E;
}

.gis-message-content blockquote {
    border-left: 3px solid #E4C01F;
    padding: 10px 20px;
    margin: 15px 0;
    background: #f9f9f9;
    border-radius: 0 8px 8px 0;
    font-style: italic;
    color: #555;
}

/* See More Button */
.gis-message-actions {
    text-align: center;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #f0f0f0;
}

#seeMoreBtn {
    background: linear-gradient(135deg, #05264E, #0a3a6b);
    color: #fff;
    border: none;
    border-radius: 30px;
    padding: 12px 32px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(5,38,78,0.25);
    letter-spacing: 0.5px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

#seeMoreBtn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(5,38,78,0.35);
    color: #E4C01F;
}

#seeMoreIcon {
    font-size: 12px;
    transition: transform 0.3s ease;
}

/* Coming Soon */
.gis-coming-soon {
    text-align: center;
    padding: 60px 20px;
}

.gis-coming-soon i {
    font-size: 50px;
    color: #E4C01F;
    margin-bottom: 20px;
}

.gis-coming-soon h4 {
    color: #999;
    font-weight: 500;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 991px) {
    .gis-principal-photo-card {
        position: static;
    }
}

@media (max-width: 768px) {
    .gis-page-banner { padding: 70px 0 60px; }
    .gis-page-banner h1 { font-size: 30px; }
    .gis-principal-section { padding: 50px 0; }
    .gis-principal-message-card { padding: 25px 20px; }
    .gis-photo-frame img { max-width: 220px; }
}
</style>

<script>
function toggleContent() {
    var remaining = document.getElementById('principalRemaining');
    var btnText = document.getElementById('seeMoreText');
    var icon = document.getElementById('seeMoreIcon');
    if (remaining.style.display === 'none') {
        remaining.style.display = 'inline';
        btnText.textContent = 'Read Less';
        if (icon) icon.className = 'fa fa-chevron-up';
    } else {
        remaining.style.display = 'none';
        btnText.textContent = 'Read More';
        if (icon) icon.className = 'fa fa-chevron-down';
        document.getElementById('principalContent').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}
</script>

<?php require_once('footer.php') ?>
