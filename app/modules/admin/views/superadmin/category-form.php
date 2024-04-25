<div class="card">
    <div class="card-header"><?php echo $title ?> : Manage</div>
    <div class="card-body">
        <?php
        $edit_id = 0;
        $activeClass = '';
        if (isset($aContentInfo->id)) {
            $edit_id = $aContentInfo->id;
            $activeClass = 'hide';
        }
        $attribute = array("id" => "form1", "method" => "post", "class" => "row g-3");
        echo form_open_multipart(currentURL(), $attribute);
        echo form_hidden('id', $edit_id);
        ?>

        <div class="form-group">
            <div class="col-md-6 col-md-offset-3"><?php show_message() ?></div>
        </div>

        <div class="form-group">
            <div class="row">
                <label class="col-md-2 control-label" for="title">Category Master</label>
                <div class="col-md-3">
                    <?php
                    $value = formValue('category_master', $aContentInfo);
                    $attribute = 'id="category_master" class="form-select"';
                    echo form_dropdown('category_master', CATEGORY_MASTER, $value, $attribute);
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label class="col-md-2 control-label" for="category">Category<span class="required">*</span></label>
                <div class="col-md-3">
                    <?php
                    $value = formValue('category', $aContentInfo);
                    ?>
                    <input id="category" name="category" validate="Required" type="text" class="form-control" value="<?php echo $value ?>">
                    <div class="error" id="error_category"></div>
                </div>
            </div>
        </div>

        <div class="form-group ">
            <div class="row">
                <div class="col-md-8 offset-md-3">
                    <input type="hidden" name="submitform" id="submitform" value="submit">
                    <button type="button" onclick="formValidate('form1')" class="btn btn-primary btn-md">Save</button>
                    &nbsp;&nbsp;&nbsp;
                    <button type="button" class="btn btn-danger btn-md" onclick="history.go(-1)">Cancel</button>
                </div>
            </div>

            <?php echo form_close(); ?>
        </div>
    </div>