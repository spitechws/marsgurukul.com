<?php require_once 'header.php' ?>
<?php require_once 'menu.php' ?>

<div class="error-page-area sec-spacer">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 error-page-message">
                <div class="error-page">
                    <h1>404</h1>
                    <p><?php echo $message; ?></p>
                    <div class="home-page">
                        <a href="<?php echo $site_url; ?>">Go to Home Page</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'footer.php' ?>