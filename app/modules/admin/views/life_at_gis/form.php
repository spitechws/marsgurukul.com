<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-heart"></i> <?php echo $title; ?> : Manage</h2>
            <p class="page-subtitle">Add or edit Life at GIS sections</p>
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

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-picture-o"></i> Cover Photo
        </div>
        <div class="form-card-body">
            <div class="form-row-center">
                <div class="upload-section">
                    <label class="form-label">Photo</label>
                    <div class="photo-upload-box">
                        <?php formImage('image', $aContentInfo, 'content'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-pencil"></i> Section Details
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Title <span class="required">*</span></label>
                <?php
                $field = 'title';
                $extra = ["validate" => "Required", "class" => "form-input", "placeholder" => "Enter section title"];
                echo form_input($field, formValue($field, $aContentInfo), $extra);
                formError($field);
                ?>
            </div>
            <div class="form-field">
                <label class="form-label">Parent Section</label>
                <?php
                $field = 'parent_id';
                $current_parent = formValue($field, $aContentInfo);
                $options = ['0' => '-- Top Level (No Parent) --'];
                if (!empty($aParents)) {
                    foreach ($aParents as $p) {
                        if ($edit_id > 0 && $p->id == $edit_id) continue;
                        $options[$p->id] = $p->title;
                    }
                }
                echo form_dropdown($field, $options, $current_parent !== '' ? (int)$current_parent : 0, ['class' => 'form-input form-select']);
                ?>
                <small style="color:#888;font-size:12px;margin-top:4px;display:block;">Select "Student Health" to create sub-items like MI Room, Water Filter, etc.</small>
            </div>
            <div class="form-field">
                <label class="form-label">Display Order</label>
                <?php
                $field = 'sort_order';
                $extra = ["class" => "form-input", "placeholder" => "0", "type" => "number", "style" => "width:120px;display:inline-block;"];
                $value = formValue($field, $aContentInfo);
                echo form_input($field, $value !== '' ? $value : '0', $extra);
                ?>
                <small style="color:#888;font-size:12px;margin-left:8px;">Lower number = appears first in menu</small>
            </div>
            <div class="form-field">
                <label class="form-label">Short Description <span class="required">*</span></label>
                <?php
                $field = 'short_content';
                $extra = ["validate" => "Required", "class" => "form-input form-textarea"];
                echo form_textarea($field, formValue($field, $aContentInfo), $extra);
                formError($field);
                ?>
            </div>
            <div class="form-field">
                <label class="form-label">Full Description</label>
                <?php
                $field = 'long_content';
                $extra = ["class" => "form-input form-textarea"];
                echo form_textarea($field, formValue($field, $aContentInfo), $extra);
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

    <?php if ($edit_id > 0) { ?>
    <!-- Media Gallery -->
    <div class="form-card" style="margin-top:25px;">
        <div class="form-card-header">
            <i class="fa fa-images"></i> Media Gallery
        </div>
        <div class="form-card-body">
            <?php if (!empty($aMediaList)) { ?>
            <div class="media-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;margin-bottom:20px;">
                <?php foreach ($aMediaList as $media) { ?>
                <div class="media-item" style="position:relative;border-radius:10px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,0.08);">
                    <?php if ($media->media_type === 'image') { ?>
                        <img src="<?php echo mediaUrl($media->value, 'content'); ?>" style="width:100%;height:130px;object-fit:cover;display:block;" alt="<?php echo $media->caption; ?>">
                    <?php } else { ?>
                        <div style="width:100%;height:130px;background:#1a1a2e;display:flex;align-items:center;justify-content:center;color:#fff;">
                            <i class="fa fa-youtube-play" style="font-size:36px;color:#ff0000;"></i>
                        </div>
                    <?php } ?>
                    <div style="padding:8px 10px;background:#fff;font-size:11px;color:#555;">
                        <strong><?php echo $media->media_type; ?></strong> <?php echo $media->caption ? '- ' . $media->caption : ''; ?>
                    </div>
                    <a onclick="return confirm('Remove this media?')" href="<?php echo $moduleUrl . 'deleteMedia/' . $media->id . '/' . $edit_id; ?>" style="position:absolute;top:6px;right:6px;background:#dc3545;color:#fff;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;text-decoration:none;" title="Delete"><i class="fa fa-times"></i></a>
                </div>
                <?php } ?>
            </div>
            <?php } else { ?>
                <p style="color:#999;font-size:13px;">No media added yet. Use the form below to add images or videos.</p>
            <?php } ?>

            <!-- Add Image -->
            <form method="post" action="<?php echo $moduleUrl . 'addMedia/' . $edit_id; ?>" enctype="multipart/form-data" style="display:inline-block;margin-right:20px;">
                <input type="hidden" name="media_type" value="image">
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    <input type="file" name="media_file" accept="image/*" class="form-input" style="width:200px;padding:6px;font-size:12px;" required>
                    <input type="text" name="caption" placeholder="Caption (optional)" class="form-input" style="width:180px;padding:6px;font-size:12px;">
                    <button type="submit" class="btn-action btn-edit" style="padding:6px 14px;font-size:12px;"><i class="fa fa-upload"></i> Add Image</button>
                </div>
            </form>

            <!-- Add YouTube -->
            <form method="post" action="<?php echo $moduleUrl . 'addMedia/' . $edit_id; ?>" style="display:inline-block;">
                <input type="hidden" name="media_type" value="youtube">
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-top:10px;">
                    <input type="url" name="media_url" placeholder="YouTube URL" class="form-input" style="width:280px;padding:6px;font-size:12px;" required>
                    <input type="text" name="caption" placeholder="Caption (optional)" class="form-input" style="width:180px;padding:6px;font-size:12px;">
                    <button type="submit" class="btn-action btn-edit" style="padding:6px 14px;font-size:12px;background:#c4302b;color:#fff;"><i class="fa fa-youtube-play"></i> Add Video</button>
                </div>
            </form>
        </div>
    </div>
    <?php } ?>
</div>
