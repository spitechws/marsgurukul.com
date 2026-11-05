<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-user-plus"></i> <?php echo $title; ?> : Manage</h2>
            <p class="page-subtitle">Add or edit contact information</p>
        </div>
        <a href="<?php echo $moduleUrl ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

    <?php
    $edit_id = 0;
    if (isset($aContentInfo->id)) {
        $edit_id = $aContentInfo->id;
    }
    $attribute = array("id" => "form1", "method" => "post", "class" => "admin-form", 'enctype' => 'multipart/form-data');
    echo form_open_multipart(currentURL(), $attribute);
    echo form_hidden('id', $edit_id);
    ?>

    <?php showMessage(); ?>

    <!-- Personal Information -->
    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-user"></i> Personal Information
        </div>
        <div class="form-card-body">
            <div class="form-row">
                <div class="form-col">
                    <div class="upload-section">
                        <label class="form-label">Photo</label>
                        <div class="photo-upload-box">
                            <?php formImage('photo', $aContentInfo, 'contact'); ?>
                        </div>
                    </div>
                </div>
                <div class="form-col-2">
                    <div class="form-field">
                        <label class="form-label">Title</label>
                        <?php
                        $category = formValue('title', $aContentInfo);
                        $attribute = 'id="title" class="form-select form-input"';
                        echo form_dropdown('title', CONSTACT_TITLE, $category, $attribute);
                        ?>
                    </div>
                    <div class="form-field">
                        <label class="form-label">Name <span class="required">*</span></label>
                        <?php
                        $name = formValue('name', $aContentInfo);
                        ?>
                        <input id="name" name="name" validate="Required" type="text" class="form-input" value="<?php echo $name ?>" placeholder="Enter full name">
                        <div class="error" id="error_name"></div>
                    </div>
                    <div class="form-field">
                        <label class="form-label">Mobile</label>
                        <?php
                        $mobile = formValue('mobile', $aContentInfo);
                        ?>
                        <input id="mobile" name="mobile" type="text" class="form-input" value="<?php echo $mobile ?>" placeholder="Enter mobile number">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Professional Details -->
    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-briefcase"></i> Professional Details
        </div>
        <div class="form-card-body">
            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Qualification</label>
                    <?php
                    $value = formValue('qualification', $aContentInfo);
                    ?>
                    <input id="qualification" name="qualification" type="text" class="form-input" value="<?php echo $value ?>" placeholder="e.g. M.Sc, B.Ed">
                    <div class="error" id="error_qualification"></div>
                </div>
                <div class="form-field">
                    <label class="form-label">Subject</label>
                    <?php
                    $value = formValue('Subject', $aContentInfo);
                    ?>
                    <input id="Subject" name="Subject" type="text" class="form-input" value="<?php echo $value ?>" placeholder="e.g. Mathematics, Science">
                    <div class="error" id="error_Subject"></div>
                </div>
            </div>
            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Department</label>
                    <?php
                    $aOption = array_merge(['' => '-Select-'], DEPARTMENT_LIST);
                    $value = formValue('department', $aContentInfo);
                    $attribute = 'id="department" class="form-select form-input"';
                    echo form_dropdown('department', $aOption, $value, $attribute);
                    ?>
                    <div class="error" id="error_department"></div>
                </div>
                <div class="form-field">
                    <label class="form-label">Designation</label>
                    <?php
                    $aOption = array_merge(['' => '-Select-'], CONSTACT_DESIGNATION_LIST);
                    $value = formValue('designation', $aContentInfo);
                    $attribute = 'id="designation" class="form-select form-input"';
                    echo form_dropdown('designation', $aOption, $value, $attribute);
                    ?>
                    <div class="error" id="error_designation"></div>
                </div>
                <div class="form-field">
                    <label class="form-label">Section <span class="required">*</span></label>
                    <?php
                    $aOption = array_merge(['' => '-Select-'], STAFF_SECTION_LIST);
                    $value = formValue('staff_section', $aContentInfo);
                    $attribute = 'id="staff_section" class="form-select form-input"';
                    echo form_dropdown('staff_section', $aOption, $value, $attribute);
                    ?>
                    <div class="error" id="error_staff_section"></div>
                </div>
            </div>
            <div class="form-field-full">
                <label class="form-label">Message</label>
                <?php
                $value = formValue('message', $aContentInfo);
                ?>
                <textarea rows="5" id="message" name="message" class="form-input form-textarea" placeholder="Enter message or notes..."><?php echo $value ?></textarea>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-actions">
        <input type="hidden" name="submitform" id="submitform" value="submit">
        <button type="button" onclick="formValidate('form1')" class="btn-form-save">
            <i class="fa fa-save"></i> Save Contact
        </button>
        <button type="button" class="btn-form-cancel" onclick="history.go(-1)">
            <i class="fa fa-times"></i> Cancel
        </button>
    </div>

    <?php echo form_close(); ?>
