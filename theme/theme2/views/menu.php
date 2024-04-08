	<!--Full width header Start-->
	<div class="full-width-header">
		<!-- Toolbar Start -->
		<div class="rs-toolbar">
			<div class="container">
				<div class="row">
					<div class="col-md-6">
						<div class="rs-toolbar-left">
							<div class="welcome-message">
								<i class="fa fa-bank"></i><span> <a style=" padding-right: 61px;" href="https://onlineregistration.bilaspuruniversity.ac.in/Account/Register" class="apply-btn"> Admission Open </a></span>
								<i class="fa fa-clipboard" aria-hidden="true"></i><span> <a style=" padding-right: 61px;" href="<?php echo $site_url; ?>admission-form" class="apply-btn"> Admission Form </a></span>
								<i class="fa fa-user" aria-hidden="true"></i><span>
									<a href="<?php echo media_download_url(config_item('fees_structure'), 'site_settings'); ?>" class="apply-btn"> Fee Structure </a>
								</span>
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="rs-toolbar-right">
							<div class="toolbar-share-icon">
								<div class="welcome-message">
									<i style="color: red;" class="fa-solid fa-paper-plane"></i><span> <a style=" padding-right: 61px;" href="<?php echo $site_url; ?>ecell" class="apply-btn"> Ecell </a></span>
									<i style="color: red;" class="fa fa-clipboard" aria-hidden="true"></i><span> <a style=" padding-right: 61px;" href="<?php echo $site_url; ?>merit" class="apply-btn"> Merit List </a></span>
									<i style="color: red;" class="fa fa-inr" aria-hidden="true"></i> <span> <a style=" padding-right: 61px;" href="<?php echo $site_url; ?>fees-payment" class="apply-btn"> Fee Payment </a></span>
									<!-- <i style="color: red;" class="fa fa-sign-in" aria-hidden="true"></i><span> <a href="#" class="apply-btn"> ERP Login </a></span> -->
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Toolbar End -->

		<!--Header Start-->
		<header id="rs-header" class="rs-header">
			<!-- Header Top Start -->
			<div class="rs-header-top">
				<div class="container">
					<div class="row">
						<div class="col-md-4 col-sm-12">
							<div class="logo-area text-center">
								<a href="<?php echo base_url(); ?>">
									<img src="<?php echo $site_theme; ?>/dls/dls-logo.png" class="float-start" alt="logo" style="width: 115px;padding-right: 6px;">
								</a>
							</div>
							<div class="div">
								<a href="<?php echo base_url(); ?>">
									<h2 class="dls-college text-start">DLS PG College</h2>
								</a>
							</div>
						</div>
						<div class="col-md-4 col-sm-12">
							<div class="header-contact pt-4">
								<div id="info-details" class="widget-text">
									<i class="glyph-icon flaticon-email"></i>
									<div class="info-text">
										<a href="mailto:<?php echo config_item('site_email'); ?>">
											<span>Mail Us</span>
											<?php echo config_item('site_email'); ?>
										</a>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-4 col-sm-12">
							<div class="header-contact pull-right pt-4">
								<div id="phone-details" class="widget-text">
									<i class="glyph-icon flaticon-phone-call"></i>
									<div class="info-text">
										<a href="tel:<?php echo config_item('site_contact'); ?>">
											<span>Call Us</span>
											<?php echo config_item('site_contact'); ?>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- Header Top End -->
			<!-- Menu Start -->
			<div class="menu-area menu-sticky">
				<div class="container">
					<div class="main-menu">
						<div class="row relative">
							<div class="col-sm-12">
								<a class="rs-menu-toggle"><i class="fa fa-bars"></i>Menu</a>
								<nav class="rs-menu">
									<ul class="nav-menu">
										<!-- Home -->
										<li class="current-menu-item current_page_item menu-item-has-children"> <a href="index" class="home">Home</a>
										</li>
										<!-- End Home -->
										<!-- Drop Down Pages Start -->
										<li class="rs-mega-menu mega-rs"> <a href="#">About</a>
											<ul class="mega-menu">
												<li class="mega-menu-container">
													<div class="mega-menu-innner">
														<div class="single-magemenu">
															<ul class="sub-menu">
																<li style="font-size: 18px; color: #f5f6f7; padding-top: 10px; font-weight: 900;"> About college</li>
																<p class="text-white" style="text-align: justify;">DLS Postgraduate College, established in the year 1997 in memory of Late Shri Dashrath Lal Sharma is run by “Parth Shikshan Samiti”.
																<div class="news-btn bg-danger text-white">
																	<a href="about-college" class="text-white text-center">Read More</a>
																</div>
																</p>
															</ul>
														</div>
														<div class="single-magemenu">
															<ul class="sub-menu">
																<li> <a href="<?php echo $site_url; ?>about-college">About college</a> </li>
																<li> <a href="<?php echo $site_url; ?>chairman">Chairman Speaks</a> </li>
																<li> <a href="<?php echo $site_url; ?>princpal">Principal Speaks</a> </li>
																<li> <a href="<?php echo $site_url; ?>affiliations-recognitions">Affiliations</a></li>
															</ul>
														</div>
														<div class="single-magemenu">
															<ul class="sub-menu">
																<li style="font-size: 18px; color: #f5f6f7; padding-top: 10px; font-weight: 900;"> Achievement </li>
																<li> <a href="<?php echo $site_url; ?>student-achievement">Student</a> </li>
																<li> <a href="<?php echo $site_url; ?>faculties">Faculties</a> </li>
																<li><a href="<?php echo $site_url; ?>college">College</a></li>
															</ul>
														</div>

													</div>
												</li>
											</ul>
										</li>
										<!--Drop Down Pages End -->
										<!-- Drop Down Pages Start -->
										<li class="rs-mega-menu mega-rs">
											<a href="#">Departments</a>
											<?php
											$department_url =  base_url('department?name=')
											?>
											<ul class="mega-menu">
												<li class="mega-menu-container">
													<div class="mega-menu-innner">
														<div class="single-magemenu">
															<ul class="sub-menu">
																<li> <a href="<?php echo $department_url; ?>english">English</a></li>
																<li> <a href="<?php echo $department_url; ?>geography">Geography</a></li>
																<li> <a href="<?php echo $department_url; ?>hindi">Hindi</a></li>
																<li> <a href="<?php echo $department_url; ?>history">History</a></li>
																<li> <a href="<?php echo $department_url; ?>sociology">Sociology</a></li>
																<li> <a href="<?php echo $department_url; ?>political-science">Political Science</a></li>
															</ul>
														</div>
														<div class="single-magemenu">
															<ul class="sub-menu">
																<li> <a href="<?php echo $department_url; ?>bed">B.Ed</a> </li>
																<li> <a href="<?php echo $department_url; ?>mandatory-disclosures">Mandatory Disclosures</a> </li>
																<li> <a href="<?php echo $department_url; ?>computer-science">Computer Science</a> </li>
																<li><a href="<?php echo $department_url; ?>commerce">Commerce</a></li>
																<li><a href="<?php echo $department_url; ?>master-of-social-work">Master of Social Work</a></li>
																<li><a href="<?php echo $department_url; ?>yoga">Yoga</a></li>
															</ul>
														</div>
														<div class="single-magemenu">
															<ul class="sub-menu">
																<li> <a href="<?php echo $department_url; ?>science">Science</a> </li>
																<li> <a href="<?php echo $department_url; ?>physics">Physics</a> </li>
																<li> <a href="<?php echo $department_url; ?>chemistry">Chemistry</a> </li>
																<li> <a href="<?php echo $department_url; ?>microbiology">Microbiology</a></li>
																<li> <a href="<?php echo $department_url; ?>zoology">Zoology</a></li>
																<li> <a href="<?php echo $department_url; ?>botany">Botany</a></li>
																<li> <a href="<?php echo $department_url; ?>biotechnology">Biotechnology</a></li>
																<li> <a href="<?php echo $department_url; ?>mathematics">Mathematics</a></li>
															</ul>
														</div>
													</div>
												</li>
											</ul>
										</li>
										<!--Drop Down Pages End -->
										<!--Courses Menu Start-->
										<li class="menu-item-has-children"> <a href="#">Academics</a>
											<ul class="sub-menu">
												<li><a href="<?php echo $site_url; ?>programme-and-courses">Programme and courses</a></li>
												<li><a href="<?php echo $site_url; ?>academic-calender">Academic Calendar</a></li>
												<li><a href="<?php echo media_download_url(config_item('prospectus'), 'site_settings') ?>">Prospectus</a></li>
												<li><a href="<?php echo config_item('syllabus_link') ?>">Syllabus</a></li>
												<li><a href="<?php echo $site_url; ?>webinar">Webinars</a></li>
											</ul>
										</li>
										<!--Courses Menu End-->
										<!--Events Menu Start-->
										<li class="menu-item-has-children"> <a href="#">Student Corner</a>
											<ul class="sub-menu">
												<li><a href="admission-guideline">Admission Guideline</a></li>
												<li><a href="<?php echo $site_url; ?>code-of-conduct">Code of conduct</a></li>
												<li> <a href="<?php echo config_item('results_link') ?>">Result</a></li>
												<li> <a href="<?php echo media_download_url(config_item('fees_structure'), 'site_settings') ?>">Fee Structure</a></li>
												<li> <a href="<?php echo config_item('student_registration_link') ?>">New Student Registration</a></li>
												<li> <a href="<?php echo $site_url; ?>merit-list">Merit List for Admission</a></li>
											</ul>
										</li>
										<!--Events Menu End-->

										<!--Events Menu Start-->
										<li class="menu-item-has-children"> <a href="#">Facilities</a>
											<ul class="sub-menu">
												<li><a href="<?php echo $site_url; ?>nss">NSS</a></li>
												<li><a href="<?php echo $site_url; ?>sports">Sports</a></li>
												<li> <a href="<?php echo $site_url; ?>library">Library</a></li>
												<li> <a href="<?php echo $site_url; ?>yoga">Yoga</a></li>
												<li> <a href="<?php echo $site_url; ?>academic-and-infrastructure">Academic and Infrastructure</a></li>

											</ul>
										</li>
										<!--Events Menu End-->
										<!--Events Menu Start-->
										<li class="menu-item-has-children"> <a href="#">Staff</a>
											<ul class="sub-menu">
												<li><a href="<?php echo $site_url; ?>teaching-staff">Teaching</a></li>
												<li><a href="<?php echo $site_url; ?>non-teaching-staff">Non-Teaching</a></li>
											</ul>
										</li>
										<!--Events Menu End-->
										<!--Events Menu Start-->
										<li class="menu-item-has-children"> <a href="#">NAAC</a>
											<ul class="sub-menu">
												<li><a href="<?php echo media_download_url(config_item('ssr'), 'site_settings'); ?>">SSR</a></li>
												<li><a href="<?php echo $site_url; ?>iqac">IQAC</a></li>
												<li><a href="<?php echo $site_url; ?>naac">NAAC</a></li>
											</ul>
										</li>
										<!--Events Menu End-->
										<!--Events Menu Start-->
										<li class="menu-item-has-children"> <a href="#">Activities</a>
											<ul class="sub-menu">
												<li><a href="<?php echo $site_url; ?>college-activity">College Activity</a></li>
												<li><a href="<?php echo $site_url; ?>department-activity">Department Activity</a></li>

											</ul>
										</li>
										<!--Events Menu End-->

										<!--Events Menu Start-->
										<li class="menu-item-has-children"> <a href="#">Contact</a>
											<ul class="sub-menu">
												<li><a href="admission-cell">Admission Cell</a></li>
											</ul>
										</li>
										<!--Events Menu End-->
									</ul>
								</nav>

							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- Menu End -->
		</header>
		<!--Header End-->
	</div>
	<?php siteBreadcrumb($cms->page_title); ?>