<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-heading">Gallery : <?php echo $aContentInfo->title; ?></div>
            <div class="panel-body">
                <?php
                formOpen('form1', ['parent_id' => $aGallery->id]);
                ?>

                <div class="form-group">
                    <?php
                    $field = 'title';
                    echo form_label('Image Title', $field, ['class' => CONTROL_LABEL], true);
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
                    $field_name = 'image';
                    echo form_label('Image', $field_name, ['class' => CONTROL_LABEL], true);
                    ?>
                    <div class="col-md-8">
                        <?php formImage($field_name, $aContentInfo, 'content'); ?>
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
