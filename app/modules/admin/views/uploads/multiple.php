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
    ?>
    <table class="table table-bordered">
        <tr>
            <td>Class <span class="required">*</span></td>
            <td>Category <span class="required">*</span></td>
            <td>Title <span class="required">*</span></td>
            <td>PDF File <span class="required">*</span></td>
            <td></td>
        </tr>
        <tr>
            <td>
                <?php
                $aClassList = getClassList();
                $value = formValue('class', $aContentInfo);
                $html = 'class="form-select"';
                echo form_dropdown('class', $aClassList, $value, $html)
                ?>
                <div class="error" id="error_class"></div>
            </td>
            <td>
                <?php
                $value = formValue('category', $aContentInfo);
                $html = 'class="form-select"';
                echo form_dropdown('category', $aCategory, $value, $html)
                ?>
                <div class="error" id="error_category"></div>
            </td>
            <td>
                <?php
                $value = formValue('title', $aContentInfo);
                ?>
                <input id="title" name="title" validate="Required" type="text" class="form-control" value="<?php echo $value ?>">
                <div class="error" id="error_title"></div>
            </td>
            <td>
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
                <input type="file" name="file_name" id="file_name" accept="application/pdf" <?php echo $validate; ?>>
                <input type="hidden" name="old_file_name" value="<?php echo $value; ?>">
            </td>
            <td>
                <input type="hidden" name="submitform" id="submitform" value="submit">
                <button type="button" onclick="formValidate('form1')" class="btn btn-success btn-md">Save</button>
            </td>
        </tr>
    </table>
    <?php echo form_close(); ?>
</div>

<div>
    <?php showMessage(); ?>
    <div class="table-container">
        <table class="table table-bordered table-responsive ">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="15%">Class</th>
                    <th width="15%">Category</th>
                    <th width="*">Title</th>
                    <th width="10%">Preview</th>
                    <th width="15%">Action</th>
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
                            <td><?php echo $i ?></td>
                            <td><?php echo isset($row->class) && !empty($row->class) ? getClassName($row->class) : '<span class="text-muted">All Classes</span>'; ?></td>
                            <td><?php echo pdfCategory($action)[$row->category] ?></td>
                            <td><?php echo $row->title ?></td>
                            <td><a href="<?php echo mediaDownloadURL($row->file_name, $action) ?>" target="_blank">Preview</a></td>
                            <td class="text-center">
                                <a onclick="return confirm('Are you sure want to delete #<?php echo $i; ?>')" href="<?php echo $delete_url; ?>" class="btn btn-md btn-danger">Delete</a>
                            </td>
                        </tr>
                    <?php
                        $i++;
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="<?php echo $columns ?>" class="text-center">No Records Found</td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>