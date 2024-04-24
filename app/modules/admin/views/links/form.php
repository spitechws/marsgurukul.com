<div class="row">
    <div>
        <div class="card">
            <div class="card-body">
                <?php
                $edit_id = 0;
                $activeClass = '';
                if (isset($aContentInfo->id)) {
                    $edit_id = $aContentInfo->id;
                    $activeClass = 'd-none';
                }
                $attribute = array("id" => "form1", "method" => "post", "class" => "row g-3");
                echo form_open_multipart(currentURL(), $attribute);
                echo form_hidden('id', $edit_id);
                show_message();
                ?>
                <fieldset>
                    <legend>Add/Edit</legend>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-5">
                                <label class="col-md-2 col-form-label">Title<span class="required">*</span></label>
                            </div>


                            <div class="col-md-7">
                                <?php
                                $title = formValue('title', $aContentInfo);
                                $extra = ["validate" => "Required", "class" => "form-control"];
                                echo form_input('title', $title, $extra);
                                formError('title');
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-5">
                                <label class="col-md-2 col-form-label">Link URL<span class="required">*</span></label>
                            </div>


                            <div class="col-md-7">
                                <?php
                                $short_content = formValue('short_content', $aContentInfo);
                                $extra = ["validate" => "Required", "class" => "form-control"];
                                echo form_input('short_content', $short_content, $extra);
                                formError('short_content');
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-group text-center">
                        <div class="col-md-12 ">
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