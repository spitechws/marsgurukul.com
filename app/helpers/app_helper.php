<?php

function siteBreadcrumb($page_title)
{
    echo '<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
   <div class="breadcrumbs-inner">
       <div class="container">
           <div class="row">
               <div class="col-md-12 text-center">
                   <h1 class="page-title">' . $page_title . '</h1>
                   <ul>
                       <li>
                           <a class="active" href="' . base_url() . '">Home</a>
                       </li>
                       <li>' . $page_title . '</li>
                   </ul>
               </div>
           </div>
       </div>
   </div>
</div>';
}


function get_google_map()
{
    echo '<iframe src="' . config_item('google_map') . '" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>';
}

function get_school_affilcation()
{
    $html = '<span class="config-affilation">' . config_item('affilation_no') . '</span>';
    echo $html;
}

function get_school_code()
{
    $html = '<span class="config-school-code">' . config_item('school_code') . '</span>';
    echo $html;
}

function site_developed_by()
{
    $link = '<a class="copyright" href="' . config_item('developed_by_url') . '" target="_blank">' . config_item('developed_by') . '</a>';
    echo $link;
}

function site_logo()
{
    $img_name = 'site_settings/' . config_item('site_logo');
    $attribute = array(
        "height" => config_item('logo_height'),
        "width" => config_item('logo_width'),
        "alt" => config_item('site_logo'),
        "class" => "site-logo"
    );
    echo showImage($img_name, $attribute);
}

function site_favicon()
{
    $img_src = config_item('media_url') . 'site_settings/' . config_item('site_favicon');
    $html = '<link rel="icon" href="' . $img_src . '" sizes="16x16 32x32" type="image/png">';
    echo $html;
}

function pdfCategory($category)
{
    $academic_calendar = [
        'academic_calendar' => 'Academic Calendar'
    ];
    $naac = [
        "naac_certificate" => "NAAC Certificate",
        "self_study_report" => "Self Study Report",
        "iiqa" => "Institutional Information for Quality Assessment(IIQA)",
        "annual_uality_assurance_reports" => "Annual Quality Assurance Reports",
    ];
    $iqac = [
        "aqar_link" => "AQAR Link",
        'student_satisfaction_survey' => "Student Satisfaction Survey",
        "programme_outcome_and_course_outcome" => "Programme Outcome and Course Outcome",
        "procedure_and_policies" => "Procedure and Policies",
        "best-practices" => "Best Practices",
        "distinctiveness" => "Distinctiveness",
        "feedback" => "Feedback",
        "audit " => "Audit ",
        "facilities_for_divyangjan" => "Facilities for Divyangjan",
        "annual_reports" => "Annual Reports",
        "women_cell" => "Women Cell",
        "policies" => "Policies",
        'iqac_composition' => 'IQAC Composition',
        'library'=>'Library',
        'miscellaneous'=>'Miscellaneous',
    ];
    $merit_list = [
        'merit_list' => 'Merit List PDFs'
    ];
    $data = [
        'academic_calendar' => $academic_calendar,
        'naac' => $naac,
        'iqac' => $iqac,
        'merit_list' => $merit_list,
    ];
    return $data[$category];
}