<div class="card">
    <div class="card-header"><?php echo $title; ?> : Manage</div>
    <div class="card-pbody">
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
            echo form_label('Title', $field, ['class' => CONTROL_LABEL], true);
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
            echo form_label('Description', $field, ['class' => CONTROL_LABEL], true);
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