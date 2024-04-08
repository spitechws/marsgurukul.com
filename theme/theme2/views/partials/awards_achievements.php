<div class="rs-courses-details pt-5 pb-70">
    <div class="container">
        <div class="abt-title text-center">
            <h2>Awards & Achievements</h2>
        </div>
        <div class="row mb-30">
            <div class="row">
                <div class="col-md-12">
                    <div class="course-des-tabs text-center">
                        <div class="tab-btm">
                            <!-- Nav tabs -->
                            <div class="tabs-wrapper">
                                <ul class="nav classic-tabs tabs-cyan" role="tablist" style="    justify-content: space-between;">
                                    <li class="nav-item">
                                        <a class="nav-link waves-light active" data-bs-toggle="tab" href="#top_faculties" role="tab">Top Faculties</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link waves-light" data-bs-toggle="tab" href="#awards" role="tab">Awards & Achievements</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link waves-light" data-bs-toggle="tab" href="#success_stories" role="tab">Success Stories</a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                        <!-- Tab panels -->
                        <div class="tab-content card">
                            <!--Panel 1-->
                            <div class="tab-pane fade in active show" id="top_faculties" role="tabpanel">
                                <!-- Team Start -->
                                <div id="rs-team" class="rs-team sec-color sec-spacer" style="padding: 0px;">
                                    <div class="container">
                                        <?php
                                        if (!empty($aFaculty) && is_array($aFaculty)) {
                                            $item_count = count($aFaculty);
                                        ?>
                                            <div class="rs-carousel1 owl-carousel" data-loop="false" data-items="<?php echo $item_count; ?>" data-margin="30" data-autoplay="false" data-autoplay-timeout="5000" data-smart-speed="1200" data-dots="true" data-nav="true" data-nav-speed="false" data-mobile-device="1" data-mobile-device-nav="true" data-mobile-device-dots="true" data-ipad-device="2" data-ipad-device-nav="true" data-ipad-device-dots="true" data-md-device="3" data-md-device-nav="true" data-md-device-dots="true">
                                                <?php
                                                foreach ($aFaculty as $row) {
                                                ?>
                                                    <div class="team-item">
                                                        <div class="team-img">
                                                            <?php showImage($row->image); ?>
                                                            <div class="normal-text">
                                                                <p class="team-name"><?php echo $row->title ?></p>
                                                                <span class="subtitle"><?php echo $row->short_content ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="team-content">
                                                            <div class="overly-border"></div>
                                                            <div class="display-table">
                                                                <div class="display-table-cell">
                                                                    <p class="team-name"><span style="color:white;"><?php echo $row->title ?></span></p>
                                                                    <span class="team-title"><?php echo $row->short_content ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php
                                                } ?>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                                <!-- Team End -->

                            </div>
                            <!--/.Panel 1-->
                            <!--Panel 2-->
                            <div class="tab-pane fade" id="awards" role="tabpanel">
                                <!-- Events Start -->
                                <div id="rs-events" class="rs-events sec-spacer p-0">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <?php
                                                if (!empty($aAward) && is_array($aAward)) {
                                                    $item_count = count($aAward);
                                                ?>
                                                    <div class="rs-carousel2 owl-carousel" data-loop="false" data-items="<?php echo  $item_count; ?>" data-margin="30" data-autoplay="false" data-autoplay-timeout="5000" data-smart-speed="1200" data-dots="true" data-nav="true" data-nav-speed="false" data-mobile-device="1" data-mobile-device-nav="true" data-mobile-device-dots="true" data-ipad-device="2" data-ipad-device-nav="true" data-ipad-device-dots="true" data-md-device="3" data-md-device-nav="true" data-md-device-dots="true">
                                                        <?php
                                                        foreach ($aAward as $row) {
                                                        ?>
                                                            <div class="event-item">
                                                                <div class="event-img">
                                                                    <?php showImage($row->image) ?>
                                                                    <a class="image-link" href="#" title="<?php echo $row->title; ?>">
                                                                    </a>
                                                                </div>
                                                                <div class="events-details sec-color">

                                                                    <b class="event-title">
                                                                        <p><?php echo strtoupper($row->title); ?></p>
                                                                    </b>

                                                                </div>
                                                            </div>


                                                        <?php } ?>
                                                    </div>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Events End -->
                            </div>
                            <!--/.Panel 2-->

                            <!--Panel 3-->
                            <div class="tab-pane fade" id="success_stories" role="tabpanel">
                                <div id="rs-story" class="rs-events sec-spacer p-0">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="rs-carousel3 owl-carousel" data-loop="true" data-items="3" data-margin="30" data-autoplay="false" data-autoplay-timeout="5000" data-smart-speed="1200" data-dots="true" data-nav="true" data-nav-speed="false" data-mobile-device="1" data-mobile-device-nav="true" data-mobile-device-dots="true" data-ipad-device="2" data-ipad-device-nav="true" data-ipad-device-dots="true" data-md-device="3" data-md-device-nav="true" data-md-device-dots="true">
                                                    <?php
                                                    if (!empty($aSuccessStory) && is_array($aSuccessStory)) {
                                                        foreach ($aSuccessStory as $row) {
                                                    ?>
                                                            <div class="event-item">
                                                                <div class="event-img">
                                                                    <?php showImage($row->image) ?>
                                                                    <a class="image-link" href="#" title="<?php echo $row->title ?>">

                                                                    </a>
                                                                </div>
                                                                <div class="events-details sec-color">
                                                                    <p class="event-title" style="text-align: justify;"><?php echo $row->title ?></p>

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
                            <!--/.Panel 3-->


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>