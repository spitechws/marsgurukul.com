<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<!-- Page Banner -->
<section class="gis-page-banner" style="background-image: linear-gradient(135deg, rgba(5,38,78,0.92) 0%, rgba(3,26,54,0.88) 100%), url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="gis-banner-content" data-aos="fade-up">
            <span class="gis-banner-badge">Join Our Team</span>
            <h1>Careers @ GIS</h1>
            <p>Build a rewarding career in education with Gurukul International School</p>
        </div>
    </div>
</section>

<!-- Career Intro -->
<section class="gis-career-intro">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10" data-aos="fade-up">
                <div class="gis-intro-card">
                    <div class="gis-intro-icon">
                        <i class="fa fa-chalkboard-teacher"></i>
                    </div>
                    <div>
                        <h3>Welcome to GIS Career Opportunities</h3>
                        <p>Thank you for considering a career with GIS Janjgir, where we strive to provide an exceptional educational experience and cultivate an environment of growth and excellence. At GIS, we value passion, dedication, and innovation, and we are always seeking individuals who are committed to making a positive impact in the lives of our students.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Current Openings -->
<section class="gis-openings-section">
    <div class="container">
        <div class="row g-5">
            <!-- Openings Table -->
            <div class="col-lg-7" data-aos="fade-right">
                <div class="gis-section-card">
                    <div class="gis-card-header">
                        <div class="gis-card-header-icon">
                            <i class="fa fa-briefcase"></i>
                        </div>
                        <div>
                            <h4>Current Openings</h4>
                            <span>Explore available positions at GIS</span>
                        </div>
                    </div>
                    <div class="gis-card-body">
                        <div class="gis-table-wrapper">
                            <table class="gis-career-table">
                                <thead>
                                    <tr>
                                        <th>SN</th>
                                        <th>Position</th>
                                        <th>Vacancies</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $ci = &get_instance();
                                    $ci->db->select('*');
                                    $ci->db->from(tbl_prefix() . 'current_openings');
                                    $ci->db->where('status', 1);
                                    $ci->db->order_by('sequence_no', 'ASC');
                                    $ci->db->order_by('id', 'ASC');
                                    $aOpenings = $ci->db->get()->result();
                                    if (!empty($aOpenings)) {
                                        $i = 1;
                                        foreach ($aOpenings as $opening) {
                                    ?>
                                        <tr>
                                            <td><span class="gis-sn-badge"><?php echo $i++; ?></span></td>
                                            <td class="gis-post-name"><?php echo htmlspecialchars($opening->post_name); ?></td>
                                            <td><span class="gis-vacancy-badge"><?php echo $opening->number_of_posts; ?></span></td>
                                        </tr>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                        <tr>
                                            <td colspan="3" class="gis-no-openings">
                                                <i class="fa fa-info-circle"></i> No current openings available at the moment.
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Position Categories -->
                        <div class="gis-position-types">
                            <div class="gis-position-type">
                                <div class="gis-position-type-icon"><i class="fa fa-chalkboard"></i></div>
                                <div>
                                    <h6>Teaching Positions</h6>
                                    <p>We seek qualified educators passionate about their subject areas and dedicated to fostering a nurturing learning environment.</p>
                                </div>
                            </div>
                            <div class="gis-position-type">
                                <div class="gis-position-type-icon"><i class="fa fa-user-tie"></i></div>
                                <div>
                                    <h6>Administrative Positions</h6>
                                    <p>We look for individuals with strong organizational skills, leadership abilities, and commitment to supporting our educational mission.</p>
                                </div>
                            </div>
                            <div class="gis-position-type">
                                <div class="gis-position-type-icon"><i class="fa fa-hands-helping"></i></div>
                                <div>
                                    <h6>Support Staff</h6>
                                    <p>From maintenance to office assistants — reliable, resourceful individuals who contribute to our community are welcome.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Application Form -->
            <div class="col-lg-5" data-aos="fade-left">
                <div class="gis-section-card gis-form-card">
                    <div class="gis-card-header">
                        <div class="gis-card-header-icon">
                            <i class="fa fa-paper-plane"></i>
                        </div>
                        <div>
                            <h4>Apply Now</h4>
                            <span>Submit your application</span>
                        </div>
                    </div>
                    <div class="gis-card-body">
                        <form class="gis-career-form" id="form1">
                            <input type="hidden" name="career_id" id="career_id" value="<?php echo isset($_GET['career_id']) ? $_GET['career_id'] : 1 ?>">
                            
                            <div class="gis-form-group">
                                <label class="gis-form-label"><i class="fa fa-user"></i> Full Name</label>
                                <input type="text" class="gis-form-input" id="name" name="name" placeholder="Enter your full name">
                            </div>

                            <div class="gis-form-row">
                                <div class="gis-form-group">
                                    <label class="gis-form-label"><i class="fa fa-envelope"></i> Email</label>
                                    <input type="email" class="gis-form-input" id="email" name="email" placeholder="your@email.com">
                                </div>
                                <div class="gis-form-group">
                                    <label class="gis-form-label"><i class="fa fa-phone"></i> Mobile</label>
                                    <input type="text" class="gis-form-input" id="mobile" name="mobile" placeholder="Your mobile number">
                                </div>
                            </div>

                            <div class="gis-form-group">
                                <label class="gis-form-label"><i class="fa fa-file-alt"></i> Resume</label>
                                <div class="gis-file-upload">
                                    <input type="file" class="gis-form-input" id="resume" name="resume">
                                    <span class="gis-file-hint">PDF, DOC up to 5MB</span>
                                </div>
                            </div>

                            <div class="gis-form-group">
                                <label class="gis-form-label"><i class="fa fa-comment"></i> Message</label>
                                <textarea class="gis-form-input gis-form-textarea" name="message" placeholder="Tell us why you'd like to join GIS..."></textarea>
                            </div>

                            <button type="submit" class="gis-submit-btn" onclick="submitForm('form1')">
                                <i class="fa fa-paper-plane"></i> Submit Application
                            </button>

                            <?php if (isset($_GET['msg'])) { ?>
                                <div class="gis-success-msg">
                                    <i class="fa fa-check-circle"></i> <?php echo $_GET['msg']; ?>
                                </div>
                            <?php } ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Join GIS -->
<section class="gis-why-join-section">
    <div class="container">
        <div class="gis-section-title text-center" data-aos="fade-up">
            <span class="gis-section-badge">Why GIS</span>
            <h2>Why Join <span>GIS Janjgir?</span></h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="gis-why-card">
                    <div class="gis-why-icon">
                        <i class="fa fa-award"></i>
                    </div>
                    <h5>Commitment to Excellence</h5>
                    <p>We are dedicated to providing high-quality education that empowers students to reach their full potential. Our staff is supported through professional development and a collaborative work environment.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="gis-why-card">
                    <div class="gis-why-icon">
                        <i class="fa fa-lightbulb"></i>
                    </div>
                    <h5>Innovative Learning</h5>
                    <p>GIS embraces innovative teaching methods and technology. Join a dynamic community that values creativity, critical thinking, and lifelong learning.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-12" data-aos="fade-up" data-aos-delay="300">
                <div class="gis-why-card">
                    <div class="gis-why-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <h5>Community Engagement</h5>
                    <p>Build strong connections with students, families, and the wider community. Engage with diverse perspectives and make a positive difference beyond the classroom.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How to Apply -->
<section class="gis-howto-apply">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10" data-aos="fade-up">
                <div class="gis-howto-card">
                    <div class="gis-howto-header">
                        <div class="gis-howto-icon">
                            <i class="fa fa-clipboard-list"></i>
                        </div>
                        <h3>How To Apply</h3>
                    </div>
                    <div class="gis-howto-body">
                        <p>If you are interested in joining our team at GIS Janjgir, please submit your resume along with a cover letter outlining your qualifications and why you are passionate about working with us.</p>
                        <div class="gis-howto-steps">
                            <div class="gis-howto-step">
                                <span class="gis-step-num">1</span>
                                <p>Prepare your resume & cover letter</p>
                            </div>
                            <div class="gis-howto-step">
                                <span class="gis-step-num">2</span>
                                <p>Email to <strong>gurukuljanjgir@gmail.com</strong></p>
                            </div>
                            <div class="gis-howto-step">
                                <span class="gis-step-num">3</span>
                                <p>Or visit our school office during business hours</p>
                            </div>
                        </div>
                        <p class="gis-howto-note"><i class="fa fa-info-circle"></i> We thank all applicants for their interest. Only those selected for an interview will be contacted.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function submitForm(formId) {
        let form = $('#' + formId);
        let career_id = $('#career_id').val();
        if (form.valid()) {
            let formData = new FormData(form[0]);
            $.ajax({
                url: API_BASE_URL + 'home_ajax/career_apply',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    form[0].reset();
                    window.location.href = '<?php echo base_url('job-form?career_id=') ?>' + career_id + "&msg=Job Applied successfully";
                    alert(response.message || 'Form submitted successfully!');
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log('Error:', textStatus, errorThrown);
                    console.log('Response:', jqXHR.responseText);
                    alert('There was an error submitting the form. Please try again.');
                }
            });
        }
    }

    $("#form1").validate({
        rules: {
            name: { required: true },
            mobile: { required: true },
            email: { required: true, email: true }
        },
        messages: {
            name: { required: "Name is required" },
            mobile: { required: "Mobile Number is required" },
            email: { required: "Email Address is required", email: "Please enter a valid Email" }
        }
    });
</script>

<style>
/* ===== PAGE BANNER ===== */
.gis-page-banner {
    padding: 100px 0 80px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.gis-page-banner::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url(<?php echo siteAsset('img/counter.jpg') ?>) center/cover no-repeat;
    z-index: -1;
}

.gis-banner-content {
    position: relative;
    z-index: 2;
}

.gis-banner-badge {
    display: inline-block;
    background: rgba(228,192,31,0.15);
    border: 1px solid rgba(228,192,31,0.3);
    color: #E4C01F;
    padding: 8px 22px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 18px;
}

.gis-banner-content h1 {
    font-size: 42px;
    font-weight: 800;
    color: #fff;
    margin: 0 0 12px 0;
}

.gis-banner-content p {
    font-size: 16px;
    color: rgba(255,255,255,0.7);
    margin: 0 auto;
    max-width: 500px;
}

/* ===== CAREER INTRO ===== */
.gis-career-intro {
    padding: 70px 0 40px;
    background: #fff;
}

.gis-intro-card {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 16px;
    padding: 35px;
    display: flex;
    gap: 25px;
    align-items: flex-start;
    border-left: 4px solid #E4C01F;
}

.gis-intro-icon {
    width: 60px;
    height: 60px;
    min-width: 60px;
    border-radius: 14px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E4C01F;
    font-size: 26px;
}

.gis-intro-card h3 {
    font-size: 22px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 12px 0;
}

.gis-intro-card p {
    font-size: 15px;
    color: #555;
    line-height: 1.8;
    margin: 0;
    text-align: justify;
}

/* ===== OPENINGS SECTION ===== */
.gis-openings-section {
    padding: 40px 0 80px;
    background: #fff;
}

.gis-section-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(5,38,78,0.08);
    border: 1px solid rgba(5,38,78,0.06);
    overflow: hidden;
    height: 100%;
}

