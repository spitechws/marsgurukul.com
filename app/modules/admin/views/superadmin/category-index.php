<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-th-list"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Manage system categories</p>
        </div>
        <a href="<?php echo $moduleUrl . '_add' ?>" class="btn-page-add">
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
                        <input type="text" name="search_key" placeholder="Search category..." class="filter-input" value="<?php echo formValue('search_key'); ?>">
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
            <span><i class="fa fa-list"></i> Category List</span>
            <span class="table-count">
                <?php
                $total = 0;
                $aGrid = get_rows('category');
                if (!empty($aGrid)) { $total = count($aGrid); }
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
                            <th width="10%">Category Master</th>
                            <th width="*">Category</th>
                            <th width="12%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $columns = 4;
                        if (!empty($aGrid)) {
                            $i = 1;
                            foreach ($aGrid as $row) {
                        ?>
                                <tr>
                                    <td><span class="row-num"><?php echo $i++ ?></span></td>
                                    <td><span class="badge-designation"><?php echo $row->category_master ?></span></td>
                                    <td><span class="title-text"><?php echo $row->category ?></span></td>
                                    <td>
                                        <div class="action-btns">
                                            <a class="btn-action btn-edit" href="<?php echo $moduleUrl; ?>_add/<?php echo $row->id ?>">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a onclick="return confirm('Are you sure want to delete category <?php echo $row->title ?>')" class="btn-action btn-delete" href="<?php echo $moduleUrl; ?>module_delete/<?php echo $row->id ?>">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="<?php echo $columns ?>" class="text-center">
                                    <div class="no-records">
                                        <i class="fa fa-th-list"></i>
                                        <p>No categories found</p>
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
