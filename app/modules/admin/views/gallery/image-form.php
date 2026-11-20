<?php
formOpen('form1', ['parent_id' => $aContentInfo->id]);
?>

<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-image"></i> Gallery Image: <?php echo $aContentInfo->title; ?></h2>
            <p class="page-subtitle">Add or edit gallery image</p>
        </div>
        <a href="<?php echo $moduleUrl; ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-info-circle"></i> Image Information
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <?php
                $field = 'title';
                echo form_label('Image Title', $field, ['class' => 'form-label'], true);
                ?>
                <?php
                $extra = ["validate" => "Required", "class" => "form-input"];
                $title = formValue($field, $aContentInfo);
                echo form_input($field, $title, $extra);
                formError($field);
                ?>
            </div>

            <div class="form-field">
                <?php
                $field_name = 'image';
                echo form_label('Image', $field_name, ['class' => 'form-label'], true);
                ?>
                <div class="upload-section">
                    <?php formImage($field_name, $aContentInfo, 'content'); ?>
                </div>
            </div>

            <div class="form-actions">
                <?php formButton(BUTTON_SAVE) ?>
                <?php formButton(BUTTON_CANCEL) ?>
            </div>
        </div>
    </div>
</div>

<?php formClose(); ?>
