<div class="row">
    <div>
        <div class="card ">
            <div class="card-header"><?php echo $title; ?> : <?php echo lang('Manage') ?></div>
            <div class="card-body ">
                <?php
                $edit_id = 0;
                $activeClass = '';
                if (isset($aContentInfo->id)) {
                    $edit_id = $aContentInfo->id;
                    $activeClass = 'hide';
                }
                $attribute = array("id" => "form1", "method" => "post", "enctype" => "multipart/form-data", "class" => "row g-3");
                echo form_open('', $attribute);
                echo form_hidden('id', $edit_id);
                ?>

                <div class="row mt-3">
                    <div class="col-md-4">
                        <?php
                        $field = 'title';
                        echo form_label('Category Name', $field, ['class' => 'form-label'], true);
                        ?>
                    </div>
                    <div class="col-md-8">
                        <?php
                        $extra = ["validate" => "Required", "class" => "form-control", "placeholder" => "e.g., Completed Projects, Events, Sports"];
                        $title = formValue($field, $aContentInfo);
                        echo form_input($field, $title, $extra);
                        formError($field);
                        ?>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-4">
                        <?php
                        $field = 'image';
                        echo form_label('Category Image/Icon', $field, ['class' => 'form-label'], true);
                        ?>
                    </div>
                    <div class="col-md-8">
                        <?php formImage($field, $aContentInfo, 'content'); ?>
                        <small class="text-muted">Upload an image or icon for this category</small>
                    </div>
                </div>
            </div>

            <div class="row p-3">
                <div class="col-md-4">
                    <?php
                    $field = 'long_content';
                    echo form_label('Description', $field, ['class' => 'form-label']);
                    ?>
                </div>

                <div class="col-md-8">
                    <?php
                    $field = 'long_content';
                    $extra = ["class" => "form-control", "rows" => "4", "placeholder" => "Optional description for this category"];
                    $value = formValue($field, $aContentInfo);
                    echo form_textarea($field, $value, $extra);
                    formError($field);
                    ?>
                </div>
            </div>
        </div>


        <div class="col-md-12 text-center mt-3 ">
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