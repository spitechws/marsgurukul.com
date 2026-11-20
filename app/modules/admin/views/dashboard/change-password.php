<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-key"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Change your account password</p>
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
            <i class="fa fa-lock"></i> Password Information
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Old Password <span class="required">*</span></label>
                <?php
                $password = '';
                if (isset($_POST['password'])) {
                    $password = $_POST['password'];
                } elseif (isset($aContentInfo->password)) {
                    $password = $aContentInfo->password;
                }
                ?>
                <input id="password" name="password" validate="Required" type="password" placeholder="Old Password" class="form-input" value="<?php echo $password ?>">
                <div class="error" id="error_password"></div>
            </div>

            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">New Password <span class="required">*</span></label>
                    <?php
                    $new_password = '';
                    if (isset($_POST['new_password'])) {
                        $new_password = $_POST['new_password'];
                    }
                    ?>
                    <input id="new_password" name="new_password" validate="Required" type="password" placeholder="New Password" class="form-input" value="<?php echo $new_password ?>">
                    <div class="error" id="error_new_password"></div>
                </div>

                <div class="form-field">
                    <label class="form-label">Re-enter Password <span class="required">*</span></label>
                    <?php
                    $re_password = '';
                    if (isset($_POST['re_password'])) {
                        $re_password = $_POST['re_password'];
                    }
                    ?>
                    <input id="re_password" name="re_password" validate="Required" type="password" placeholder="Re-enter Password" class="form-input" value="<?php echo $re_password ?>">
                    <div class="error" id="error_re_password"></div>
                </div>
            </div>

            <?php if (isSuperadmin()) { ?>
                <div style="padding: 15px; background: #fff3cd; border-left: 4px solid #ffc107; border-radius: 4px; margin-top: 15px;">
                    <i class="fa fa-exclamation-triangle" style="color: #ffc107;"></i>
                    <span style="color: #856404;"> Superadmin Password Change Not Allowed</span>
                </div>
            <?php } ?>

            <div class="form-actions">
                <?php if (!isSuperadmin()) { ?>
                    <input type="hidden" name="submitform" id="submitform" value="submit">
                    <button type="button" onclick="formValidate('form1')" class="btn-save">Update Password</button>
                <?php } ?>
            </div>
        </div>
    </div>

    <?php echo form_close(); ?>
</div>
