<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-body">
                <?php show_message(); ?>

                <div class="col-xs-12 no-padding table-search">
                    <form method="get">
                        <table class="table">
                            <tr>
                                <td>Department</td>
                                <td>Category</td>
                                <td>Name,Mobile</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>
                                    <?php
                                    $aCategory = Contact_model::CATEGORY_LIST;
                                    $category = formValue('category');
                                    $attribute = ['id' => "category", 'class' => "form-control"];
                                    $default = ['' => '--All--'];
                                    formSelect('category', $aCategory, $category, $attribute, $default);
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    $department = formValue('department');
                                    $aDepartment = array_merge(['selected' => $department], Department_model::DEPARTMENT_LIST);
                                    $attribute = ['id' => "department", 'class' => "form-control"];
                                    $default = ['' => '--All--'];
                                    formSelect('department', $aDepartment, $department, $attribute, $default);
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    $search_key = formValue('search_key');
                                    ?>
                                    <input type="text" name="search_key" placeholder="Name,Mobile" class="form-control" value="<?php echo  $search_key; ?>">
                                </td>
                                <td>
                                    <button type="submit" name="search" class="btn btn-success" title="Search">
                                        <i class="glyphicon glyphicon-search"></i>&nbsp;Search</button>
                                    <button type="button" onclick="reload()" class="btn btn-primary" title="Reset">
                                        <i class="glyphicon glyphicon-file"></i>&nbsp;Reset</button>&nbsp;
                                    <a href="<?php echo $moduleUrl . 'add' ?>" class="btn btn-primary" title="Add">
                                        <i class="glyphicon glyphicon-plus"></i>&nbsp;Add</a>
                                </td>
                            </tr>
                        </table>

                    </form>
                </div>

                <div>
                    <div class="table-container">
                        <table class="table table-bordered table-responsive ">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="5%">Photo</th>
                                    <th width="20%">Category</th>
                                    <th width="*">Name</th>
                                    <th width="25%">Department</th>
                                    <th width="15%">Mobile</th>
                                    <th width="15%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $columns = 6;
                                if (isset($aGrid->rows) && is_array($aGrid->rows) && !empty($aGrid->rows)) {
                                    $i = get_grid_sn();
                                    foreach ($aGrid->rows as $row) {
                                        $delete_url = $moduleUrl . 'delete/' . $row->id;
                                ?>
                                        <tr>
                                            <td><?php echo $i ?></td>
                                            <td>
                                                <?php
                                                $attribute = array('width' => '50', 'height' => '50');
                                                showImage($row->photo, $attribute, 'contact');
                                                ?>
                                            </td>
                                            <td><?php echo $aCategory[$row->category] ?></td>
                                            <td><?php echo $row->name ?></td>
                                            <td><?php echo $row->department ?></td>
                                            <td><?php echo $row->mobile ?></td>
                                            <td class="text-center">
                                                <a href="<?php echo $moduleUrl; ?>add/<?php echo $row->id; ?>" class="btn btn-md btn-primary">Edit</a>
                                                <a onclick="return confirm('Are you sure want to delete #<?php echo $i; ?>')" href="<?php echo $delete_url; ?>" class="btn btn-md btn-danger">Delete</a>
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