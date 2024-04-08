<div class="row">
    <div class="panel panel-default">
        <div class="panel-heading"><?php echo $title ?> : Manage</div>
        <div class="panel-body">
            <?php
            $edit_id = 0;
            if (isset($aContentInfo->id)) {
                $edit_id = $aContentInfo->id;
            }
            formOpen('form1', ['id' => $edit_id]);
            show_message();
            ?>

            <div class="form-group">
                <?php
                $field = 'title';
                echo form_label('Page Section', $field, ['class' => CONTROL_LABEL], true);
                ?>
                <div class="col-md-8">
                    <?php
                    $extra = ["validate" => "Required", "class" => "form-control"];
                    $title = formValue($field, $aContentInfo);
                    echo form_input($field, $title, $extra);
                    formError($field);
                    ?>
                </div>
            </div>

            <div class="form-group">
                <?php
                $field = 'short_content';
                echo form_label('Component Name', $field, ['class' => CONTROL_LABEL], true);
                ?>
                <div class="col-md-8">
                    <?php
                    $extra = ["validate" => "Required", "class" => "form-control"];
                    $title = formValue($field, $aContentInfo);
                    echo form_input($field, $title, $extra);
                    formError($field);
                    ?>
                </div>
            </div>

            <div class="form-group">
                <?php
                $field = 'long_content';
                echo form_label('Custom HTML', $field, ['class' => CONTROL_LABEL], true);
                ?>
                <div class="col-md-8">
                    <?php
                    $extra = ["validate" => "Required", "class" => "form-control"];
                    $value = formValue($field, $aContentInfo);
                    echo form_textarea($field, $value, $extra);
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