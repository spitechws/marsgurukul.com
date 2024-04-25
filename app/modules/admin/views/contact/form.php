<div class="row">
    <div>
        <div class="card">
            <div class="card-header"><?php echo $title ?> : Manage</div>
            <div class="card-body">
                <?php
                $edit_id = 0;
                $activeClass = '';
                if (isset($aContentInfo->id)) {
                    $edit_id = $aContentInfo->id;
                    $activeClass = 'hide';
                }
                $attribute = array("id" => "form1", "method" => "post", "class" => "row g-3");
                echo form_open_multipart(currentURL(), $attribute);
                echo form_hidden('id', $edit_id);
                ?>
                <fieldset>
                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-3"><?php show_message() ?></div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3 control-label">Photo</label>
                            <div class="col-md-3">
                                <?php
                                formImage('photo', $aContentInfo, 'contact');
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3 control-label">Title</label>
                            <div class="col-md-3">
                                <?php
                                $category = formValue('title', $aContentInfo);
                                $attribute = 'id="title" class="form-select"';
                                echo form_dropdown('title', CONSTACT_TITLE, $title, $attribute);
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3 control-label">Name<span class="required">*</span></label>
                            <div class="col-md-3">
                                <?php
                                $name = formValue('name', $aContentInfo);
                                ?>
                                <input id="name" name="name" validate="Required" type="text" class="form-control" value="<?php echo $name ?>">
                                <div class="error" id="error_name"></div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3 control-label" for="mobile">Mobile</label>
                            <div class="col-md-3">
                                <?php
                                $mobile = formValue('mobile', $aContentInfo);
                                ?>
                                <input id="mobile" name="mobile" type="text" class="form-control" value="<?php echo $mobile ?>">

                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3 control-label">Qualification</label>
                            <div class="col-md-3">
                                <?php
                                $qualification = formValue('qualification', $aContentInfo);
                                ?>
                                <input id="qualification" name="qualification" type="text" class="form-control" value="<?php echo $qualification ?>">
                                <div class="error" id="error_qualification"></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3 control-label">Department</label>
                            <div class="col-md-3">
                                <?php
                                $department = formValue('department', $aContentInfo);
                                $attribute = 'id="department" class="form-select"';
                                echo form_dropdown('department', DEPARTMENT_LIST, $department, $attribute);
                                ?>
                                <div class="error" id="error_department"></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3 control-label">Designation</label>
                            <div class="col-md-3">
                                <?php
                                $value = formValue('designation', $aContentInfo);
                                $attribute = 'id="designation" class="form-select"';
                                echo form_dropdown('designation', CONSTACT_DESIGNATION, $value, $attribute);
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3 control-label" for="message">Message</label>
                            <div class="col-md-8">
                                <?php
                                $value = formValue('message', $aContentInfo);
                                ?>
                                <textarea rows="10" id="message" name="message" class="form-control"><?php echo $value ?></textarea>

                            </div>
                        </div>
                    </div>



                    <div class="form-group ">
                        <div class="row">
                            <div class="col-md-8 offset-md-3">
                                <input type="hidden" name="submitform" id="submitform" value="submit">
                                <button type="button" onclick="formValidate('form1')" class="btn btn-primary btn-md"><?php echo lang('Save') ?></button>
                                &nbsp;&nbsp;&nbsp;
                                <button type="button" class="btn btn-danger btn-md" onclick="history.go(-1)"><?php echo lang('Cancel') ?></button>
                            </div>
                        </div>
                </fieldset>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div><!--/.row-->