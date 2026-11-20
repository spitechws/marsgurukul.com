<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-file-text-o"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Manage CMS pages</p>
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
                        <input type="text" name="search_key" placeholder="Search by title or slug..." class="filter-input" value="<?php echo formValue('search_key'); ?>">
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
            <span><i class="fa fa-list"></i> CMS Page List</span>
            <span class="table-count">
                <?php
                $total = 0;
                if (isset($aGrid->total)) { $total = $aGrid->total; }
                elseif (isset($aGrid->rows) && is_array($aGrid->rows)) { $total = count($aGrid->rows); }
                echo $total . ' record(s)';
                ?>
            </span>
        </div>
        <div class="table-card-body">
            <form method="post" action="<?php echo $moduleUrl; ?>bulk_delete" id="bulkDeleteForm" onsubmit="return validateBulkDelete();">
            <div class="bulk-actions" style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:14px; padding:10px 14px; background:#f8f9fb; border:1px solid #e6e9ef; border-radius:8px;">
                <span style="display:inline-flex; align-items:center; gap:8px; color:#555; font-size:13px;">
                    <i class="fa fa-hand-o-up" style="color:#c62828;"></i>
                    Select pages to delete &mdash; <strong id="selectedCount" style="color:#c62828;">0</strong> selected
                </span>
                <button type="submit" class="btn-bulk-delete" style="display:inline-flex; align-items:center; gap:8px; white-space:nowrap; background:#c62828; color:#fff; padding:9px 18px; border:none; border-radius:6px; font-size:13px; font-weight:600; cursor:pointer; box-shadow:0 2px 6px rgba(198,40,40,.25); transition:background .15s ease, transform .1s ease;">
                    <i class="fa fa-trash"></i> Delete Selected
                </button>
            </div>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th width="3%" class="text-center"><input type="checkbox" id="checkAll" onclick="toggleCheckAll(this)"></th>
                            <th width="5%">#</th>
                            <th width="*">Page Title</th>
                            <th width="25%">Slug</th>
                            <th width="18%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $columns = 5;
                        if (isset($aGrid->rows) && is_array($aGrid->rows) && !empty($aGrid->rows)) {
                            $i = getGridSN();
                            foreach ($aGrid->rows as $row) {
                                $preview_url = base_url() . $row->page_name;
                        ?>
                                <tr>
                                    <td class="text-center"><input type="checkbox" class="row-check" name="ids[]" value="<?php echo $row->cms_id ?>"></td>
                                    <td><span class="row-num"><?php echo $i; ?></span></td>
                                    <td><span class="title-text"><?php echo $row->page_title ?></span></td>
                                    <td><code style="font-size:12px; background:#f0f2f5; padding:3px 8px; border-radius:4px;"><?php echo $row->page_name ?></code></td>
                                    <td class="text-center">
                                        <div class="action-btns">
                                            <a href="<?php echo $preview_url; ?>" class="btn-action" style="background:#e8f5e9; color:#2e7d32;" title="Preview" target="_blank"><i class="fa fa-eye"></i></a>
                                            <a href="<?php echo $moduleUrl; ?>add/<?php echo $row->cms_id ?>" class="btn-action btn-edit" title="Edit"><i class="fa fa-pencil"></i></a>
                                            <a onclick="return confirm('Are you sure you want to delete CMS page #<?php echo $i; ?>?')" href="<?php echo $moduleUrl; ?>delete/<?php echo $row->cms_id ?>" class="btn-action btn-delete" title="Delete"><i class="fa fa-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php $i++; } } else { ?>
                                <tr><td colspan="<?php echo $columns ?>" class="no-records"><i class="fa fa-inbox"></i><p>No records found</p></td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            </form>
            <?php if (isset($aGrid->pages)) { echo '<div class="pagination-wrap">' . $aGrid->pages . '</div>'; } ?>
        </div>
    </div>
</div>

<script>
function updateSelectedCount() {
    var checked = document.querySelectorAll('.row-check:checked').length;
    var el = document.getElementById('selectedCount');
    if (el) { el.textContent = checked; }
    var all = document.getElementById('checkAll');
    var total = document.querySelectorAll('.row-check').length;
    if (all) { all.checked = total > 0 && checked === total; all.indeterminate = checked > 0 && checked < total; }
}
function toggleCheckAll(source) {
    var boxes = document.querySelectorAll('.row-check');
    for (var k = 0; k < boxes.length; k++) { boxes[k].checked = source.checked; }
    updateSelectedCount();
}
function validateBulkDelete() {
    var checked = document.querySelectorAll('.row-check:checked');
    if (checked.length === 0) {
        alert('Please select at least one record to delete.');
        return false;
    }
    return confirm('Are you sure you want to delete ' + checked.length + ' selected record(s)?');
}
document.addEventListener('DOMContentLoaded', function () {
    var btn = document.querySelector('.btn-bulk-delete');
    if (btn) {
        btn.addEventListener('mouseover', function () { btn.style.background = '#a91b1b'; });
        btn.addEventListener('mouseout', function () { btn.style.background = '#c62828'; });
    }
    var boxes = document.querySelectorAll('.row-check');
    for (var k = 0; k < boxes.length; k++) { boxes[k].addEventListener('change', updateSelectedCount); }
    updateSelectedCount();
});
</script>
