<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-users"></i> <?php echo $title; ?> : Manage</h2>
            <p class="page-subtitle">Add or edit admin user</p>
        </div>
        <a href="<?php echo $moduleUrl ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

    <?php
    $edit_id = 0;
    $activeClass = '';
    if (isset($aContentInfo->user_id)) {
        $edit_id = $aContentInfo->user_id;
        $activeClass = 'hide';
    }
    $attribute = array("id" => "form1", "method" => "post", "class" => "admin-form");
    echo form_open('', $attribute);
    echo form_hidden('user_id', $edit_id);
    ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-user"></i> User Information
        </div>
        <div class="form-card-body">
            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">User Role <span class="required">*</span></label>
                    <?php
                    $role_id = '';
                    if (isset($_POST['role_id'])) {
                        $role_id = $_POST['role_id'];
                    } elseif (isset($aContentInfo->role_id)) {
                        $role_id = $aContentInfo->role_id;
                    }
                    $aOption = array('' => 'Select User Role');
                    if (isset($aRole) && is_array($aRole) && !empty($aRole)) {
                        foreach ($aRole as $key => $value) {
                            $aOption[$value->role_id] = $value->role;
                        }
                    }
                    $attribute = 'id="role_id" class="form-select form-input" validate="Required" ';
                    echo form_dropdown('role_id', $aOption, $role_id, $attribute);
                    ?>
                    <div class="error" id="error_role_id"></div>
                </div>
                <div class="form-field">
                    <label class="form-label">Status <span class="required">*</span></label>
                    <?php
                    $status = '';
                    if (isset($_POST['status'])) {
                        $status = $_POST['status'];
                    } elseif (isset($aContentInfo->status)) {
                        $status = $aContentInfo->status;
                    }
                    $aOption = array('1' => 'Active', "0" => "Inactive");
                    $attribute = 'id="status" class="form-select form-input" validate="Required" ';
                    echo form_dropdown('status', $aOption, $status, $attribute);
                    ?>
                    <div class="error" id="error_status"></div>
                </div>
            </div>
            <div class="form-field">
                <label class="form-label">Name <span class="required">*</span></label>
                <?php
                $name = '';
                if (isset($_POST['name'])) {
                    $name = $_POST['name'];
                } elseif (isset($aContentInfo->name)) {
                    $name = $aContentInfo->name;
                }
                ?>
                <input id="name" name="name" validate="Required" type="text" placeholder="Enter full name" class="form-input" value="<?php echo $name ?>">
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
                    }
                    ?>
                    <input validate="Required|Mobile" id="mobile" name="mobile" type="text" class="form-input" placeholder="Mobile number" value="<?php echo $mobile ?>">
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
                    }
                    ?>
                    <input validate="Required|Email" id="email" name="email" type="text" class="form-input" placeholder="Email address" value="<?php echo $email ?>">
                    <div id="error_email" class="error"><?php echo form_error('email') ?></div>
                </div>
            </div>
            <div class="form-field <?php echo $activeClass ?>">
                <label class="form-label">Password <span class="required">*</span></label>
                <?php
                $password = '';
                if (isset($_POST['password'])) {
                    $password = $_POST['password'];
                } elseif (isset($aContentInfo->password)) {
                    $password = $aContentInfo->password;
                }
                ?>
                <input validate="Required" id="password" name="password" type="password" class="form-input" value="<?php echo $password ?>">
                <div id="error_password" class="error"><?php echo form_error('password') ?></div>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <input type="hidden" name="submitform" id="submitform" value="submit">
        <button type="button" onclick="formValidate('form1')" class="btn-form-save">
            <i class="fa fa-save"></i> Save User
        </button>
        <button type="button" class="btn-form-cancel" onclick="history.go(-1)">
            <i class="fa fa-times"></i> Cancel
        </button>
    </div>

    <?php echo form_close(); ?>
</div>
