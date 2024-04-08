<?php include_once('header-admin.php'); ?>
<!doctype html>
<html lang="hn">

<body>
    <?php include_once('top-bar.php'); ?>
    <div style="overflow-x:hidden;">
        <div class="col-md-2">
            <?php include_once('side-bar.php'); ?>
        </div>
        <div class="col-md-10">
            <?php get_breadcrumb($breadcrumb) ?>
            <?php include_once(module_path('admin') . $view_name); ?>
        </div>
    </div>
    <?php include_once('footer-admin.php'); ?>
</body>

</html>