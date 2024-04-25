<div class="row">
    <div>
        <div class="card">
            <div class="card-header"><?php echo $title; ?> : <?php echo lang('Manage') ?></div>
            <div class="card-body">
                <?php
                $edit_id = 0;
                if (isset($aContentInfo->id))
                {
                    $edit_id = $aContentInfo->id;
                }
                formOpen('form1', ['id' => $edit_id]);
                show_message();
                ?>
                <div class="form-group">
                    <?php
                    $field = 'group_id';
                    echo form_label('Module Group', $field, ['class' => CONTROL_LABEL], true);
                    ?>
                    <div class="col-md-8">
                        <?php

                        $aOption = ['' => '-Select-'];
                        $aModuleGroup = get_rows('module_group');
                        foreach ($aModuleGroup as $row)
                        {
                            $aOption[$row->id] = $row->title;
                        }
                        $value = formValue($field, $aContentInfo);
                        formSelect($field, $aOption, $value, ['class' => 'form-control']);
                        formError($field);
                        ?>
                    </div>
                </div>


                <div class="form-group">
                    <?php
                    $field = 'title';
                    echo form_label('Module Name', $field, ['class' => CONTROL_LABEL], true);
                    ?>
                    <div class="col-md-8">
                        <?php
                        $extra = ["validate" => "Required", "class" => "form-control"];
                        $value = formValue($field, $aContentInfo);
                        echo form_input($field, $value, $extra);
                        formError($field);
                        ?>
                    </div>
                </div>

                <div class="form-group">
                    <?php
                    $field = 'display_name';
                    echo form_label('Display Name', $field, ['class' => CONTROL_LABEL], true);
                    ?>
                    <div class="col-md-8">
                        <?php
                        $extra = ["validate" => "Required", "class" => "form-control"];
                        $value = formValue($field, $aContentInfo);
                        echo form_input($field, $value, $extra);
                        formError($field);
                        ?>
                    </div>
                </div>

                <div class="form-group">
                    <?php
                    $field = 'url';
                    echo form_label('Module Url', $field, ['class' => CONTROL_LABEL], true);
                    ?>
                    <div class="col-md-8">
                        <?php
                        $extra = ["validate" => "Required", "class" => "form-control"];
                        $value = formValue($field, $aContentInfo);
                        echo form_input($field, $value, $extra);
                        formError($field);
                        ?>
                    </div>
                </div>

                <div class="form-group">
                    <?php
                    $field = 'status';
                    echo form_label('Status', $field, ['class' => CONTROL_LABEL], true);
                    ?>
                    <div class="col-md-8">
                        <?php
                        $value = formValue($field, $aContentInfo);
                        formSelect($field, STATUS_ARRAY, $value, ['class' => 'form-control']);
                        formError($field);
                        ?>
                    </div>
                </div>

                <div class="form-group">
                    <?php
                    $field = 'menu_visible';
                    echo form_label('Show in Menu?', $field, ['class' => CONTROL_LABEL], true);
                    ?>
                    <div class="col-md-8">
                        <?php
                        $value = formValue($field, $aContentInfo);
                        formSelect($field, YESNO_ARRAY, $value, ['class' => 'form-control']);
                        formError($field);
                        ?>
                    </div>
                </div>

                <div class="form-group">
                    <?php
                    $field = 'dashboard_visible';
                    echo form_label('Show in Dashboard?', $field, ['class' => CONTROL_LABEL], true);
                    ?>
                    <div class="col-md-8">
                        <?php
                        $value = formValue($field, $aContentInfo);
                        formSelect($field, YESNO_ARRAY, $value, ['class' => 'form-control']);
                        formError($field);
                        ?>
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-md-6 col-md-offset-3">
                        <?php formButton(BUTTON_SAVE) ?>
                        &nbsp;&nbsp;&nbsp;
                        <?php formButton(BUTTON_CANCEL) ?>
                    </div>
                </div>

                <?php formClose(); ?>

            </div>
        </div>
    </div>
</div><!--/.row-->
