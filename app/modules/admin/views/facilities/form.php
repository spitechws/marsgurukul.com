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
                <label class="form-label">Description</label>
                <?php
                $field = 'long_content';
                $extra = ["class" => "form-input form-textarea"];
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
</div>
