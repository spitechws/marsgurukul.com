<div class="row">
    <div>
        <div class="card">
            <div class="card-header"><?php echo $title; ?> : <?php echo lang('Manage') ?></div>
            <div class="card-body" style="padding: 15px;">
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
                <fieldset>
                    <div class="form-group" style="margin-bottom: 10px;">
                        <div class="col-md-6 col-md-offset-3"><?php showMessage() ?></div>
                    </div>
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label class="col-md-3 control-label" style="padding-top: 7px;">Post Name
                            <span class="required">*</span>
                        </label>
                        <div class="col-md-6">
                            <?php
                            $post_name = '';
                            if (isset($_POST['post_name'])) {
                                $post_name = $_POST['post_name'];
                            } elseif (isset($aContentInfo->post_name)) {
                                $post_name = $aContentInfo->post_name;
                            }
                            ?>
                            <input id="post_name" name="post_name" validate="Required" type="text" placeholder="e.g., PPRT, TGT English, Academic Coordinator" class="form-control" value="<?php echo $post_name ?>">
                            <div class="error" id="error_post_name"></div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 15px;">
                        <label class="col-md-3 control-label" style="padding-top: 7px;">Number of Posts
                            <span class="required">*</span>
                        </label>
                        <div class="col-md-3">
                            <?php
                            $number_of_posts = '';
                            if (isset($_POST['number_of_posts'])) {
                                $number_of_posts = $_POST['number_of_posts'];
                            } elseif (isset($aContentInfo->number_of_posts)) {
                                $number_of_posts = $aContentInfo->number_of_posts;
                            }
                            ?>
                            <input id="number_of_posts" name="number_of_posts" validate="Required" type="number" min="1" placeholder="e.g., 1, 2, 5" class="form-control" value="<?php echo $number_of_posts ?>">
                            <div class="error" id="error_number_of_posts"></div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 15px;">
                        <label class="col-md-3 control-label" style="padding-top: 7px;">Status</label>
                        <div class="col-md-3">
                            <?php
                            $status = '';
                            if (isset($_POST['status'])) {
                                $status = $_POST['status'];
                            } elseif (isset($aContentInfo->status)) {
                                $status = $aContentInfo->status;
                            } else {
                                $status = 1; // Default active
                            }
                            $aOption = array('1' => 'Active', '0' => 'Inactive');
                            $attribute = 'id="status" class="form-control"';
                            echo form_dropdown('status', $aOption, $status, $attribute);
                            ?>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 15px;">
                        <label class="col-md-3 control-label" style="padding-top: 7px;">Sequence No</label>
                        <div class="col-md-3">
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
                            <input id="sequence_no" name="sequence_no" type="number" min="1" class="form-control" value="<?php echo $sequence_no ?>">
                            <small class="text-muted">Lower number appears first</small>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 10px; margin-top: 20px;">
                        <div class="col-md-6 col-md-offset-3">
                            <input type="hidden" name="submitform" id="submitform" value="submit">
                            <button type="button" onclick="formValidate('form1')" class="btn btn-success btn-md">Save</button>
                            <a href="<?php echo $moduleUrl; ?>" class="btn btn-default btn-md">Cancel</a>
                        </div>
                    </div>
                </fieldset>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>

