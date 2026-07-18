<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-graduation-cap"></i> <?php echo $title; ?></h2>
            <p class="page-subtitle">View admission inquiries</p>
        </div>
    </div>

    <?php showMessage(); ?>

    <div class="filter-card">
        <div class="filter-card-header"><i class="fa fa-search"></i> Search</div>
        <div class="filter-card-body">
            <form method="get">
                <div class="filter-row">
                    <div class="filter-group" style="flex: 2;">
                        <input type="text" name="search_key" placeholder="Search by name..." class="filter-input" value="<?php echo formValue('search_key'); ?>">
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
            <span><i class="fa fa-list"></i> Admission Inquiries</span>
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
                            <th width="10%">Mobile</th>
                            <th width="15%">Email</th>
                            <th width="*">Address</th>
                            <th width="10%">Created On</th>
                            <th width="5%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $columns = 7;
                        if (isset($aGrid->rows) && is_array($aGrid->rows) && !empty($aGrid->rows)) {
                            $i = getGridSN();
                            foreach ($aGrid->rows as $row) {
                        ?>
                                <tr>
                                    <td><span class="row-num"><?php echo $i++ ?></span></td>
                                    <td><span class="name-cell"><?php echo $row->name ?></span></td>
                                    <td><a href="tel:<?php echo $row->mobile ?>" class="mobile-link"><?php echo $row->mobile ?></a></td>
                                    <td><a href="mailto:<?php echo $row->email ?>" class="title-text"><?php echo $row->email ?></a></td>
                                    <td><?php echo $row->address ?></td>
                                    <td><span class="date-text"><?php echo date('d/M/Y',strtotime($row->edited_date)) ?></span></td>
                                    <td>
                                        <div class="action-btns">
                                            <a class="btn-action" href="<?php echo $moduleUrl; ?>view/<?php echo $row->id ?>" title="View Details" style="background: #17a2b8;">
                                                <i class="fa fa-eye"></i>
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
                                        <i class="fa fa-graduation-cap"></i>
                                        <p>No admission inquiries found</p>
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
