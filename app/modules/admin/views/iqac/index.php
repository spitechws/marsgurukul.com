<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-body">
                <?php
                $url = base_url('admin_iqac/?action');
                ?>
                <ul class="nav nav-pills">
                    <li role="presentation" class="<?php get_active('meetings', $action) ?>">
                        <a href="<?php echo $url ?>=meetings">Meeting</a>
                    </li>
                </ul>

                <div style="padding-top:20px;">
                    <?php require_once $action . '.php'; ?>
                </div>
            </div>


        </div>
    </div>
</div><!--/.row-->
