<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>
<div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
  <div class="container">
    <div class="row">
      <div class="col-xl-12">
        <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
          <div class="breadcrumb__title">
            <h2 class="heading">Career</h2>
          </div>
          <div class="breadcrumb__inner">
            <ul>
              <li><a href="<?php echo base_url() ?>">Home</a></li>
              <li>Career</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<section>
  <div class="container">
    <div class="row">
      <div class="col-12 pt-5">
        <h2 style="color:#05264E">Careers @ GIS Janjgir</h2>
        <p>
          Thank you for considering a career with GIS Janjgir, where we strive to provide an exceptional educational experience and cultivate an environment of growth and excellence. At GIS, we value passion, dedication, and innovation, and we are always seeking individuals who are committed to making a positive impact in the lives of our students.
        </p>
        <h6 class="text-white p-3 bg-dark">Current Openings</h6>
        <h4>Teaching Positions:</h4>

        <div class="container">
          <div class="row">
            <div class="col-md-8">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th class="col-xs-1">SN</th>
                    <th class="col-xs-9">Post</th>
                    <th class="col-xs-2">Number Of Post</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1.</td>
                    <td>PPRT</td>
                    <td>2</td>
                  </tr>
                  <tr>
                    <td>2.</td>
                    <td>PPRT Coordinator</td>
                    <td>1</td>
                  </tr>
                  <tr>
                    <td>3.</td>
                    <td>PRT Math</td>
                    <td>1</td>
                  </tr>
                  <tr>
                    <td>4.</td>
                    <td>PRT English</td>
                    <td>1</td>
                  </tr>
                  <tr>
                    <td>5.</td>
                    <td>TGT English</td>
                    <td>1</td>
                  </tr>
                  <tr>
                    <td>6.</td>
                    <td>TGT Math</td>
                    <td>1</td>
                  </tr>
                  <tr>
                    <td>7.</td>
                    <td>TGT Social-Science</td>
                    <td>1</td>
                  </tr>
                  <tr>
                    <td>8.</td>
                    <td>TGT Sanskrit</td>
                    <td>1</td>
                  </tr>
                  <tr>
                    <td>9.</td>
                    <td>Academic Coordinator</td>
                    <td>1</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <p>
          We are seeking qualified and experienced educators who are passionate about their subject areas and dedicated to fostering a nurturing learning environment. Opportunities may be available in various subjects and grade levels.
        </p>
        <h4>Administrative Positions:</h4>
        <p>
          Positions in administration play a crucial role in ensuring the smooth operation of our school. We are looking for individuals with strong organizational skills, leadership abilities, and a commitment to supporting the educational mission of GIS Janjgir.
        </p>
        <h4>Support Staff:</h4>
        <p>
          From maintenance personnel to office assistants, our support staff members are essential to the daily functioning of our school. We welcome individuals who are reliable, resourceful, and eager to contribute to our community.
        </p>
        <b>Why Join GIS Janjgir?</b>
        <br><br>
        <b>Commitment to Excellence:</b> At GIS, we are dedicated to providing a high-quality education that empowers students to reach their full potential. Our commitment to excellence extends to our staff, whom we support through professional development opportunities and a collaborative work environment.
        <br><br>
        <b>Innovative Learning Environment:</b> As a leader in education, GIS Janjgir embraces innovative teaching methods and technology to enhance the learning experience. Joining our team means being part of a dynamic community that values creativity, critical thinking, and lifelong learning.
        <br><br>
        <b>Community Engagement:</b> We believe in the importance of building strong connections with our students, families, and the wider community. At GIS, you will have the opportunity to engage with diverse perspectives, participate in meaningful outreach initiatives, and make a positive difference beyond the classroom.
        <br><br>
        <h2>How To Apply</h2>
        <p>
          If you are interested in joining our team at GIS Janjgir, please submit your resume along with a cover letter outlining your qualifications and why you are passionate about working with us. You can email your application to <b class="text-danger">gurukuljanjgir@gmail.com</b> or visit our school office during business hours.
          <br><br>
          We thank all applicants for their interest in GIS Janjgir. Only those selected for an interview will be contacted. We look forward to welcoming new members to our dedicated team of educators and professionals.
        </p>
      </div>
      <div class="col-md-8 col-xl-6 p-4 m-auto">
        <div class="card">
          <div class="card-body">
            <!-- Multi Columns Form -->
            <form class="row g-3" id="form1">
              <input type="hidden" name="career_id" id="career_id" value="<?php echo isset($_GET['career_id']) ? $_GET['career_id'] : 1 ?>">
              <div class="col-md-6">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name">
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email">
              </div>
              <div class="col-md-6">
                <label for="mobile" class="form-label">Mobile Number</label>
                <input type="text" class="form-control" id="mobile" name="mobile">
              </div>
              <div class="col-md-6">
                <label for="resume" class="form-label">Latest Resume</label>
                <input type="file" class="form-control" id="resume" name="resume">
              </div>
              <div class="col-12">
                <div class="form-floating">
                  <textarea class="form-control" placeholder="Address" id="floatingTextarea" name="message" style="height: 100px;"></textarea>
                  <label for="floatingTextarea">Message</label>
                </div>
              </div>
              <div class="text-center">
                <button type="submit" onclick="submitForm('form1')" class="btn btn-primary">Submit Now</button>
                <?php if (isset($_GET['msg'])) { ?>
                  <div>
                    <?php echo $_GET['msg']; ?>
                  </div>
                <?php } ?>
              </div>
            </form><!-- End Multi Columns Form -->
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
      name: {
        required: true,
      },
      mobile: {
        required: true,
      },
      email: {
        required: true,
        email: true
      }
    },
    messages: {
      name: {
        required: "First Name is required"
      },
      mobile: {
        required: "Mobile Number is required"
      },
      email: {
        required: "Email Address is required",
        email: "Please enter a valid Email Address"
      }
    }
  });
</script>

<?php require_once('footer.php') ?>