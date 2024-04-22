<div class="row">
    <div>
        <div class="card">
            <div class="card-header"><?php echo $title; ?> : <?php echo lang('Manage') ?></div>
            <div class="card-body">
                <?php
                $edit_id = 0;
                if (isset($aContentInfo->id)) {
                    $edit_id = $aContentInfo->id;
                }
                formOpen('form1', ['id' => $edit_id]);
                show_message();
                ?>
                <div class="mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <?php
                            $field = 'image';
                            echo form_label('Image', $field, ['class' => 'form-label'], true);
                            ?>

                        </div>
                        <div class="col-md-8">
                            <?php formImage($field, $aContentInfo, 'content'); ?>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <?php
                            $field = 'title';
                            echo form_label('Name', $field, ['class' => 'form-label'], true);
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

                <div class="mb-3">
                    <div class="col-md-6 offset-md-3">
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