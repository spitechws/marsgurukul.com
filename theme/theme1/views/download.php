<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>
<div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
                    <div class="breadcrumb__title">
                        <h2 class="heading">Download</h2>
                    </div>
                    <div class="breadcrumb__inner">
                        <ul>
                            <li><a href="<?php echo base_url() ?>">Home</a></li>
                            <li>Download</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container">
    <div class="row" style="padding-top: 40px; padding-bottom:40px;">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">SN</th>
                        <th scope="col">File Name</th>
                        <th scope="col">Download</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    $i = 1;
                    debug($aDownload);
                    foreach ($aDownload as $row) {
                    ?>
                        <tr>
                            <td><?php echo $i++; ?>.</td>
                            <td><?php echo $row->title ?></td>
                            <td> <a href="<?php echo mediaDownloadURL($row->image) ?>">Download</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once('footer.php') ?>