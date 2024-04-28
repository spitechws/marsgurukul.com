<?php
$edit_id = 0;
if (isset($aContentInfo->id)) {
    $edit_id = $aContentInfo->id;
}
formOpen('form1', ['id' => $edit_id]);
?>
<div class="card">
    <div class="card-header"><?php echo $title; ?> : Manage</div>
    <div class="card-body">
        <?php
        showMessage();
        ?>
        <div class="row form-group">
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

        <div class="row form-group">
            <?php
            $field_name = 'date';
            echo form_label('Event Date', $field_name, ['class' => CONTROL_LABEL], true);
            ?>
            <div class="col-md-8">
                <?php
                $title = formValue($field_name, $aContentInfo);
                $extra = ["validate" => "Required", "class" => "form-control", 'type' => 'date'];
                $data = array(
                    'name'        => $field_name,
                    'id'          => $field_name,
                    'type'        => 'date',
                    'value'       => $title,
                    'required'    => 'required',
                    'placeholder' => 'YYYY-MM-DD',
                    'class'       => 'form-control',
                    'validate'    => 'Required',
                    'style'       => 'width:200px;'
                );
                echo form_input($data);
                formError($field_name);
                ?>
            </div>
        </div>

        <div class="row form-group">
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
    </div>
    <div class="card-footer">
        <div class="offset-md-3">
            <?php formButton(BUTTON_SAVE) ?>
            &nbsp;&nbsp;&nbsp;
            <?php formButton(BUTTON_CANCEL) ?>
        </div>
    </div>
</div>
<?php formClose(); ?>