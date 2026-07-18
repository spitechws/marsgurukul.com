<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-briefcase"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Manage current job openings</p>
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
                        <input type="text" name="search_key" placeholder="Search by post name..." class="filter-input" value="<?php echo formValue('search_key'); ?>">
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
            <span><i class="fa fa-list"></i> Current Openings List</span>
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
                            <th width="*">Post Name</th>
                            <th width="15%" class="text-center">Number of Posts</th>
                            <th width="10%" class="text-center">Status</th>
                            <th width="10%">Created On</th>
                            <th width="12%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $columns = 6;
                        if (isset($aGrid->rows) && is_array($aGrid->rows) && !empty($aGrid->rows)) {
                            $i = getGridSN();
                            foreach ($aGrid->rows as $row) {
                                $statusArray = array('1' => 'Active', '0' => 'Inactive');
                                $status = isset($statusArray[$row->status]) ? $statusArray[$row->status] : 'Unknown';
                        ?>
                                <tr>
                                    <td><span class="row-num"><?php echo $i ?></span></td>
                                    <td><span class="title-text"><?php echo $row->post_name ?></span></td>
                                    <td class="text-center"><strong><?php echo $row->number_of_posts ?></strong></td>
                                    <td class="text-center">
                                        <span class="badge-dept" style="background: <?php echo $status == 'Active' ? '#28a745' : '#dc3545'; ?>; color: white;">
                                            <?php echo $status ?>
                                        </span>
                                    </td>
                                    <td><span class="date-text"><?php echo configDate($row->created_date) ?></span></td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="<?php echo $moduleUrl; ?>add/<?php echo $row->id ?>" class="btn-action btn-edit" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a onclick="return confirm('Are you sure want to delete this opening?')" href="<?php echo $moduleUrl; ?>delete/<?php echo $row->id ?>" class="btn-action btn-delete" title="Delete">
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
                                        <i class="fa fa-briefcase"></i>
                                        <p>No current openings found</p>
                                    </div>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if (isset($aGrid->pages)) { ?>
                <div class="pagination-wrap">
                    <?php echo $aGrid->pages; ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
