<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-image"></i> <?php echo $title; ?> : Manage</h2>
            <p class="page-subtitle">Add or edit banner images</p>
        </div>
        <a href="<?php echo $moduleUrl ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>

    <?php
    $edit_id = 0;
    if (isset($aContentInfo->id)) {
        $edit_id = $aContentInfo->id;
    }
    formOpen('form1', ['id' => $edit_id]);
    showMessage();
    ?>

    <!-- Banner Image -->
    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-picture-o"></i> Banner Image
        </div>
        <div class="form-card-body">
            <div class="form-row-center">
                <div class="upload-section">
                    <label class="form-label">Banner Image <span class="required">*</span></label>
                    <div class="photo-upload-box">
                        <?php
                        $field = 'image';
                        formImage($field, $aContentInfo, 'content');
                        ?>
                    </div>
                    <div class="hint-text"><i class="fa fa-info-circle"></i> Recommended size: 1600 × 583 px</div>
                    <?php formError($field); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Banner Details -->
    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-pencil"></i> Banner Details
        </div>
        <div class="form-card-body">
            <div class="form-field-full">
                <label class="form-label">Banner Title <span class="required">*</span></label>
                <?php
                $field = 'title';
                $extra = ["validate" => "Required", "class" => "form-input", "placeholder" => "Enter banner title"];
                $title_val = formValue($field, $aContentInfo);
                echo form_input($field, $title_val, $extra);
                formError($field);
                ?>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-actions">
        <?php formButton(BUTTON_SAVE) ?>
        &nbsp;&nbsp;&nbsp;
        <?php formButton(BUTTON_CANCEL) ?>
    </div>

    <?php formClose(); ?>
</div>

<style>
.admin-page { padding: 20px; }
.page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
.page-header h2 { font-size: 22px; font-weight: 700; color: #05264E; margin: 0; }
.page-header h2 i { color: #E4C01F; margin-right: 8px; }
.page-subtitle { color: #888; font-size: 13px; margin: 4px 0 0 0; }
.btn-page-back { background: #fff; color: #05264E; border: 1px solid #d0d7e2; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; transition: all 0.3s ease; }
.btn-page-back:hover { background: #05264E; color: #fff; border-color: #05264E; }
.btn-page-back i { margin-right: 6px; }
.form-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(5, 38, 78, 0.06); margin-bottom: 20px; overflow: hidden; border: 1px solid #e8ecf1; }
.form-card-header { background: linear-gradient(135deg, #05264E, #0a3a6b); color: #fff; padding: 12px 18px; font-size: 14px; font-weight: 600; }
.form-card-header i { color: #E4C01F; margin-right: 8px; }
.form-card-body { padding: 24px 20px; }
.form-row-center { display: flex; justify-content: center; }
.upload-section { text-align: center; max-width: 500px; width: 100%; }
.photo-upload-box { border: 2px dashed #d0d7e2; border-radius: 12px; padding: 20px; transition: all 0.3s ease; background: #f8f9fb; margin-bottom: 10px; }
.photo-upload-box:hover { border-color: #E4C01F; background: #fffef5; }
.hint-text { font-size: 12px; color: #888; margin-top: 6px; }
.hint-text i { color: #E4C01F; margin-right: 4px; }
.form-field-full { margin-bottom: 0; }
.form-label { font-size: 13px; font-weight: 600; color: #333; margin-bottom: 8px; display: block; }
.form-input { width: 100%; padding: 10px 14px; border: 1px solid #d0d7e2; border-radius: 8px; font-size: 14px; transition: all 0.3s ease; }
.form-input:focus { border-color: #E4C01F; box-shadow: 0 0 0 3px rgba(228, 192, 31, 0.15); outline: none; }
.form-actions { display: flex; gap: 12px; padding: 20px 0; }
.form-actions .btn { border-radius: 8px; padding: 10px 24px; font-weight: 600; transition: all 0.3s ease; }
.form-actions .btn-primary { background: linear-gradient(135deg, #05264E, #0a3a6b); border: none; }
.form-actions .btn-primary:hover { background: linear-gradient(135deg, #E4C01F, #f0d04a); color: #05264E; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(5, 38, 78, 0.2); }
.error { color: #dc3545; font-size: 12px; margin-top: 4px; }
@media (max-width: 768px) {
    .admin-page { padding: 12px; }
    .page-header { flex-direction: column; align-items: flex-start; gap: 12px; }
}
</style>
