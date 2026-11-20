<div class="settings-page">
    <div class="settings-header">
        <h2><i class="fa fa-cog"></i> <?php echo $title; ?></h2>
        <p class="settings-subtitle">Manage your website branding and configuration</p>
    </div>

    <?php echo showMessage(); ?>

    <?php
    $attribute = array("id" => "form1", "method" => "post", "class" => "settings-form", 'enctype' => 'multipart/form-data');
    echo form_open('', $attribute);
    ?>

    <!-- Logo & Favicon Card -->
    <div class="settings-card">
        <div class="settings-card-header">
            <i class="fa fa-image"></i> Logo & Favicon
        </div>
        <div class="settings-card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="upload-box">
                        <label class="upload-label">Site Logo</label>
                        <?php
                        $site_logo = '';
                        $validate_image = 'validate="Required"';
                        if (isset($aContentInfo->site_logo)) {
                            $site_logo = $aContentInfo->site_logo;
                            $validate_image = '';
                        }
                        ?>
                        <label for="site_logo" class="upload-preview-label">
                            <?php
                            $attribute = array('id' => 'site_logo_preview', 'height' => '80', 'width' => '250', 'alt' => 'site_logo');
                            showImage($site_logo, $attribute, 'site_settings');
                            ?>
                            <div class="upload-hint"><i class="fa fa-cloud-upload"></i> Click to upload logo</div>
                        </label>
                        <input type="hidden" name="old_site_logo" value="<?php echo $site_logo ?>">
                        <input id="site_logo" name="site_logo" onchange="previewImg(this, 'site_logo_preview')" <?php echo $validate_image ?> type="file" accept="image/*">
                        <div class="error" id="error_site_logo"></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="upload-box">
                        <label class="upload-label">Favicon</label>
                        <?php
                        $site_favicon = '';
                        $validate_image = 'validate="Required"';
                        if (isset($aContentInfo->site_favicon)) {
                            $site_favicon = $aContentInfo->site_favicon;
                            $validate_image = '';
                        }
                        ?>
                        <label for="site_favicon" class="upload-preview-label favicon-label">
                            <?php
                            $attribute = array('id' => 'site_favicon_preview', 'height' => '48', 'width' => '48', 'alt' => 'site_favicon');
                            showImage($site_favicon, $attribute, 'site_settings');
                            ?>
                            <div class="upload-hint"><i class="fa fa-cloud-upload"></i> Click to upload favicon</div>
                        </label>
                        <input type="hidden" name="old_site_favicon" value="<?php echo $site_favicon ?>">
                        <input id="site_favicon" name="site_favicon" onchange="previewImg(this, 'site_favicon_preview')" <?php echo $validate_image ?> type="file" accept="image/*">
                        <div class="error" id="error_site_favicon"></div>
                    </div>
                </div>
            </div>

            <div class="logo-size-row">
                <label class="logo-size-label">Logo Dimensions (Width × Height)</label>
                <div class="logo-size-inputs">
                    <div class="size-input-group">
                        <label>Width (px)</label>
                        <?php
                        $logo_width = '';
                        if (isset($_POST['logo_width'])) {
                            $logo_width = $_POST['logo_width'];
                        } elseif (isset($aContentInfo->logo_width)) {
                            $logo_width = $aContentInfo->logo_width;
                        }
                        ?>
                        <input id="logo_width" name="logo_width" validate="Required" type="number" class="form-control size-input" value="<?php echo $logo_width; ?>" placeholder="e.g. 200">
                        <div class="error" id="error_logo_width"></div>
                    </div>
                    <div class="size-input-group">
                        <label>Height (px)</label>
                        <?php
                        $logo_height = '';
                        if (isset($_POST['logo_height'])) {
                            $logo_height = $_POST['logo_height'];
                        } elseif (isset($aContentInfo->logo_height)) {
                            $logo_height = $aContentInfo->logo_height;
                        }
                        ?>
                        <input id="logo_height" name="logo_height" validate="Required" type="number" class="form-control size-input" value="<?php echo $logo_height ?>" placeholder="e.g. 60">
                        <div class="error" id="error_logo_height"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Popup Settings Card -->
    <div class="settings-card">
        <div class="settings-card-header">
            <i class="fa fa-clone"></i> Homepage Popup
        </div>
        <div class="settings-card-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="upload-box">
                        <label class="upload-label">Popup Image</label>
                        <?php
                        $popup_image = '';
                        $validate_popup = '';
                        if (isset($aContentInfo->popup_image)) {
                            $popup_image = $aContentInfo->popup_image;
                        }
                        ?>
                        <label for="popup_image" class="upload-preview-label">
                            <?php
                            $attribute = array('id' => 'popup_image_preview', 'height' => '120', 'width' => '300', 'alt' => 'popup_image');
                            showImage($popup_image, $attribute, 'site_settings');
                            ?>
                            <div class="upload-hint"><i class="fa fa-cloud-upload"></i> Click to upload popup image</div>
                        </label>
                        <input type="hidden" name="old_popup_image" value="<?php echo $popup_image ?>">
                        <input id="popup_image" name="popup_image" onchange="previewImg(this, 'popup_image_preview')" type="file" accept="image/*">
                        <div class="error" id="error_popup_image"></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="upload-box">
                        <label class="upload-label">Popup Status</label>
                        <?php
                        $popup_active = '';
                        if (isset($_POST['popup_active'])) {
                            $popup_active = $_POST['popup_active'];
                        } elseif (isset($aContentInfo->popup_active)) {
                            $popup_active = $aContentInfo->popup_active;
                        }
                        ?>
                        <div style="display: flex; gap: 16px; margin-top: 10px;">
                            <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; font-size: 14px;">
                                <input type="radio" name="popup_active" value="1" <?php echo $popup_active == '1' ? 'checked' : ''; ?> style="accent-color: #05264E; width: 16px; height: 16px;">
                                Active
                            </label>
                            <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; font-size: 14px;">
                                <input type="radio" name="popup_active" value="0" <?php echo ($popup_active === '0' || $popup_active === '') ? 'checked' : ''; ?> style="accent-color: #dc3545; width: 16px; height: 16px;">
                                Inactive
                            </label>
                        </div>
                        <p style="font-size: 12px; color: #888; margin-top: 12px;">
                            <i class="fa fa-info-circle"></i> When active, the popup image will be shown on the homepage.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Site Settings Card -->
    <div class="settings-card">
        <div class="settings-card-header">
            <i class="fa fa-globe"></i> Site Settings
        </div>
        <div class="settings-card-body">
            <?php
            foreach (APP_SETTINGS as $name => $label) {
            ?>
                <div class="setting-row">
                    <label class="setting-label" for="<?php echo $name ?>"><?php echo $label ?></label>
                    <div class="setting-input">
                        <?php
                        $value = formValue($name, $aContentInfo);
                        ?>
                        <input id="<?php echo $name ?>" name="<?php echo $name ?>" type="text" class="form-control setting-control" value="<?php echo $value ?>" placeholder="Enter <?php echo strtolower($label) ?>">
                        <?php formError($name); ?>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="settings-actions">
        <input type="hidden" name="submitform" id="submitform" value="submit">
        <button type="submit" class="btn-save"><i class="fa fa-save"></i> Save Settings</button>
        <button type="button" class="btn-cancel" onclick="history.go(-1)"><i class="fa fa-times"></i> Cancel</button>
    </div>

    <?php echo form_close(); ?>
</div>

<style>
.settings-page {
    padding: 20px;
    max-width: 960px;
}

.settings-header {
    margin-bottom: 24px;
}

.settings-header h2 {
    font-size: 22px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 4px 0;
}

.settings-header h2 i {
    color: #E4C01F;
    margin-right: 8px;
}

.settings-subtitle {
    color: #888;
    font-size: 14px;
    margin: 0;
}

.settings-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(5, 38, 78, 0.06);
    margin-bottom: 20px;
    overflow: hidden;
    border: 1px solid #e8ecf1;
}