.gis-card-header {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    padding: 22px 28px;
    display: flex;
    align-items: center;
    gap: 16px;
}

.gis-card-header-icon {
    width: 44px;
    height: 44px;
    min-width: 44px;
    border-radius: 10px;
    background: rgba(228,192,31,0.15);
    border: 1px solid rgba(228,192,31,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E4C01F;
    font-size: 18px;
}

.gis-card-header h4 {
    font-size: 18px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 3px 0;
}

.gis-card-header span {
    font-size: 12px;
    color: rgba(255,255,255,0.6);
}

.gis-card-body {
    padding: 28px;
}

/* Table */
.gis-table-wrapper {
    overflow-x: auto;
    margin-bottom: 25px;
}

.gis-career-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e9ecef;
}

.gis-career-table thead th {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    padding: 14px 18px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
}

.gis-career-table tbody td {
    padding: 14px 18px;
    font-size: 14px;
    color: #333;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
}

.gis-career-table tbody tr:last-child td {
    border-bottom: none;
}

.gis-career-table tbody tr:hover {
    background: #f8f9fa;
}

.gis-sn-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(5,38,78,0.08);
    color: #05264E;
    font-size: 12px;
    font-weight: 700;
}

.gis-post-name {
    font-weight: 600;
    color: #05264E !important;
}

