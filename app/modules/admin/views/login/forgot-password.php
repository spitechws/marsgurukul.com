<?php require_once(modulePath('admin') . 'partials/header.php'); ?>
<div class="row">
    <div class=" col-md-4 offset-md-4  ">
        <div class="card login-box">
            <div class="form-group text-center">
                <a href="<?php echo adminURL() ?>"><?php site_logo(); ?></a>
            </div>
            <div class="card-header">
                <?php echo lang('Password Reset'); ?>
            </div>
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
                        <input class="form-control" placeholder="<?php echo lang('Email') ?>" name="email" id="email" type="email" autofocus="" validate="Required" />
                        <div id="error_email" class="error">
                            <?php echo form_error('email') ?>
                        </div>
                    </div>

                    <div class="text-center">
                        <input type="hidden" name="submitform" id="submitform" value="submit">
                        <a onclick="formValidate('form1')" class="btn btn-primary">
                            <?php echo lang('Send New Password To Email'); ?>
                        </a>
                    </div>

                </fieldset>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
    <!-- /.col-->
</div>
<!-- /.row -->
<?php require_once(modulePath('admin') . 'partials/footer.php'); ?>