<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-body">
                <?php
                $edit_id = 0;
                $activeClass = '';
                if (isset($aContentInfo->id))
                {
                    $edit_id = $aContentInfo->id;
                    $activeClass = 'hide';
                }
                $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal");
                echo form_open_multipart(get_current_url(), $attribute);
                echo form_hidden('id', $edit_id);
                show_message();
                ?>
                <fieldset>
                    <legend>Add/Edit</legend>

                    <div class="form-group">
                        <?php
                        $field_name = 'title';
                        echo form_label('Date', $field_name, ['class' => CONTROL_LABEL], true);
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

                    <div class="form-group">
                        <?php
                        $field_name = 'short_content';
                        echo form_label('Announcement', $field_name, ['class' => CONTROL_LABEL], true);
                        ?>
                        <div class="col-md-8">
                            <?php
                            $extra = ["validate" => "Required", "class" => "form-control"];
                            $value = formValue($field_name, $aContentInfo);
                            echo form_textarea($field_name, $value, $extra);
                            formError($field_name);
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
                </fieldset>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div><!--/.row-->