.gis-vacancy-badge {
    display: inline-block;
    background: rgba(228,192,31,0.15);
    color: #b8960f;
    padding: 4px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
}

.gis-no-openings {
    text-align: center;
    padding: 30px !important;
    color: #999;
    font-style: italic;
}

.gis-no-openings i {
    color: #E4C01F;
    margin-right: 6px;
}

/* Position Types */
.gis-position-types {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.gis-position-type {
    display: flex;
    gap: 16px;
    align-items: flex-start;
    padding: 16px;
    background: #f8f9fa;
    border-radius: 12px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.gis-position-type:hover {
    border-color: rgba(228,192,31,0.3);
    background: #fffdf5;
}

.gis-position-type-icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    border-radius: 10px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E4C01F;
    font-size: 16px;
}

.gis-position-type h6 {
    font-size: 15px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 5px 0;
}

.gis-position-type p {
    font-size: 13px;
    color: #666;
    line-height: 1.6;
    margin: 0;
}

/* ===== FORM CARD ===== */
.gis-form-card {
    position: sticky;
    top: 100px;
}

.gis-career-form {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.gis-form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.gis-form-label {
    font-size: 13px;
    font-weight: 600;
    color: #05264E;
    display: flex;
    align-items: center;
    gap: 8px;
}

.gis-form-label i {
    color: #E4C01F;
    font-size: 12px;
}

.gis-form-input {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid #e0e0e0;
    border-radius: 10px;
    font-size: 14px;
    color: #333;
    transition: all 0.3s ease;
    background: #fafafa;
    outline: none;
}

.gis-form-input:focus {
    border-color: #E4C01F;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(228,192,31,0.1);
}

.gis-form-textarea {
    min-height: 100px;
    resize: vertical;
}

.gis-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.gis-file-upload {
    position: relative;
}

.gis-file-hint {
    display: block;
    font-size: 11px;
    color: #999;
    margin-top: 4px;
}

.gis-submit-btn {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(5,38,78,0.25);
}

.gis-submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(5,38,78,0.35);
}

.gis-success-msg {
    background: #d4edda;
    color: #155724;
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    text-align: center;
    border: 1px solid #c3e6cb;
}

.gis-success-msg i {
    margin-right: 6px;
}

/* ===== WHY JOIN SECTION ===== */
.gis-why-join-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.gis-section-title {
    margin-bottom: 45px;
}

.gis-section-badge {
    display: inline-block;
    background: linear-gradient(135deg, #E4C01F 0%, #f0d040 100%);
    color: #05264E;
    padding: 7px 18px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 15px;
}

.gis-section-title h2 {
    font-size: 30px;
    font-weight: 800;
    color: #05264E;
    margin: 0;
}

.gis-section-title h2 span {
    color: #E4C01F;
}

.gis-why-card {
    background: #fff;
    border-radius: 16px;
    padding: 32px 26px;
    text-align: center;
    box-shadow: 0 8px 25px rgba(5,38,78,0.06);
    border: 1px solid rgba(5,38,78,0.05);
    transition: all 0.3s ease;
    height: 100%;
}

.gis-why-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 40px rgba(5,38,78,0.12);
    border-color: rgba(228,192,31,0.3);
}

.gis-why-icon {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 6px 18px rgba(5,38,78,0.2);
}

.gis-why-icon i {
    font-size: 26px;
    color: #E4C01F;
}

.gis-why-card h5 {
    font-size: 17px;
    font-weight: 700;
    color: #05264E;
    margin: 0 0 12px 0;
}

.gis-why-card p {
    font-size: 14px;
    color: #666;
    line-height: 1.7;
    margin: 0;
}

/* ===== HOW TO APPLY ===== */
.gis-howto-apply {
    padding: 80px 0;
    background: #fff;
}

.gis-howto-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 35px rgba(5,38,78,0.08);
    border: 1px solid rgba(5,38,78,0.06);
}