.settings-card-header {
    background: linear-gradient(135deg, #05264E, #0a3a6b);
    color: #fff;
    padding: 14px 20px;
    font-size: 15px;
    font-weight: 600;
}

.settings-card-header i {
    color: #E4C01F;
    margin-right: 8px;
}

.settings-card-body {
    padding: 24px 20px;
}

/* Upload Boxes */
.upload-box {
    margin-bottom: 16px;
}

.upload-label {
    font-size: 13px;
    font-weight: 600;
    color: #05264E;
    margin-bottom: 8px;
    display: block;
}

.upload-preview-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border: 2px dashed #d0d7e2;
    border-radius: 12px;
    padding: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #f8f9fb;
    min-height: 140px;
}

.upload-preview-label:hover {
    border-color: #E4C01F;
    background: #fffef5;
}

.upload-preview-label img {
    max-width: 100%;
    height: auto;
    margin-bottom: 10px;
}

.upload-hint {
    font-size: 12px;
    color: #999;
}

.upload-hint i {
    color: #E4C01F;
    margin-right: 4px;
}

.favicon-label {
    min-height: 120px;
}

/* Logo Size Row */
.logo-size-row {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.logo-size-label {
    font-size: 13px;
    font-weight: 600;
    color: #05264E;
    margin-bottom: 10px;
    display: block;
}

.logo-size-inputs {
    display: flex;
    gap: 16px;
}

.size-input-group {
    flex: 1;
}

.size-input-group label {
    font-size: 12px;
    color: #666;
    margin-bottom: 4px;
    display: block;
}

.size-input {
    border: 1px solid #d0d7e2;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 14px;
    transition: border-color 0.3s ease;
}

.size-input:focus {
    border-color: #E4C01F;
    box-shadow: 0 0 0 3px rgba(228, 192, 31, 0.15);
    outline: none;
}

/* Setting Rows */
.setting-row {
    display: flex;
    align-items: center;
    margin-bottom: 16px;
    gap: 16px;
}

.setting-label {
    min-width: 180px;
    font-size: 13.5px;
    font-weight: 600;
    color: #333;
    margin: 0;
}

.setting-input {
    flex: 1;
}

.setting-control {
    border: 1px solid #d0d7e2;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 14px;
    transition: all 0.3s ease;
    width: 100%;
}

.setting-control:focus {
    border-color: #E4C01F;
    box-shadow: 0 0 0 3px rgba(228, 192, 31, 0.15);
    outline: none;
}

/* Action Buttons */
.settings-actions {
    display: flex;
    gap: 12px;
    padding: 20px 0;
}

.btn-save {
    background: linear-gradient(135deg, #05264E, #0a3a6b);
    color: #fff;
    border: none;
    padding: 12px 28px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-save:hover {
    background: linear-gradient(135deg, #E4C01F, #f0d04a);
    color: #05264E;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(5, 38, 78, 0.2);
}

.btn-save i {
    margin-right: 6px;
}

.btn-cancel {
    background: #fff;
    color: #666;
    border: 1px solid #d0d7e2;
    padding: 12px 28px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-cancel:hover {
    background: #f5f5f5;
    color: #333;
}

.btn-cancel i {
    margin-right: 6px;
}

/* Error */
.error {
    color: #dc3545;
    font-size: 12px;
    margin-top: 4px;
}

@media (max-width: 768px) {
    .settings-page {
        padding: 12px;
    }
    .setting-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
    .setting-label {
        min-width: auto;
    }
    .logo-size-inputs {
        flex-direction: column;
        gap: 10px;
    }
    .settings-actions {
        flex-direction: column;
    }
    .btn-save, .btn-cancel {
        width: 100%;
        text-align: center;
    }
}
</style>
