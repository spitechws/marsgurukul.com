<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-calendar"></i> <?php echo $title; ?> : Manage</h2>
            <p class="page-subtitle">Add or edit event details</p>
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
            <i class="fa fa-pencil"></i> Event Details
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Title <span class="required">*</span></label>
                <?php
                $field = 'title';
                $extra = ["validate" => "Required", "class" => "form-input", "placeholder" => "Enter event title"];
                $title_val = formValue($field, $aContentInfo);
                echo form_input($field, $title_val, $extra);
                formError($field);
                ?>
            </div>
            <div class="form-field">
                <label class="form-label">Event Date <span class="required">*</span></label>
                <?php
                $field_name = 'date';
                $data = array(
                    'name'        => $field_name,
                    'id'          => $field_name,
                    'type'        => 'date',
                    'value'       => formValue($field_name, $aContentInfo),
                    'required'    => 'required',
                    'placeholder' => 'YYYY-MM-DD',
                    'class'       => 'form-input',
                    'validate'    => 'Required',
                    'style'       => 'width:220px;'
                );
                echo form_input($data);
                formError($field_name);
                ?>
            </div>
            <div class="form-field">
                <label class="form-label">Description <span class="required">*</span></label>
                <?php
                $field = 'short_content';
                $extra = ["validate" => "Required", "class" => "form-input form-textarea"];
                $value = formValue($field, $aContentInfo);
                echo form_textarea($field, $value, $extra);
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
