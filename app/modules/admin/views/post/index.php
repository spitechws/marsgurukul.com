<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-body">
                <?php show_message(); ?>
                <?php get_search_form('', $moduleUrl, 'Search By Title'); ?>

                <div>
                    <div class="table-container">
                        <table class="table table-bordered table-responsive ">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="5%">Image</th>
                                    <th width="25%">Title</th>
                                    <th width="*">Short Description</th>
                                    <th width="10%">Date</th>
                                    <th width="15%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $columns = 4;
                                if (isset($aGrid->rows) && is_array($aGrid->rows) && !empty($aGrid->rows)) {
                                    $i = get_grid_sn();
                                    foreach ($aGrid->rows as $row) {
                                ?>
                                        <tr>
                                            <td><?php echo $i ?></td>
                                            <td>
                                                <?php
                                                $attribute = array('width' => '50', 'height' => '50');
                                                showImage($row->image, $attribute);
                                                ?>
                                            </td>
                                            <td>
                                                <a href="<?php echo base_url('post/?id=' . $row->id) ?>" target="_blank">
                                                    <?php echo $row->title ?>
                                                </a>
                                            </td>
                                            <td><?php echo $row->short_content ?></td>
                                            <td><?php echo configDate($row->date) ?></td>
                                            <td class="text-center">
                                                <?php formButton(BUTTON_EDIT, $moduleUrl . 'add/' . $row->id); ?>
                                                <?php formButton(BUTTON_DELETE, $moduleUrl . 'delete/' . $row->id); ?>
                                            </td>
                                        </tr>
                                    <?php
                                        $i++;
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
                </div>

            </div>
        </div>


    </div>
</div>
</div><!--/.row-->