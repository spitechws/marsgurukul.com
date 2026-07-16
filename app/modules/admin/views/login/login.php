<?php require_once(modulePath('admin') . 'partials/header.php'); ?>
</div><!-- Close header.php container for full-screen login -->

<div class="login-page-wrapper">
    <div class="login-page-bg">
        <div class="login-decor login-decor-1"></div>
        <div class="login-decor login-decor-2"></div>
        <div class="login-decor login-decor-3"></div>
        <div class="login-decor login-decor-4"></div>
    </div>

    <div class="login-card-container">
        <div class="login-card">
            <!-- Logo Section -->
            <div class="login-logo-section">
                <!-- DEBUG START -->
                
                <!-- DEBUG END -->
                <?php
                $logo = config_item('site_logo');
                $site_name = config_item('site_name') ?: 'School Admin';
                if (!empty($logo)) {
                    $logo_src = config_item('media_url') . 'site_settings/' . $logo;
                ?>
                    <img src="<?php echo $logo_src; ?>" alt="<?php echo $site_name; ?>" class="site-logo" onerror="this.style.display='none'">
                <?php } ?>
           
                
            </div>

            <!-- Form Section -->
            <div class="login-form-section">
                <h2 class="login-form-title">Welcome Back!</h2>
                <p class="login-form-subtitle">Sign in to access your dashboard</p>

                <?php showMessage(); ?>

                <?php
                $aAttributes = array("id" => "form1", "role" => "form");
                echo form_open('', $aAttributes);
                ?>
                <fieldset>
                    <div class="login-input-group">
                        <?php
                        $email = '';
                        if (isset($_POST['email'])) {
                            $email = $_POST['email'];
                        }
                        ?>
                        <input placeholder="Email Address" name="email" id="email" type="email" autofocus validate="Required" onkeypress="return submitOnEnter('save', event)" value="<?php echo $email; ?>" />
                        <i class="bi bi-envelope login-input-icon"></i>
                        <div id="error_email" class="error"><?php echo form_error('email') ?></div>
                    </div>

                    <div class="login-input-group">
                        <?php
                        $password = '';
                        if (isset($_POST['password'])) {
                            $password = $_POST['password'];
                        }
                        ?>
                        <input placeholder="Password" name="password" id="password" type="password" value="" validate="Required" onkeypress="return submitOnEnter('save', event)">
                        <i class="bi bi-lock login-input-icon"></i>
                        <div id="error_password" class="error"><?php echo form_error('password') ?></div>
                    </div>

                    <!-- <div class="login-remember">
                        <input name="remember" type="checkbox" value="Remember Me" id="remember_me">
                        <label for="remember_me"><?php echo lang('Remember Me') ?></label>
                    </div> -->

                    <input type="hidden" name="submitform" id="submitform" value="submit">
                    <button type="button" onclick="formValidate('form1')" class="login-btn" id="save">
                        <i class="bi bi-box-arrow-in-right"></i>&nbsp; <?php echo lang('Login') ?>
                    </button>

                    <!-- <div class="login-forgot">
                        <a href="<?php echo adminURL() ?>forgot_password/">
                            <i class="bi bi-question-circle"></i> <?php echo lang('Forgot Password') ?>?
                        </a>
                    </div> -->
                </fieldset>
                <?php echo form_close(); ?>
            </div>

            <!-- Footer -->
            <div class="login-card-footer">
                <small>&copy; <?php echo date('Y'); ?> <?php echo $site_name; ?>. All Rights Reserved.</small>
            </div>
        </div>
    </div>
</div>

<div class="container"><!-- Reopen for footer.php to close -->
<?php require_once(modulePath('admin') . 'partials/footer.php'); ?>
