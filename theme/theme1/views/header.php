<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Welcome To Gurukul International School | Janjgir, Chhattisgarh, India</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php metaTags($cms) ?>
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
    <link rel="stylesheet" type="text/css" href="<?php echo siteAsset('engine1/style.css') ?>" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <meta name="robots" content="index,follow">
    <?php 
    $site_favicon = config_item('site_favicon');
    if (!empty($site_favicon)) {
        $favicon_url = mediaUrl($site_favicon, 'site_settings');
        echo '<link rel="icon" href="' . $favicon_url . '" type="image/x-icon">';
    } else {
        echo '<link rel="icon" href="' . siteAsset('img/gis.jpg') . '" type="image/x-icon">';
    }
    ?>
    <meta name="description" content="Gurukul International School in Janjgir provides exceptional education with a focus on academics, extracurricular activities, and overall development. Nurturing young minds with experienced faculty, modern facilities, and a supportive learning environment.">
    <meta name="keywords" content="Gurukul International School Janjgir, best school in Janjgir, top education in Janjgir, CBSE school Janjgir, quality education Janjgir, extracurricular activities Janjgir, modern learning facilities Janjgir, supportive learning environment, school in Chhattisgarh, Gurukul School Chhattisgarh, CBSE affiliated school Janjgir, holistic development, school with experienced faculty, character building, personality development, creative activities, student-focused education, child-centric learning, best academics in Janjgir, value-based education, skill development Janjgir, technology-enabled classrooms, safe learning environment, well-equipped labs, sports activities, cultural events, arts and crafts, modern infrastructure, experienced teachers, parental involvement, student counseling, academic support, continuous evaluation, smart classes, digital learning, environmental awareness, project-based learning, interactive teaching, affordable school fees, student engagement, teamwork encouragement, leadership development, educational trips, science and technology, library facilities, language proficiency, communication skills, science lab, computer lab, playground, physical education, music and dance, art education, homework assistance, competitive exam preparation, career guidance, innovation in education, 21st-century skills, child development, student well-being, mental health support, supportive administration, school excellence, parent-teacher meetings, regular assessments, student achievements, scholarships, top-ranking school, Janjgir education hub, inclusive education, personalized attention, Gurukul community, environmental initiatives, academic success, supportive learning culture, stress-free learning, discipline and values, extracurricular excellence, Gurukul International School admissions, international school standards, co-educational school, innovation projects, STEM education, language classes, public speaking, confidence building, environmental conservation, school clubs, house activities, community service, life skills, healthy environment, modern amenities, child safety, school events, annual functions, inter-school competitions, student participation, self-esteem building, creativity promotion, curiosity-driven learning, language lab, primary education, secondary education, higher secondary education, digital literacy, school leadership, faculty development, progressive learning, Gurukul values, ethical values, social responsibility, tradition and modernity, learning through play, peer learning, emotional support, proactive learning, value education, holistic student growth, happy schooling, admission process, admissions open, Janjgir schools, experienced faculty, individual support, academic discipline, co-curricular activities, life at Gurukul, premier education, school with sports facilities, role-based learning, quality infrastructure, inspiring future leaders, early childhood education, innovative teaching methods, after-school activities, student-friendly environment, overall development, best education Chhattisgarh, engaging lessons, hands-on learning, holistic approach, and Gurukul mission.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Welcome To Gurukul International School | Janjgir, Chhattisgarh">
    <meta property="og:description" content="Gurukul International School in Janjgir offers comprehensive education focused on academic excellence, personality development, and extracurricular activities. We provide a nurturing environment where students are encouraged to grow into confident and responsible individuals.">
    <?php 
    $site_logo = config_item('site_logo');
    if (!empty($site_logo)) {
        $logo_url = mediaUrl($site_logo, 'site_settings');
        // mediaUrl already returns full URL, but if it's relative, add base_url
        if (strpos($logo_url, 'http') !== 0) {
            $logo_url = base_url() . $logo_url;
        }
        echo '<meta property="og:image" content="' . $logo_url . '">';
    } else {
        echo '<meta property="og:image" content="https://marsgurukul.com/theme/theme1/assets/img/gis.jpg">';
    }
    ?>
    <meta property="og:url" content="https://www.marsgurukul.com/">
    <meta property="og:site_name" content="Gurukul International School">
    <meta name="twitter:title" content="Gurukul International School - Quality Education in Janjgir">
    <meta name="twitter:description" content="Gurukul International School in Janjgir provides quality education with a strong focus on academics, extracurricular activities, and student development. Join us for a well-rounded learning experience.">
    <meta name="twitter:image" content="https://www.marsgurukul.com/assets/img/site.jpg">
    <meta name="twitter:site" content="@gurukulinternational">
    <meta name="twitter:creator" content="@gurukulinternational">
    <meta name="facebook-domain-verification" content="">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>

