<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-newspaper-o"></i> <?php echo $title ?> : Manage</h2>
            <p class="page-subtitle">Add or edit news and blog posts</p>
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
    echo form_open_multipart(currentURL(), $attribute);
    echo form_hidden('id', $edit_id);
    showMessage();
    ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-image"></i> Featured Image
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <div class="upload-section">
                    <?php
                    $field = 'image';
                    formImage($field, $aContentInfo, 'content');
                    ?>
                </div>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-info-circle"></i> Post Information
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <?php
                $field = 'category_id';
                echo form_label('Category', $field, ['class' => 'form-label'], true);
                ?>
                <?php
                $value = formValue($field, $aContentInfo);
                $aOption = [];
                if (!empty($aCategory) && is_array($aCategory)) {
                    foreach ($aCategory as $row) {
                        $aOption[$row->id] = $row->category;
                    }
                }
                formSelect($field,  $aOption, $value, ['class' => 'form-select']);
                formError($field);
                ?>
            </div>

            <div class="form-field">
                <?php
                $field = 'title';
                echo form_label('Title', $field, ['class' => 'form-label'], true);
                ?>
                <?php
                $extra = ["validate" => "Required", "class" => "form-input"];
                $title = formValue($field, $aContentInfo);
                echo form_input($field, $title, $extra);
                formError($field);
                ?>
            </div>

            <div class="form-field">
                <?php
                $field = 'date';
                echo form_label('Date', $field, ['class' => 'form-label'], true);
                ?>
                <?php
                $value = formValue($field, $aContentInfo);
                $data = array(
                    'name'        => $field,
                    'id'          => $field,
                    'type'        => 'date',
                    'value'       => $value,
                    'required'    => 'required',
                    'placeholder' => 'YYYY-MM-DD',
                    'class'       => 'form-input',
                    'validate'    => 'Required',
                    'style'       => 'width:200px;'
                );
                echo form_input($data);
                formError($field);
                ?>
            </div>

            <div class="form-field">
                <?php
                $field = 'short_content';
                echo form_label('Short Description', $field, ['class' => 'form-label'], true);
                ?>
                <?php
                $extra = ["validate" => "Required", "class" => "form-textarea", "rows" => "3"];
                $value = formValue($field, $aContentInfo);
                echo form_textarea($field, $value, $extra);
                formError($field);
                ?>
            </div>

            <div class="form-field">
                <?php
                $field = 'long_content';
                echo form_label('Description', $field, ['class' => 'form-label'], true);
                ?>
                <?php
                $extra = ["validate" => "Required", "class" => "form-textarea"];
                $value = formValue($field, $aContentInfo);
                echo form_textarea($field, $value, $extra);
                formError($field);
                full_ckeditor('long_content');
                ?>
            </div>

            <div class="form-actions">
                <?php formButton(BUTTON_SAVE) ?>
                <?php formButton(BUTTON_CANCEL) ?>
            </div>
        </div>
    </div>

    <?php echo form_close(); ?>
</div>
