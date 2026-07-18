<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-images"></i> Gallery: <?php echo isset($aCategoryInfo) ? $aCategoryInfo->title : ''; ?></h2>
            <p class="page-subtitle">Manage images in this gallery category</p>
        </div>
        <a href="<?php echo $moduleUrl; ?>" class="btn-page-back">
            <i class="fa fa-arrow-left"></i> Back to Categories
        </a>
    </div>

    <?php showMessage(); ?>

    <div class="form-card">
        <div class="form-card-header">
            <i class="fa fa-cloud-upload"></i> Upload Images
        </div>
        <div class="form-card-body">
            <div class="form-field">
                <label class="form-label">Upload Multiple Images</label>
                <?php
                $attribute = array("id" => "form_multiple", "method" => "post", "enctype" => "multipart/form-data", "class" => "row g-3");
                echo form_open('', $attribute);
                echo form_hidden('parent_id', isset($aCategoryInfo) ? $aCategoryInfo->id : 0);
                ?>
                <div style="display: flex; gap: 15px; align-items: end;">
                    <div style="flex: 2;">
                        <input type="file" name="images[]" multiple accept="image/*" class="form-input" required>
                        <p class="hint-text">You can select multiple images at once (Ctrl+Click or Cmd+Click)</p>
                    </div>
                    <div>
                        <button type="submit" name="submit_multiple" class="btn-save">
                            <i class="fa fa-upload"></i> Upload Multiple
                        </button>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>

            <hr style="margin: 25px 0; border: none; border-top: 1px solid #e0e0e0;">

            <div class="form-field">
                <label class="form-label">Upload Single Image</label>
                <?php
                $attribute = array("id" => "form_single", "method" => "post", "enctype" => "multipart/form-data", "class" => "row g-3");
                echo form_open('', $attribute);
                echo form_hidden('parent_id', isset($aCategoryInfo) ? $aCategoryInfo->id : 0);
                ?>
                <div style="display: flex; gap: 15px; align-items: end;">
                    <div style="flex: 1;">
                        <label class="form-label">Image Title</label>
                        <input type="text" name="title" class="form-input" placeholder="Image title" required>
                    </div>
                    <div style="flex: 1;">
                        <label class="form-label">Select Image</label>
                        <input type="file" name="image" accept="image/*" class="form-input" required>
                    </div>
                    <div>
                        <button type="submit" name="submitform" class="btn-save">
                            <i class="fa fa-upload"></i> Upload
                        </button>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-card-header">
            <span><i class="fa fa-images"></i> Category Images (<?php echo isset($aImages) && is_array($aImages) ? count($aImages) : 0; ?>)</span>
        </div>
        <div class="table-card-body">
            <?php if (isset($aImages) && !empty($aImages) && is_array($aImages)) { ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; padding: 20px;">
                    <?php foreach ($aImages as $image) { 
                        if (isset($image->image) && !empty($image->image)) {
                            $imageUrl = mediaUrl($image->image, 'content');
                        } else {
                            continue;
                        }
                    ?>
                        <div style="position: relative; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);" id="image_<?php echo $image->id; ?>">
                            <img src="<?php echo $imageUrl; ?>" class="card-img-top" alt="<?php echo isset($image->title) ? htmlspecialchars($image->title) : ''; ?>" style="height: 200px; width: 100%; object-fit: cover;">
                            <button onclick="deleteImage(<?php echo $image->id; ?>)" style="position: absolute; top: 8px; right: 8px; background: #dc3545; color: white; border: none; border-radius: 4px; padding: 6px 10px; cursor: pointer;" title="Delete Image">
                                <i class="fa fa-trash"></i>
                            </button>
                            <div style="padding: 10px; background: white;">
                                <p style="margin: 0; font-size: 0.9rem; color: #333;"><?php echo isset($image->title) ? htmlspecialchars($image->title) : 'Untitled'; ?></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="no-records">
                    <i class="fa fa-image" style="font-size: 3rem;"></i>
                    <p>No images in this category yet. Upload images using the form above.</p>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script type="text/javascript">
    function deleteImage(img_id) {
        if (confirm('Are you sure you want to delete this image?')) {
            var csrf_token_name = '<?php echo $this->security->get_csrf_token_name() ?>';
            var csrf_value = '<?php echo $this->security->get_csrf_hash(); ?>';
            $.ajax({
                url: '<?php echo $moduleUrl; ?>delete_img/',
                type: 'POST',
                data: {
                    rowId: img_id,
                    csrf_token_name: csrf_value
                },
                success: function(response) {
                    $('#image_' + img_id).fadeOut(300, function() {
                        $(this).remove();
                        var remainingImages = $('#images-grid > div').length;
                        if (remainingImages === 0) {
                            location.reload();
                        }
                    });
                },
                error: function() {
                    alert('Error deleting image. Please try again.');
                }
            });
        }
    }
</script>