.gis-howto-header {
    background: linear-gradient(135deg, #05264E 0%, #0a3a6b 100%);
    padding: 25px 30px;
    display: flex;
    align-items: center;
    gap: 16px;
}

.gis-howto-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    border-radius: 12px;
    background: rgba(228,192,31,0.15);
    border: 1px solid rgba(228,192,31,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E4C01F;
    font-size: 20px;
}

.gis-howto-header h3 {
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    margin: 0;
}

.gis-howto-body {
    padding: 30px;
}

.gis-howto-body > p {
    font-size: 15px;
    color: #555;
    line-height: 1.7;
    margin: 0 0 25px 0;
}

.gis-howto-steps {
    display: flex;
    gap: 20px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.gis-howto-step {
    flex: 1;
    min-width: 180px;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px;
    background: #f8f9fa;
    border-radius: 12px;
    border: 1px solid #e9ecef;
}

.gis-step-num {
    width: 36px;
    height: 36px;
    min-width: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #E4C01F 0%, #f0d040 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #05264E;
    font-size: 16px;
    font-weight: 800;
}

.gis-howto-step p {
    font-size: 14px;
    color: #333;
    margin: 0;
    font-weight: 500;
}

.gis-howto-note {
    background: #fff8e1;
    border: 1px solid rgba(228,192,31,0.3);
    border-radius: 10px;
    padding: 14px 18px;
    font-size: 13px;
    color: #666;
    margin: 0;
}

.gis-howto-note i {
    color: #E4C01F;
    margin-right: 6px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 991px) {
    .gis-form-card {
        position: static;
    }
}

@media (max-width: 768px) {
    .gis-page-banner {
        padding: 70px 0 60px;
    }
    .gis-banner-content h1 {
        font-size: 30px;
    }
    .gis-intro-card {
        flex-direction: column;
        text-align: center;
    }
    .gis-intro-icon {
        margin: 0 auto;
    }
    .gis-form-row {
        grid-template-columns: 1fr;
    }
    .gis-howto-steps {
        flex-direction: column;
    }
    .gis-section-title h2 {
        font-size: 24px;
    }
}
</style>

<?php require_once('footer.php') ?>
