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
              <li><a href="<?php echo base_url()?>">Home</a></li>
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
          </h5>

          <!-- Floating Labels Form -->
          <form class="row g-3" method="POST" action="submit_form.php">
            <div class="col-md-6">
              <div class="form-floating">
                <input type="text" class="form-control" name="name" id="name" placeholder="Your Name">
                <label for="floatingName">Name</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating">
                <input type="email" class="form-control" name="email" id="email" placeholder="Your Email">
                <label for="floatingEmail">Email</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating">
                <input type="number" class="form-control" name="Mobile" id="Mobile" placeholder="Phone Number">
                <label for="floatingPassword">Phone Number</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="col-md-12">
                <div class="form-floating">
                  <input type="text" class="form-control" name="sname" id="sname" placeholder="City">
                  <label for="floatingCity">Student Name</label>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating mb-3">
                <select class="form-select" name="floatingSelect" id="floatingSelect" aria-label="State">
                  <option selected="">Male</option>
                  <option value="1">Female</option>
                </select>
                <label for="floatingSelect">Select Gender</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating mb-3">
                <select class="form-select" name="floatingSelectClass" id="floatingSelectClass" aria-label="State">
                  <option selected="">Nursery</option>
                  <option value="1">KG1</option>
                  <option value="1">KG2</option>
                  <option value="1">Class 1</option>
                  <option value="1">Class 2</option>
                  <option value="1">Class 3</option>
                  <option value="1">Class 4</option>
                  <option value="1">Class 5</option>
                  <option value="1">Class 6</option>
                  <option value="1">Class 7</option>
                  <option value="1">Class 8</option>
                  <option value="1">Class 9</option>
                  <option value="1">Class 10</option>
                </select>
                <label for="floatingSelectClass">Select Class</label>
              </div>
            </div>

            <div class="col-6">
              <div class="form-floating">
                <textarea class="form-control" name="address" placeholder="Address" id="floatingTextarea" style="height: 100px;"></textarea>
                <label for="floatingTextarea">Address</label>
              </div>
            </div>
            <div class="col-6">
              <div class="form-floating">
                <textarea class="form-control" name="query" placeholder="Query" id="floatingTextarea" style="height: 100px;"></textarea>
                <label for="floatingTextarea">Query</label>
              </div>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-primary">Submit</button>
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