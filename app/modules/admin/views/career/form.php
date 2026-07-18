<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-briefcase"></i> <?php echo $title; ?> : Manage</h2>
            <p class="page-subtitle">Add or edit job listings</p>
        </div>
        <a href="<?php echo $moduleUrl ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

    <?php
    $edit_id = 0;
    $activeClass = '';
    if (isset($aContentInfo->career_id)) {
        $edit_id = $aContentInfo->career_id;
        $activeClass = 'hide';
    }
    $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal");
    echo form_open_multipart('', $attribute);
    echo form_hidden('career_id', $edit_id);
    ?>

    <?php showMessage(); ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-info-circle"></i> Job Details
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Job Title <span class="required">*</span></label>
                <?php
                $job_title = '';
                if (isset($_POST['job_title'])) {
                    $job_title = $_POST['job_title'];
                } elseif (isset($aContentInfo->job_title)) {
                    $job_title = $aContentInfo->job_title;
                }
                ?>
                <input id="job_title" name="job_title" validate="Required" type="text" placeholder="Job Title" class="form-input" value="<?php echo $job_title ?>">
                <div class="error" id="error_job_title"></div>
            </div>

            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Salary (in Rs. Per Month)</label>
                    <?php
                    $salary = '';
                    if (isset($_POST['salary'])) {
                        $salary = $_POST['salary'];
                    } elseif (isset($aContentInfo->salary)) {
                        $salary = $aContentInfo->salary;
                    }
                    $aOption = salary();
                    $attribute = 'id="salary" class="form-select"';
                    echo form_dropdown('salary', $aOption, $salary, $attribute);
                    ?>
                </div>

                <div class="form-field">
                    <label class="form-label">Job Type <span class="required">*</span></label>
                    <?php
                    $job_type = '';
                    if (isset($_POST['job_type'])) {
                        $job_type = $_POST['job_type'];
                    } elseif (isset($aContentInfo->job_type)) {
                        $job_type = $aContentInfo->job_type;
                    }
                    $aOption = job_type();
                    $attribute = 'id="job_type" class="form-select"';
                    echo form_dropdown('job_type', $aOption, $job_type, $attribute);
                    ?>
                </div>
            </div>

            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Work Mode <span class="required">*</span></label>
                    <?php
                    $work_mode = '';
                    if (isset($_POST['work_mode'])) {
                        $work_mode = $_POST['work_mode'];
                    } elseif (isset($aContentInfo->work_mode)) {
                        $work_mode = $aContentInfo->work_mode;
                    }
                    $aOption = work_mode();
                    $attribute = 'id="work_mode" class="form-select"';
                    echo form_dropdown('work_mode', $aOption, $work_mode, $attribute);
                    ?>
                </div>

                <div class="form-field">
                    <label class="form-label">No. of Posts <span class="required">*</span></label>
                    <?php
                    $posts = '';
                    if (isset($_POST['posts'])) {
                        $posts = $_POST['posts'];
                    } elseif (isset($aContentInfo->posts)) {
                        $posts = $aContentInfo->posts;
                    }
                    ?>
                    <input id="posts" name="posts" validate="Required" type="number" placeholder="No. of Posts" min="1" class="form-input" value="<?php echo $posts ?>">
                    <div class="error" id="error_posts"></div>
                </div>
            </div>

            <div class="form-field">
                <label class="form-label">Location <span class="required">*</span></label>
                <?php
                $location = '';
                if (isset($_POST['location'])) {
                    $location = $_POST['location'];
                } elseif (isset($aContentInfo->location)) {
                    $location = $aContentInfo->location;
                }
                ?>
                <input id="location" name="location" validate="Required" type="text" class="form-input" value="<?php echo $location ?>">
                <div class="error" id="error_location"></div>
            </div>

            <div class="form-field">
                <label class="form-label">Job Description</label>
                <?php
                $job_description = '';
                if (isset($_POST['job_description'])) {
                    $job_description = $_POST['job_description'];
                } elseif (isset($aContentInfo->job_description)) {
                    $job_description = $aContentInfo->job_description;
                }
                ?>
                <textarea id="job_description" name="job_description" placeholder="Job Description" class="form-textarea"><?php echo $job_description ?></textarea>
                <?php full_ckeditor('job_description', '700px', '700px'); ?>
                <div class="error" id="error_job_description"></div>
            </div>

            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Hr Contact <span class="required">*</span></label>
                    <?php
                    $hr_contact = '';
                    if (isset($_POST['hr_contact'])) {
                        $hr_contact = $_POST['hr_contact'];
                    } elseif (isset($aContentInfo->hr_contact)) {
                        $hr_contact = $aContentInfo->hr_contact;
                    }
                    ?>
                    <input placeholder="Mobile,Email Id" id="hr_contact" name="hr_contact" validate="Required" type="text" class="form-input" value="<?php echo $hr_contact ?>">
                    <div class="error" id="error_hr_contact"></div>
                </div>

                <div class="form-field">
                    <label class="form-label">Status</label>
                    <?php
                    $status = '';
                    if (isset($_POST['status'])) {
                        $status = $_POST['status'];
                    } elseif (isset($aContentInfo->status)) {
                        $status = $aContentInfo->status;
                    }
                    $aOption = status();
                    $attribute = 'id="status" class="form-select"';
                    echo form_dropdown('status', $aOption, $status, $attribute);
                    ?>
                </div>
            </div>

            <div class="form-actions">
                <input type="hidden" name="submitform" id="submitform" value="submit">
                <button type="button" onclick="formValidate('form1')" class="btn-save">Save</button>
                <button type="button" class="btn-cancel" onclick="history.go(-1)">Cancel</button>
            </div>
        </div>
    </div>

    <?php echo form_close(); ?>
</div>
