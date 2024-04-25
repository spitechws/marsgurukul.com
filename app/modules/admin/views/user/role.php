<div class="row">
    <div>
        <div class="card">
            <div class="card-header"><?php echo $title; ?> : Listing</div>
            <div class="card-body">             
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