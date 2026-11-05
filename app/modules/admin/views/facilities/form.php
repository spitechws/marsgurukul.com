<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-building"></i> <?php echo $title; ?> : Manage</h2>
            <p class="page-subtitle">Add or edit facility details</p>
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
            <i class="fa fa-picture-o"></i> Facility Photo
        </div>
        <div class="form-card-body">
            <div class="form-row-center">
                <div class="upload-section">
                    <label class="form-label">Photo</label>
                    <div class="photo-upload-box">
                        <?php
                        $field = 'image';
                        formImage($field, $aContentInfo, 'content');
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-pencil"></i> Facility Details
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Facility Name <span class="required">*</span></label>
                <?php
                $field = 'title';
                $extra = ["validate" => "Required", "class" => "form-input", "placeholder" => "Enter facility name"];
                $title_val = formValue($field, $aContentInfo);
                echo form_input($field, $title_val, $extra);
                formError($field);
                ?>
            </div>
            <div class="form-field">
                <label class="form-label">Parent Section</label>
                <?php
                $aParentOptions = ['0' => '- None (Top Level) -'];
                if (!empty($aParents)) {
                    foreach ($aParents as $p) {
                        if ($p->id != $edit_id) {
                            $aParentOptions[$p->id] = $p->title;
                        }
                    }
                }
                $value = formValue('parent_id', $aContentInfo);
                $attribute = 'id="parent_id" class="form-select form-input"';
                echo form_dropdown('parent_id', $aParentOptions, $value ?: '0', $attribute);
                ?>
                <small style="color:#888;font-size:12px;">Select a parent to nest this under it (e.g., Physics Lab under Laboratories)</small>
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
                $value = formValue($field, $aContentInfo);
                echo form_textarea($field, $value, $extra);
                formError($field);
                ?>
            </div>
            <div class="form-field">
                <label class="form-label">Full Description</label>
                <?php
                $field = 'long_content';
                $extra = ["class" => "form-input form-textarea"];
                $value = formValue($field, $aContentInfo);
                echo form_textarea($field, $value, $extra);
                formError($field);
                full_ckeditor('long_content');
                ?>
            </div>
            <div class="form-field">
                <label class="form-label">External Link (optional)</label>
                <?php
                $field = 'external_link';
                $extra = ["class" => "form-input", "placeholder" => "https://example.com", "type" => "url"];
                $value = formValue($field, $aContentInfo);
                echo form_input($field, $value, $extra);
                ?>
                <small style="color:#888;font-size:12px;">If set, a prominent "Open" button with this link is shown on the facility page (e.g., the KEDO platform URL).</small>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <?php formButton(BUTTON_SAVE) ?>
        &nbsp;&nbsp;&nbsp;
        <?php formButton(BUTTON_CANCEL) ?>
    </div>

    <?php formClose(); ?>

    <!-- Media Gallery Section -->
    <?php $mediaDisabled = ($edit_id <= 0); ?>
    <div class="form-card" style="margin-top:30px;">
        <div class="form-card-header">
            <i class="fa fa-photo"></i> Media Gallery (Photos &amp; Videos)
        </div>
        <div class="form-card-body">
            <?php if ($mediaDisabled) { ?>
                <div style="padding:12px 16px;background:#fff8e1;border:1px solid #ffe082;border-radius:8px;color:#8a6d3b;font-size:13px;margin-bottom:16px;">
                    <i class="fa fa-info-circle"></i>
                    Save this facility first to enable photo &amp; video uploads. The gallery becomes active right here after saving.
                </div>
            <?php } elseif (!empty($aMediaList)) { ?>
            <div class="media-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;margin-bottom:20px;">
                <?php foreach ($aMediaList as $media) { ?>
                <div class="media-item" style="position:relative;border-radius:8px;overflow:hidden;border:1px solid #e0e0e0;background:#f9f9f9;">
                    <?php if ($media->media_type === 'image') { ?>
                        <img src="<?php echo mediaUrl($media->value, 'content'); ?>" style="width:100%;height:130px;object-fit:cover;" alt="<?php echo $media->caption; ?>">
                    <?php } else { ?>
                        <div style="height:130px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#05264E,#0a3a6b);">
                            <i class="fa fa-youtube-play" style="font-size:36px;color:#ff0000;"></i>
                        </div>
                    <?php } ?>
                    <div style="padding:8px;font-size:12px;">
                        <span style="color:#05264E;font-weight:600;"><?php echo ucfirst($media->media_type); ?></span>
                        <?php if ($media->caption) { ?><br><small style="color:#888;"><?php echo $media->caption; ?></small><?php } ?>
                    </div>
                    <a href="<?php echo $moduleUrl ?>/deleteMedia/<?php echo $media->id ?>/<?php echo $edit_id; ?>" onclick="return confirm('Delete this media?')" style="position:absolute;top:6px;right:6px;background:#dc3545;color:#fff;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:12px;" title="Delete"><i class="fa fa-times"></i></a>
                </div>
                <?php } ?>
            </div>
            <?php } else { ?>
            <p style="color:#888;font-size:13px;margin-bottom:16px;">No media added yet. Use the forms below to add photos or YouTube videos.</p>
            <?php } ?>

            <!-- Add Image / Video Forms -->
            <div style="display:flex;gap:20px;flex-wrap:wrap;margin-top:15px;<?php echo $mediaDisabled ? 'opacity:.55;pointer-events:none;' : ''; ?>">
                <form action="<?php echo $moduleUrl ?>/addMedia/<?php echo $edit_id; ?>" method="post" enctype="multipart/form-data" style="flex:1;min-width:250px;padding:14px;background:#f8f9fb;border-radius:8px;border:1px solid #e8ecf1;">
                    <h6 style="margin:0 0 10px 0;color:#05264E;"><i class="fa fa-camera"></i> Add Photo</h6>
                    <input type="hidden" name="media_type" value="image">
                    <input type="file" name="media_image" accept="image/*" class="form-input" style="margin-bottom:8px;font-size:13px;" <?php echo $mediaDisabled ? 'disabled' : ''; ?>>
                    <input type="text" name="caption" class="form-input" placeholder="Caption (optional)" style="margin-bottom:8px;font-size:13px;" <?php echo $mediaDisabled ? 'disabled' : ''; ?>>
                    <button type="submit" class="btn-form-save" style="font-size:13px;padding:8px 16px;" <?php echo $mediaDisabled ? 'disabled' : ''; ?>><i class="fa fa-plus"></i> Upload</button>
                </form>
                <form action="<?php echo $moduleUrl ?>/addMedia/<?php echo $edit_id; ?>" method="post" style="flex:1;min-width:250px;padding:14px;background:#f8f9fb;border-radius:8px;border:1px solid #e8ecf1;">
                    <h6 style="margin:0 0 10px 0;color:#05264E;"><i class="fa fa-youtube-play"></i> Add YouTube Video</h6>
                    <input type="hidden" name="media_type" value="youtube">
                    <input type="text" name="youtube_url" class="form-input" placeholder="YouTube URL or Video ID" style="margin-bottom:8px;font-size:13px;" <?php echo $mediaDisabled ? '' : 'required'; ?> <?php echo $mediaDisabled ? 'disabled' : ''; ?>>
                    <input type="text" name="caption" class="form-input" placeholder="Caption (optional)" style="margin-bottom:8px;font-size:13px;" <?php echo $mediaDisabled ? 'disabled' : ''; ?>>
                    <button type="submit" class="btn-form-save" style="font-size:13px;padding:8px 16px;" <?php echo $mediaDisabled ? 'disabled' : ''; ?>><i class="fa fa-plus"></i> Add Video</button>
                </form>
            </div>
        </div>
    </div>
</div>
