<?php require_once 'header.php' ?>
<?php require_once 'menu.php' ?>
<style>
	.rs-breadcrumbs {
		display: none !important;
	}
</style>
<section class="section main-banner p-0 " data-aos="fade-up" id=" top" data-section="section1">
	<video autoplay loop muted id="bg-video">
		<source src=" <?php echo $site_theme; ?>/dls/dls-video.mp4" type="video/mp4" />
		<source src="<?php echo $site_theme; ?>/dls/dls-video.mp4" type="video/ogg" />
	</video>

	<div class="video-overlay header-text" data-aos="fade-right">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="caption">
						<!-- <h2 style="color:#fff;" class="clg-name">Welcome to DLS PG College </h2> -->
						<!-- <button type="button" class="index-button" sty>SEARCH FOR PROGRAMS</button> -->
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- About US Start -->
<div class="rs-history sec-spacer pt-5">
	<div class="container">
		<div class="row">
			<div class="col-md-7 ">
				<div class="abt-title">
					<h2>About Us</h2>
				</div>
				<div class="about-desc">
					<p>DLS Postgraduate College, established in the year 1997 in memory of Late Shri Dashrath Lal Sharma is run by “Parth Shikshan Samiti”. DLS Postgraduate College is a pioneering institution of education in Bilaspur, Chhattisgarh. NAAC B+ Accredited, DLS Postgraduate College was set up with a vision to revolutionize the education system through effective learning, research, and training. With sprawling green campus and industry-oriented academic learning, DLS Postgraduate College provides all the top-notch facilities to its students.</p>

					<p>Our vision is to empower the nation by cultivating young minds through learning research and training, by facilitating holistic development of the youths hailing from rural regions. We are driven by the mission of enriching students with vast knowledge, rational thinking, scientific-practical approaches, and work ethics in their respective fields With unmatched academic programs, continuous student-teacher counseling, and placement programs, we groom leaders for a better tomorrow. DLS Postgraduate college’s unprecedented success is a result of its alumni spread across the globe.</p>

					<div class="theme-btn">
						<a href="<?php echo base_url('about-college') ?>">Read More</a>
					</div>
				</div>
			</div>
			<div class="col-md-5 rs-vertical-bottom mobile-mb-50">
				<div class="abt-title">
					<h2 class="recent">Recent Activity</h2>
				</div>

				<div class="rs-carousel owl-carousel recent-activity" data-loop="true" data-items="1" data-margin="30" data-autoplay="false" data-autoplay-timeout="5000" data-smart-speed="1200" data-dots="true" data-nav="true" data-nav-speed="false" data-mobile-device="1" data-mobile-device-nav="true" data-mobile-device-dots="true" data-ipad-device="2" data-ipad-device-nav="true" data-ipad-device-dots="true" data-md-device="1" data-md-device-nav="true" data-md-device-dots="true">
					<div class="cource-item">
						<div id="rs-latest-news" class="rs-latest-news slider ">
							<?php
							if (!empty($aRecentActivity) && is_array($aRecentActivity)) {
								foreach ($aRecentActivity as $row) {

							?>
									<div class="news-normal-block">
										<div class="news-img">
											<a href="#">
												<?php showImage($row->image) ?>
											</a>
										</div>
										<div class="news-date">
											<i class="fa fa-calendar-check-o"></i>
											<span><?php echo configDate($row->date) ?></span>
										</div>
										<h4 class="news-title">
											<a href="<?php echo base_url('post/?id=' . $row->id) ?>"><?php echo $row->title; ?></a>
										</h4>
										<div class="news-desc">
											<p>
												<?php echo $row->short_content; ?>
											</p>
										</div>
										<div class="news-btn">
											<a href="<?php echo base_url('post/?id=' . $row->id) ?>">Read More</a>
										</div>
										<div class="view-all">
											<a href="<?php echo base_url('post'); ?>">View All</a>
										</div>
										<!-- <div class=" view-title">
											<h2 class="View" style="font-size: 25px !important;"><a href="<?php echo base_url('post'); ?>" style="color:black !important;margin-left: 270px">View All</a></h2>
										</div> -->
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
</div>
<!-- History End -->
<section class="bg5" ;>
	<div class=" container justify-content-center col-md-12 col-sm-12 col-12 pt-5 pb-5">
		<div class="row">
			<div class="col-md-4 col-sm-12 card-1 ">
				<div class="card-top-1 card-top-2" style="background:#000000">
					<h4 class="text-center"><i class="fa-solid fa-video"></i> Video</h4>
				</div>
				<iframe class="p-2" width="100%" height="350" src="https://www.youtube.com/embed/bCWc6gx1_wo?si=AMs8noAmntpuaUOU" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
			</div>
			<div class="col-md-4   ">
				<div class="card-top-1 card-top-2" style="background:#FF3115">
					<h4 class="text-center"><i class="fa-solid fa-calendar-days"></i> Latest notice and notifications</h4>
				</div>
				<marquee behavior="" direction="down" style="border: 2px solid white;">

					<div class="info-1">
						<div class="date text-start ">
							<h6 class="text-center">23-08-2024 <span class="text-danger" style="font-style: italic">New</span></h6>
						</div>
						<div class="title text-start">
							<h6 class="text-center">Veer Gatha CBSE Circular</h6>
						</div>
					</div>
					<div class="info-1">
						<div class="date text-start ">
							<h6 class="text-center">23-08-2024 <span class="text-danger" style="font-style: italic">New</span></h6>
						</div>
						<div class="title text-start">
							<h6 class="text-center">Veer Gatha CBSE Circular</h6>
						</div>
					</div>
					<div class="info-1">
						<div class="date text-start ">
							<h6 class="text-center">23-08-2024 <span class="text-danger" style="font-style: italic">New</span></h6>
						</div>
						<div class="title text-start">
							<h6 class="text-center">Veer Gatha CBSE Circular</h6>
						</div>
					</div>
				</marquee>
			</div>
			<div class="col-md-4 col-sm-12  card-1 card-2">
				<div class="card-top-1" style="background:#000000">
					<h4 class="text-center"><i class="fa-solid fa-award"></i> Quick Links</h4>
				</div>
				<marquee behavior="" direction="up">

					<div class="info-1">

						<div class="title text-center">
							<a href="#">Test</a>
						</div>
					</div>
					<div class="info-1">

						<div class="title text-center">
							<a href="#">Test</a>
						</div>
					</div>
					<div class="info-1">

						<div class="title text-center">
							<a href="#">Test</a>
						</div>
					</div>
				</marquee>
			</div>

		</div>
	</div>
</section>
<?php require_once 'partials/awards_achievements.php' ?>
<?php require_once 'partials/announcement.php' ?>
<?php require_once 'partials/testimonial.php' ?>
<?php require_once 'footer.php' ?>