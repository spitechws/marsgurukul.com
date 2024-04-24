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


                            <label class="col-md-3 control-label">Name<span class="required">*</span></label>
                            <div class="col-md-8">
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
                            <div class="col-md-8">
                                <?php
                                $mobile = formValue('mobile', $aContentInfo);
                                ?>
                                <input id="mobile" name="mobile" type="text" class="form-control" value="<?php echo $mobile ?>">

                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">


                            <label class="col-md-3 control-label">Designation</label>
                            <div class="col-md-8">
                                <?php
                                $designation = formValue('designation', $aContentInfo);
                                ?>
                                <input id="designation" name="designation" validate="Required" type="text" class="form-control" value="<?php echo $designation ?>">
                                <div class="error" id="error_designation"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="row">


                                    <label class="col-md-3 control-label">Qualification</label>
                                    <div class="col-md-8">
                                        <?php
                                        $qualification = formValue('qualification', $aContentInfo);
                                        ?>
                                        <input id="qualification" name="qualification" type="text" class="form-control" value="<?php echo $qualification ?>">
                                        <div class="error" id="error_qualification"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="row">


                                    <label class="col-md-3 control-label">Department</label>
                                    <div class="col-md-8">
                                        <?php
                                        $department = formValue('department', $aContentInfo);
                                        $aDepartment = Department_model::DEPARTMENT_LIST;
                                        $attribute = 'id="department" class="form-control"';
                                        echo form_dropdown('department', $aDepartment, $department, $attribute);
                                        ?>
                                        <div class="error" id="error_department"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">


                            <label class="col-md-3 control-label">Category</label>
                            <div class="col-md-3">
                                <?php
                                $aCategory = Contact_model::CATEGORY_LIST;
                                $category = formValue('category', $aContentInfo);
                                $attribute = 'id="category" class="form-control"';
                                echo form_dropdown('category', $aCategory, $category, $attribute);
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="row">


                                    <label class="col-md-3 control-label">Photo</label>
                                    <div class="col-md-8">
                                        <?php
                                        formImage('photo', $aContentInfo, 'faculty');
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group ">
                        <div class="row">

                            <div class="col-md-8 text-center mt-3 ">

                            <div class="col-md-8 ">

                                <input type="hidden" name="submitform" id="submitform" value="submit">
                                <button type="button" onclick="formValidate('form1')" class="btn btn-primary btn-md"><?php echo lang('Save') ?></button>
                                &nbsp;&nbsp;&nbsp;
                                <button type="button" class="btn btn-danger btn-md" onclick="history.go(-1)"><?php echo lang('Cancel') ?></button>
                            </div>
                        </div>
                    </div>
                </fieldset>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div><!--/.row-->