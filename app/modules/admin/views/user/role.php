<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-heading"><?php echo $title; ?> : Listing</div>
            <div class="panel-body">             
                <table class="table table-bordered table-responsive">
                    <thead>
                        <tr>                           
                            <th data-field="sn" data-sortable="false">#</th>
                            <th data-field="role" data-sortable="true">Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i=1;
                        foreach (USER_ROLES as $key => $value) { ?>
                            <tr>
                                <td><?php echo $i++;?></td>
                                <td><?php echo $value?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div><!--/.row-->