</div>

<style>
.admin-page {
    padding: 20px;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.page-header h2 {
    font-size: 22px;
    font-weight: 700;
    color: #05264E;
    margin: 0;
}

.page-header h2 i {
    color: #E4C01F;
    margin-right: 8px;
}

.page-subtitle {
    color: #888;
    font-size: 13px;
    margin: 4px 0 0 0;
}

.btn-page-back {
    background: #fff;
    color: #05264E;
    border: 1px solid #d0d7e2;
    padding: 9px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-page-back:hover {
    background: #05264E;
    color: #fff;
    border-color: #05264E;
}

.btn-page-back i {
    margin-right: 6px;
}

/* Form Card */
.form-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(5, 38, 78, 0.06);
    margin-bottom: 20px;
    overflow: hidden;
    border: 1px solid #e8ecf1;
}

.form-card-header {
    background: linear-gradient(135deg, #05264E, #0a3a6b);
    color: #fff;
    padding: 12px 18px;
    font-size: 14px;
    font-weight: 600;
}

.form-card-header i {
    color: #E4C01F;
    margin-right: 8px;
}

.form-card-body {
    padding: 24px 20px;
}

/* Form Layout */
.form-row {
    display: flex;
    gap: 24px;
}

.form-col {
    flex: 0 0 200px;
}

.form-col-2 {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.form-row-2col {
    display: flex;
    gap: 20px;
    margin-bottom: 16px;
}

.form-row-2col > * {
    flex: 1;
}

.form-field-full {
    margin-top: 8px;
}

/* Upload Section */
.upload-section {
    margin-bottom: 0;
}

.photo-upload-box {
    border: 2px dashed #d0d7e2;
    border-radius: 12px;
    padding: 16px;
    text-align: center;
    transition: all 0.3s ease;
    background: #f8f9fb;
}

.photo-upload-box:hover {
    border-color: #E4C01F;
    background: #fffef5;
}

/* Form Labels & Inputs */
.form-label {
    font-size: 13px;
    font-weight: 600;
    color: #333;
    margin-bottom: 6px;
    display: block;
}

.form-input {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #d0d7e2;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    background: #fff;
}

.form-input:focus {
    border-color: #E4C01F;
    box-shadow: 0 0 0 3px rgba(228, 192, 31, 0.15);
    outline: none;
}

.form-textarea {
    resize: vertical;
    min-height: 100px;
}

.form-select.form-input {
    appearance: auto;
}

/* Error */
.error {
    color: #dc3545;
    font-size: 12px;
    margin-top: 4px;
}

/* Action Buttons */
.form-actions {
    display: flex;
    gap: 12px;
    padding: 20px 0;
}

.btn-form-save {
    background: linear-gradient(135deg, #05264E, #0a3a6b);
    color: #fff;
    border: none;
    padding: 12px 28px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-form-save:hover {
    background: linear-gradient(135deg, #E4C01F, #f0d04a);
    color: #05264E;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(5, 38, 78, 0.2);
}

.btn-form-save i {
    margin-right: 6px;
}

.btn-form-cancel {
    background: #fff;
    color: #666;
    border: 1px solid #d0d7e2;
    padding: 12px 28px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-form-cancel:hover {
    background: #f5f5f5;
    color: #333;
}

.btn-form-cancel i {
    margin-right: 6px;
}

@media (max-width: 768px) {
    .admin-page {
        padding: 12px;
    }
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    .form-row {
        flex-direction: column;
    }
    .form-col {
        flex: 1;
    }
    .form-row-2col {
        flex-direction: column;
    }
    .form-actions {
        flex-direction: column;
    }
    .btn-form-save,
    .btn-form-cancel {
        width: 100%;
        text-align: center;
    }
}
</style>
