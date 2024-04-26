<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
                    <div class="breadcrumb__title">
                        <h2 class="heading">Fee Structure</h2>
                    </div>
                    <div class="breadcrumb__inner">
                        <ul>
                            <li><a href="<?php echo base_url() ?>">Home</a></li>
                            <li>Fee Structure</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <h1 class="text-center fs-3 text-danger pt-3 pb-3">School Transfer Certificate </h1>
    <div class="table-responsive">
        <table class="table table-bordered pt-3 pb-3">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>File Name</th>
                    <th>Download</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                foreach ($aTc as $row) {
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

<?php require_once('footer.php') ?>