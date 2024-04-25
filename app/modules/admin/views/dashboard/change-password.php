<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-heading p-2"><?php echo $title; ?> : Manage</div>
            <div class="panel-body mt-2">
                <?php show_message(); ?>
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
                <fieldset>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3 control-label">Old Password
                                <span class="required">*</span></label>
                            <div class="col-md-6">
                                <?php
                                $password = '';
                                if (isset($_POST['password'])) {
                                    $password = $_POST['password'];
                                } elseif (isset($aContentInfo->password)) {
                                    $password = $aContentInfo->password;
                                }
                                ?>
                                <input id="password" name="password" validate="Required" type="password" placeholder="Old Password" class="form-control" value="<?php echo $password ?>">
                                <div class="error" id="error_password"></div>
                            </div>
                        </div>

                    </div>

                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3 control-label">New Password
                                <span class="required">*</span></label>
                            <div class="col-md-6">
                                <?php
                                $new_password = '';
                                if (isset($_POST['new_password'])) {
                                    $new_password = $_POST['new_password'];
                                }
                                ?>
                                <input id="new_password" name="new_password" validate="Required" type="password" placeholder="New Password" class="form-control" value="<?php echo $new_password ?>">
                                <div class="error" id="error_new_password"></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3 control-label">Re Password
                                <span class="required">*</span></label>
                            <div class="col-md-6">
                                <?php
                                $re_password = '';
                                if (isset($_POST['re_password'])) {
                                    $re_password = $_POST['re_password'];
                                }
                                ?>
                                <input id="re_password" name="re_password" validate="Required" type="password" placeholder="Re Password" class="form-control" value="<?php echo $re_password ?>">
                                <div class="error" id="error_re_password"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Form actions -->
                    <div class="form-group">
                        <div class="col-md-9 col-md-offset-3 error" id="errorMessages">
                        </div>
                    </div>
                    <?php if (isSuperadmin()) { ?>
                        <div class="form-group">
                            <div class="col-md-12 text-red">
                                Superadmin Password Change Not Allowed
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-3">
                                <input type="hidden" name="submitform" id="submitform" value="submit">
                                <button type="button" onclick="formValidate('form1')" class="btn btn-primary btn-md">Save</button>
                            </div>
                        </div>
                    <?php } ?>
                </fieldset>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div><!--/.row-->