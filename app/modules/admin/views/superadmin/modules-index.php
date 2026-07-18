<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-cubes"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Manage system modules</p>
        </div>
        <a href="<?php echo $moduleUrl . 'modules_add' ?>" class="btn-page-add">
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
                        <input type="text" name="search_key" placeholder="Search module name, URL, group..." class="filter-input" value="<?php echo formValue('search_key'); ?>">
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
            <span><i class="fa fa-list"></i> Module List</span>
            <span class="table-count">
                <?php
                $total = 0;
                if (isset($aGrid) && is_array($aGrid)) { $total = count($aGrid); }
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
                            <th width="10%">Module Group</th>
                            <th width="*">(Id) Display Name</th>
                            <th width="15%">Module Name</th>
                            <th width="5%" class="text-center">Menu</th>
                            <th width="5%" class="text-center">Dashboard</th>
                            <th width="15%">Url</th>
                            <th width="15%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $columns = 8;
                        if (isset($aGrid) && is_array($aGrid) && !empty($aGrid)) {
                            $i = 1;
                            foreach ($aGrid as $row) {
                                $status = STATUS_ARRAY[$row->status];
                                $url = base_url() . $row->url;
                        ?>
                                <tr>
                                    <td><span class="row-num"><?php echo $i++ ?></span></td>
                                    <td><span class="badge-designation"><?php echo $row->group_name ?></span></td>
                                    <td><span class="title-text">(<?php echo $row->id ?>)&nbsp;<?php echo $row->display_name ?></span></td>
                                    <td><?php echo $row->title ?></td>
                                    <td class="text-center"><?php echo YESNO_ARRAY[$row->menu_visible] ?></td>
                                    <td class="text-center"><?php echo YESNO_ARRAY[$row->dashboard_visible] ?></td>
                                    <td><a href="<?php echo $url; ?>" target="_blank" class="title-text" style="font-size: 0.85rem;"><?php echo $row->url ?></a></td>
                                    <td>
                                        <div class="action-btns">
                                            <?php if (isDevelopment()) { ?>
                                                <a onclick="return confirm('Are you sure want to generate module files for this module <?php echo $row->title ?>')" class="btn-action" style="background: #ffc107; color: #333;" href="<?php echo $moduleUrl; ?>modules_file_generate/<?php echo $row->id ?>" title="Generate Files">
                                                    <i class="fa fa-cog"></i>
                                                </a>
                                            <?php } ?>
                                            <a class="btn-action btn-edit" href="<?php echo $moduleUrl; ?>modules_add/<?php echo $row->id ?>">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a onclick="return confirm('Are you sure want to delete module <?php echo $row->title ?>')" class="btn-action btn-delete" href="<?php echo $moduleUrl; ?>module_delete/<?php echo $row->id ?>">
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
                                        <i class="fa fa-cubes"></i>
                                        <p>No modules found</p>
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
