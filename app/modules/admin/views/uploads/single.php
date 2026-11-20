<?php showMessage(); ?>

<div class="form-card">
    <div class="form-card-header">
        <i class="fa fa-upload"></i> Upload Single PDFs
    </div>
    <div class="form-card-body">
        <?php
        $edit_id = 0;
        $activeClass = '';
        if (isset($aContentInfo->id)) {
            $edit_id = $aContentInfo->id;
            $activeClass = 'hide';
        }
        $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal");
        echo form_open_multipart(currentURL(), $attribute);
        echo form_hidden('id', $edit_id);
        ?>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th width="*">PDF Name</th>
                        <th width="25%">Browse</th>
                        <th width="15%" class="text-center">Download</th>
                        <th width="15%" class="<?php superAdminAccess() ?>">Config</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $aSinglePDF = UPLOAD_SINGLE_PDF;
                    foreach ($aSinglePDF as $key => $pdfTitle) {
                    ?>
                        <tr>
                            <td><span class="title-text"><?php echo $pdfTitle; ?></span></td>
                            <td>
                                <?php
                                $value = formValue($key, $aContentInfo);
                                ?>
                                <input id="<?php echo $key; ?>" name="<?php echo $key; ?>" type="file" accept="application/pdf" class="form-input" />
                                <input type="hidden" name="old_<?php echo $key; ?>" value="<?php echo $value; ?>" />
                            </td>
                            <td class="text-center">
                                <?php
                                $url = mediaDownloadURL($value, 'site_settings');
                                if ($url) {
                                ?>
                                    <a target="_blank" href="<?php echo $url ?>" class="btn-action" style="background: #17a2b8; text-decoration: none;">
                                        <i class="fa fa-download"></i>
                                    </a>
                                <?php
                                } else {
                                    echo '<span style="color: #999;">N/A</span>';
                                }
                                ?>
                            </td>
                            <td class="<?php superAdminAccess() ?>"><code><?php echo $key; ?></code></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="form-actions">
            <?php formButton(BUTTON_SAVE) ?>
        </div>

        <?php echo form_close(); ?>
    </div>
</div>
