<div class="row g-0">
    <div>
        <div class="card">
            <div class="card-body">
                <?php
                $url = base_url('admin_iqac/?action');
                ?>
                <ul class="nav nav-pills flex-column">
                    <li role="presentation" class="nav-item <?php get_active('meetings', $action) ?>">
                        <a class="nav-link text-white" href="<?php echo $url ?>=meetings">Meeting</a>
                    </li>
                </ul>

                <div style="padding-top:20px;">
                    <?php require_once $action . '.php'; ?>
                </div>
            </div>
        </div>
    </div>
</div><!--/.row-->