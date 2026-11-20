<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-users"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Manage admin users and their roles</p>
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
                        <input type="text" name="search_key" placeholder="Search by name or email..." class="filter-input" value="<?php echo formValue('search_key'); ?>">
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
            <span><i class="fa fa-list"></i> User List</span>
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
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="15%">Name</th>
                            <th width="12%">Role</th>
                            <th width="*">Email</th>
                            <th width="15%">Mobile</th>
                            <th width="12%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $columns = 6;
                        if (!empty($aGrid->rows)) {
                            $i = getGridSN();
                            foreach ($aGrid->rows as $row) {
                                $role = USER_ROLES[$row->role_id];
                        ?>
                                <tr>
                                    <td><span class="row-num"><?php echo $i++ ?></span></td>
                                    <td><span class="title-text"><?php echo $row->name; ?></span></td>
                                    <td><span class="badge-designation"><?php echo $role; ?></span></td>
                                    <td><?php echo $row->email; ?></td>
                                    <td><a href="tel:<?php echo $row->mobile; ?>" class="mobile-link"><?php echo $row->mobile; ?></a></td>
                                    <td class="text-center">
                                        <div class="action-btns">
                                            <a href="<?php echo $moduleUrl; ?>add/<?php echo $row->user_id ?>" class="btn-action btn-edit" title="Edit"><i class="fa fa-pencil"></i></a>
                                            <a onclick="return confirm('Are you sure you want to delete this user?')" href="<?php echo $moduleUrl; ?>delete/<?php echo $row->user_id ?>" class="btn-action btn-delete" title="Delete"><i class="fa fa-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php } } else { ?>
                                <tr><td colspan="<?php echo $columns ?>" class="no-records"><i class="fa fa-inbox"></i><p>No records found</p></td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php if (isset($aGrid->pages)) { echo '<div class="pagination-wrap">' . $aGrid->pages . '</div>'; } ?>
        </div>
    </div>
</div>
