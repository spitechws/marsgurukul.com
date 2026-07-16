<div class="row">
    <div class="col-12">
        <?php showMessage(); ?>
        
        <!-- Category Info Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-folder"></i> Category: <?php echo isset($aCategoryInfo) ? $aCategoryInfo->title : ''; ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <?php 
                        if (isset($aCategoryInfo) && !empty($aCategoryInfo->image)) {
                            $categoryImage = mediaUrl($aCategoryInfo->image, 'content');
                            echo '<img src="' . $categoryImage . '" class="img-fluid" alt="' . htmlspecialchars($aCategoryInfo->title) . '" style="max-height: 150px; border-radius: 8px;"/>';
                        } else {
                            echo '<div style="width: 100%; height: 150px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-image" style="font-size: 3rem; color: #ccc;"></i>
                            </div>';
                        }
                        ?>
                    </div>
                    <div class="col-md-9">
                        <h4><?php echo isset($aCategoryInfo) ? htmlspecialchars($aCategoryInfo->title) : ''; ?></h4>
                        <?php if (isset($aCategoryInfo) && !empty($aCategoryInfo->long_content)) { ?>
                            <p class="text-muted"><?php echo htmlspecialchars($aCategoryInfo->long_content); ?></p>
                        <?php } ?>
                        <p class="mb-0">
                            <strong>Total Images:</strong> 
                            <span class="badge bg-info"><?php echo isset($aImages) && is_array($aImages) ? count($aImages) : 0; ?></span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Images Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-cloud-upload"></i> Upload Images
                </h5>
            </div>
            <div class="card-body">
                <!-- Multiple Image Upload -->
                <div class="mb-4">
                    <h6>Upload Multiple Images</h6>
                    <?php
                    $attribute = array("id" => "form_multiple", "method" => "post", "enctype" => "multipart/form-data", "class" => "row g-3");
                    echo form_open('', $attribute);
                    echo form_hidden('parent_id', isset($aCategoryInfo) ? $aCategoryInfo->id : 0);
                    ?>
                    <div class="row">
                        <div class="col-md-8">
                            <input type="file" name="images[]" multiple accept="image/*" class="form-control" required>
                            <small class="text-muted">You can select multiple images at once (Ctrl+Click or Cmd+Click)</small>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" name="submit_multiple" class="btn btn-success w-100">
                                <i class="bi bi-upload"></i> Upload Multiple Images
                            </button>
                        </div>
                    </div>
                    <?php echo form_close(); ?>
                </div>
                
                <hr>
                
                <!-- Single Image Upload -->
                <div>
                    <h6>Upload Single Image</h6>
                    <?php
                    $attribute = array("id" => "form_single", "method" => "post", "enctype" => "multipart/form-data", "class" => "row g-3");
                    echo form_open('', $attribute);
                    echo form_hidden('parent_id', isset($aCategoryInfo) ? $aCategoryInfo->id : 0);
                    ?>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Image Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Image title" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Select Image</label>
                            <input type="file" name="image" accept="image/*" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" name="submitform" class="btn btn-primary w-100">
                                <i class="bi bi-upload"></i> Upload Image
                            </button>
                        </div>
                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>

        <!-- Images Grid -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-images"></i> Category Images (<?php echo isset($aImages) && is_array($aImages) ? count($aImages) : 0; ?>)
                </h5>
            </div>
            <div class="card-body">
                <?php if (isset($aImages) && !empty($aImages) && is_array($aImages)) { ?>
                    <div class="row" id="images-grid">
                        <?php foreach ($aImages as $image) { 
                            if (isset($image->image) && !empty($image->image)) {
                                $imageUrl = mediaUrl($image->image, 'content');
                            } else {
                                continue; // Skip if no image
                            }
                        ?>
                            <div class="col-md-3 mb-4" id="image_<?php echo $image->id; ?>">
                                <div class="card">
                                    <div class="position-relative">
                                        <img src="<?php echo $imageUrl; ?>" class="card-img-top" alt="<?php echo isset($image->title) ? htmlspecialchars($image->title) : ''; ?>" style="height: 200px; object-fit: cover;">
                                        <button onclick="deleteImage(<?php echo $image->id; ?>)" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2" title="Delete Image">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    <div class="card-body p-2">
                                        <p class="card-text mb-0 small"><?php echo isset($image->title) ? htmlspecialchars($image->title) : 'Untitled'; ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <div class="text-center py-5">
                        <i class="bi bi-image" style="font-size: 4rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">No images in this category yet. Upload images using the form above.</p>
                    </div>
                <?php } ?>
            </div>
        </div>
        
        <!-- Back Button -->
        <div class="mt-4">
            <a href="<?php echo $moduleUrl; ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Categories
            </a>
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
                        // Update count if needed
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

