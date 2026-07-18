<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-user"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Update your profile information</p>
        </div>
    </div>

    <?php showMessage(); ?>

    <?php
    $edit_id = 0;
    $activeClass = '';
    if (isset($aContentInfo->user_id)) {
        $edit_id = $aContentInfo->user_id;
        $activeClass = 'hide';
    }
    $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal");
    echo form_open('', $attribute);
    echo form_hidden('user_id', $edit_id);
    ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-id-card"></i> Profile Information
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Name <span class="required">*</span></label>
                <?php
                $name = '';
                if (isset($_POST['name'])) {
                    $name = $_POST['name'];
                } elseif (isset($aContentInfo->name)) {
                    $name = $aContentInfo->name;
                } ?>
                <input id="name" name="name" validate="Required" type="text" placeholder="Name" class="form-input" value="<?php echo $name ?>">
                <div class="error" id="error_name"></div>
            </div>

            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Mobile <span class="required">*</span></label>
                    <?php
                    $mobile = '';
                    if (isset($_POST['mobile'])) {
                        $mobile = $_POST['mobile'];
                    } elseif (isset($aContentInfo->mobile)) {
                        $mobile = $aContentInfo->mobile;
                    } ?>
                    <input id="mobile" name="mobile" type="text" class="form-input" placeholder="Mobile Number" value="<?php echo $mobile ?>">
                    <div id="error_mobile" class="error"><?php echo form_error('mobile') ?></div>
                </div>

                <div class="form-field">
                    <label class="form-label">Email <span class="required">*</span></label>
                    <?php
                    $email = '';
                    if (isset($_POST['email'])) {
                        $email = $_POST['email'];
                    } elseif (isset($aContentInfo->email)) {
                        $email = $aContentInfo->email;
                    } ?>
                    <input disabled="disabled" id="email" name="email" type="text" class="form-input" style="background: #e9ecef; cursor: not-allowed;" placeholder="Email Id" value="<?php echo $email ?>">
                    <div id="error_email" class="error"><?php echo form_error('email') ?></div>
                </div>
            </div>

            <div class="form-actions">
                <input type="hidden" name="submitform" id="submitform" value="submit">
                <button type="button" onclick="formValidate('form1')" class="btn-save">Update Profile</button>
            </div>
        </div>
    </div>

    <?php echo form_close(); ?>
</div>
