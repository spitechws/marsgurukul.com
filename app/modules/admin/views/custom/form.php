<div class="row">

    <div class="card bg-transparent">

    <div class="card">

        <div class="card-header"><?php echo $title ?> : Manage</div>
        <div class="card-body">
            <?php
            $edit_id = 0;
            if (isset($aContentInfo->id)) {
                $edit_id = $aContentInfo->id;
            }
            formOpen('form1', ['id' => $edit_id]);
            show_message();
            ?>


            <div class="row">
                <div class="col-md-4">
                    <?php
                    $field = 'title';
                    echo form_label('Page Section', $field, ['class' => 'form-label'], true);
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


        <div class="row">
            <div class="col-md-4">
                <?php
                $field = 'short_content';
                echo form_label('Component Name', $field, ['class' => 'form-label'], true);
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

        <div class="row mt-3">
            <div class="col-md-4">
                <?php
                $field = 'long_content';
                echo form_label('Custom HTML', $field, ['class' => 'form-label'], true);
                ?>
            </div>
            <div class="col-md-8">
                <?php
                $extra = ["validate" => "Required", "class" => "form-control"];
                $value = formValue($field, $aContentInfo);
                echo form_textarea($field, $value, $extra);
                formError($field);
                ?>
            </div>
        </div>

        <div class=" mt-3 p-3 col-md-6 offset-md-4">
            <?php formButton(BUTTON_SAVE) ?>
            &nbsp;&nbsp;&nbsp;
            <?php formButton(BUTTON_CANCEL) ?>
        </div>
    </div>
    <?php formClose(); ?>
</div>
</div>
</div>