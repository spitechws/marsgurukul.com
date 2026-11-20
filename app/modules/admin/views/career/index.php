<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-briefcase"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Manage job listings and career opportunities</p>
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
                        <input type="text" name="search_key" placeholder="Search by job title..." class="filter-input" value="<?php echo formValue('search_key'); ?>">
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
            <span><i class="fa fa-list"></i> Job Listings</span>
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
                            <th width="*">Job Title</th>
                            <th width="10%" class="text-center">Posts</th>
                            <th width="10%" class="text-center">Job Type</th>
                            <th width="15%" class="text-center">Work Mode</th>
                            <th width="10%">Posted On</th>
                            <th width="10%" class="text-center">Status</th>
                            <th width="5%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $columns = 8;
                        if (isset($aGrid->rows) && is_array($aGrid->rows) && !empty($aGrid->rows)) {
                            $i = getGridSN();
                            foreach ($aGrid->rows as $row) {
                                $status = status()[$row->status];
                                $job_type = job_type();
                                $job_type = $job_type[$row->job_type];
                                $work_mode = work_mode();
                                $work_mode = $work_mode[$row->work_mode];
                        ?>
                                <tr>
                                    <td><span class="row-num"><?php echo $i ?></span></td>
                                    <td><span class="title-text"><?php echo $row->job_title ?></span></td>
                                    <td class="text-center"><?php echo $row->posts ?></td>
                                    <td class="text-center"><span class="badge-designation"><?php echo $job_type ?></span></td>
                                    <td class="text-center"><?php echo $work_mode ?></td>
                                    <td><span class="date-text"><?php echo configDate($row->created_date) ?></span></td>
                                    <td class="text-center">
                                        <span class="badge-dept" style="background: <?php echo strtolower($status) == 'active' ? '#28a745' : '#dc3545'; ?>; color: white;">
                                            <?php echo $status ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="<?php echo $moduleUrl; ?>add/<?php echo $row->career_id ?>" class="btn-action btn-edit" title="Edit">
                                                <i class="fa fa-edit"></i>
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
                                        <p>No job listings found</p>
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
