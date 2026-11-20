<div class="admin-page">
    <style>
    /* Gallery category images page */
    .gal-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,.15);
        color: #fff;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 10px;
    }
    .upload-tabs {
        display: flex;
        gap: 4px;
        border-bottom: 1px solid #e6e9ef;
        margin-bottom: 18px;
    }
    .upload-tab {
        padding: 9px 18px;
        background: transparent;
        border: none;
        border-bottom: 2px solid transparent;
        font-size: 13px;
        font-weight: 600;
        color: #666;
        cursor: pointer;
        margin-bottom: -1px;
    }
    .upload-tab:hover { color: #05264E; }
    .upload-tab.active {
        color: #05264E;
        border-bottom-color: #E4C01F;
    }
    .upload-panel { display: none; }
    .upload-panel.active { display: block; }
    .upload-row {
        display: flex;
        gap: 14px;
        align-items: end;
        flex-wrap: wrap;
    }
    .upload-row > .grow { flex: 1 1 260px; min-width: 220px; }
    .upload-row .btn-save {
        background: linear-gradient(135deg, #05264E, #0a3a6b);
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }
    .upload-row .btn-save:hover {
        background: linear-gradient(135deg, #E4C01F, #f0d04a);
        color: #05264E;
    }
    .upload-row .btn-save i { margin-right: 6px; }

    /* Image grid */
    .img-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 16px;
        padding: 20px;
    }
    .img-card {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        background: #f5f7fa;
        box-shadow: 0 2px 8px rgba(5,38,78,.08);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .img-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(5,38,78,.15);
    }
    .img-card .img-frame {
        position: relative;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        background: #eef1f6;
        cursor: pointer;
        display: block;
    }
    .img-card .img-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .3s ease;
    }
    .img-card:hover .img-frame img { transform: scale(1.04); }
    .img-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0,0,0,.15) 0%, rgba(0,0,0,0) 40%, rgba(0,0,0,.55) 100%);
        opacity: 0;
        transition: opacity .18s ease;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding: 12px;
        gap: 8px;
    }
    .img-card:hover .img-overlay { opacity: 1; }
    .img-action {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #fff;
        font-size: 14px;
        text-decoration: none;
        transition: transform .1s ease;
    }
    .img-action:hover { transform: scale(1.08); color: #fff; }
    .img-action-view { background: rgba(255,255,255,.25); backdrop-filter: blur(4px); }
    .img-action-del  { background: #dc3545; }
    .img-caption {
        padding: 10px 12px;
        background: #fff;
        border-top: 1px solid #eef1f6;
        font-size: 13px;
        color: #333;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .img-empty {
        padding: 60px 20px;
        text-align: center;
        color: #888;
    }
    .img-empty i { font-size: 3rem; color: #d5dae2; display: block; margin-bottom: 12px; }
    .img-empty p { margin: 0; font-size: 14px; }
    </style>

    <div class="page-header">
        <div class="page-header-left">
            <h2>
                <i class="fa fa-picture-o"></i> Gallery: <?php echo isset($aCategoryInfo) ? htmlspecialchars($aCategoryInfo->title) : ''; ?>
                <span class="gal-count-badge" style="background:#E4C01F; color:#05264E;">
                    <i class="fa fa-camera"></i>
                    <span id="imgCount"><?php echo isset($aImages) && is_array($aImages) ? count($aImages) : 0; ?></span>
                </span>
            </h2>
            <p class="page-subtitle">Manage images in this gallery category</p>
        </div>
        <a href="<?php echo $moduleUrl; ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to Categories
        </a>
    </div>

    <?php showMessage(); ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-cloud-upload"></i> Upload Images
        </div>
        <div class="form-card-body">
            <div class="upload-tabs">
                <button type="button" class="upload-tab active" data-tab="multiple">
                    <i class="fa fa-th-large"></i> Multiple Images
                </button>
                <button type="button" class="upload-tab" data-tab="single">
                    <i class="fa fa-plus"></i> Single Image
                </button>
            </div>

            <div class="upload-panel active" data-panel="multiple">
                <?php
                $attribute = array("id" => "form_multiple", "method" => "post", "enctype" => "multipart/form-data");
                echo form_open('', $attribute);
                echo form_hidden('parent_id', isset($aCategoryInfo) ? $aCategoryInfo->id : 0);
                ?>
                <div class="upload-row">
                    <div class="grow">
                        <label class="form-label">Select Images</label>
                        <input type="file" name="images[]" id="multi_files" multiple accept="image/*" class="form-input" required>
                        <p class="hint-text"><i class="fa fa-info-circle"></i> <span id="multiHint">Hold Ctrl/Cmd to select multiple images at once.</span></p>
                    </div>
                    <div>
                        <button type="submit" name="submit_multiple" class="btn-save">
                            <i class="fa fa-upload"></i> Upload Multiple
                        </button>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>

            <div class="upload-panel" data-panel="single">
                <?php
                $attribute = array("id" => "form_single", "method" => "post", "enctype" => "multipart/form-data");
                echo form_open('', $attribute);
                echo form_hidden('parent_id', isset($aCategoryInfo) ? $aCategoryInfo->id : 0);
                ?>
                <div class="upload-row">
                    <div class="grow">
                        <label class="form-label">Image Title <span class="required">*</span></label>
                        <input type="text" name="title" class="form-input" placeholder="e.g., Annual Day 2026" required>
                    </div>
                    <div class="grow">
                        <label class="form-label">Select Image</label>
                        <input type="file" name="image" accept="image/*" class="form-input" required>
                    </div>
                    <div>
                        <button type="submit" name="submitform" class="btn-save">
                            <i class="fa fa-upload"></i> Upload
                        </button>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-card-header">
            <span><i class="fa fa-picture-o"></i> Category Images</span>
        </div>
        <div class="table-card-body">
            <?php if (isset($aImages) && !empty($aImages) && is_array($aImages)) { ?>
                <div class="img-grid" id="images-grid">
                    <?php foreach ($aImages as $image) {
                        if (empty($image->image)) { continue; }
                        $imageUrl = mediaUrl($image->image, 'content');
                        $safeTitle = htmlspecialchars(isset($image->title) ? $image->title : '', ENT_QUOTES);
                        $caption = $safeTitle !== '' ? $safeTitle : 'Untitled';
                    ?>
                        <div class="img-card" id="image_<?php echo $image->id; ?>">
                            <a href="<?php echo $imageUrl; ?>" target="_blank" class="img-frame" title="Click to view full image">
                                <img src="<?php echo $imageUrl; ?>" alt="<?php echo $safeTitle; ?>" loading="lazy">
                                <div class="img-overlay">
                                    <span class="img-action img-action-view" title="View full"><i class="fa fa-search-plus"></i></span>
                                    <button type="button" class="img-action img-action-del" onclick="deleteImage(<?php echo $image->id; ?>)" title="Delete image">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </a>
                            <div class="img-caption" title="<?php echo $safeTitle; ?>"><?php echo $caption; ?></div>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="img-empty">
                    <i class="fa fa-picture-o"></i>
                    <p>No images in this category yet. Upload images using the form above.</p>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script type="text/javascript">
(function () {
    // Tab switching
    var tabs = document.querySelectorAll('.upload-tab');
    var panels = document.querySelectorAll('.upload-panel');
    tabs.forEach(function (t) {
        t.addEventListener('click', function () {
            var key = t.getAttribute('data-tab');
            tabs.forEach(function (x) { x.classList.remove('active'); });
            panels.forEach(function (p) { p.classList.remove('active'); });
            t.classList.add('active');
            var target = document.querySelector('.upload-panel[data-panel="' + key + '"]');
            if (target) target.classList.add('active');
        });
    });

    // Live count for multi-file selection
    var mf = document.getElementById('multi_files');
    var mh = document.getElementById('multiHint');
    if (mf && mh) {
        mf.addEventListener('change', function () {
            var n = mf.files ? mf.files.length : 0;
            mh.textContent = n > 0
                ? (n + ' file' + (n > 1 ? 's' : '') + ' selected. Ready to upload.')
                : 'Hold Ctrl/Cmd to select multiple images at once.';
        });
    }
})();

function deleteImage(img_id) {
    if (!confirm('Are you sure you want to delete this image?')) return;
    var csrf_token_name = '<?php echo $this->security->get_csrf_token_name() ?>';
    var csrf_value = '<?php echo $this->security->get_csrf_hash(); ?>';
    $.ajax({
        url: '<?php echo $moduleUrl; ?>delete_img/',
        type: 'POST',
        data: { rowId: img_id, csrf_token_name: csrf_value },
        success: function () {
            $('#image_' + img_id).fadeOut(250, function () {
                $(this).remove();
                var remaining = $('#images-grid > .img-card').length;
                var badge = document.getElementById('imgCount');
                if (badge) badge.textContent = remaining;
                if (remaining === 0) { location.reload(); }
            });
        },
        error: function () { alert('Error deleting image. Please try again.'); }
    });
}
</script>
