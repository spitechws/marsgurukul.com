<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-th-list"></i> <?php echo $title ?> : Manage</h2>
            <p class="page-subtitle">Add or edit system categories</p>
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
    $attribute = array("id" => "form1", "method" => "post", "class" => "row g-3");
    echo form_open_multipart(currentURL(), $attribute);
    echo form_hidden('id', $edit_id);
    ?>

    <?php showMessage(); ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-info-circle"></i> Category Information
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Category Master</label>
                <?php
                $value = formValue('category_master', $aContentInfo);
                $attribute = 'id="category_master" class="form-select"';
                echo form_dropdown('category_master', CATEGORY_MASTER, $value, $attribute);
                ?>
            </div>

            <div class="form-field">
                <label class="form-label">Category <span class="required">*</span></label>
                <?php
                $value = formValue('category', $aContentInfo);
                ?>
                <input id="category" name="category" validate="Required" type="text" class="form-input" value="<?php echo $value ?>">
                <div class="error" id="error_category"></div>
            </div>

            <div class="form-actions">
                <input type="hidden" name="submitform" id="submitform" value="submit">
                <button type="button" onclick="formValidate('form1')" class="btn-save">Save</button>
                <button type="button" class="btn-cancel" onclick="history.go(-1)">Cancel</button>
            </div>
        </div>
    </div>

    <?php echo form_close(); ?>
</div>
