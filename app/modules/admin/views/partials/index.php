<?php require_once('header-admin.php'); ?>
<!doctype html>
<html lang="hn">

<body>
    <?php require_once('topbar.php'); ?>
    <div style="overflow-x:hidden;">
        <div class="row">
            <div class="col-md-2 " style="background: #101010">
                <?php require_once('sidebar.php'); ?>
            </div>
            <div class="col-md-10 p-2">
                <?php get_breadcrumb($breadcrumb) ?>
                <?php require_once(modulePath('admin') . $view_name); ?>
            </div>
        </div>
    </div>
    <?php require_once('footer-admin.php'); ?>
</body>

</html>