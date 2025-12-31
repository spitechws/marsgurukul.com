<?php require_once('header-admin.php'); ?>
<!doctype html>
<html lang="hn">

<body>
    <?php require_once('topbar.php'); ?>
    <div style="overflow-x:hidden;">
        <div class="row">
            <div class="col-md-2 content-left" style="background: #101010; height:700px">
                <?php require_once('sidebar.php'); ?>
            </div>
            <div class="col-md-10 content-right">
                <?php require_once(modulePath('admin') . $view_name); ?>
            </div>
        </div>
    </div>
    <?php require_once('footer-admin.php'); ?>
</body>

</html>