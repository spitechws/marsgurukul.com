<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-heading"><?php echo $title; ?> : Manage</div>
            <div class="panel-body">
                <?php show_message(); ?>
                <?php
                $edit_id = 0;
                $activeClass = '';
                if (isset($aContentInfo->id))
                {
                    $edit_id = $aContentInfo->id;
                    $activeClass = 'hide';
                }
                $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal", "enctype" => "multipart/form-data");
                echo form_open('', $attribute);
                echo form_hidden('id', $edit_id);
                ?>
                <fieldset>

                    <div class="form-group">
                        <label class="col-md-3 control-label">Department Name<span class="required">*</span></label>
                        <div class="col-md-9">
                            <?php
                            $name = formValue('name', $aContentInfo);
                            $attribute = 'id="name" class="form-control"';
                            echo form_dropdown('name', $aDepartment, $name, $attribute);
                            ?>
                            <div id="error_name" class="error"><?php echo form_error('name') ?></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">Vision</label>
                        <div class="col-md-9">
                            <?php
                            $vision = formValue('vision', $aContentInfo);
                            ?>
                            <textarea rows="10" id="vision" name="vision" type="text" class="form-control"><?php echo $vision; ?></textarea>
                            <?php full_ckeditor('vision', '700px', '700px'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">Courses</label>
                        <div class="col-md-9">
                            <?php
                            $courses = formValue('courses', $aContentInfo);
                            ?>
                            <textarea rows="10" id="courses" name="courses" type="text" class="form-control"><?php echo $courses; ?></textarea>
                            <?php full_ckeditor('courses', '700px', '700px'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-3 control-label">Facilities</label>
                        <div class="col-md-9">
                            <?php
                            $facilities = formValue('facilities', $aContentInfo);
                            ?>
                            <textarea rows="10" id="facilities" name="facilities" type="text" class="form-control"><?php echo $facilities; ?></textarea>
                            <?php full_ckeditor('facilities', '700px', '700px'); ?>
                        </div>
                    </div>


                    <div class="form-group">
                        <div class="col-md-9 col-md-offset-3">
                            <input type="hidden" name="submitform" id="submitform" value="submit">
                            <button type="button" onclick="formValidate('form1')" class="btn btn-primary btn-md">Save</button>
                            &nbsp;&nbsp;&nbsp;
                            <button type="button" class="btn btn-danger btn-md" onclick="history.go(-1)">Cancel</button>
                        </div>
                    </div>
                </fieldset>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>
