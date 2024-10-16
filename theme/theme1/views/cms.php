 <?php require_once('header.php') ?>
 <?php require_once('menu.php') ?>

 <div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
     <div class="container">
         <div class="row">
             <div class="col-xl-12">
                 <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
                     <div class="breadcrumb__title">
                         <h2 class="heading"><?php echo $cms->page_title; ?></h2>
                     </div>
                     <!-- <div class="breadcrumb__inner">
                         <ul>
                             <li><a href="<?php echo base_url() ?>">Home</a></li>
                             <li>Privacy Policy</li>
                         </ul>
                     </div> -->
                 </div>
             </div>
         </div>
     </div>
 </div>
 <main class="main_wrapper overflow-hidden">
     <div class="container mt-5 mb-5">
         <div class="row">
             <div class="col-md-12 news-sec">
                 <!-- <h2>404 </h2> -->
                 <h1> <?php echo $cms->page_title; ?></h1>
             </div>
             <div class="col-md-12">
                 <div class="page-content">
                     <?php echo $cms->page_content ?>
                 </div>
             </div>
         </div>
     </div>
 </main>

 <?php require_once('footer.php') ?>