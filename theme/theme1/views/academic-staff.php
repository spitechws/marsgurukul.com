<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>
<div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
                    <div class="breadcrumb__title">
                        <h2 class="heading">Academic Staff</h2>
                    </div>
                    <div class="breadcrumb__inner">
                        <ul>
                            <li><a href="<?php echo base_url() ?>">Home</a></li>
                            <li>Academic Staff</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container">
    <div class="row mb-3 p-3">
        <div class="col-md-12">
            <h2 class="mt-5 fs-3">Teachers Team <span class="text-danger">GIS</span></h2>
            <p> Realizing the role of an educator in the present global rostrum, the academic faculty of brilliant with their subject expertise adopts effective pedagogical practices to facilitate the learning experience of the student, making them holistic with strong roots of ethos and values.
            </p>
            <p>
                We at Brilliant have kept our doors open for parents to keep in touch with the teachers to check and monitor the performance of their wards. Regular periodic meetings are arranged between teachers and parents and a common path is sought for the sole and ultimate benefit of the child. The meetings tend to be interactive and are highly effective in the management of the main goal of effectively educating the child.

            </p>
        </div>
    </div>
    <div class="row mb-3 p-3" style="box-shadow: rgba(0, 0, 0, 0.1) 0px 4px 6px -1px, rgba(0, 0, 0, 0.06) 0px 2px 4px -1px;">
        <div class="col-md-9" data-aos="fade-right">
            <h3>Rajesh Agrawal <span class="text-danger">President</span></h3>
            <p>Dear Students, Parents, and Guardians,
                Welcome to Gurukul International School, where we are dedicated to nurturing young minds and fostering a passion for lifelong learning.
                At Gurukul, we believe that education goes beyond textbooks and examinations. It is about instilling values, fostering creativity, and empowering students to become compassionate global citizens. Our holistic approach to education emphasizes not only academic excellence but also the development of character, leadership skills, and a sense of responsibility towards society.
                As the Director of Gurukul International School, it is my privilege to witness the growth and achievements of our students. I am proud of the vibrant learning environment we have created, where each student is en couraged to explore their interests, express their ideas, and pursue their dreams.</p>
        </div>
        <div class="col-md-3 " data-aos="fade-left">
            <img src="<?php echo siteAsset('img/rajesh.jpg') ?>">
        </div>
    </div>

    <div class="row mt-5 p-3" style="box-shadow: rgba(0, 0, 0, 0.1) 0px 4px 6px -1px, rgba(0, 0, 0, 0.06) 0px 2px 4px -1px;">
        <div class="col-md-3" data-aos="fade-right">
            <img src="<?php echo siteAsset('img/satish.jpg') ?>">
        </div>
        <div class="col-md-9" data-aos="fade-left">
            <h3>Satish Agrawal <span class="text-danger">Vice President</span></h3>
            <p>Dear Students, Parents, and Guardians,
                Welcome to Gurukul International School, where we are dedicated to nurturing young minds and fostering a passion for lifelong learning.
                At Gurukul, we believe that education goes beyond textbooks and examinations. It is about instilling values, fostering creativity, and empowering students to become compassionate global citizens. Our holistic approach to education emphasizes not only academic excellence but also the development of character, leadership skills, and a sense of responsibility towards society.
                As the Director of Gurukul International School, it is my privilege to witness the growth and achievements of our students. I am proud of the vibrant learning environment we have created, where each student is en couraged to explore their interests, express their ideas, and pursue their dreams.</p>
        </div>
    </div>
</div>
<div class="container">
    <div class="col-md-12">
        <h2 class="mt-5 fs-3 text-center"> Head Of Department <span class="text-danger">(HOD's)</span></h2>
        <div class="row pt-4 justify-content-evenly">
            <?php
            $aHOD = get_rows('contact', ['designation' => 'hod']);
            $i = 1;
            foreach ($aHOD as $row) { ?>
                <div class="col-md-3 text-center">
                    <div class="card mx-auto" style="width: 10rem;">
                        <?php showImage($row->photo, ['class' => 'card-img-top']) ?>
                        <div class="card-body text-center">
                            <h6 class="card-title"><?php echo $row->name; ?></h6>
                            <p><?php echo $row->subject; ?></p>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</div>
</div>


<div class="container mb-3">
    <h1 class="text-center pt-5 pb-2b text-danger fs-3">Teacher Details</h1>
    <div class="mb-3">
        <label for="department" class="form-label">Select Department:</label>
        <form id="form1">
            <?php
            $aOption = array_merge(['' => 'Select'], DEPARTMENT_LIST);
            $value = isset($_GET['department']) ? $_GET['department'] : '';
            $attribute = 'id="department" class="form-select" onchange="this.form.submit()"';
            echo form_dropdown('department', $aOption, $value, $attribute);
            ?>
        </form>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Name</th>
                <th>Designation</th>
                <th>Teacher Image</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $department = isset($_GET['department']) ? $_GET['department'] : '';
            $aTeacher = get_rows('contact', ['department' => $department, 'designation' => 'teacher']);
            $i = 1;
            foreach ($aTeacher as $row) { ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $row->title ?></td>
                    <td><?php echo $row->name ?></td>
                    <td><?php showImage($row->photo, ['class' => 'teacher-photo']) ?></td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>




<?php include_once('footer.php') ?>