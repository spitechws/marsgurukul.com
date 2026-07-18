<?php
$popup_active = config_item('popup_active');
$popup_image = config_item('popup_image');
if ($popup_active == '1') {
    $popup_src = !empty($popup_image) ? mediaUrl($popup_image, 'site_settings') : siteAsset('popup.png');
?>
<!-- popup start -->
<div id="popup-card">
    <div id="popup-content">
        <img src="<?php echo $popup_src; ?>" style="width: 500px;" alt="Popup Image">
        <div id="close-btn">
            <b id="close">Close</b>
        </div>
        <div class="btn btn-danger">
            <a class="text-white" href="<?php echo base_url('online-admission') ?>">Apply Now</a>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var closeBtn = document.getElementById('close-btn');
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                var popupCard = document.getElementById('popup-card');
                if (popupCard) {
                    popupCard.style.display = 'none';
                }
            });
        }
    });
</script>
<!-- popup close -->
<?php } ?>
