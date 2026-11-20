<?php
$edit_id = 0;
$activeClass = '';
if (isset($aContentInfo->cms_id)) {
    $edit_id = $aContentInfo->cms_id;
    $activeClass = 'hide';
}
$attribute = [
    "id" => "form1",
    "method" => "post",
    "class" => "row g-3",
    "enctype" => "multipart/form-data"
];
echo form_open('', $attribute);
echo form_hidden('cms_id', $edit_id);
?>

<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-file-text"></i> <?php echo $title; ?> : Manage</h2>
            <p class="page-subtitle">Add or edit CMS pages</p>
        </div>
        <a href="<?php echo $moduleUrl ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

    <?php showMessage(); ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-image"></i> Page Image
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <div class="upload-section">
                    <?php formImage('image', $aContentInfo, 'content'); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-info-circle"></i> Page Content
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Page Title</label>
                <?php
                $value = formValue('page_title', $aContentInfo);
                echo form_input('page_title', $value, ['class' => 'form-input']);
                formError('page_title');
                ?>
            </div>

            <div class="form-field">
                <label class="form-label">Short Content</label>
                <?php
                $value = formValue('short_content', $aContentInfo);
                echo form_textarea('short_content', $value, ['class' => 'form-textarea', 'rows' => '3']);
                simple_ckeditor('short_content', '100%', '200px');
                ?>
            </div>

            <div class="form-field">
                <label class="form-label">Page Content</label>
                <?php
                $value = formValue('page_content', $aContentInfo);
                echo form_textarea('page_content', $value, ['class' => 'form-textarea']);
                full_ckeditor('page_content', '100%', '700px');
                ?>
            </div>
        </div>
    </div>

    <?php if (isSuperadmin()) { ?>
        <div class="form-card">
            <div class="form-card-header">
                <i class="fa fa-cog"></i> SEO Settings
            </div>
            <div class="form-card-body">
                <div class="form-field">
                    <label class="form-label">Menu Id</label>
                    <?php
                    $value = formValue('menu', $aContentInfo);
                    echo form_input('menu', $value, ['class' => 'form-input']);
                    formError('menu');
                    ?>
                </div>

                <div class="form-field">
                    <label class="form-label">Meta Keywords</label>
                    <?php
                    $value = formValue('meta_keywords', $aContentInfo, config_item('site_name'));
                    echo form_input('meta_keywords', $value, ['class' => 'form-input']);
                    formError('meta_keywords');
                    ?>
                </div>

                <div class="form-field">
                    <label class="form-label">Meta Description</label>
                    <?php
                    $value = formValue('meta_description', $aContentInfo, config_item('site_name'));
                    echo form_input('meta_description', $value, ['class' => 'form-input']);
                    formError('meta_description');
                    ?>
                </div>

                <div class="form-field">
                    <label class="form-label">Meta Robots</label>
                    <?php
                    $value = formValue('meta_robots', $aContentInfo, 'index,follow');
                    echo form_input('meta_robots', $value, ['class' => 'form-input']);
                    formError('meta_robots');
                    ?>
                </div>
            </div>
        </div>
    <?php } ?>

    <div class="form-actions">
        <?php
        echo form_hidden('submitform', 'submit');
        echo form_button(['onclick' => "formValidate('form1')", 'class' => 'btn-save'], 'Save');
        echo form_button(['onclick' => "history.go(-1)", 'class' => 'btn-cancel'], 'Cancel');
        ?>
    </div>
</div>

<?php echo form_close(); ?>
