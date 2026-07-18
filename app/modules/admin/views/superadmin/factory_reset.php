<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-refresh"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Clean media folders and reset system</p>
        </div>
    </div>

    <?php             
    $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal", 'enctype' => 'multipart/form-data');
    echo form_open('', $attribute);
    ?>

    <?php echo showMessage(); ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-folder-open"></i> Media Folder Status
        </div>
        <div class="form-card-body">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="*">Folder Name</th>
                            <th width="20%" class="text-center">Files Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $aMedia = mediaScan();
                        $i = 1;
                        foreach ($aMedia as $row) {
                        ?>
                            <tr>
                                <td><span class="row-num"><?php echo $i++; ?></span></td>
                                <td><span class="title-text"><?php echo $row->folder_name; ?></span></td>
                                <td class="text-center"><span class="photo-badge"><?php echo $row->file_count; ?> files</span></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="form-actions">
                <input type="hidden" name="submitform_media" id="submitform_media" value="submit">
                <button type="button" onclick="deleteMedia()" class="btn-cancel" style="background: #dc3545; color: white;">
                    <i class="fa fa-trash"></i> Clean Media Folder
                </button>
            </div>
        </div>
    </div>

    <?php echo form_close(); ?>
</div>

<script type="text/javascript">
    function deleteMedia() {
        var response = confirm('Are you sure want to delete all the files from media folder?');
        if (response) {
            formValidate('form1');
        }
    }

    function delete_db() {
        var response = confirm('Are you sure want to clean database records related to current database <?php echo APP_DB_NAME; ?>?');
        if (response) {
            formValidate('form2');
        }
    }
</script>
