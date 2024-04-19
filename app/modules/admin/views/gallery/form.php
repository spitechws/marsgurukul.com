<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-heading"><?php echo $title; ?> : <?php echo lang('Manage') ?></div>
            <div class="panel-body">
                <?php
                $edit_id = 0;
                $activeClass = '';
                if (isset($aContentInfo->id)) {
                    $edit_id = $aContentInfo->id;
                    $activeClass = 'hide';
                }
                $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal");
                echo form_open('', $attribute);
                echo form_hidden('id', $edit_id);
                ?>

                <div class="form-group">
                    <?php
                    $field = 'short_content';
                    echo form_label('Category', $field, ['class' => CONTROL_LABEL], true);
                    ?>
                    <div class="col-md-8">
                        <?php
                        $value = formValue($field, $aContentInfo);
                        formSelect($field, GALLERY_CATEGORY, $value, ['class' => 'form-control']);
                        formError($field);
                        ?>
                    </div>
                </div>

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
                    $field = 'long_content';
                    echo form_label('Description', $field, ['class' => CONTROL_LABEL], true);
                    ?>
                    <div class="col-md-8">
                        <?php
                        $field = 'long_content';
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
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>