<!-- Social Sidebar -->
<div class="gis-social-sidebar">
    <a target="_blank" href="<?php echo config_item('facebook') ?>" class="gis-social-item" title="Facebook">
        <i class="fa fa-facebook-f"></i>
        <span class="gis-social-label">Facebook</span>
    </a>
    <a target="_blank" href="https://api.whatsapp.com/send?phone=%208184071000&text=Hello,%20I%20have%20a%20question%20about" class="gis-social-item" title="WhatsApp">
        <i class="fa fa-whatsapp"></i>
        <span class="gis-social-label">WhatsApp</span>
    </a>
    <a target="_blank" href="https://www.instagram.com/gurukul_international_school/" class="gis-social-item" title="Instagram">
        <i class="fa-brands fa-instagram"></i>
        <span class="gis-social-label">Instagram</span>
    </a>
    <a target="_blank" href="<?php echo config_item('youtube'); ?>" class="gis-social-item" title="YouTube">
        <i class="fa fa-youtube"></i>
        <span class="gis-social-label">YouTube</span>
    </a>
</div>
<style>
.gis-social-sidebar {
    position: fixed;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
    z-index: 1000;
    display: flex;
    flex-direction: column;
    gap: 6px;
    padding: 12px 0 12px 12px;
}
.gis-social-item {
    position: relative;
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #05264E;
    color: #fff;
    font-size: 18px;
    text-decoration: none;
    border-radius: 12px 0 0 12px;
    transition: all 0.3s ease;
    box-shadow: -3px 3px 12px rgba(5,38,78,0.2);
}
.gis-social-item::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, #E4C01F, #f0d040);
    opacity: 0;
    transition: opacity 0.3s ease;
    border-radius: 12px 0 0 12px;
}
.gis-social-item:hover::before {
    opacity: 1;
}
.gis-social-item:hover {
    box-shadow: -5px 5px 20px rgba(5,38,78,0.3);
    transform: translateX(-4px);
}
.gis-social-item:hover i {
    color: #05264E;
}
.gis-social-item i {
    position: relative;
    z-index: 2;
    transition: color 0.3s ease;
}
.gis-social-label {
    position: absolute;
    right: calc(100% + 10px);
    top: 50%;
    transform: translateY(-50%) translateX(8px);
    background: #05264E;
    color: #fff;
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: -3px 3px 12px rgba(5,38,78,0.2);
}
.gis-social-label::after {
    content: '';
    position: absolute;
    right: -5px;
    top: 50%;
    transform: translateY(-50%);
    width: 0;
    height: 0;
    border-top: 5px solid transparent;
    border-bottom: 5px solid transparent;
    border-left: 5px solid #05264E;
}
.gis-social-item:hover .gis-social-label {
    opacity: 1;
    transform: translateY(-50%) translateX(0);
}
@media (max-width: 768px) {
    .gis-social-sidebar {
        padding: 8px 0 8px 8px;
        gap: 4px;
    }
    .gis-social-item {
        width: 38px;
        height: 38px;
        font-size: 15px;
        border-radius: 8px 0 0 8px;
    }
    .gis-social-label {
        font-size: 11px;
        padding: 5px 10px;
    }
}
</style>




</div>

<body class="body__wrapper">