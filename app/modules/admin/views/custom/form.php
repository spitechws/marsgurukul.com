<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-cube"></i> <?php echo $title ?> : Manage</h2>
            <p class="page-subtitle">Add or edit custom page sections</p>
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
            <i class="fa fa-info-circle"></i> Section Information
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <?php
                $field = 'title';
                echo form_label('Page Section', $field, ['class' => 'form-label'], true);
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
                $field = 'short_content';
                echo form_label('Component Name', $field, ['class' => 'form-label'], true);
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
                $field = 'long_content';
                echo form_label('Custom HTML', $field, ['class' => 'form-label'], true);
                ?>
                <?php
                $extra = ["validate" => "Required", "class" => "form-textarea"];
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

    <?php formClose(); ?>
</div>
