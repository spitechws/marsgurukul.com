<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-star"></i> <?php echo $title ?> : Manage</h2>
            <p class="page-subtitle">Add or edit testimonial</p>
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
    $attribute = array("id" => "form1", "method" => "post", "class" => "admin-form", 'enctype' => 'multipart/form-data');
    echo form_open_multipart(currentURL(), $attribute);
    echo form_hidden('id', $edit_id);
    showMessage();
    ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-picture-o"></i> Photo
        </div>
        <div class="form-card-body">
            <div class="form-row-center">
                <div class="upload-section">
                    <label class="form-label">Image</label>
                    <div class="photo-upload-box">
                        <?php
                        $image = formValue('image', $aContentInfo);
                        ?>
                        <label for="image">
                            <?php
                            $attribute = array('id' => 'image_preview', 'width' => '120', 'height' => '120');
                            showImage($image, $attribute);
                            ?>
                        </label>
                        <input name="old_image" value="<?php echo $image ?>" type="hidden" />
                        <input id="image" name="image" onchange="previewImg(this,'image_preview')" type="file" accept="image/*">
                        <div class="upload-hint"><i class="fa fa-cloud-upload"></i> Click to upload image</div>
                        <?php formError('image') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-pencil"></i> Testimonial Details
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Name <span class="required">*</span></label>
                <?php
                $title_val = formValue('title', $aContentInfo);
                ?>
                <input id="title" name="title" validate="Required" type="text" class="form-input" value="<?php echo $title_val ?>" placeholder="Enter name">
                <?php formError('title') ?>
            </div>
            <div class="form-field">
                <label class="form-label">Message <span class="required">*</span></label>
                <?php
                $short_content = formValue('short_content', $aContentInfo);
                ?>
                <textarea rows="5" id="short_content" name="short_content" validate="Required" class="form-input form-textarea" placeholder="Enter testimonial message..."><?php echo $short_content ?></textarea>
                <?php formError('short_content') ?>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <?php formButton(BUTTON_SAVE) ?>
        &nbsp;&nbsp;&nbsp;
        <?php formButton(BUTTON_CANCEL) ?>
    </div>

    <?php echo form_close(); ?>
</div>
