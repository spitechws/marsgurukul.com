<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-download"></i> <?php echo $title; ?> : Manage</h2>
            <p class="page-subtitle">Add or edit downloadable document</p>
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
            <i class="fa fa-file-pdf-o"></i> Document Details
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">PDF File</label>
                <?php
                $field = 'image';
                ?>
                <input type="file" name="<?php echo $field; ?>" class="form-input" accept="application/pdf">
                <?php
                $existing = formValue($field, $aContentInfo);
                if (!empty($existing)) {
                    echo '<div class="hint-text">Current: ' . $existing . '</div>';
                }
                ?>
            </div>
            <div class="form-field">
                <label class="form-label">Title <span class="required">*</span></label>
                <?php
                $field = 'title';
                $extra = ["validate" => "Required", "class" => "form-input", "placeholder" => "Enter document title"];
                $title_val = formValue($field, $aContentInfo);
                echo form_input($field, $title_val, $extra);
                formError($field);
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
