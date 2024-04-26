<div class="card">
    <div class="card-header"><?php echo $title; ?> : <?php echo lang('Manage') ?></div>
    <div class="card-body">
        <?php
        $edit_id = 0;
        $activeClass = '';
        if (isset($aContentInfo->id)) {
            $edit_id = $aContentInfo->id;
            $activeClass = 'hide';
        }
        $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal");
        echo form_open_multipart('', $attribute);
        echo form_hidden('id', $edit_id);
        ?>
        <div class="row mb-2">
            <label class="col-md-2 control-label">Name</label>
            <div class="col-md-6">
                <?php echo $aContentInfo->name;?>
            </div>
        </div>

        <div class="row mb-2">
            <label class="col-md-2 control-label">Mobile</label>
            <div class="col-md-6">
                <?php  echo $aContentInfo->mobile;?>
            </div>
        </div>

        <div class="row mb-2">
            <label class="col-md-2 control-label">Email</label>
            <div class="col-md-6">
                <?php  echo $aContentInfo->email;?>
            </div>
        </div>

        <div class="row mb-2">
            <label class="col-md-2 control-label">Student Name</label>
            <div class="col-md-6">
                <?php  echo $aContentInfo->student_name;?>
            </div>
        </div>

        <div class="row mb-2">
            <label class="col-md-2 control-label">Gender</label>
            <div class="col-md-6">
                <?php  echo $aContentInfo->gender;?>
            </div>
        </div>

        <div class="row mb-2">
            <label class="col-md-2 control-label">Class</label>
            <div class="col-md-6">
                <?php  echo $aContentInfo->class;?>
            </div>
        </div>

        <div class="row mb-2">
            <label class="col-md-2 control-label">Address</label>
            <div class="col-md-6">
                <?php  echo $aContentInfo->address;?>
            </div>
        </div>

        <div class="row mb-2">
            <label class="col-md-2 control-label">Message</label>
            <div class="col-md-6">
                <?php  echo $aContentInfo->message;?>
            </div>
        </div>

        <!-- Form actions -->
        <div class="form-group">
            <div class="col-md-6 col-md-offset-3">
                <button type="button" class="btn btn-danger btn-md" onclick="history.go(-1)">Close</button>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>