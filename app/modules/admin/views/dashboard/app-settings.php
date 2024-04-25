<div class="card">
    <div class="card-header"><?php echo $title; ?></div>
    <div class="card-body">
        <?php
        $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal", 'enctype' => 'multipart/form-data');
        echo form_open('', $attribute);
        ?>
        <div class="text-center">
            <?php echo show_message(); ?>
        </div>
        <div class="col-md-12">

            <div class="card">
                <div class="card-header"><?php echo lang('Logo Settings') ?></div>
                <div class="card-body">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-6 image-upload" title="<?php echo lang('Click on image to browse image') ?>">
                                <div><label><?php echo lang('Site Logo') ?>
                                        <span class="required">*</span></label>
                                </div>
                                <?php
                                $site_logo = '';
                                $validate_image = 'validate="Required"';
                                if (isset($aContentInfo->site_logo)) {
                                    $site_logo = $aContentInfo->site_logo;
                                    $validate_image = '';
                                }
                                ?>
                                <label for="site_logo">
                                    <?php
                                    $attribute = array('id' => 'site_logo_preview', 'height' => '100', 'width' => '300', 'alt' => 'site_logo');
                                    showImage($site_logo, $attribute, 'site_settings');
                                    ?>
                                </label>
                                <input type="hidden" name="old_site_logo" value="<?php echo $site_logo ?>">
                                <input id="site_logo" name="site_logo" onchange="previewImg(this, 'site_logo_preview')" <?php echo $validate_image ?> type="file">
                                <div class="text-hint"><?php echo lang('Click on image to browse image') ?></div>
                                <div class="error" id="error_site_logo"></div>
                            </div>
                            <div class="col-md-6 image-upload" title="<?php echo lang('Click on image to browse image') ?>">
                                <div><label><?php echo lang('Favicon') ?>
                                        <span class="required">*</span></label>
                                </div>
                                <?php
                                $site_favicon = '';
                                $validate_image = 'validate="Required"';
                                if (isset($aContentInfo->site_favicon)) {
                                    $site_favicon = $aContentInfo->site_favicon;
                                    $validate_image = '';
                                }
                                ?>
                                <label for="site_favicon">
                                    <?php
                                    $attribute = array('id' => 'site_favicon_preview', 'height' => '50', 'width' => '50', 'alt' => 'site_favicon');
                                    showImage($site_favicon, $attribute, 'site_settings');
                                    ?>
                                </label>
                                <input type="hidden" name="old_site_favicon" value="<?php echo $site_favicon ?>">
                                <input id="site_favicon" name="site_favicon" onchange="previewImg(this, 'site_favicon_preview')" <?php echo $validate_image ?> type="file">
                                <div class="text-hint"><?php echo lang('Click on image to browse image') ?></div>
                                <div class="error" id="error_site_favicon"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <label class="col-md-4">Logo (Width*Height)<span class="required">*</span></label>
                                <div class="col-md-4">
                                    <?php
                                    $logo_width = '';
                                    if (isset($_POST['logo_width'])) {
                                        $logo_width = $_POST['logo_width'];
                                    } elseif (isset($aContentInfo->logo_width)) {
                                        $logo_width = $aContentInfo->logo_width;
                                    }
                                    ?>
                                    <input id="logo_width" name="logo_width" validate="Required" type="number" class="form-control" value="<?php echo $logo_width; ?>">
                                    <div class="error" id="error_logo_width"></div>
                                </div>
                                <div class="col-md-4">
                                    <?php
                                    $logo_height = '';
                                    if (isset($_POST['logo_height'])) {
                                        $logo_height = $_POST['logo_height'];
                                    } elseif (isset($aContentInfo->logo_height)) {
                                        $logo_height = $aContentInfo->logo_height;
                                    }
                                    ?>
                                    <input id="logo_height" name="logo_height" validate="Required" type="number" class="form-control" value="<?php echo $logo_height ?>">
                                    <div class="error" id="error_logo_height"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-2">
                <div class="card-header p-2 text-white">Site Settings</div>
                <div class="card-body p-2">
                    <?php
                    foreach (APP_SETTINGS as $name => $label) {
                    ?>
                        <div class="form-group">
                            <div class="row">
                                <label class="col-md-4"><?php echo $label ?><span class="required">*</span></label>
                                <div class="col-md-8">
                                    <?php
                                    $value = formValue($name, $aContentInfo);
                                    ?>
                                    <input id="<?php echo $name ?>" name="<?php echo $name ?>" type="text" class="form-control" value="<?php echo $value ?>">
                                    <?php formError($name); ?>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
                <div class="card-footer">
                    <div class="form-group">
                        <div class="col-md-12 col-md-offset-4 mt-2">
                            <input type="hidden" name="submitform" id="submitform" value="submit">
                            <button type="submit" class="btn btn-primary btn-md"><?php echo lang('Save') ?></button>
                            &nbsp;&nbsp;&nbsp;
                            <button type="button" class="btn btn-danger btn-md" onclick="history.go(-1)"><?php echo lang('Cancel') ?></button>
                        </div>
                    </div>
                </div>
            </div>           
            <?php echo form_close(); ?>
        </div>
    </div>
</div>