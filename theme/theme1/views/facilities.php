<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
  <div class="container">
    <div class="row">
      <div class="col-xl-12">
        <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
          <div class="breadcrumb__title">
            <h2 class="heading">Facilities</h2>
          </div>
          <div class="breadcrumb__inner">
            <ul>
              <li><a href="<?php echo base_url() ?>">Home</a></li>
              <li><?php echo $aFacility->title ?></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container mt-5 mb-3">
  <div class="row">
    <div class="col-md-12">
      <h1><?php echo $aFacility->title ?></h1>
    </div>
  </div>
</div>

<div class="container smart-class mb-4">
  <?php echo $aFacility->long_content ?>
</div>

<?php require_once('footer.php') ?>