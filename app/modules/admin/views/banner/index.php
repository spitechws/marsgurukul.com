<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-image"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Manage website banners and hero images</p>
        </div>
        <a href="<?php echo $moduleUrl . 'add' ?>" class="btn-page-add">
            <i class="fa fa-plus"></i> Add New
        </a>
    </div>

    <?php showMessage(); ?>

    <!-- Search -->
    <div class="filter-card">
        <div class="filter-card-header">
            <i class="fa fa-search"></i> Search
        </div>
        <div class="filter-card-body">
            <form method="get">
                <div class="filter-row">
                    <div class="filter-group" style="flex: 2;">
                        <input type="text" name="search_key" placeholder="Search by title..." class="filter-input" value="<?php echo formValue('search_key'); ?>">
                    </div>
                    <div class="filter-actions">
                        <button type="submit" name="search" class="btn-filter-search">
                            <i class="fa fa-search"></i> Search
                        </button>
                        <button type="button" onclick="reload()" class="btn-filter-reset">
                            <i class="fa fa-refresh"></i> Reset
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="table-card">
        <div class="table-card-header">
            <span><i class="fa fa-list"></i> Banner List</span>
            <span class="table-count">
                <?php
                $total = 0;
                if (isset($aGrid->total)) {
                    $total = $aGrid->total;
                } elseif (isset($aGrid->rows) && is_array($aGrid->rows)) {
                    $total = count($aGrid->rows);
                }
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
                            <th width="15%">Image</th>
                            <th width="*">Title</th>
                            <th width="15%">Updated On</th>
                            <th width="14%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $columns = 5;
                        if (isset($aGrid->rows) && is_array($aGrid->rows) && !empty($aGrid->rows)) {
                            $i = getGridSN();
                            foreach ($aGrid->rows as $row) {
                        ?>
                                <tr>
                                    <td><span class="row-num"><?php echo $i ?></span></td>
                                    <td>
                                        <div class="image-badge">
                                            <?php
                                            $attribute = array('width' => '60', 'height' => '40');
                                            showImage($row->image, $attribute);
                                            ?>
                                        </div>
                                    </td>
                                    <td><span class="title-text"><?php echo $row->title ?></span></td>
                                    <td><span class="date-text"><?php echo configDatetime($row->edited_date) ?></span></td>
                                    <td class="text-center">
                                        <div class="action-btns">
                                            <a href="<?php echo $moduleUrl; ?>add/<?php echo $row->id; ?>" class="btn-action btn-edit" title="Edit">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a onclick="return confirm('Are you sure you want to delete #<?php echo $i; ?>?')" href="<?php echo $moduleUrl; ?>delete/<?php echo $row->id; ?>" class="btn-action btn-delete" title="Delete">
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
                                <td colspan="<?php echo $columns ?>" class="no-records">
                                    <i class="fa fa-inbox"></i>
                                    <p>No records found</p>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php
            if (isset($aGrid->pages)) {
                echo '<div class="pagination-wrap">';
                echo $aGrid->pages;
                echo '</div>';
            }
            ?>
        </div>
    </div>
</div>

<style>
.admin-page { padding: 20px; }
.page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
.page-header h2 { font-size: 22px; font-weight: 700; color: #05264E; margin: 0; }
.page-header h2 i { color: #E4C01F; margin-right: 8px; }
.page-subtitle { color: #888; font-size: 13px; margin: 4px 0 0 0; }
.btn-page-add { background: linear-gradient(135deg, #05264E, #0a3a6b); color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; transition: all 0.3s ease; }
.btn-page-add:hover { background: linear-gradient(135deg, #E4C01F, #f0d04a); color: #05264E; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(5, 38, 78, 0.2); }
.btn-page-add i { margin-right: 6px; }
.filter-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(5, 38, 78, 0.06); margin-bottom: 20px; overflow: hidden; border: 1px solid #e8ecf1; }
.filter-card-header { background: linear-gradient(135deg, #05264E, #0a3a6b); color: #fff; padding: 12px 18px; font-size: 14px; font-weight: 600; }
.filter-card-header i { color: #E4C01F; margin-right: 8px; }
.filter-card-body { padding: 18px; }
.filter-row { display: flex; align-items: flex-end; gap: 16px; flex-wrap: wrap; }
.filter-group { flex: 1; min-width: 180px; }
.filter-group label { font-size: 12px; font-weight: 600; color: #555; margin-bottom: 6px; display: block; }
.filter-input { width: 100%; padding: 9px 12px; border: 1px solid #d0d7e2; border-radius: 8px; font-size: 13px; transition: all 0.3s ease; }
.filter-input:focus { border-color: #E4C01F; box-shadow: 0 0 0 3px rgba(228, 192, 31, 0.15); outline: none; }
.filter-actions { display: flex; gap: 8px; }
.btn-filter-search { background: #05264E; color: #fff; border: none; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; }
.btn-filter-search:hover { background: #0a3a6b; }
.btn-filter-search i { margin-right: 4px; }
.btn-filter-reset { background: #fff; color: #666; border: 1px solid #d0d7e2; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; }
.btn-filter-reset:hover { background: #f5f5f5; }
.btn-filter-reset i { margin-right: 4px; }
.table-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(5, 38, 78, 0.06); overflow: hidden; border: 1px solid #e8ecf1; }
.table-card-header { background: #f8f9fb; padding: 14px 18px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e8ecf1; font-size: 14px; font-weight: 600; color: #05264E; }
.table-card-header i { color: #E4C01F; margin-right: 8px; }
.table-count { font-size: 12px; color: #888; font-weight: 500; }
.table-card-body { padding: 0; }
.admin-table { width: 100%; border-collapse: collapse; }
.admin-table thead th { background: #f8f9fb; padding: 12px 14px; font-size: 12px; font-weight: 700; color: #555; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #e8ecf1; }
.admin-table tbody td { padding: 12px 14px; font-size: 13px; color: #333; border-bottom: 1px solid #f0f2f5; vertical-align: middle; }
.admin-table tbody tr:hover { background: #f8f9fb; }
.admin-table tbody tr:last-child td { border-bottom: none; }
.row-num { background: #e8ecf1; color: #555; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }
.image-badge { border-radius: 6px; overflow: hidden; border: 1px solid #e8ecf1; }
.image-badge img { display: block; width: 100%; height: auto; }
.title-text { font-weight: 600; color: #05264E; }
.date-text { font-size: 12px; color: #666; }
.action-btns { display: flex; gap: 6px; justify-content: center; }
.btn-action { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 6px; text-decoration: none; transition: all 0.3s ease; font-size: 12px; }
.btn-edit { background: #e3f2fd; color: #1565c0; }
.btn-edit:hover { background: #1565c0; color: #fff; }
.btn-delete { background: #ffebee; color: #c62828; }
.btn-delete:hover { background: #c62828; color: #fff; }
.no-records { text-align: center; padding: 40px 20px !important; color: #999; }
.no-records i { font-size: 36px; color: #ddd; margin-bottom: 10px; display: block; }
.no-records p { margin: 0; font-size: 14px; }
.pagination-wrap { padding: 16px 18px; border-top: 1px solid #e8ecf1; display: flex; justify-content: center; }
.pagination-wrap .pagination { margin: 0; }
@media (max-width: 768px) {
    .admin-page { padding: 12px; }
    .page-header { flex-direction: column; align-items: flex-start; gap: 12px; }
    .filter-row { flex-direction: column; }
    .filter-group { min-width: 100%; }
}
</style>
