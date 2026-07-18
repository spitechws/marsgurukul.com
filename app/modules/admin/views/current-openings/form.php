<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-briefcase"></i> <?php echo $title; ?> : Manage</h2>
            <p class="page-subtitle">Add or edit current job openings</p>
        </div>
        <a href="<?php echo $moduleUrl ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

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

    <?php showMessage(); ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-info-circle"></i> Opening Details
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Post Name <span class="required">*</span></label>
                <?php
                $post_name = '';
                if (isset($_POST['post_name'])) {
                    $post_name = $_POST['post_name'];
                } elseif (isset($aContentInfo->post_name)) {
                    $post_name = $aContentInfo->post_name;
                }
                ?>
                <input id="post_name" name="post_name" validate="Required" type="text" placeholder="e.g., PPRT, TGT English, Academic Coordinator" class="form-input" value="<?php echo $post_name ?>">
                <div class="error" id="error_post_name"></div>
            </div>

            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Number of Posts <span class="required">*</span></label>
                    <?php
                    $number_of_posts = '';
                    if (isset($_POST['number_of_posts'])) {
                        $number_of_posts = $_POST['number_of_posts'];
                    } elseif (isset($aContentInfo->number_of_posts)) {
                        $number_of_posts = $aContentInfo->number_of_posts;
                    }
                    ?>
                    <input id="number_of_posts" name="number_of_posts" validate="Required" type="number" min="1" placeholder="e.g., 1, 2, 5" class="form-input" value="<?php echo $number_of_posts ?>">
                    <div class="error" id="error_number_of_posts"></div>
                </div>

                <div class="form-field">
                    <label class="form-label">Status</label>
                    <?php
                    $status = '';
                    if (isset($_POST['status'])) {
                        $status = $_POST['status'];
                    } elseif (isset($aContentInfo->status)) {
                        $status = $aContentInfo->status;
                    } else {
                        $status = 1;
                    }
                    $aOption = array('1' => 'Active', '0' => 'Inactive');
                    $attribute = 'id="status" class="form-select"';
                    echo form_dropdown('status', $aOption, $status, $attribute);
                    ?>
                </div>
            </div>

            <div class="form-field">
                <label class="form-label">Sequence No</label>
                <?php
                $sequence_no = '';
                if (isset($_POST['sequence_no'])) {
                    $sequence_no = $_POST['sequence_no'];
                } elseif (isset($aContentInfo->sequence_no)) {
                    $sequence_no = $aContentInfo->sequence_no;
                } else {
                    $sequence_no = 1;
                }
                ?>
                <input id="sequence_no" name="sequence_no" type="number" min="1" class="form-input" style="width: 200px;" value="<?php echo $sequence_no ?>">
                <p class="hint-text">Lower number appears first</p>
            </div>

            <div class="form-actions">
                <input type="hidden" name="submitform" id="submitform" value="submit">
                <button type="button" onclick="formValidate('form1')" class="btn-save">Save</button>
                <a href="<?php echo $moduleUrl ?>" class="btn-cancel">Cancel</a>
            </div>
        </div>
    </div>

    <?php echo form_close(); ?>
</div>
