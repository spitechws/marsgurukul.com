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
<div class="card">
    <div class="card-body">
        <?php
        showMessage();
        ?>
        <div class="row mb-3">
            <?php
            $field_name = 'date';
            echo form_label('Announcement Date', $field_name, ['class' => CONTROL_LABEL], true);
            ?>
            <div class="col-md-10">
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
        <div class="row mb-3">
            <div class="col-md-2">
                <?php
                $field_name = 'short_content';
                echo form_label('Announcement', $field_name, ['class' => 'form-label'], true);
                ?>
            </div>

            <div class="col-md-10">
                <?php
                $extra = ["validate" => "Required", "class" => "form-control"];
                $value = formValue($field_name, $aContentInfo);
                echo form_textarea($field_name, $value, $extra);
                formError($field_name);
                ?>

            </div>
        </div>

        <div class="mb-3 mb-3">
            <div class="col-md-6 offset-md-2">
                <?php formButton(BUTTON_SAVE) ?>
                &nbsp;&nbsp;&nbsp;
                <?php formButton(BUTTON_CANCEL) ?>
            </div>
        </div>
    </div>
</div>
<?php echo form_close(); ?>