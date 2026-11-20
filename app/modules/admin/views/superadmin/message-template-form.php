<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-envelope"></i> <?php echo $title; ?> : <?php echo lang('Manage') ?></h2>
            <p class="page-subtitle">Create or edit message templates</p>
        </div>
        <a href="<?php echo $moduleUrl . 'message_template' ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

    <?php showMessage(); ?>

    <?php
    $edit_id = 0;
    if (isset($aContentInfo->template_id)) {
        $edit_id = $aContentInfo->template_id;
    }
    $attribute = array("id" => "form2", "method" => "post");
    echo form_open('', $attribute);
    echo form_hidden('template_id', $edit_id);
    ?>

    <div class="form-card">
        <div class="form-card-header"><i class="fa fa-info-circle"></i> Template Details</div>
        <div class="form-card-body">
            <div class="form-row-2col">
                <div class="form-field">
                    <label class="form-label">Message Type</label>
                    <?php
                    $type = '';
                    if (isset($_POST['type'])) {
                        $type = $_POST['type'];
                    } elseif (isset($aContentInfo->type)) {
                        $type = $aContentInfo->type;
                    }
                    $aOption = message_type();
                    $attribute = 'id="type" class="form-select"';
                    echo form_dropdown('type', $aOption, $type, $attribute);
                    ?>
                </div>
                <div class="form-field">
                    <label class="form-label"><?php echo lang('Template Name'); ?><span class="required">*</span></label>
                    <?php
                    $template = '';
                    if (isset($_POST['template'])) {
                        $template = $_POST['template'];
                    } elseif (isset($aContentInfo->template)) {
                        $template = $aContentInfo->template;
                    }
                    ?>
                    <input type="text" id="template" name="template" class="form-input" placeholder="<?php echo lang('Template Name') ?>" value="<?php echo $template ?>">
                    <div id="error_template" class="error"><?php echo form_error('template') ?></div>
                </div>
            </div>

            <div class="form-field">
                <label class="form-label"><?php echo lang('Subject'); ?><span class="required">*</span></label>
                <?php
                $subject = '';
                if (isset($_POST['subject'])) {
                    $subject = $_POST['subject'];
                } elseif (isset($aContentInfo->subject)) {
                    $subject = $aContentInfo->subject;
                }
                ?>
                <input type="text" id="subject" name="subject" class="form-input" placeholder="<?php echo lang('Subject') ?>" value="<?php echo $subject ?>">
                <div id="error_subject" class="error"><?php echo form_error('subject') ?></div>
            </div>

            <div class="form-field">
                <label class="form-label"><?php echo lang('Message'); ?></label>
                <?php
                $message = '';
                if (isset($_POST['message'])) {
                    $message = $_POST['message'];
                } elseif (isset($aContentInfo->message)) {
                    $message = $aContentInfo->message;
                }
                ?>
                <textarea id="message" name="message" class="form-textarea" rows="8"><?php echo $message; ?></textarea>
                <?php full_ckeditor('message', '100%', '400px'); ?>
            </div>

            <div class="form-actions">
                <input type="hidden" name="submitform" id="submitform" value="submit">
                <button type="button" onclick="formValidate('form2')" class="btn-save">
                    <i class="fa fa-save"></i> <?php echo lang('Save'); ?>
                </button>
                <button type="button" class="btn-cancel" onclick="history.go(-1)">
                    <i class="fa fa-times"></i> <?php echo lang('Cancel'); ?>
                </button>
            </div>
        </div>
    </div>

    <?php echo form_close(); ?>
</div>
