<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-heading"><?php echo $title; ?> : Listing</div>
            <div class="panel-body">
                <?php show_message(); ?>
                <?php get_search_form('', $moduleUrl, 'Department Name'); ?>
                <div class="table-container">
                    <table class="table table-bordered table-responsive">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="*">Department Name</th>
                                <th width="5%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $columns = 3;
                            if (isset($aGrid->rows) && is_array($aGrid->rows) && !empty($aGrid->rows))
                            {
                                $i = get_grid_sn();
                                foreach ($aGrid->rows as $row)
                                {
                            ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo Department_model::DEPARTMENT_LIST[$row->name] ?></td>
                                        <td class="text-center">
                                            <a class="btn btn-md btn-primary" href="<?php echo $moduleUrl; ?>add/<?php echo $row->id ?>">Edit</a>
                                        </td>
                                    </tr>
                                <?php
                                    $i++;
                                }
                            }
                            else
                            {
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
                    if (isset($aGrid->pages))
                    {
                        echo $aGrid->pages;
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
