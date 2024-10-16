<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
  <div class="container">
    <div class="row">
      <div class="col-xl-12">
        <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
          <div class="breadcrumb__title">
            <h2 class="heading">Meet Our Directors</h2>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<section>
  <div class="container directors mt-5">
    <?php
    $designation = 'president';
    $aContact = get_rows('contact', ['designation' => $designation]);
    $i = 1;
    foreach ($aContact as $row) {
    ?>
      <div class="row mb-3">
        <div class="col-md-9" data-aos="fade-right">
          <h3><?php echo $row->name; ?> <span>(<?php echo CONSTACT_DESIGNATION_LIST[$designation] ?>)</span></h3>
          <p><?php echo $row->message; ?></p>
        </div>
        <div class="col-md-3 " data-aos="fade-left">
          <?php showImage($row->photo, ['class' => 'card-img-top'], 'contact') ?>
        </div>
      </div>
    <?php } ?>

    <?php
    $designation = 'vice_president';
    $aContact = get_rows('contact', ['designation' => $designation]);
    $i = 1;
    foreach ($aContact as $row) {
    ?>
      <div class="row mb-3">
        <div class="col-md-3" data-aos="fade-right">
          <?php showImage($row->photo, ['class' => 'card-img-top'], 'contact') ?>
        </div>
        <div class="col-md-9" data-aos="fade-left">
          <h3><?php echo $row->name; ?> <span>(<?php echo CONSTACT_DESIGNATION_LIST[$designation] ?>)</span></h3>
          <p><?php echo $row->message; ?></p>
        </div>
      </div>
    <?php } ?>

    <?php
    $designation = 'Secretary';
    $aContact = get_rows('contact', ['designation' => $designation]);
    $i = 1;
    foreach ($aContact as $row) {
    ?>
      <div class="row mb-3">
        <div class="col-md-9" data-aos="fade-right">
          <h3><?php echo $row->name; ?> <span>(<?php echo CONSTACT_DESIGNATION_LIST[$designation] ?>)</span></h3>
          <p><?php echo $row->message; ?></p>
        </div>
        <div class="col-md-3 " data-aos="fade-left">
          <?php showImage($row->photo, ['class' => 'card-img-top'], 'contact') ?>
        </div>
      </div>
    <?php } ?>

    <?php
    $designation = 'tresurer';
    $aContact = get_rows('contact', ['designation' => $designation]);
    $i = 1;
    foreach ($aContact as $row) {
    ?>
      <div class="row mb-3">
        <div class="col-md-9" data-aos="fade-right">
          <h3><?php echo $row->name; ?> <span>(<?php echo CONSTACT_DESIGNATION_LIST[$designation] ?>)</span></h3>
          <p><?php echo $row->message; ?></p>
        </div>
        <div class="col-md-3 " data-aos="fade-left">
          <?php showImage($row->photo, ['class' => 'card-img-top'], 'contact') ?>
        </div>
      </div>
    <?php } ?>

    <?php
    $designation = 'director';
    $aContact = get_rows('contact', ['designation' => $designation]);
    $i = 1;
    foreach ($aContact as $row) {
    ?>
      <div class="row mb-3">
        <div class="col-md-9" data-aos="fade-right">
          <h3><?php echo $row->name; ?> <span>(<?php echo CONSTACT_DESIGNATION_LIST[$designation] ?>)</span></h3>
          <p><?php echo $row->message; ?></p>
        </div>
        <div class="col-md-3 " data-aos="fade-left">
          <?php showImage($row->photo, ['class' => 'card-img-top'], 'contact') ?>
        </div>
      </div>
    <?php } ?>

  </div>
</section>
<?php require_once('footer.php') ?>