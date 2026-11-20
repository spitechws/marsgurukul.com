<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-pencil-square-o"></i> <?php echo $title; ?> : Manage</h2>
            <p class="page-subtitle">Add or edit blog post details</p>
        </div>
        <a href="<?php echo $moduleUrl ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

    <?php
    $edit_id = 0;
    if (isset($aContentInfo->id)) {
        $edit_id = $aContentInfo->id;
    }
    formOpen('form1', ['id' => $edit_id]);
    showMessage();
    ?>

    <style>
    /* Blog form refinements */
    .blog-slug-preview { margin-top: 6px; font-size: 12px; color: #666; }
    .blog-slug-preview code { background: #f0f2f5; padding: 3px 8px; color: #c2185b; border-radius: 4px; }
    .blog-field-hint { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #777; margin-top: 6px; }
    .blog-field-hint i { color: #05264E; }
    </style>

    <!-- Card 1: Featured Photo -->
    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-picture-o"></i> Featured Photo
        </div>
        <div class="form-card-body">
            <div class="form-row-center">
                <div class="upload-section">
                    <label class="form-label">Cover Image</label>
                    <div class="photo-upload-box">
                        <?php
                        $field = 'image';
                        formImage($field, $aContentInfo, 'content');
                        ?>
                    </div>
                    <div class="blog-field-hint">
                        <i class="fa fa-info-circle"></i>
                        Recommended: landscape image, at least 1200&times;675 px (16:9).
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Post Details -->
    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-align-left"></i> Post Details
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Title <span class="required">*</span></label>
                <?php
                $field = 'title';
                $extra = ["validate" => "Required", "class" => "form-input", "placeholder" => "Enter blog post title", "id" => "blog_title"];
                $title_val = formValue($field, $aContentInfo);
                echo form_input($field, $title_val, $extra);
                formError($field);
                ?>
                <div class="blog-slug-preview">
                    URL slug: <code id="slugPreview"><?php echo $title_val ? slug($title_val) : 'your-post-title'; ?></code>
                </div>
            </div>

            <div class="form-field">
                <label class="form-label">Short Description <span class="required">*</span></label>
                <?php
                $field = 'short_content';
                $extra = ["validate" => "Required", "class" => "form-input form-textarea", "placeholder" => "A brief summary shown on the blog listing (1-2 sentences)", "rows" => "3"];
                $value = formValue($field, $aContentInfo);
                echo form_textarea($field, $value, $extra);
                formError($field);
                ?>
                <div class="blog-field-hint">
                    <i class="fa fa-list"></i>
                    This appears as the preview/excerpt on the blog list page.
                </div>
            </div>

            <div class="form-field">
                <label class="form-label">Full Description <span class="required">*</span></label>
                <?php
                $field = 'long_content';
                $extra = ["validate" => "Required", "class" => "form-input form-textarea"];
                $value = formValue($field, $aContentInfo);
                echo form_textarea($field, $value, $extra);
                formError($field);
                full_ckeditor('long_content');
                ?>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <?php formButton(BUTTON_SAVE) ?>
        &nbsp;&nbsp;&nbsp;
        <?php formButton(BUTTON_CANCEL) ?>
    </div>

    <?php formClose(); ?>

    <script>
    // Live slug preview that mirrors the PHP slug() helper
    (function () {
        var titleInput = document.getElementById('blog_title');
        var slugEl = document.getElementById('slugPreview');
        if (!titleInput || !slugEl) return;
        function slugify(s) {
            return s.toLowerCase()
                .replace(/[^A-Za-z0-9-]+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');
        }
        titleInput.addEventListener('input', function () {
            slugEl.textContent = slugify(this.value) || 'your-post-title';
        });
    })();
    </script>
</div>
