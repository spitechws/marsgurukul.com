<div class="row">
    <div>
        <div class="card">
            <div class="card-body">
                <?php
                $url = $moduleUrl . '?action';
                ?>
                <ul class="nav nav-pills ">
                    <li role="presentation" class="<?php get_active('general', $action) ?>">
                        <a class="nav-link <?php echo ($action === 'general') ? 'active' : ''; ?>" href="<?php echo $url ?>=general">Single PDF</a>
                    </li>

                    <li role="presentation" class="<?php get_active('cbse_mandatory', $action) ?>">
                        <a class="nav-link  <?php echo ($action === 'cbse_mandatory') ? 'active' : ''; ?>" href="<?php echo $url ?>=cbse_mandatory">CBSE Mandatory Disclosure</a>
                    </li>                    

                </ul>

                <div style="padding-top:20px;">
                    <?php require_once $view . '.php'; ?>
                </div>
            </div>
        </div>
    </div>
</div><!--/.row-->

<style>
    .nav-link.active {

        color: white !important;
    }

    .nav-link {
        color: black !important;
    }

    .nav-pills .nav-link.active,
    .nav-pills .show>.nav-link {
        color: #fff;
        background-color: #dc3545;

        color: white;

    }
</style>