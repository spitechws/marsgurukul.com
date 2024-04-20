<nav class="navbar navbar-inverse navbar-fixed-top">
    <div class="container-fluid">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav">
                <li>
                    <a class="navbar-brand" href="<?php echo base_url('admin_dashboard') ?>">Dashboard</a>
                </li>
                <li>
                    <a href="<?php echo base_url() ?>" target="_blank">View Site</a>
                </li>
                <li>
                    <a href="<?php echo base_url('admin_cms') ?>">Page</a>
                </li>
                <li>
                    <a href="<?php echo base_url('admin_post') ?>">Post</a>
                </li>
                <li>
                    <a href="<?php echo base_url('admin_custom') ?>">Custom HTML</a>
                </li>
                <li>
                    <a href="<?php echo base_url('admin_dashboard/app_settings') ?>">Settings</a>
                </li>
            </ul>
            <ul class="nav navbar-nav navbar-right">
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <?php echo $_SESSION['aUser']->name; ?>
                        <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo base_url('admin_dashboard/profile') ?>"><span class="glyphicon glyphicon-user"></span> Profile</a></li>
                        <li><a href="<?php echo base_url('admin_dashboard/change_password') ?>"><span class="glyphicon glyphicon-cog"></span>Change Password</a></li>
                        <?php if (isAdmin() || isSuperadmin()) { ?>
                            <li><a href="<?php echo base_url('admin_dashboard/app_settings') ?>"><span class="glyphicon glyphicon-cog"></span>Settings</a></li>
                        <?php
                        }
                        ?>
                        <li><a href="<?php echo base_url('admin/logout') ?>"><span class="glyphicon glyphicon-log-out"></span>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>