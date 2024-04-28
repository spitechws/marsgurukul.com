<div class="row">
    <div>
        <div class="card">
            <div class="card-header"><?php echo $title; ?> : <?php echo lang('Listing') ?></div>
            <div class="card-body">
                <?php showMessage(); ?>
                <?php get_search_form('', $moduleUrl, 'Search News'); ?>
                <!--GRID START-->
                <div class="table-container">
                    <table class="table table-bordered table-responsive">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="15%">Name</th>
                                <th width="15%">Role</th>
                                <th width="*">Email</th>
                                <th width="20%">Mobile</th>
                                <th width="10%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $columns = 5;
                            if (!empty($aGrid->rows)) {
                                $i = getGridSN();
                                foreach ($aGrid->rows as $row) {
                                    $role = USER_ROLES[$row->role_id];
                            ?>
                                    <tr>
                                        <td><?php echo $i++ ?></td>
                                        <td><?php echo $row->name; ?></td>
                                        <td><?php echo $role; ?></td>
                                        <td><?php echo $row->email; ?></td>
                                        <td><?php echo $row->mobile; ?></td>
                                        <td class="action">
                                            <a class="btn btn-primary btn-sm" href="<?php echo $moduleUrl; ?>add/<?php echo $row->user_id ?>">Edit</a>
                                            &nbsp;
                                            <a onclick="return confirm('Are you sure want to delete this user?')" class="delete" href="<?php echo $moduleUrl; ?>delete/<?php echo $row->user_id ?>">Delete</a>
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
</div><!--/.row-->