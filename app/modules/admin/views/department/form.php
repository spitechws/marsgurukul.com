<div class="row">
    <div>
        <div class="card">
            <div class="card-header"><?php echo $title; ?> : Manage</div>
            <div class="card-body">
                <?php show_message(); ?>
                <?php
                $edit_id = 0;
                $activeClass = '';
                if (isset($aContentInfo->id)) {
                    $edit_id = $aContentInfo->id;
                    $activeClass = 'hide';
                }
                $attribute = array("id" => "form1", "method" => "post", "class" => "row g-3", "enctype" => "multipart/form-data");
                echo form_open('', $attribute);
                echo form_hidden('id', $edit_id);
                ?>
                <fieldset>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="col-md-4 control-label">Department Name<span class="required">*</span></label>
                        </div>
                        <div class="col-md-8">
                            <?php
                            $name = formValue('name', $aContentInfo);
                            $attribute = 'id="name" class="form-control"';
                            echo form_dropdown('name', $aDepartment, $name, $attribute);
                            ?>
                            <div id="error_name" class="error"><?php echo form_error('name') ?></div>
                        </div>
                    </div>


                    <div class="row mt-3">
                        <div class="col-md-4">
                            <label class="col-md-4 control-label">Vision</label>
                        </div>

                        <div class="col-md-8">
                            <?php
                            $vision = formValue('vision', $aContentInfo);
                            ?>
                            <textarea rows="10" id="vision" name="vision" type="text" class="form-control"><?php echo $vision; ?></textarea>
                            <?php full_ckeditor('vision', '700px', '700px'); ?>
                        </div>

                    </div>

                    <div class="row mt-3">
                        <div class="col-md-4">
                            <label class="col-md-4 control-label">Courses</label>
                        </div>

                        <div class="col-md-8">
                            <?php
                            $courses = formValue('courses', $aContentInfo);
                            ?>
                            <textarea rows="10" id="courses" name="courses" type="text" class="form-control"><?php echo $courses; ?></textarea>
                            <?php full_ckeditor('courses', '700px', '700px'); ?>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <label class="col-md-4 control-label">Facilities</label>
                        </div>
                        <div class="col-md-8">
                            <?php
                            $facilities = formValue('facilities', $aContentInfo);
                            ?>
                            <textarea rows="10" id="facilities" name="facilities" type="text" class="form-control"><?php echo $facilities; ?></textarea>
                            <?php full_ckeditor('facilities', '700px', '700px'); ?>
                        </div>
                    </div>

                    <div class="col-md-12 text-center mt-3">

                    <div class="col-md-7 col-md-offset-5">
                        <input type="hidden" name="submitform" id="submitform" value="submit">
                        <button type="button" onclick="formValidate('form1')" class="btn btn-primary btn-md">Save</button>
                        &nbsp;&nbsp;&nbsp;
                        <button type="button" class="btn btn-danger btn-md" onclick="history.go(-1)">Cancel</button>
                    </div>

                </fieldset>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>