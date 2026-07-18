<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-images"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Manage photo gallery categories</p>
        </div>
        <a href="<?php echo $moduleUrl . 'add' ?>" class="btn-page-add">
            <i class="fa fa-plus"></i> Add New
        </a>
    </div>

    <?php showMessage(); ?>

    <div class="filter-card">
        <div class="filter-card-header"><i class="fa fa-search"></i> Search</div>
        <div class="filter-card-body">
            <form method="get">
                <div class="filter-row">
                    <div class="filter-group" style="flex: 2;">
                        <input type="text" name="search_key" placeholder="Search by category name..." class="filter-input" value="<?php echo formValue('search_key'); ?>">
                    </div>
                    <div class="filter-actions">
                        <button type="submit" name="search" class="btn-filter-search"><i class="fa fa-search"></i> Search</button>
                        <button type="button" onclick="reload()" class="btn-filter-reset"><i class="fa fa-refresh"></i> Reset</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="table-card">
        <div class="table-card-header">
            <span><i class="fa fa-list"></i> Gallery Categories</span>
            <span class="table-count">
                <?php
                $total = 0;
                if (isset($aGrid->total)) { $total = $aGrid->total; }
                elseif (is_array($aGrid)) { $total = count($aGrid); }
                echo $total . ' record(s)';
                ?>
            </span>
        </div>
        <div class="table-card-body">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="15%">Category Image</th>
                            <th width="20%">Category Name</th>
                            <th width="10%" class="text-center">Image Count</th>
                            <th width="*">Preview Images</th>
                            <th width="20%" class="text-center">Actions</th>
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
                                    <td><span class="row-num"><?php echo $i; ?></span></td>
                                    <td>
                                        <?php 
                                        $hasImage = isset($row->image) && !empty($row->image) && trim($row->image) != '';
                                        if ($hasImage) {
                                            $categoryImage = mediaUrl($row->image, 'content');
                                            $imagePath = config_item('media_path') . DIRECTORY_SEPARATOR . 'content' . DIRECTORY_SEPARATOR . $row->image;
                                            $imageExists = file_exists($imagePath);
                                            
                                            if ($imageExists) {
                                                echo '<div class="image-badge">';
                                                echo '<img src="' . $categoryImage . '" height="60" width="60" alt="' . htmlspecialchars($row->title) . '" style="object-fit: cover;" onclick="window.open(\'' . $categoryImage . '\', \'_blank\')" title="Click to view full image"/>';
                                                echo '</div>';
                                            } else {
                                                echo '<div class="image-badge" style="background: #fff3cd; border: 2px solid #ffc107;" title="Image file not found">';
                                                echo '<i class="fa fa-exclamation-triangle" style="font-size: 1.5rem; color: #ffc107;"></i>';
                                                echo '</div>';
                                            }
                                        } else {
                                            echo '<div class="image-badge" style="background: #f0f0f0; border: 2px solid #ddd;" title="No category image uploaded">';
                                            echo '<i class="fa fa-image" style="font-size: 2rem; color: #ccc;"></i>';
                                            echo '</div>';
                                        }
                                        ?>
                                    </td>
                                    <td><span class="title-text"><?php echo $row->title ?></span></td>
                                    <td class="text-center">
                                        <span class="photo-badge">
                                            <?php echo isset($row->image_count) ? $row->image_count : 0; ?> Photos
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $aImage = isset($row->aImage) ? $row->aImage : [];
                                        if (!empty($aImage)) {
                                            $photos = '';
                                            foreach ($aImage as $value) {
                                                $image = mediaUrl($value->image, 'content');
                                                $photos .= '<div class="image-badge" style="display: inline-block; margin: 2px;" title="' . $value->title . '">';
                                                $photos .= '<img src="' . $image . '" height="50" width="50" alt="' . $value->title . '" style="object-fit: cover;"/>';
                                                $photos .= '</div>';
                                            }
                                            echo $photos;
                                            if (isset($row->image_count) && $row->image_count > 5) {
                                                echo '<div style="margin-top: 5px; font-size: 0.85rem; color: #666;">+ ' . ($row->image_count - 5) . ' more</div>';
                                            }
                                        } else {
                                            echo '<span style="color: #999;">No images yet</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a class="btn-action" href="<?php echo $moduleUrl; ?>category_images/<?php echo $row->id; ?>" title="Manage Images" style="background: #17a2b8;">
                                                <i class="fa fa-images"></i>
                                            </a>
                                            <a class="btn-action btn-edit" href="<?php echo $moduleUrl; ?>add/<?php echo $row->id ?>" title="Edit Category">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a onclick="return confirm('Are you sure want to delete this category and all its images?')" class="btn-action btn-delete" href="<?php echo $moduleUrl; ?>delete/<?php echo $row->id ?>" title="Delete Category">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                $i++;
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="<?php echo $columns ?>" class="text-center">
                                    <div class="no-records">
                                        <i class="fa fa-images"></i>
                                        <p>No gallery categories found</p>
                                    </div>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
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
