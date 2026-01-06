<div class="row">
    <div>
        <div class="card">
            <div class="card-header"><?php echo $title; ?> : <?php echo lang('Listing') ?></div>
            <div class="card-body">
                <?php showMessage(); ?>
                <div class="mb-3">
                    <a href="<?php echo $moduleUrl; ?>add/" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Current Opening
                    </a>
                </div>
                <?php get_search_form('', $moduleUrl, 'Search By Post Name'); ?>
                <!--GRID START-->
                <div class="table-container">
                    <table class="table table-bordered table-responsive">
                        <thead>
                            <tr>
                                <th width="5%">SN</th>
                                <th width="*">Post Name</th>
                                <th width="15%">Number of Posts</th>
                                <th width="10%">Status</th>
                                <th width="10%">Created On</th>
                                <th width="15%">Action</th>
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
                                        <td><?php echo $i++ ?></td>
                                        <td><?php echo $row->post_name ?></td>
                                        <td class="text-center"><strong><?php echo $row->number_of_posts ?></strong></td>
                                        <td class="status-<?php echo strtolower($status) ?>">
                                            <?php echo $status ?></td>
                                        <td><?php echo configDate($row->created_date) ?></td>
                                        <td class="text-center">
                                            <a href="<?php echo $moduleUrl; ?>add/<?php echo $row->id ?>" class="btn btn-sm btn-primary mb-1" title="Edit">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <a onclick="return confirm('Are you sure want to delete this opening?')" href="<?php echo $moduleUrl; ?>delete/<?php echo $row->id ?>" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="bi bi-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="<?php echo $columns ?>" class="text-center">No Records Found</td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                    <?php
                    if (isset($aGrid->pages)) {
                        echo $aGrid->pages;
                    }
                    ?>
                </div>
                <!--GRID STOP-->
            </div>
        </div>
    </div>
</div>

