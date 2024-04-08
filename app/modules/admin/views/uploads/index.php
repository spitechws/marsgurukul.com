<div class="row">
    <div>
        <div class="panel panel-default">
            <div class="panel-body">
                <?php
                $url = $moduleUrl . '?action';
                ?>
                <ul class="nav nav-pills">

                    <li role="presentation" class="<?php get_active('academic_calendar', $action) ?>">
                        <a href="<?php echo $url ?>=academic_calendar">Academic Calendar</a>
                    </li>
                    <li role="presentation" class="<?php get_active('merit_list', $action) ?>">
                        <a href="<?php echo $url ?>=merit_list">Merit List</a>
                    </li>
                    <li role="presentation" class="<?php get_active('iqac', $action) ?>">
                        <a href="<?php echo $url ?>=iqac">IQAC</a>
                    </li>
                    <li role="presentation" class="<?php get_active('naac', $action) ?>">
                        <a href="<?php echo $url ?>=naac">NAAC</a>
                    </li>
                    <li role="presentation" class="<?php get_active('general', $action) ?>">
                        <a href="<?php echo $url ?>=general">Single PDF</a>
                    </li>
                </ul>

                <div style="padding-top:20px;">
                    <?php require_once $view . '.php'; ?>
                </div>
            </div>


        </div>
    </div>
</div><!--/.row-->