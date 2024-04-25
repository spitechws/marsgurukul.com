<script>
    fetch('popup.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('popup-container').innerHTML = data;
            // Add the JavaScript logic for the popup card here
            var popupCard = document.getElementById('popup-card');
            var closeBtn = document.getElementById('close-btn');

            closeBtn.addEventListener('click', function() {
                popupCard.style.display = 'none';
            });

            // You can add additional logic to show the popup only once
            // For example, using cookies or local storage
        });
</script>