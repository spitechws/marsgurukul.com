<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-heading p-2"><?php echo $title; ?> : Manage</div>
            <div class="panel-body">
                <?php
                $attribute = array(
                    "id" => "form1", "method" => "post",
                    "class" => "form-horizontal", 'enctype' => 'multipart/form-data'
                );
                echo form_open('', $attribute);
                ?>

                <div class="text-center">
                    <?php echo show_message(); ?>
                </div>
                <div class="col-md-12">
                    <div class="panel panel-primary mt-2">
                        <div class="panel-heading p-2">System Settings</div>
                        <div class="panel-body">

                            <div class="form-group mt-2">
                                <div class="row">
                                    <label class="col-md-2">Theme<span class="required">*</span></label>
                                    <div class="col-md-10">
                                        <?php
                                        $site_theme = '';
                                        if (isset($_POST['site_theme'])) {
                                            $site_theme = $_POST['site_theme'];
                                        } elseif (isset($aContentInfo->site_theme)) {
                                            $site_theme = $aContentInfo->site_theme;
                                        }
                                        $aOption = getSiteThemes();
                                        $attribute = 'validate="Required" id="site_theme" class="form-control"';
                                        echo form_dropdown('site_theme', $aOption, $site_theme, $attribute);
                                        ?>
                                        <div id="error_site_theme" class="error"><?php echo form_error('site_theme') ?></div>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <label class="col-md-2">Google Map URL<span class="required">*</span></label>
                                    <div class="col-md-10">
                                        <a href="https://www.google.com/maps/" target="_blank">Generate Google Map URL</a>
                                        <?php
                                        $google_map = '';
                                        if (isset($_POST['google_map'])) {
                                            $google_map = $_POST['google_map'];
                                        } elseif (isset($aContentInfo->google_map)) {
                                            $google_map = $aContentInfo->google_map;
                                        }
                                        ?>
                                        <textarea rows="10" placeholder="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3696.677971911795!2d82.13756521495111!3d22.100111985427983!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a280bdf98d2b4b1%3A0x299f193aa4e98fb3!2sKiran%20Realty!5e0!3m2!1sen!2sin!4v1626786062727!5m2!1sen!2sin" validate="Required" id="google_map" name="google_map" class="form-control"><?php echo $google_map; ?></textarea>
                                        <div id="error_google_map" class="error"><?php echo form_error('google_map') ?></div>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <label class="col-md-2">Copyright Text<span class="required">*</span></label>
                                    <div class="col-md-10">
                                        <?php
                                        $copyright_text = '';
                                        if (isset($_POST['copyright_text'])) {
                                            $copyright_text = $_POST['copyright_text'];
                                        } elseif (isset($aContentInfo->copyright_text)) {
                                            $copyright_text = $aContentInfo->copyright_text;
                                        }
                                        ?>
                                        <input validate="Required" id="copyright_text" name="copyright_text" type="text" class="form-control" value="<?php echo $copyright_text; ?>">
                                        <div id="error_copyright_text" class="error"><?php echo form_error('copyright_text') ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <label class="col-md-2">Google Analytics</label>
                                    <div class="col-md-10">
                                        <?php
                                        $google_analytics_code = '';
                                        if (isset($_POST['google_analytics_code'])) {
                                            $google_analytics_code = $_POST['google_analytics_code'];
                                        } elseif (isset($aContentInfo->google_analytics_code)) {
                                            $google_analytics_code = $aContentInfo->google_analytics_code;
                                        }
                                        ?>
                                        <textarea rows="10" id="google_analytics_code" name="google_analytics_code" class="form-control"><?php echo $google_analytics_code ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Form actions -->
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <input type="hidden" name="submitform" id="submitform" value="submit">
                            <button type="button" onclick="formValidate('form1')" class="btn btn-primary btn-md">Save</button>
                            &nbsp;&nbsp;&nbsp;
                            <button type="button" class="btn btn-danger btn-md" onclick="history.go(-1)">Cancel</button>
                        </div>
                    </div>

                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div><!--/.row-->