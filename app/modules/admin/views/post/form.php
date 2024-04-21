<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-heading p-2"><?php echo $title ?> : Manage</div>
            <div class="panel-body">
                <?php
                $edit_id = 0;
                $activeClass = '';
                if (isset($aContentInfo->id)) {
                    $edit_id = $aContentInfo->id;
                    $activeClass = 'hide';
                }
                $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal");
                echo form_open_multipart(currentURL(), $attribute);
                echo form_hidden('id', $edit_id);
                show_message();
                ?>

                <div class="form-group">
                    <div class="row mt-2">
                        <?php
                        $field = 'image';
                        echo form_label('Featured Image', $field, ['class' => CONTROL_LABEL], true);
                        ?>
                        <div class="col-md-8 ">
                            <?php formImage($field, $aContentInfo, 'content'); ?>
                        </div>
                    </div>

                </div>

                <div class="form-group">
                    <div class="row">
                        <?php
                        $field = 'category_id';
                        echo form_label('Category', $field, ['class' => CONTROL_LABEL], true);
                        ?>
                        <div class="col-md-8">
                            <?php
                            $value = formValue($field, $aContentInfo);
                            $aOption = [];
                            if (!empty($aCategory) && is_array($aCategory)) {
                                foreach ($aCategory as $row) {
                                    $aOption[$row->id] = $row->category;
                                }
                            }
                            formSelect($field,  $aOption, $value, ['class' => 'form-control']);
                            formError($field);
                            ?>
                        </div>
                    </div>

                </div>

                <div class="form-group">
                    <div class="row">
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

                </div>

                <div class="form-group">
                    <div class="row">
                        <?php
                        $field = 'date';
                        echo form_label('Date', $field, ['class' => CONTROL_LABEL], true);
                        ?>
                        <div class="col-md-8">
                            <?php
                            $value = formValue($field, $aContentInfo);
                            $extra = ["validate" => "Required", "class" => "form-control", 'type' => 'date'];
                            $data = array(
                                'name'        => $field,
                                'id'          => $field,
                                'type'        => 'date',
                                'value'       => $value,
                                'required'    => 'required',
                                'placeholder' => 'YYYY-MM-DD',
                                'class'       => 'form-control',
                                'validate'    => 'Required',
                                'style'       => 'width:200px;'
                            );
                            echo form_input($data);
                            formError($field);
                            ?>
                        </div>
                    </div>

                </div>


                <div class="form-group">
                    <div class="row">
                        <?php
                        $field = 'short_content';
                        echo form_label('Short Description', $field, ['class' => CONTROL_LABEL], true);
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

                <div class="form-group">
                    <div class="row">
                        <?php
                        $field = 'long_content';
                        echo form_label('Description', $field, ['class' => CONTROL_LABEL], true);
                        ?>
                        <div class="col-md-9">
                            <?php
                            $field = 'long_content';
                            $extra = ["validate" => "Required", "class" => "form-control"];
                            $value = formValue($field, $aContentInfo);
                            echo form_textarea($field, $value, $extra);
                            formError($field);
                            full_ckeditor('long_content');
                            ?>
                        </div>
                    </div>

                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <?php formButton(BUTTON_SAVE) ?>
                            &nbsp;&nbsp;&nbsp;
                            <?php formButton(BUTTON_CANCEL) ?>
                        </div>
                    </div>

                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div><!--/.row-->