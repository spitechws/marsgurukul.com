<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-images"></i> <?php echo $title; ?> : Manage</h2>
            <p class="page-subtitle">Add or edit gallery categories</p>
        </div>
        <a href="<?php echo $moduleUrl ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

    <?php
    $edit_id = 0;
    $activeClass = '';
    if (isset($aContentInfo->id)) {
        $edit_id = $aContentInfo->id;
        $activeClass = 'hide';
    }
    $attribute = array("id" => "form1", "method" => "post", "enctype" => "multipart/form-data", "class" => "row g-3");
    echo form_open('', $attribute);
    echo form_hidden('id', $edit_id);
    ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-info-circle"></i> Category Information
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <?php
                $field = 'title';
                echo form_label('Category Name', $field, ['class' => 'form-label'], true);
                ?>
                <?php
                $extra = ["validate" => "Required", "class" => "form-input", "placeholder" => "e.g., Completed Projects, Events, Sports"];
                $title = formValue($field, $aContentInfo);
                echo form_input($field, $title, $extra);
                formError($field);
                ?>
            </div>

            <div class="form-field">
                <?php
                $field = 'image';
                echo form_label('Category Image/Icon', $field, ['class' => 'form-label'], true);
                ?>
                <div class="upload-section">
                    <?php formImage($field, $aContentInfo, 'content'); ?>
                    <p class="hint-text">Upload an image or icon for this category</p>
                </div>
            </div>

            <div class="form-field">
                <?php
                $field = 'long_content';
                echo form_label('Description', $field, ['class' => 'form-label']);
                ?>
                <?php
                $extra = ["class" => "form-textarea", "rows" => "4", "placeholder" => "Optional description for this category"];
                $value = formValue($field, $aContentInfo);
                echo form_textarea($field, $value, $extra);
                formError($field);
                ?>
            </div>

            <div class="form-actions">
                <?php formButton(BUTTON_SAVE) ?>
                <?php formButton(BUTTON_CANCEL) ?>
            </div>
        </div>
    </div>

    <?php echo form_close(); ?>
</div>
