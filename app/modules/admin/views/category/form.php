<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-th-large"></i> <?php echo $title ?> : Manage</h2>
            <p class="page-subtitle">Add or edit categories</p>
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
    $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal");
    echo form_open_multipart(currentURL(), $attribute);
    echo form_hidden('id', $edit_id);
    showMessage();
    ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-info-circle"></i> Category Information
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <?php
                $field = 'category';
                echo form_label('Category', $field, ['class' => 'form-label'], true);
                ?>
                <?php
                $extra = ["validate" => "Required", "class" => "form-input"];
                $title = formValue($field, $aContentInfo);
                echo form_input($field, $title, $extra);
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
