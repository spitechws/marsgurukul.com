<!-- Announcement Start -->
<div id="rs-products" class="rs-products sec-spacer sec-color pt-5">
    <div class="container">
        <div class="sec-title mb-50 text-center">
            <h2>Announcement</h2>
        </div>
        <div class="rs-carousel5 owl-carousel" data-loop="false" data-items="4" data-margin="30" data-autoplay="false" data-autoplay-timeout="5000" data-smart-speed="1200" data-dots="true" data-nav="true" data-nav-speed="false" data-mobile-device="1" data-mobile-device-nav="true" data-mobile-device-dots="true" data-ipad-device="2" data-ipad-device-nav="true" data-ipad-device-dots="true" data-md-device="2" data-md-device-nav="true" data-md-device-dots="true">
            <?php
            if (!empty($aAnnouncement) && is_array($aAnnouncement)) {
                foreach ($aAnnouncement as $row) {
            ?>
                    <div class="product-item">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title text-danger"><?php echo configDate($row->title); ?></h5>
                                <p class="card-text"><?php echo $row->short_content; ?></p>
                            </div>
                        </div>
                    </div>
            <?php
                }
            }
            ?>
        </div>

    </div>
</div>