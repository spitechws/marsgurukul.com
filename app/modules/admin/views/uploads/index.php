<div class="row">
    <div>
        <div class="card">
            <div class="card-body">
                <?php
                $url = $moduleUrl . '?action';
                ?>
                <ul class="nav nav-pills ">

                    <li role="presentation" class="<?php get_active('academic_calendar', $action) ?>">

                        <a class="nav-link  <?php echo ($action === 'academic_calendar') ? 'active' : ''; ?>" href="<?php echo $url ?>=academic_calendar">Academic Calendar</a>

                        <a class="nav-link <?php echo ($action === 'academic_calendar') ? 'active' : ''; ?>" href="<?php echo $url ?>=academic_calendar">Academic Calendar</a>
                    </li>
                    <li role="presentation" class="<?php get_active('merit_list', $action) ?>">
                        <a class="nav-link <?php echo ($action === 'merit_list') ? 'active' : ''; ?>" href="<?php echo $url ?>=merit_list">Merit List</a>
                    </li>
                    <li role="presentation" class="<?php get_active('iqac', $action) ?>">
                        <a class="nav-link <?php echo ($action === 'iqac') ? 'active' : ''; ?>" href="<?php echo $url ?>=iqac">IQAC</a>
                    </li>
                    <li role="presentation" class="<?php get_active('naac', $action) ?>">
                        <a class="nav-link <?php echo ($action === 'naac') ? 'active' : ''; ?>" href="<?php echo $url ?>=naac">NAAC</a>
                    </li>
                    <li role="presentation" class="<?php get_active('general', $action) ?>">
                        <a class="nav-link <?php echo ($action === 'general') ? 'active' : ''; ?>" href="<?php echo $url ?>=general">Single PDF</a>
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