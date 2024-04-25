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
                        <th width="10%">Category Master</th>
                        <th width="*">Category</th>
                        <th width="25%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $columns = 7;
                    $aGrid = get_rows('category');
                    if (!empty($aGrid)) {
                        $i = 1;
                        foreach ($aGrid as $row) {
                    ?>
                            <tr>
                                <td><?php echo $i++ ?></td>
                                <td><?php echo $row->category_master ?></td>
                                <td><?php echo $row->category ?></td>
                                <td class="text-center">                                    
                                    <a class="btn btn-sm btn-primary" href="<?php echo $moduleUrl; ?>_add/<?php echo $row->id ?>">Edit</a>
                                    <a onclick="return confirm('Are you sure want to delete category <?php echo $row->title ?>')" class="btn btn-sm btn-danger" href="<?php echo $moduleUrl; ?>module_delete/<?php echo $row->id ?>">Delete</a>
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