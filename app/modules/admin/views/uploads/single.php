<div class="table-form">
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
    show_message();
    ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <td width="*">PDF Name</td>
                <td width="20%">Browse</td>
                <td width="20%">Download</td>
                <td width="20%" class="<?php superAdminAccess() ?>">config</td>
            </tr>
        </thead>
        <?php
        $aSinglePDF = UPLOAD_SINGLE_PDF;
        foreach ($aSinglePDF as $key => $pdfTitle) {
        ?>
            <tr>
                <td><?php echo $pdfTitle; ?></td>
                <td>
                    <?php
                    $value = formValue($key, $aContentInfo);
                    ?>
                    <input id="<?php echo $key; ?>" name="<?php echo $key; ?>" type="file" accept="application/pdf" />
                    <input type="hidden" name="old_<?php echo $key; ?>" value="<?php echo $value; ?>" />
                </td>
                <td>
                    <?php
                    $url = mediaDownloadURL($value, 'site_settings');
                    if ($url) {
                    ?>
                        <div class="col-md-4">
                            <a target="_blank" href="<?php echo $url ?>">Download</a>
                        </div>
                    <?php
                    }
                    ?>
                </td>
                <td class="<?php superAdminAccess() ?>"><?php echo $key; ?></td>
            </tr>
        <?php
        }
        ?>
        <tr>
            <td colspan="3">
                <?php formButton(BUTTON_SAVE) ?>
            </td>
        </tr>

    </table>
    <?php echo form_close(); ?>
</div>