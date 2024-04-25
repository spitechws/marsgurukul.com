<div class="row">
    <div>
        <div class="card">
            <div class="card-header"><?php echo $title; ?> : <?php echo lang('Listing') ?></div>
            <div class="card-body">
                <?php show_message(); ?>
                <?php get_search_form([], $moduleUrl, 'Search Module Name,Url,Group Name', 1, 'modules_add'); ?>
                <!--GRID START-->
                <div class="table-container">
                    <table class="table table-bordered table-responsive">
                        <thead>
                            <tr>
                                <th width="5%">SN</th>
                                <th width="10%">Module Group</th>
                                <th width="*">(Id)Display Name</th>
                                <th width="15%">Module Name</th>
                                <th width="5%">Menu</th>
                                <th width="5%">Dashboard</th>
                                <th width="15%">Url</th>
                                <th width="25%">Action</th>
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
                                        <td><?php echo $i++ ?></td>
                                        <td><?php echo $row->group_name ?></td>
                                        <td class="status-<?php echo strtolower($status) ?>">
                                            (<?php echo $row->id ?>)&nbsp;<?php echo $row->display_name ?>
                                        </td>
                                        <td><?php echo $row->title ?></td>
                                        <td><?php echo YESNO_ARRAY[$row->menu_visible] ?></td>
                                        <td><?php echo YESNO_ARRAY[$row->dashboard_visible] ?></td>
                                        <td>
                                            <a href="<?php echo $url; ?>" target="_blank"><?php echo $row->url ?></a>
                                        </td>
                                        <td class="text-center">
                                            <?php
                                            if (isDevelopment()) { ?>
                                                <a onclick="return confirm('Are you sure want to generate module files for this module <?php echo $row->title ?>')" class="btn btn-sm btn-warning" href="<?php echo $moduleUrl; ?>modules_file_generate/<?php echo $row->id ?>">Generate Files</a>
                                            <?php

                                            }
                                            ?>

                                            <a class="btn btn-sm btn-primary" href="<?php echo $moduleUrl; ?>modules_add/<?php echo $row->id ?>">Edit</a>
                                            <a onclick="return confirm('Are you sure want to delete module <?php echo $row->title ?>')" class="btn btn-sm btn-danger" href="<?php echo $moduleUrl; ?>module_delete/<?php echo $row->id ?>">Delete</a>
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
                </div>
                <!--GRID STOP-->
            </div>
        </div>
    </div>
</div><!--/.row-->