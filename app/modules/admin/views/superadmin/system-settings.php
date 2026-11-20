<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-cog"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Configure system-wide settings</p>
        </div>
    </div>

    <?php
    $attribute = array(
        "id" => "form1", "method" => "post",
        "class" => "form-horizontal", 'enctype' => 'multipart/form-data'
    );
    echo form_open('', $attribute);
    ?>

    <?php echo showMessage(); ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-paint-brush"></i> Theme & Appearance
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Theme <span class="required">*</span></label>
                <?php
                $site_theme = '';
                if (isset($_POST['site_theme'])) {
                    $site_theme = $_POST['site_theme'];
                } elseif (isset($aContentInfo->site_theme)) {
                    $site_theme = $aContentInfo->site_theme;
                }
                $aOption = getSiteThemes();
                $attribute = 'validate="Required" id="site_theme" class="form-select"';
                echo form_dropdown('site_theme', $aOption, $site_theme, $attribute);
                ?>
                <div id="error_site_theme" class="error"><?php echo form_error('site_theme') ?></div>
            </div>

            <div class="form-field">
                <label class="form-label">Copyright Text <span class="required">*</span></label>
                <?php
                $copyright_text = '';
                if (isset($_POST['copyright_text'])) {
                    $copyright_text = $_POST['copyright_text'];
                } elseif (isset($aContentInfo->copyright_text)) {
                    $copyright_text = $aContentInfo->copyright_text;
                }
                ?>
                <input validate="Required" id="copyright_text" name="copyright_text" type="text" class="form-input" value="<?php echo $copyright_text; ?>">
                <div id="error_copyright_text" class="error"><?php echo form_error('copyright_text') ?></div>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-map-marker"></i> Google Integration
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Google Map URL <span class="required">*</span></label>
                <p class="hint-text"><a href="https://www.google.com/maps/" target="_blank">Generate Google Map URL</a></p>
                <?php
                $google_map = '';
                if (isset($_POST['google_map'])) {
                    $google_map = $_POST['google_map'];
                } elseif (isset($aContentInfo->google_map)) {
                    $google_map = $aContentInfo->google_map;
                }
                ?>
                <textarea rows="5" validate="Required" id="google_map" name="google_map" class="form-textarea"><?php echo $google_map; ?></textarea>
                <div id="error_google_map" class="error"><?php echo form_error('google_map') ?></div>
            </div>

            <div class="form-field">
                <label class="form-label">Google Analytics Code</label>
                <?php
                $google_analytics_code = '';
                if (isset($_POST['google_analytics_code'])) {
                    $google_analytics_code = $_POST['google_analytics_code'];
                } elseif (isset($aContentInfo->google_analytics_code)) {
                    $google_analytics_code = $aContentInfo->google_analytics_code;
                }
                ?>
                <textarea rows="5" id="google_analytics_code" name="google_analytics_code" class="form-textarea"><?php echo $google_analytics_code ?></textarea>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <input type="hidden" name="submitform" id="submitform" value="submit">
        <button type="button" onclick="formValidate('form1')" class="btn-save">Save Settings</button>
        <button type="button" class="btn-cancel" onclick="history.go(-1)">Cancel</button>
    </div>

    <?php echo form_close(); ?>
</div>
