<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-cubes"></i> <?php echo $title; ?> : Manage</h2>
            <p class="page-subtitle">Add or edit system modules</p>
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
            <i class="fa fa-info-circle"></i> Module Information
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <?php
                $field = 'group_id';
                echo form_label('Module Group', $field, ['class' => 'form-label'], true);
                ?>
                <?php
                $aOption = ['' => '-Select-'];
                $aModuleGroup = get_rows('module_group');
                foreach ($aModuleGroup as $row) {
                    $aOption[$row->id] = $row->title;
                }
                $value = formValue($field, $aContentInfo);
                formSelect($field, $aOption, $value, ['class' => 'form-select']);
                formError($field);
                ?>
            </div>

            <div class="form-row-2col">
                <div class="form-field">
                    <?php
                    $field = 'title';
                    echo form_label('Module Name', $field, ['class' => 'form-label'], true);
                    ?>
                    <?php
                    $extra = ["validate" => "Required", "class" => "form-input"];
                    $value = formValue($field, $aContentInfo);
                    echo form_input($field, $value, $extra);
                    formError($field);
                    ?>
                </div>

                <div class="form-field">
                    <?php
                    $field = 'display_name';
                    echo form_label('Display Name', $field, ['class' => 'form-label'], true);
                    ?>
                    <?php
                    $extra = ["validate" => "Required", "class" => "form-input"];
                    $value = formValue($field, $aContentInfo);
                    echo form_input($field, $value, $extra);
                    formError($field);
                    ?>
                </div>
            </div>

            <div class="form-field">
                <?php
                $field = 'url';
                echo form_label('Module Url', $field, ['class' => 'form-label'], true);
                ?>
                <?php
                $extra = ["validate" => "Required", "class" => "form-input"];
                $value = formValue($field, $aContentInfo);
                echo form_input($field, $value, $extra);
                formError($field);
                ?>
            </div>

            <div class="form-row-2col">
                <div class="form-field">
                    <?php
                    $field = 'status';
                    echo form_label('Status', $field, ['class' => 'form-label'], true);
                    ?>
                    <?php
                    $value = formValue($field, $aContentInfo);
                    formSelect($field, STATUS_ARRAY, $value, ['class' => 'form-select']);
                    formError($field);
                    ?>
                </div>

                <div class="form-field">
                    <?php
                    $field = 'menu_visible';
                    echo form_label('Show in Menu?', $field, ['class' => 'form-label'], true);
                    ?>
                    <?php
                    $value = formValue($field, $aContentInfo);
                    formSelect($field, YESNO_ARRAY, $value, ['class' => 'form-select']);
                    formError($field);
                    ?>
                </div>
            </div>

            <div class="form-field">
                <?php
                $field = 'dashboard_visible';
                echo form_label('Show in Dashboard?', $field, ['class' => 'form-label'], true);
                ?>
                <?php
                $value = formValue($field, $aContentInfo);
                formSelect($field, YESNO_ARRAY, $value, ['class' => 'form-select']);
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
