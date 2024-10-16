 <?php require_once('header.php') ?>
 <?php require_once('menu.php') ?>
 <?php require_once('slider.php') ?>
 <?php require_once('popup.php') ?>

 <style>
     .sidebar {
         position: fixed;
         top: 50%;
         right: 0;
         transform: translateY(-50%);
         text-align: center;
     }

     .sidebar-button {
         display: block;
         margin: 0 auto;
     }

     .close :hover {
         color: red !important;
     }
 </style>

 <div class="sidebar">
     <button class="sidebar-button">Prospectus Download</button>
 </div>
 <div id="popup-card">
     <div id="popup-content">
         <img src="<?php echo siteAsset('popup.jpg') ?>" style="width: 500px;" alt="Popup Image">
         <div id="close-btn">
             <b id="close">Close</b>
         </div>
         <div class="btn btn-danger">
             <a class="text-white" href="<?php echo base_url('online-admission') ?>">Apply Now</a>
         </div>
     </div>
 </div>
 <script>
     const close = document.getElementById('close');
     // Change color to red on mouseover
     close.addEventListener('mouseover', () => {
         close.style.color = 'red';
     });
     // Revert color back to original on mouseout
     close.addEventListener('mouseout', () => {
         close.style.color = ''; // Reset to original color (inherited or default)
     });
 </script>


 </div>
 <main class="main_wrapper overflow-hidden">
     <div class="main">
         <marquee class="marq" scrollamount="12" direction="left" style="margin-top: 20px;background: #e4c01f;">
             <div class="geek1 text-black">
                 Welcome To Gurukul International School | Janjagir , A Day Boarding Sr. Sec. English Medium School Run By Mars Education Society - Janjgir
             </div>

         </marquee>
     </div>
     <section class="why-choose mt-md-5">
         <div class="container">
             <div class="row">
                 <div class="col-sm-12 col-md-6">
                     <div class="choose-list">
                         <div class="icon"><i class="fa fa-book" aria-hidden="true"></i></div>
                         <div class="list-cnt">
                             <h3>
                                 <font>Admission 2024-25</font> <span><a href=" <?php echo base_url('online-admission') ?>" style="color:#1e5639;">Click here</a></span>
                             </h3>
                             <p>Admissions is open to all the classes from Pre-Nursery, Nursery, Prep, Class I to XII for Day Scholars and from class V to XII for Boarders.</p>
                         </div>
                         <span class="number">01</span> <i class="fa fa-leaf" aria-hidden="true"></i>
                     </div>
                     <div class="choose-list">
                         <div class="icon"><i class="fa fa-graduation-cap" aria-hidden="true"></i></div>
                         <div class="list-cnt">
                             <h3>
                                 <font>Prospectus</font> <span><a href=" <?php echo mediaUrl(config_item('prospectus'), 'site_settings') ?>">Click here</a></span>
                             </h3>
                             <p>Click on the link above to find out more about Gurukul International School</p>
                         </div>
                         <span class="number">02</span> <i class="fa fa-leaf" aria-hidden="true"></i>
                     </div>
                     <div class="choose-list">
                         <div class="icon"><i class="fa fa-trophy" aria-hidden="true"></i></div>

                         <div class="list-cnt">
                             <h3>
                                 <font>Career & Guidance Cell</font> <span><a href=" <?php echo base_url('career') ?>">Click here</a></span>
                             </h3>
                             <p>The Career guidance and counselling programme at Gurukul International School aims to help students make more informed and better educational and career choices. </p>
                         </div>
                         <span class=" number">03</span> <i class="fa fa-leaf" aria-hidden="true"></i>
                     </div>
                 </div>

                 <div class="col-sm-12 col-md-6 " style="padding-top:30px">
                     <div class="choose-cnt">
                         <h2>Welcome to <span>GIS, Janjgir</span> </h2>
                         <p align="justify">Gurukul International School, Janjgir is run by MARS EDUCATION SOCIETY, Janjgir with firm belief that children are valuable assets for our country and we need to invest in their future adequately. Invest not only monetarily however investment in terms of quality education, good habits and better understanding of the challenges upcoming in their future We are committed to provide value based education to the children of our school. </p>
                         <div class="equipmets">
                             <h3>GIS Campus Tour</h3>
                             <div class="owl-carousel owl-theme">
                                 <div class="item">
                                     <img src="<?php echo siteAsset('img/gallery/1.JPG') ?>" alt="">
                                 </div>
                                 <div class="item">
                                     <img src="<?php echo siteAsset('img/gallery/2.JPG') ?>" alt="">
                                 </div>
                                 <div class="item">
                                     <img src="<?php echo siteAsset('img/gallery/3.JPG') ?>" alt="">
                                 </div>
                                 <div class="item">
                                     <img src="<?php echo siteAsset('img/gallery/4.JPG') ?>" alt="">
                                 </div>
                                 <div class="item">
                                     <img src="<?php echo siteAsset('img/gallery/5.JPG') ?>" alt="">
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>



     <!-- aboutarea__2__section__start -->
     <div class="aboutarea__2 sp_top_30">
         <div class="container">
             <div class="row">

                 <div class="col-md-6 col-sm-12 col-12" data-aos="fade-up">
                     <div class="aboutarea__content__wraper">
                         <div class="aboutarea__button">
                             <div class="default__small__button">About Us</div>
                         </div>
                         <div class="aboutarea__headding heading__underline">
                             <h2>Gurukul International School</h2>
                         </div>
                         <div class="aboutarea__para aboutarea__para__2">
                             <p class="text-black">Gurukul International School, Janjgir is run by <b class="text-danger fw-2">MARS EDUCATION SOCIETY</b>, Janjgir with firm belief that children are valuable assets for our country and we need to invest in their future adequately. Invest not only monetarily however investment in terms of quality education, good habits and better understanding of the challenges upcoming in their future We are committed to provide value based education to the children of our school. It is our school’s vision that when the students pass out from the school, they should not be the one in the crowd, but they should stand out in the crowd they pass through.</p>

                             <div class="populerarea__button__2">
                                 <a class="default__button" href="#">Read More
                                     <i class="icofont-long-arrow-right"></i>
                                 </a>
                             </div>
                         </div>

                     </div>
                 </div>
                 <div class="col-md-6">
                     <div class="about pt-5">
                         <img src="<?php echo siteAsset('img/about.jpg') ?>" style="" class="img-fluid mx-auto rounded" alt="">
                     </div>

                 </div>
             </div>
         </div>
     </div>
     <!-- aboutarea__2__section__end -->

     <!-- Chairman's message start -->

     <section>
         <div class="ch-msg">
             <div class="container">
                 <div class="row pb-5 ">
                     <div class="col-md-6">
                         <div class="row mesg text-center">
                             <div class="col-sm-12 mt-5 mb-3">
                                 <h3>Message From The President</h3>
                             </div>
                             <div class="col-md-6 d-flex read-more" data-aos="fade-right">
                                 <a href="<?php echo base_url('director') ?>">Read More <i class="fa-solid fa-arrow-right"></i></a>
                             </div>
                             <div class="col-md-6 head-row " data-aos="fade-left">
                                 <a href="#"><img src="<?php echo siteAsset('img/rajesh.jpg') ?>" alt=""></a>
                             </div>
                         </div>
                     </div>
                     <div class="col-md-6">
                         <div class="row mesg text-center">
                             <div class="col-sm-12 mt-5 mb-3">
                                 <h3>Message From The Vice President</h3>
                             </div>
                             <div class="col-md-6 d-flex read-more " data-aos="fade-right">
                                 <a href="<?php echo base_url('director') ?>">Read More <i class="fa-solid fa-arrow-right"></i></a>
                             </div>
                             <div class="col-md-6 head-row" data-aos="fade-left">
                                 <a href="#"><img src="<?php echo siteAsset('img/satish.jpg') ?>" alt=""></a>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>

     <!-- Chairman's message end -->


     <!-- populer__section__start -->
     <div class="populerarea__2 sp_top_50 sp_bottom_50">
         <div class="container">
             <div class="row">
                 <div class="aboutarea__headding heading__underline text-center">
                     <h2>Facilities We Offer</h2>
                 </div>
                 <div class=" col-md-12 col-sm-12 col-12 service__wrap__content">
                     <div class="service__animate__shape__2">
                         <img loading="lazy" src="<?php echo siteAsset('img/service/service__shape__bg__1.png') ?>" alt="">
                     </div>
                     <div class="row">
                         <?php
                            if (!empty($aFacilities)) {
                                foreach ($aFacilities as $row) {
                            ?>
                                 <div class="col-md-3 col-sm-12" data-aos="fade-up">
                                     <div class="single__service">
                                         <div class="service__img">
                                             <img src="<?php echo mediaUrl($row->image); ?>" class="img-fluid" alt="">
                                         </div>
                                         <div class="service__content service__content__2">
                                             <h3><?php echo $row->title; ?></h3>
                                             <p><?php echo get_substring($row->short_content, 200); ?></p>
                                         </div>
                                         <div class="service__button">
                                             <!-- Add button content if needed -->
                                         </div>
                                     </div>
                                 </div>
                         <?php
                                }
                            }
                            ?>

                     </div>
                 </div>
             </div>
         </div>
     </div>
     </div>

     <!-- populer__section__end-->
     <!-- counter__section__start -->
     <div class="counterarea sp_bottom_100 sp_top_50">
         <div class="container">
             <div class="aboutarea__button text-center">
                 <div class="default__small__button">Our Goals</div>
                 <p class="mb-5" style="font-size: 18px;font-family: math;color: black;font-weight: 700;">Here you can review some statistics about our school .</p>
             </div>

             <div class="row counterarea-mob">
                 <div class="col-xl-4 col-lg-3 col-md-6 col-sm-6 col-12" data-aos="fade-up">
                     <div class="counterarea__text__wraper">
                         <div class="counter__img">
                             <img loading="lazy" src="<?php echo siteAsset('img/counter/counter__1.png') ?>" alt="counter">
                         </div>
                         <div class="counter__content__wraper">
                             <div class="counter__number">
                                 <span class="counter"><?php echo config_item('certified_teachers'); ?></span>+

                             </div>
                             <p>Certified Teachers</p>

                         </div>
                     </div>
                 </div>
                 <div class="col-xl-4 col-lg-3 col-md-6 col-sm-6 col-12" data-aos="fade-up">
                     <div class="counterarea__text__wraper">
                         <div class="counter__img">
                             <img loading="lazy" src="<?php echo siteAsset('img/counter/counter__2.png') ?>" alt="counter">
                         </div>
                         <div class="counter__content__wraper">
                             <div class="counter__number">
                                 <span class="counter"><?php echo config_item('acres_campus'); ?></span>+

                             </div>
                             <p>Acres Campus</p>

                         </div>
                     </div>
                 </div>
                 <div class="col-xl-4 col-lg-3 col-md-6 col-sm-6 col-12" data-aos="fade-up">
                     <div class="counterarea__text__wraper">
                         <div class="counter__img">
                             <img loading="lazy" src="<?php echo siteAsset('img/counter/counter__3.png') ?>" alt="counter">
                         </div>
                         <div class="counter__content__wraper">
                             <div class="counter__number">
                                 <span class="counter"><?php echo config_item('satisfied_parents'); ?></span>+

                             </div>
                             <p>Satisfied Parents</p>

                         </div>
                     </div>
                 </div>

             </div>
         </div>
     </div>
     <!-- counter__section__end-->

     <!-- Announcement Section Start -->

     <div class="container info-sec mt-5 mb-4">
         <div class="row">
             <div class="col-md-12">
                 <h2>Our <span>Information</span></h2>
                 <hr>
             </div>
         </div>
     </div>

     <section>
         <div class="container justify-content-center  col-md-12 col-sm-12 col-12 ">
             <div class="row">
                 <div class="col-md-4 col-sm-12  card-3">
                     <div class="card-top-1 card-top-2">
                         <h4 class="text-center"><i class="fa-solid fa-scroll"></i> Announcements</h4>
                     </div>
                     <marquee behavior="" direction="down">
                         <?php
                            if (!empty($aAnnouncement)) {
                                foreach ($aAnnouncement as $row) {
                            ?>
                                 <div class="info-1">
                                     <div class="date text-start">
                                         <h6>
                                             <?php echo date('d-m-Y', strtotime($row->date)) ?>
                                             <span class="text-danger" style="font-style: italic">New</span>
                                         </h6>
                                     </div>
                                     <div class="title text-start">
                                         <h6><?php echo $row->title; ?></h6>
                                     </div>
                                 </div>
                         <?php
                                }
                            }
                            ?>
                     </marquee>
                 </div>
                 <div class="col-md-4 col-sm-12  card-3">
                     <div class="card-top-1 card-top-2">
                         <h4 class="text-center"><i class="fa-solid fa-calendar-days"></i> Upcoming Events</h4>
                     </div>
                     <marquee behavior="" direction="up">
                         <?php
                            if (!empty($aUpcomingEvents)) {
                                foreach ($aUpcomingEvents as $row) {
                            ?>
                                 <div class="info-1">
                                     <div class="date text-start">
                                         <h6>
                                             <?php echo date('d-m-Y', strtotime($row->date)) ?>
                                             <span class="text-danger" style="font-style: italic">New</span>
                                         </h6>
                                     </div>
                                     <div class="title text-start">
                                         <h6><?php echo $row->title; ?></h6>
                                     </div>
                                 </div>
                         <?php
                                }
                            }
                            ?>
                     </marquee>
                 </div>
                 <div class="col-md-4 col-sm-12  card-3">
                     <div class="card-top-1 card-top-2">
                         <h4 class="text-center"><i class="fa-solid fa-award"></i> Achievements</h4>
                     </div>
                     <marquee behavior="" direction="down">
                         <?php
                            if (!empty($aAchivements)) {
                                foreach ($aAchivements as $row) {
                            ?>
                                 <div class="info-1">
                                     <div class="date text-start">
                                         <h6>
                                             <?php echo date('d-m-Y', strtotime($row->date)) ?>
                                             <span class="text-danger" style="font-style: italic">New</span>
                                         </h6>
                                     </div>
                                     <div class="title text-start">
                                         <h6><?php echo $row->title; ?></h6>
                                     </div>
                                 </div>
                         <?php
                                }
                            }
                            ?>
                     </marquee>
                 </div>
             </div>
         </div>
     </section>


     <section class="gal-sec" style="background-image:url(<?php echo siteAsset('img/gal-bg-4.jpg') ?>)">

         <div class="container mt-5 gallery-sec">
             <div class="row pt-3">
                 <div class="col-md-12">
                     <h2>Our <span>Gallery</span></h2>
                     <hr>
                 </div>
             </div>
         </div>

         <section id="carousel">
             <div class="container mt-5">
                 <div class="schoolgallery owl-carousel owl-theme">
                     <?php
                        if (!empty($aGalleryImages)) {
                            foreach ($aGalleryImages as $row) {
                        ?>
                             <div class="item">
                                 <div class="card  text-center  shadow p-3 mb-5 bg-body rounded">
                                     <div class="gallery_product  filter sprinkle">
                                         <a href="<?php echo mediaUrl($row->image) ?>" data-lightbox="mygallery">
                                             <img src="<?php echo mediaUrl($row->image) ?>" class="img-responsive">
                                         </a>
                                     </div>
                                 </div>
                             </div>
                     <?php
                            }
                        }
                        ?>
                 </div>
             </div>
         </section>

     </section>

     <section id="carousel">
         <div class="container mt-5">
             <div class="aboutarea__button text-center">
                 <div class="default__small__button">Testimonial</div>
             </div>
             <div class="aboutarea__headding heading__underline text-center mb-5">
                 <h2>Students</h2>
             </div>
             <div class="owl-carousel owl-theme">
                 <?php
                    if (!empty($aTestimonial)) {
                        foreach ($aTestimonial as $row) {
                    ?>
                         <div class="item">
                             <div class="card  text-center  shadow p-3 mb-5 bg-body rounded">
                                 <p class="mx-3 pt-5"><?php echo get_substring($row->short_content, 200) ?></p>
                                 <img src="<?php echo mediaUrl($row->image) ?>" class="img-fluid w-25 mx-auto my-4" alt="testimonial images">
                                 <h4 class="mb-5"><?php echo $row->title; ?></h4>
                             </div>
                         </div>
                 <?php
                        }
                    }
                    ?>

             </div>
         </div>
     </section>



     <?php require_once('footer.php') ?>