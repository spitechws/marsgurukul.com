<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
  <div class="container">
    <div class="row">
      <div class="col-xl-12">
        <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
          <div class="breadcrumb__title">
            <h2 class="heading">Online Admission Form</h2>
          </div>
          <div class="breadcrumb__inner">
            <ul>
              <li><a href="<?php echo base_url() ?>">Home</a></li>
              <li>Online Admission Form</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="container">
  <div class="row">
    <div class="col-md-6">
      <div class="card mt-5 mb-5">
        <div class="card-body p-5">
          <h5 class="card-title">
            <p style="font-size:17px;"><span style="color: red;">Please fill the form</span> given below to take admission for session 2024-25, we will process your
              admission form and get back to you as soon as possible</p>
            <?php show_message(); ?>
          </h5>

          <!-- Floating Labels Form -->
          <form class="row g-3" method="POST">
            <div class="col-md-6">
              <div class="form-floating">
                <input type="text" class="form-control" name="name" id="name" value="<?php echo set_value('name')?>" placeholder="Your Name">
                <label for="floatingName">Name</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating">
                <input type="email" class="form-control" name="email" id="email" value="<?php echo set_value('email')?>" placeholder="Your Email">
                <label for="floatingEmail">Email</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating">
                <input type="number" class="form-control" name="mobile" id="mobile" value="<?php echo set_value('mobile')?>" placeholder="Phone Number">
                <label for="floatingPassword">Phone Number</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="col-md-12">
                <div class="form-floating">
                  <input type="text" class="form-control" name="student_name" id="student_name" value="<?php echo set_value('student_name')?>" placeholder="City">
                  <label for="floatingCity">Student Name</label>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating mb-3">
                <select class="form-select" name="gender" id="gender" aria-label="State">
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                </select>
                <label for="gender">Select Gender</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating mb-3">
                <select class="form-select" name="class" id="class" aria-label="State">
                  <option value="Nursery">Nursery</option>
                  <option value="KG1">KG1</option>
                  <option value="KG2">KG2</option>
                  <option value="Class 1">Class 1</option>
                  <option value="Class 2">Class 2</option>
                  <option value="Class 3">Class 3</option>
                  <option value="Class 4">Class 4</option>
                  <option value="Class 5">Class 5</option>
                  <option value="Class 6">Class 6</option>
                  <option value="Class 7">Class 7</option>
                  <option value="Class 8">Class 8</option>
                  <option value="Class 9">Class 9</option>
                  <option value="Class 10">Class 10</option>
                </select>
                <label for="class">Select Class</label>
              </div>
            </div>

            <div class="col-6">
              <div class="form-floating">
                <textarea class="form-control" name="address" placeholder="Address" id="address" style="height: 100px;"><?php echo set_value('address')?></textarea>
                <label for="floatingTextarea">Address</label>
              </div>
            </div>
            <div class="col-6">
              <div class="form-floating">
                <textarea class="form-control" id="message" name="message" placeholder="Query" id="floatingTextarea" style="height: 100px;"><?php echo set_value('message')?></textarea>
                <label for="message">Query</label>
              </div>
            </div>

            <div class="text-center">
              <button type="submit" name="submit" value="submit" class="btn btn-primary">Submit</button>
            </div>
          </form><!-- End floating Labels Form -->
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="admission-img ">
        <img src="<?php echo siteAsset('img/gallery/12.JPG') ?>" style="border-radius: 20px; height:550px; margin-top:50px" class="  img-fluid" alt="">
      </div>

    </div>
  </div>
</div>

<?php require_once('footer.php') ?>