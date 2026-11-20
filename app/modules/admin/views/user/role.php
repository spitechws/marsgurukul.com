<div class="admin-page">
    <div class="page-header">
        <div class="page-header-left">
            <h2><i class="fa fa-users"></i> <?php echo $title; ?> : Listing</h2>
            <p class="page-subtitle">View all user roles in the system</p>
        </div>
    </div>

    <div class="table-card">
        <div class="table-card-header">
            <span><i class="fa fa-list"></i> User Roles</span>
            <span class="table-count"><?php echo count(USER_ROLES) . ' record(s)'; ?></span>
        </div>
        <div class="table-card-body">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th width="10%">#</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        foreach (USER_ROLES as $key => $value) { ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><span class="badge-designation"><?php echo $value; ?></span></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
