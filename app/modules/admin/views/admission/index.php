<div class="card">
            <div class="card-header"><?php echo $title; ?> : Listing</div>
            <div class="card-body">
                <?php show_message(); ?>
                <?php get_search_form('', $moduleUrl, 'Search By Name',0); ?>
                <!--GRID START-->
                <div class="table-container">
                    <table class="table table-bordered table-responsive">
                        <thead>
                            <tr>
                                <th width="5%">SN</th>
                                <th width="15%">Name</th>
                                <th width="10%">Mobile</th>
                                <th width="15%">Email</th>
                                <th width="*">Address</th>
                                <th width="10%">Createt On</th>
                                <th width="5%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $columns = 8;
                            if (isset($aGrid->rows) && is_array($aGrid->rows) && !empty($aGrid->rows)) {
                                $i = getGridSN();
                                foreach ($aGrid->rows as $row) {
                            ?>
                                    <tr>
                                        <td><?php echo $i++ ?></td>
                                        <td><?php echo $row->name ?></td>
                                        <td><?php echo $row->mobile ?></td>
                                        <td><?php echo $row->email ?></td>
                                        <td><?php echo $row->address ?></td>
                                        <td><?php echo date('d/M/Y',strtotime($row->edited_date)) ?></td>
                                        <td class="text-center">
                                            <a class="btn btn-sm btn-primary" href="<?php echo $moduleUrl; ?>view/<?php echo $row->id ?>">View</a>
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