<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-envelope"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">Manage message templates</p>
        </div>
        <a href="<?php echo $moduleUrl . 'message_template_add' ?>" class="btn-page-add">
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
                        <input type="text" name="search_key" placeholder="Search template name, subject..." class="filter-input" value="<?php echo formValue('search_key'); ?>">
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
            <span><i class="fa fa-list"></i> Message Templates</span>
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
                            <th width="5%">Type</th>
                            <th width="15%">Template</th>
                            <th width="*">Subject</th>
                            <th width="5%" class="text-center">Actions</th>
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
                                    <td><span class="row-num"><?php echo $i++ ?></span></td>
                                    <td><span class="badge-designation"><?php echo $row->type ?></span></td>
                                    <td><span class="title-text"><?php echo $row->template ?></span></td>
                                    <td><?php echo $row->subject ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="<?php echo $moduleUrl; ?>message_template_add/<?php echo $row->template_id ?>" class="btn-action btn-edit">
                                                <i class="fa fa-edit"></i>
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
                                        <i class="fa fa-envelope"></i>
                                        <p>No message templates found</p>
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
