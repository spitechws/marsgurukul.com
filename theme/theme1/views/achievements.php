<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>
<div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
  <div class="container">
    <div class="row">
      <div class="col-xl-12">
        <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
          <div class="breadcrumb__title">
            <h2 class="heading">Achievements</h2>
          </div>
          <div class="breadcrumb__inner">
            <ul>
              <li><a href="<?php echo base_url() ?>">Home</a></li>
              <li>Achievements</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<section>
  <div class="container mt-5 mb-5 achievement">
    <div class="row mb-3">
      <?php
      foreach ($aAchievements as $row) {
      ?>
        <div class="col-md-9" data-aos="fade-right">
          <h2><?php echo $row->title ?></h2>
          <p><?php echo $row->short_content ?></p>
        </div>
        <div class="col-md-3" data-aos="fade-left">
          <img src="<?php echo mediaUrl($row->image) ?>">
        </div>
      <?php } ?>
    </div>
  </div>
</section>
<?php require_once('footer.php') ?>