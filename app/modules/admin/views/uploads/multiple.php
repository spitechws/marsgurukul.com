<div class="form-card">
    <div class="form-card-header">
        <i class="fa fa-upload"></i> Upload PDF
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

        <div class="form-row-2col">
            <div class="form-field">
                <label class="form-label">Class <span class="required">*</span></label>
                <?php
                $aClassList = getClassList();
                $value = formValue('class', $aContentInfo);
                $html = 'class="form-select"';
                echo form_dropdown('class', $aClassList, $value, $html)
                ?>
                <div class="error" id="error_class"></div>
            </div>

            <div class="form-field">
                <label class="form-label">Category <span class="required">*</span></label>
                <?php
                $value = formValue('category', $aContentInfo);
                $html = 'class="form-select"';
                echo form_dropdown('category', $aCategory, $value, $html)
                ?>
                <div class="error" id="error_category"></div>
            </div>
        </div>

        <div class="form-row-2col">
            <div class="form-field">
                <label class="form-label">Title <span class="required">*</span></label>
                <?php
                $value = formValue('title', $aContentInfo);
                ?>
                <input id="title" name="title" validate="Required" type="text" class="form-input" value="<?php echo $value ?>">
                <div class="error" id="error_title"></div>
            </div>

            <div class="form-field">
                <label class="form-label">PDF File <span class="required">*</span></label>
                <?php
                $value = formValue('file_name', $aContentInfo);
                $validate = 'validate="Required"';
                if (isset($_POST['file_name'])) {
                    $value = $_POST['file_name'];
                } elseif (isset($aContentInfo->file_name)) {
                    $value = $aContentInfo->file_name;
                    $validate = '';
                }
                ?>
                <input type="file" name="file_name" id="file_name" accept="application/pdf" <?php echo $validate; ?> class="form-input">
                <input type="hidden" name="old_file_name" value="<?php echo $value; ?>">
            </div>
        </div>

        <div class="form-actions">
            <input type="hidden" name="submitform" id="submitform" value="submit">
            <button type="button" onclick="formValidate('form1')" class="btn-save">Save</button>
        </div>

        <?php echo form_close(); ?>
    </div>
</div>

<?php showMessage(); ?>

<div class="table-card">
    <div class="table-card-header">
        <span><i class="fa fa-list"></i> Uploaded PDFs</span>
        <span class="table-count">
            <?php
            $total = 0;
            if (!empty($aPDF) && is_array($aPDF)) { $total = count($aPDF); }
            echo $total . ' record(s)';
            ?>
        </span>
    </div>
    <div class="table-card-body">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th width="15%">Class</th>
                        <th width="15%">Category</th>
                        <th width="*">Title</th>
                        <th width="10%" class="text-center">Preview</th>
                        <th width="12%" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $columns = 6;
                    if (!empty($aPDF) && is_array($aPDF)) {
                        $i = getGridSN();
                        foreach ($aPDF as $row) {
                            $delete_url = $moduleUrl . 'delete/' . $action . '/' . $row->id;
                    ?>
                            <tr>
                                <td><span class="row-num"><?php echo $i ?></span></td>
                                <td><?php echo isset($row->class) && !empty($row->class) ? getClassName($row->class) : '<span class="text-muted">All Classes</span>'; ?></td>
                                <td><?php echo pdfCategory($action)[$row->category] ?></td>
                                <td><span class="title-text"><?php echo $row->title ?></span></td>
                                <td class="text-center">
                                    <a href="<?php echo mediaDownloadURL($row->file_name, $action) ?>" target="_blank" class="btn-action" style="background: #17a2b8; text-decoration: none;">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a onclick="return confirm('Are you sure want to delete #<?php echo $i; ?>')" href="<?php echo $delete_url; ?>" class="btn-action btn-delete">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php
                            $i++;
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="<?php echo $columns ?>" class="text-center">
                                <div class="no-records">
                                    <i class="fa fa-file-pdf-o"></i>
                                    <p>No PDFs uploaded yet</p>
                                </div>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
