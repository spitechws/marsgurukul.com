<div class="row">
    <!-- <?php
    $aModules = [
        'admin_uploads' => "PDF Uploads",
        'admin_iqac' => "IQAC",
        'admin_department' => "Department",
        'admin_contact' => "Department Contacts",
        'admin_uploads/?action=merit_list' => "Merit List",
        'admin_uploads/?action=academic_calendar' => "Academic Calendar",
    ];
    ?>
    <?php
    foreach ($aModules as $url => $lable) {
    ?>
        <div class="col-xs-12 col-md-6 col-lg-3">
            <a href="<?php echo base_url($url); ?>">
                <div class="panel panel-blue panel-widget ">
                    <div class="row no-padding">
                        <div class=" mb-2 col-sm-3 col-lg-5 widget-left bg-danger">
                            <i class=" new-icon bi bi-arrow-right-circle-fill"></i>
                        </div>
                        <div class="col-sm-9 col-lg-7 widget-right">
                            <div class="text-muted"><?php echo $lable; ?></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php
    }
    ?> -->
</div>