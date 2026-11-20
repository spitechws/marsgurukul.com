<div class="admin-page">
    <style>
    /* Gallery list: fixed-size thumbnails so rows stay compact even with many images */
    .gal-thumb {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 6px;
        overflow: hidden;
        background: #f0f2f5;
        border: 1px solid #e8ecf1;
        flex: 0 0 auto;
        text-decoration: none;
        color: #999;
        transition: transform .12s ease, box-shadow .12s ease;
    }
    .gal-thumb img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover;
        display: block;
        margin: 0;
    }
    .gal-thumb:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0,0,0,.15);
    }
    .gal-thumb-lg {
        width: 60px;
        height: 60px;
        border-radius: 8px;
    }
    .gal-thumb-lg i { font-size: 1.4rem; }
    .gal-thumb-warn { background: #fff3cd; border-color: #ffc107; color: #b58500; }
    .gal-thumb-empty { background: #f5f5f5; border-color: #ddd; color: #bbb; }
    .gal-preview {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        max-width: 100%;
    }
    .gal-more {
        display: inline-flex;
        align-items: center;
        height: 44px;
        padding: 0 12px;
        border-radius: 6px;
        background: #eef3fb;
        color: #1565c0;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: 1px dashed #b8cdf0;
        white-space: nowrap;
    }
    .gal-more:hover { background: #dcecfa; }
    .gal-no-imgs { color: #999; font-size: 13px; }
    .btn-gallery-manage {
        background: #17a2b8;
        color: #fff;
    }
    .btn-gallery-manage:hover {
        background: #138496;
        color: #fff;
    }
    /* Sequence arrows */
    .btn-order {
        background: #6c757d;
        color: #fff;
    }
    .btn-order:hover {
        background: #4e555b;
        color: #fff;
    }
    .btn-order.disabled {
        background: #e9ecef;
        color: #b8bfc6;
        cursor: not-allowed;
        pointer-events: none;
    }
    </style>
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-picture-o"></i> <?php echo $title; ?></h2>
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
            <span><i class="fa fa-picture-o"></i> Gallery Categories</span>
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
                            <th width="4%">#</th>
                            <th width="10%">Category Image</th>
                            <th width="22%">Category Name</th>
                            <th width="8%" class="text-center">Image Count</th>
                            <th width="*">Preview Images</th>
                            <th width="12%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $columns = 6;
                        if (!empty($aGrid) && is_array($aGrid)) {
                            $i = 1;
                            $totalRows = count($aGrid);
                            foreach ($aGrid as $row) {
                                $isFirst = ($i === 1);
                                $isLast = ($i === $totalRows);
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
                                                echo '<a href="' . $categoryImage . '" target="_blank" class="gal-thumb gal-thumb-lg" title="Click to view full image">';
                                                echo '<img src="' . $categoryImage . '" alt="' . htmlspecialchars($row->title) . '" />';
                                                echo '</a>';
                                            } else {
                                                echo '<span class="gal-thumb gal-thumb-lg gal-thumb-warn" title="Image file not found"><i class="fa fa-exclamation-triangle"></i></span>';
                                            }
                                        } else {
                                            echo '<span class="gal-thumb gal-thumb-lg gal-thumb-empty" title="No category image uploaded"><i class="fa fa-image"></i></span>';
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
                                        $totalCount = isset($row->image_count) ? (int) $row->image_count : count($aImage);
                                        if (!empty($aImage)) {
                                            $maxVisible = 6;
                                            echo '<div class="gal-preview">';
                                            $shown = 0;
                                            foreach ($aImage as $value) {
                                                if ($shown >= $maxVisible) { break; }
                                                $image = mediaUrl($value->image, 'content');
                                                $safeTitle = htmlspecialchars($value->title, ENT_QUOTES);
                                                echo '<a href="' . $image . '" target="_blank" class="gal-thumb" title="' . $safeTitle . '">';
                                                echo '<img src="' . $image . '" alt="' . $safeTitle . '" />';
                                                echo '</a>';
                                                $shown++;
                                            }
                                            if ($totalCount > $maxVisible) {
                                                $remaining = $totalCount - $maxVisible;
                                                $manageUrl = $moduleUrl . 'category_images/' . $row->id;
                                                echo '<a href="' . $manageUrl . '" class="gal-more" title="View all images">+' . $remaining . ' more</a>';
                                            }
                                            echo '</div>';
                                        } else {
                                            echo '<span class="gal-no-imgs">No images yet</span>';
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="action-btns">
                                            <?php if ($isFirst) { ?>
                                            <span class="btn-action btn-order disabled" title="Already at the top"><i class="fa fa-arrow-up"></i></span>
                                            <?php } else { ?>
                                            <a class="btn-action btn-order" href="javascript:void(0)" onclick="changeOrder(<?php echo (int) $row->id ?>, 'up')" title="Move up">
                                                <i class="fa fa-arrow-up"></i>
                                            </a>
                                            <?php } ?>
                                            <?php if ($isLast) { ?>
                                            <span class="btn-action btn-order disabled" title="Already at the bottom"><i class="fa fa-arrow-down"></i></span>
                                            <?php } else { ?>
                                            <a class="btn-action btn-order" href="javascript:void(0)" onclick="changeOrder(<?php echo (int) $row->id ?>, 'down')" title="Move down">
                                                <i class="fa fa-arrow-down"></i>
                                            </a>
                                            <?php } ?>
                                            <a class="btn-action btn-gallery-manage" href="<?php echo $moduleUrl; ?>category_images/<?php echo $row->id; ?>" title="Manage Images">
                                                <i class="fa fa-picture-o"></i>
                                            </a>
                                            <a class="btn-action btn-edit" href="<?php echo $moduleUrl; ?>add/<?php echo $row->id ?>" title="Edit Category">
                                                <i class="fa fa-pencil"></i>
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
                                        <i class="fa fa-picture-o" style="font-size: 3rem;"></i>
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
    function changeOrder(id, direction) {
        var csrf_token_name = '<?php echo $this->security->get_csrf_token_name() ?>';
        var csrf_value = '<?php echo $this->security->get_csrf_hash(); ?>';
        $.ajax({
            url: '<?php echo $moduleUrl; ?>change_order/',
            type: 'POST',
            data: {
                rowId: id,
                direction: direction,
                csrf_token_name: csrf_value
            },
            dataType: 'json',
            success: function (response) {
                // Reload either way so the whole grid (row numbers and disabled
                // arrows) is re-rendered from the freshly normalised order.
                window.location = '<?php echo $moduleUrl; ?>';
            },
            error: function () {
                alert('Could not update the sequence. Please try again.');
            }
        });
    }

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
