<!-- popup start -->
<div id="popup-card">
    <div id="popup-content">
        <img src="<?php echo siteAsset('popup.png') ?>" style="width: 500px;" alt="Popup Image">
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
