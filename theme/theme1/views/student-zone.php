<?php require_once('header.php') ?>
<?php require_once('menu.php') ?>

<div class="breadcrumbarea" style="background:url(<?php echo siteAsset('img/counter.jpg') ?>);">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="breadcrumb__content__wraper aos-init aos-animate" data-aos="fade-up">
                    <div class="breadcrumb__title">
                        <h2 class="heading">Student Zone</h2>
                    </div>
                    <div class="breadcrumb__inner">
                        <ul>
                            <li><a href="<?php echo base_url() ?>">examination</a></li>
                            <li>Student Zone</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="tab-section pt-5 pb-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border: 1px solid #e4c01f;">
                    <!-- // main tab  start // -->
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist" style="background: #e4c01f;">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold text-white" id="pills-examination-tab" data-bs-toggle="pill" data-bs-target="#pills-examination" type="button" role="tab" aria-controls="pills-examination" aria-selected="true">Examination</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link text-black" id="pills-class-time-table-tab" data-bs-toggle="pill" data-bs-target="#pills-class-time-table" type="button" role="tab" aria-controls="pills-class-time-table" aria-selected="false">Class Time Table</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link text-black" id="pills-assigment-tab" data-bs-toggle="pill" data-bs-target="#pills-assigment" type="button" role="tab" aria-controls="pills-assigment" aria-selected="false">Assigment</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link text-black" id="pills-academic-calendar-tab" data-bs-toggle="pill" data-bs-target="#pills-academic-calendar" type="button" role="tab" aria-controls="pills-academic-calendar" aria-selected="false">Academic Calendar</button>
                        </li>
                        <!-- // main tab  end // -->
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <!-- examination tab start -->
                        <div class="tab-pane fade show active" id="pills-examination" role="tabpanel" aria-labelledby="pills-examination-tab">
                            <div class="d-flex align-items-start" style="overflow: scroll;">
                                <div class="nav flex-column nav-pills me-3 " style="margin-left: 10px;" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                    <button class="nav-link active " id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true" style="    width: 180px;">Time Table</button>
                                    <button class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false">Syllabus</button>
                                </div>
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="tab-content" id="v-pills-tabContent">
                                                <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th style="width:10px;" scope="col">SN</th>
                                                                    <th scope="col">Title</th>
                                                                    <th scope="col">Download</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>1</td>
                                                                    <td>5th Class Assigment</td>
                                                                    <td> <a href="#">Download</a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>2</td>
                                                                    <td>5th Class Assigment</td>
                                                                    <td> <a href="#">Download</a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>3</td>
                                                                    <td>5th Class Assigment</td>
                                                                    <td> <a href="#">Download</a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>4</td>
                                                                    <td>5th Class Assigment</td>
                                                                    <td> <a href="#">Download</a>
                                                                    </td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                                                    <div class="container">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="tab-content" id="v-pills-tabContent">
                                                                    <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                                                        <div class="table-responsive">
                                                                            <table class="table table-bordered">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th scope="col">SN</th>
                                                                                        <th scope="col">Title</th>
                                                                                        <th scope="col">Download</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td>1</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>2</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>3</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>4</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>

                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">...</div>
                                                                    <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">...</div>
                                                                    <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab">...</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- examination tab end -->

                        <!-- class-time-table tab start -->
                        <div class="tab-pane fade" id="pills-class-time-table" role="tabpanel" aria-labelledby="pills-class-time-table-tab">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="tab-content" id="v-pills-tabContent">
                                                        <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="width:10px;" scope="col">SN</th>
                                                                            <th scope="col">Title</th>
                                                                            <th scope="col">Download</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>1</td>
                                                                            <td>5th Class Assigment</td>
                                                                            <td> <a href="#">Download</a>
                                                                            </td>
                                                                        </tr>

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- class-time-table tab end -->

                        <!-- assigment tab start -->
                        <div class="tab-pane fade" id="pills-assigment" role="tabpanel" aria-labelledby="pills-assigment-tab">
                            <div class="d-flex align-items-start" style=" overflow: scroll;">
                                <div class="nav flex-column nav-pills me-3" style="      margin-left: 20px;  width: 341px;" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                    <button class="nav-link active " id="v-pills-Summar-tab" data-bs-toggle="pill" data-bs-target="#v-pills-Summar" type="button" role="tab" aria-controls="v-pills-Summar" aria-selected="true">Summar Vacation Assigment</button>
                                    <button class="nav-link" id="v-pills-dussehra -tab" data-bs-toggle="pill" data-bs-target="#v-pills-dussehra " type="button" role="tab" aria-controls="v-pills-dussehra" aria-selected="false">Dussehra Holiday Assigment</button>
                                    <button class="nav-link" id="v-pills-Diwali -tab" data-bs-toggle="pill" data-bs-target="#v-pills-Diwali " type="button" role="tab" aria-controls="v-pills-Diwali" aria-selected="false">Diwali Holiday Assigment</button>
                                    <button class="nav-link" id="v-pills-Winter -tab" data-bs-toggle="pill" data-bs-target="#v-pills-Winter " type="button" role="tab" aria-controls="v-pills-Winter" aria-selected="false">Winter Vacation Assigment</button>
                                </div>
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="tab-content" id="v-pills-tabContent">
                                                <div class="tab-pane fade show active" id="v-pills-Summar" role="tabpanel" aria-labelledby="v-pills-Summar-tab">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th style="width:10px;" scope="col">SN</th>
                                                                    <th scope="col">Title</th>
                                                                    <th scope="col">Download</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>1</td>
                                                                    <td>5th Class Assigment</td>
                                                                    <td> <a href="#">Download</a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>2</td>
                                                                    <td>5th Class Assigment</td>
                                                                    <td> <a href="#">Download</a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>3</td>
                                                                    <td>5th Class Assigment</td>
                                                                    <td> <a href="#">Download</a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>4</td>
                                                                    <td>5th Class Assigment</td>
                                                                    <td> <a href="#">Download</a>
                                                                    </td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="v-pills-dussehra" role="tabpanel" aria-labelledby="v-pills-dussehra-tab">
                                                    <div class="container">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="tab-content" id="v-pills-tabContent">
                                                                    <div class="tab-pane fade show active" id="v-pills-dussehra" role="tabpanel" aria-labelledby="v-pills-dussehra-tab">
                                                                        <div class="table-responsive">
                                                                            <table class="table table-bordered">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th style="width:10px;" scope="col">SN</th>
                                                                                        <th scope="col">Title</th>
                                                                                        <th scope="col">Download</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td>1</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>2</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>3</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>4</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>

                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="v-pills-Diwali" role="tabpanel" aria-labelledby="v-pills-Diwali-tab">
                                                    <div class="container">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="tab-content" id="v-pills-tabContent">
                                                                    <div class="tab-pane fade show active" id="v-pills-Diwali" role="tabpanel" aria-labelledby="v-pills-Diwali-tab">
                                                                        <div class="table-responsive">
                                                                            <table class="table table-bordered">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th style="width:10px;" scope="col">SN</th>
                                                                                        <th scope="col">Title</th>
                                                                                        <th scope="col">Download</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td>1</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>2</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>3</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>4</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>

                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


                                                </div>

                                                <div class="tab-pane fade" id="v-pills-Winter" role="tabpanel" aria-labelledby="v-pills-Winter-tab">

                                                    <div class="container">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="tab-content" id="v-pills-tabContent">
                                                                    <div class="tab-pane fade show active" id="v-pills-Winter" role="tabpanel" aria-labelledby="v-pills-Winter-tab">
                                                                        <div class="table-responsive">
                                                                            <table class="table table-bordered">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th style="width:10px;" scope="col">SN</th>
                                                                                        <th scope="col">Title</th>
                                                                                        <th scope="col">Download</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td>1</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>2</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>3</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>4</td>
                                                                                        <td>5th Class Assigment</td>
                                                                                        <td> <a href="#">Download</a>
                                                                                        </td>
                                                                                    </tr>

                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>



                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- assigment tab end -->
                        <div class="tab-pane fade" id="pills-academic-calendar" role="tabpanel" aria-labelledby="pills-academic-calendar-tab">


                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="tab-content" id="v-pills-tabContent">
                                                        <div class="tab-pane fade show active" id="v-pills-academic-calendar" role="tabpanel" aria-labelledby="v-pills-academic-calendar-tab">
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="width:10px;" scope="col">SN</th>
                                                                            <th scope="col">Title</th>
                                                                            <th scope="col">Download</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>1</td>
                                                                            <td>5th Class Assigment</td>
                                                                            <td> <a href="#">Download</a>
                                                                            </td>
                                                                        </tr>

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>



<?php require_once('footer.php') ?>