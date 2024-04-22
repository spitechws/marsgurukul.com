<div class="row">
    <div>
        <div class="card">
            <div class="card-header">Gallery : <?php echo $aContentInfo->title; ?></div>
            <div class="card-body">
                <?php
                formOpen('form1', ['parent_id' => $aGallery->id]);
                ?>

                <div class="row">
                    <div class="col-md-4">
                        <?php
                        $field = 'title';
                        echo form_label('Image Title', $field, ['class' => 'form-label'], true);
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
                    $field_name = 'image';
                    echo form_label('Image', $field_name, ['class' => 'form-label'], true);
                    ?>
                </div>


                <div class="col-md-8">
                    <?php formImage($field_name, $aContentInfo, 'content'); ?>
                </div>

            </div>

            <div class="col-md-8 mt-3 p-3 offset-md-4">
                <?php formButton(BUTTON_SAVE) ?>
                &nbsp;&nbsp;&nbsp;
                <?php formButton(BUTTON_CANCEL) ?>
            </div>


            <?php formClose(); ?>
        </div>
    </div>
</div>
</div><!--/.row-->