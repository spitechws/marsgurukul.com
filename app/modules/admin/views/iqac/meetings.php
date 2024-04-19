<div class="table-form">
    <?php
    $edit_id = 0;
    $activeClass = '';
    if (isset($aContentInfo->id))
    {
        $edit_id = $aContentInfo->id;
        $activeClass = 'hide';
    }
    $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal");
    echo form_open_multipart(get_current_url(), $attribute);
    echo form_hidden('id', $edit_id);
    ?>
    <table class="table table-bordered">
        <tr>
            <td>IQAC Composition <span class="required">*</span></td>
            <td>No of Meeting <span class="required">*</span></td>
            <td></td>
        </tr>
        <tr>
            <td>
                <input value="<?php echo formValue('composition', $aContentInfo) ?>" id="composition" name="composition" validate="Required" type="text" class="form-control">
                <div class="error" id="error_title"></div>
            </td>
            <td>
                <input id="no_of_meeting" name="no_of_meeting" validate="Required" type="text" class="form-control" value="<?php echo formValue('no_of_meeting', $aContentInfo) ?>">
                <div class="error" id="error_no_of_meeting"></div>
            </td>
            <td>
                <input type="hidden" name="submitform" id="submitform" value="submit">
                <button type="button" onclick="formValidate('form1')" class="btn btn-success btn-md">Save</button>
            </td>
        </tr>
    </table>
    <?php echo form_close(); ?>
</div>
<div>
    <?php show_message(); ?>
    <div class="table-container">
        <table class="table table-bordered table-responsive ">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="*">IQAC Composition</th>
                    <th width="10%">No of Meeting</th>
                    <th width="15%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $columns = 4;
                if (!empty($aMeeting) && is_array($aMeeting))
                {
                    $i = get_grid_sn();
                    foreach ($aMeeting as $row)
                    {
                ?>
                        <tr>
                            <td><?php echo $i ?></td>
                            <td><?php echo $row->composition ?></td>
                            <td><?php echo $row->no_of_meeting ?></td>
                            <td class="text-center">
                                <a onclick="return confirm('Are you sure want to delete #<?php echo $i; ?>')" href="<?php echo $moduleUrl; ?>delete/meetings/<?php echo $row->id ?>" class="btn btn-md btn-danger">Delete</a>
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
    </div>
</div>
