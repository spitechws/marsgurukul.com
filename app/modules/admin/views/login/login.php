<?php require_once(modulePath('admin') . 'partials/header.php'); ?>
<div class="row">
    <div class="col-12 col-md-4 offset-md-4">
        <div class="card login-box">
            <div class="form-group text-center">
                <a href="<?php echo base_url() ?>"><?php site_logo(); ?></a>
            </div>
            <div class="card-header">Login</div>
            <div class="card-body">
                <?php show_message(); ?>
                <?php
                $aAttributes = array("id" => "form1", "role" => "form");
                echo form_open('', $aAttributes);
                ?>
                <fieldset>
                    <div class="mb-3">
                        <?php
                        $email = '';
                        if (isset($_POST['email'])) {
                            $email = $_POST['email'];
                        }
                        ?>
                        <input class="form-control" placeholder="E-mail" name="email" id="email" type="email" autofocus="" validate="Required" onkeypress="return submitOnEnter('save', event)" />
                        <div id="error_email" class="error"><?php echo form_error('email') ?></div>
                    </div>
                    <div class="mb-3">
                        <?php
                        $password = '';
                        if (isset($_POST['password'])) {
                            $password = $_POST['password'];
                        }
                        ?>
                        <input class="form-control" placeholder="Password" name="password" id="password" type="password" value="" validate="Required" onkeypress="return submitOnEnter('save', event)">
                        <div id="error_password" class="error"><?php echo form_error('password') ?></div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input name="remember" type="checkbox" value="Remember Me" class="form-check-input"><?php echo lang('Remember Me') ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="hidden" name="submitform" id="submitform" value="submit">
                        <a onclick="formValidate('form1')" class="btn btn-primary" id="save"><?php echo lang('Login') ?></a>
                    </div>

                    <div class="mb-3">
                        <div class="col-sm-12 text-center">
                            <a href="<?php echo adminURL() ?>forgot_password/">
                                <?php echo lang('Forgot Password') ?>?</a>
                        </div>
                    </div>
                </fieldset>
                <?php
                echo form_close();
                ?>
            </div>
        </div>
    </div><!-- /.col-->
</div><!-- /.row -->
<?php require_once(modulePath('admin') . 'partials/footer.php'); ?>