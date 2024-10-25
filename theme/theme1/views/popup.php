<script>
    fetch('popup.php')
        .then(response => response.text())
        .then(data => {
            var closeBtn = document.getElementById('close-btn');
            // document.getElementById('close-btn').style.color = "red";
            closeBtn.addEventListener('click', function() {
                var popupCard = document.getElementById('popup-card');
                popupCard.style.display = 'none';


            });
            // You can add additional logic to show the popup only once
            // For example, using cookies or local storage
        });
</script>