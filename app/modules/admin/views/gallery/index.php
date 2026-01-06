<div class="row">
    <div>
        <div class="card">
            <div class="card-header"><?php echo $title; ?> : Listing</div>
            <div class="card-body">
                <?php showMessage(); ?>
                <?php get_search_form('', $moduleUrl, 'Search By Category Name'); ?>
                <!--GRID START-->
                <div class="table-container">
                    <table class="table table-bordered table-responsive">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="15%">Category Image</th>
                                <th width="20%">Category Name</th>
                                <th width="10%">Image Count</th>
                                <th width="*">Preview Images</th>
                                <th width="25%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $columns = 6;
                            if (!empty($aGrid) && is_array($aGrid)) {
                                $i = 1;
                                foreach ($aGrid as $row) {
                            ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td>
                                            <?php 
                                            // Check if image field exists and has value
                                            $hasImage = isset($row->image) && !empty($row->image) && trim($row->image) != '';
                                            if ($hasImage) {
                                                $categoryImage = mediaUrl($row->image, 'content');
                                                // Verify image path exists
                                                $imagePath = config_item('media_path') . DIRECTORY_SEPARATOR . 'content' . DIRECTORY_SEPARATOR . $row->image;
                                                $imageExists = file_exists($imagePath);
                                                
                                                if ($imageExists) {
                                                    echo '<img src="' . $categoryImage . '" height="80" width="80" alt="' . htmlspecialchars($row->title) . '" style="object-fit: cover; border-radius: 8px; border: 2px solid #e0e0e0; cursor: pointer;" onclick="window.open(\'' . $categoryImage . '\', \'_blank\')" title="Click to view full image"/>';
                                                } else {
                                                    echo '<div style="width: 80px; height: 80px; background: #fff3cd; border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 2px solid #ffc107;" title="Image file not found in: ' . htmlspecialchars($row->image) . '">
                                                        <i class="bi bi-exclamation-triangle" style="font-size: 1.5rem; color: #ffc107;"></i>
                                                    </div>';
                                                }
                                            } else {
                                                echo '<div style="width: 80px; height: 80px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 2px solid #ddd;" title="No category image uploaded. Click Edit to add an image.">
                                                    <i class="bi bi-image" style="font-size: 2rem; color: #ccc;"></i>
                                                </div>';
                                            }
                                            ?>
                                        </td>
                                        <td><strong><?php echo $row->title ?></strong></td>
                                        <td>
                                            <span class="badge bg-info" style="font-size: 1rem; padding: 0.5rem 1rem;">
                                                <?php echo isset($row->image_count) ? $row->image_count : 0; ?> Images
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $aImage = isset($row->aImage) ? $row->aImage : [];
                                            if (!empty($aImage)) {
                                                $photos = '';
                                                foreach ($aImage as $value) {
                                                    $image = mediaUrl($value->image, 'content');
                                                    $photos .= '<div id="div_' . $value->id . '" class="tbl-img" title="' . $value->title . '" style="margin: 5px; display: inline-block;">';
                                                    $photos .= '<img src="' . $image . '" height="60" width="60" alt="' . $value->title . '" style="object-fit: cover; border-radius: 4px;"/>';
                                                    $photos .= '</div>';
                                                }
                                                echo $photos;
                                                if (isset($row->image_count) && $row->image_count > 5) {
                                                    echo '<div class="text-muted" style="margin-top: 5px; font-size: 0.85rem;">+ ' . ($row->image_count - 5) . ' more</div>';
                                                }
                                            } else {
                                                echo '<span class="text-muted">No images yet</span>';
                                            }
                                            ?>
                                        </td>
                                        <td class="text-center">
                                            <a class="btn btn-info btn-sm mb-1" href="<?php echo $moduleUrl; ?>category_images/<?php echo $row->id; ?>" title="Manage Images">
                                                <i class="bi bi-images"></i> Manage Images
                                            </a><br>
                                            <a class="btn btn-primary btn-sm mb-1" href="<?php echo $moduleUrl; ?>add/<?php echo $row->id ?>" title="Edit Category">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <a onclick="return confirm('Are you sure want to delete this category and all its images?')" class="btn btn-danger btn-sm" href="<?php echo $moduleUrl; ?>delete/<?php echo $row->id ?>" title="Delete Category">
                                                <i class="bi bi-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php
                                    $i++;
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="<?php echo $columns ?>" class="text-center">No Records Found</td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <!--GRID STOP-->
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    function deleteImg(img_id) {
        var response = confirm('Are you sure want to delete gallery image');
        if (response) {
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
                    window.location = '<?php echo $moduleUrl; ?>';
                }
            });
        }
    }
</script>