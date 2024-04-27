<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Welcome To Gurukul International School</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.ico">
    <!-- Place favicon.ico in the root directory -->

    <?php metaTags($cms) ?>

    <!-- CSS here -->
    <?php
    $css = [
        'css/bootstrap.min.css',
        'css/animate.min.css',
        'css/aos.min.css',
        "css/magnific-popup.css",
        "css/icofont.min.css",
        "css/slick.css",
        "css/custom.css",
        "css/swiper-bundle.min.css",
        "css/style.css",
        "css/owl.carousel.css",
        "css/owl.theme.green.css"
    ];
    foreach ($css as $link) {
    ?>
        <link rel="stylesheet" href="<?php echo siteAsset($link) ?>">
    <?php
    }
    ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" />
    <script src="https://kit.fontawesome.com/dd6927e325.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
    <script>
        AOS.init({
            duration: 900,
        });
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?php echo siteAsset('engine1/style.css') ?>" />
    <script type="text/javascript" src="<?php echo siteAsset('engine1/jquery.js') ?>"></script>

</head>
<!-- The social media icon bar -->
<div class="icon-bar" style="z-index:100;">
    <a target="_blank" href="<?php echo config_item('facebook') ?>" class="facebook"><i class="fa fa-facebook"></i></a>
    <a target="_blank" href="https://api.whatsapp.com/send?phone=%208184071000&text=Hello,%20I%20have%20a%20question%20about" class="whatsapp"><i class="fa fa-whatsapp"></i></a>
    <a target="_blank" href="<?php echo config_item('instragram'); ?>" class="instagram"><i class="fa-brands fa-instagram"></i></a>

    <a target="_blank" href="<?php echo config_item('youtube'); ?>" class="youtube"><i class="fa fa-youtube"></i></a>
</div>
<style>
    /* Fixed/sticky icon bar (vertically aligned 50% from the top of the screen) */
    .icon-bar {
        position: fixed;
        top: 50%;
        -webkit-transform: translateY(-50%);
        -ms-transform: translateY(-50%);
        transform: translateY(-50%);
    }

    /* Style the icon bar links */
    .icon-bar a {
        display: block;
        text-align: center;
        padding: 16px;
        transition: all 0.3s ease;
        color: white;
        font-size: 20px;
    }

    /* Style the social media icons with color, if you want */
    .icon-bar a:hover {
        background-color: #000;
    }

    .facebook {
        background: #3B5998;
        color: white;
    }

    .whatsapp {
        background: #25D366;
        color: white;
    }

    .instagram {
        background: #C13584;
        color: white;
    }


    .youtube {
        background: #bb0000;
        color: white;
    }
</style>

<body class="body__wrapper">