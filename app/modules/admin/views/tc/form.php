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
        <?php showMessage(); ?>
        <div class="row form-group">
            <div class="col-md-2">
                <?php
                $field = 'image';
                echo form_label('PDF', $field, ['class' => CONTROL_LABEL], true);
                ?>
            </div>
            <div class="col-md-8">
                <input type="file" name="image" accept='application/pdf'>
            </div>
        </div>

        <div class="row form-group">
            <div class="col-md-2">
                <?php
                $field = 'title';
                echo form_label('Title', $field, ['class' => CONTROL_LABEL], true);
                ?>
            </div>
            <div class="col-md-8">
                <?php
                $extra = ["validate" => "Required", "class" => "form-control"];
                $title = formValue($field, $aContentInfo);
                echo form_input($field, $title, $extra);
                formError($field);
                ?>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <div class="offset-md-2">
            <?php formButton(BUTTON_SAVE) ?>
            &nbsp;&nbsp;&nbsp;
            <?php formButton(BUTTON_CANCEL) ?>
        </div>
    </div>
</div>
<?php formClose(); ?>