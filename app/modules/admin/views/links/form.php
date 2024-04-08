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
                        <label class="col-md-3 control-label">Title<span class="required">*</span></label>
                        <div class="col-md-8">
                            <?php
                            $title = formValue('title', $aContentInfo);
                            $extra = ["validate" => "Required", "class" => "form-control"];
                            echo form_input('title', $title, $extra);
                            formError('title');
                            ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">Link URL<span class="required">*</span></label>
                        <div class="col-md-8">
                            <?php
                            $short_content = formValue('short_content', $aContentInfo);
                            $extra = ["validate" => "Required", "class" => "form-control"];
                            echo form_input('short_content', $short_content, $extra);
                            formError('short_content');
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
