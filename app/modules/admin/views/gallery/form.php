<div class="admin-page">
    <?php
    $edit_id = 0;
    if (isset($aContentInfo->id)) {
        $edit_id = $aContentInfo->id;
    }
    ?>
    <style>
    /* Gallery form: slug preview + subtle polish */
    .slug-preview {
        margin-top: 6px;
        font-size: 12px;
        color: #666;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .slug-preview code {
        background: #f0f2f5;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 12px;
        color: #c2185b;
        word-break: break-all;
    }
    .form-card-body .form-field:last-of-type { margin-bottom: 8px; }
    .field-hint {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: #777;
        margin-top: 6px;
    }
    .field-hint i { color: #E4C01F; }
    </style>

    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-picture-o"></i> <?php echo $title; ?> : <?php echo $edit_id ? 'Edit' : 'Add'; ?></h2>
            <p class="page-subtitle">Add or edit gallery categories</p>
        </div>
        <a href="<?php echo $moduleUrl ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

    <?php
    $attribute = array("id" => "form1", "method" => "post", "enctype" => "multipart/form-data");
    echo form_open('', $attribute);
    echo form_hidden('id', $edit_id);
    ?>

    <?php showMessage(); ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-camera"></i> Category Photo
        </div>
        <div class="form-card-body">
            <div class="form-row-center">
                <div class="upload-section">
                    <div class="photo-upload-box">
                        <?php formImage('image', $aContentInfo, 'content'); ?>
                    </div>
                    <p class="field-hint"><i class="fa fa-info-circle"></i> Click the image to upload. Recommended: square, max 2 MB (JPG/PNG).</p>
                </div>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-pencil"></i> Category Details
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Category Name <span class="required">*</span></label>
                <?php
                $extra = ["validate" => "Required", "class" => "form-input", "placeholder" => "e.g., Annual Day, Sports Meet, Campus Life", "id" => "title"];
                $title_val = formValue('title', $aContentInfo);
                echo form_input('title', $title_val, $extra);
                formError('title');
                ?>
                <div class="slug-preview">
                    <span>URL slug:</span>
                    <code id="slugPreview"><?php
                        // mirror slug() helper for initial render
                        $initial = $title_val !== '' ? strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $title_val)) : '';
                        echo $initial !== '' ? $initial : '(auto-generated from name)';
                    ?></code>
                </div>
            </div>

            <div class="form-field">
                <label class="form-label">Description</label>
                <?php
                $extra = ["class" => "form-input form-textarea", "rows" => "4", "placeholder" => "Optional short description about this gallery category..."];
                $value = formValue('long_content', $aContentInfo);
                echo form_textarea('long_content', $value, $extra);
                formError('long_content');
                ?>
                <p class="field-hint"><i class="fa fa-lightbulb-o"></i> Shown on the public gallery page under the category title.</p>
            </div>

            <div class="form-actions" style="justify-content: flex-end;">
                <?php formButton(BUTTON_SAVE); ?>
                <?php formButton(BUTTON_CANCEL); ?>
            </div>
        </div>
    </div>

    <?php echo form_close(); ?>
</div>

<script>
(function () {
    var titleEl = document.getElementById('title');
    var slugEl = document.getElementById('slugPreview');
    if (!titleEl || !slugEl) return;
    function slugify(s) {
        return s.toLowerCase().replace(/[^A-Za-z0-9-]+/g, '-').replace(/-+/g, '-').replace(/^-|-$/g, '');
    }
    function update() {
        var s = slugify(titleEl.value || '');
        slugEl.textContent = s !== '' ? s : '(auto-generated from name)';
    }
    titleEl.addEventListener('input', update);
    update();
})();
</script>
