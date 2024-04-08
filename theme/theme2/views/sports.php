<?php require_once 'header.php' ?>
<?php require_once 'menu.php' ?>


<section>
    <style>
        .nav-tabs .nav-link:hover {
            background: red;
            color: white;
            border: 2px solid;
        }
    </style>
    <section>
        <!-- Courses Details Start -->
        <div class="rs-courses-details pt-5 pb-70">
            <div class="container">
                <div class="abt-title ">
                    <h2>Sports and Yoga Sciences</h2>
                </div>
                <div class="vision">
                    <p>Along with studies, for the physical development of the students, sports and physical exercise, education is also given. Our player students are given sports facilities as far as possible by our college authorities.</p>
                </div>
                <div class="row mb-30">
                    <div class="row">
                        <div class="col-md-12">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Outdoor Sports Facilities</button>
                                    <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Major Facilities</button>
                                    <button class="nav-link" id="nav-Faculties-tab" data-bs-toggle="tab" data-bs-target="#nav-Faculties" type="button" role="tab" aria-controls="nav-Faculties" aria-selected="false">Faculties</button>
                                </div>
                            </nav>
                            <div class="tab-content " id="nav-tabContent">
                                <div style=" border: 1px solid #e41f05;  background: #f8f9fa; padding: 22px;" class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                    <ul>
                                        <li><i class="fa fa-hand-o-right text-danger" aria-hidden="true"></i> Cricket </li>
                                        <li><i class="fa fa-hand-o-right text-danger" aria-hidden="true"></i> Volley ball </li>
                                        <li><i class="fa fa-hand-o-right text-danger" aria-hidden="true"></i> Basket Ball </li>
                                        <li><i class="fa fa-hand-o-right text-danger" aria-hidden="true"></i> Hand Ball </li>
                                        <li><i class="fa fa-hand-o-right text-danger" aria-hidden="true"></i> Badminton </li>
                                        <li><i class="fa fa-hand-o-right text-danger" aria-hidden="true"></i> Kho-Kho </li>
                                        <li><i class="fa fa-hand-o-right text-danger" aria-hidden="true"></i> Kabaddi and More… </li>

                                    </ul>
                                </div>
                                <div style=" border: 1px solid #e41f05;  background: #f8f9fa; padding: 22px;" class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                                    <li><i class="fa fa-hand-o-right text-danger" aria-hidden="true"></i> Table Tennis </li>
                                    <li><i class="fa fa-hand-o-right text-danger" aria-hidden="true"></i> Chess </li>
                                    <li><i class="fa fa-hand-o-right text-danger" aria-hidden="true"></i> Carrom and more.. </li>


                                </div>
                                <div style=" border: 1px solid #e41f05;  background: #f8f9fa; padding: 22px;" class="tab-pane fade" id="nav-Faculties" role="tabpanel" aria-labelledby="nav-profile-tab">
                                    <li><i class="fa fa-hand-o-right text-danger" aria-hidden="true"></i> DLS Cricket academy : Professional cricket coaching and training by Ranji Player Mr. Santosh Sahu and international cricketer Mr. Rajesh Chouhan.</li>
                                    <li><i class="fa fa-hand-o-right text-danger" aria-hidden="true"></i> DLS Fitness Center : Aerobics Yoga and body building training by Professional experts.</li>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- Courses Details End -->
    </section>


    <section>
        <div class="container mt-5">
            <div class="col-md-12">
                <?php require_once 'partials/gallery-item.php' ?>
            </div>
        </div>
    </section>

    <?php require_once 'footer.php' ?>