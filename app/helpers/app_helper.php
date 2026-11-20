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
    $logo = config_item('site_logo');
    $width = config_item('logo_width') ?: '200';
    $height = config_item('logo_height') ?: '60';
    $alt = config_item('site_name') ?: 'Logo';

    if (empty($logo)) {
        $img_src = config_item('media_url') . 'default/no-image.jpg';
    } else {
        $img_src = config_item('media_url') . 'site_settings/' . $logo;
        $img_path = config_item('media_path') . '/site_settings/' . $logo;
        if (!file_exists($img_path)) {
            $img_src = config_item('media_url') . 'default/no-image.jpg';
        }
    }
    echo '<img src="' . $img_src . '" height="' . $height . '" width="' . $width . '" alt="' . $alt . '" class="site-logo" />';
}

function site_favicon()
{
    $img_src = config_item('media_url') . 'site_settings/' . config_item('site_favicon');
    $html = '<link rel="icon" href="' . $img_src . '" sizes="16x16 32x32" type="image/png">';
    echo $html;
}

function pdfCategory($category)
{
    $cbseMandatory = [
        'documents_information' => 'Documents & Information',
        'result_academics' => 'Result And Academics'
    ];
    $examination = [
        'exam_time_table' => 'Time Table',
        'syllabus' => 'Syllabus'
    ];
    $assignment = [
        'weekly_study_material' => 'Weekly Study Material',
        'practice_sheet' => 'Practice Sheet',
        'term_i' => 'Term-I',
        'term_ii' => 'Term-II',
    ];
    $classTimeTable = [
        'class_time_table' => 'Class Time Table',
    ];
    $academicCalendar = [
        'academic_calendar' => 'Academic Calendar',
    ];
    $data = [
        'cbse_mandatory' => $cbseMandatory,
        'examination' => $examination,
        'assignment' => $assignment,
        'class_time_table' => $classTimeTable,
        'academic_calendar' => $academicCalendar,
    ];
    return $data[$category];
}

/**
 * Get class list for student zone
 * Returns array of class values and display names
 */
function getClassList()
{
    return [
        'play_group' => 'Play Group',
        'nursery' => 'Nursery',
        'kg1' => 'KG1',
        'kg2' => 'KG2',
        'class_1' => 'Class 1',
        'class_2' => 'Class 2',
        'class_3' => 'Class 3',
        'class_4' => 'Class 4',
        'class_5' => 'Class 5',
        'class_6' => 'Class 6',
        'class_7' => 'Class 7',
        'class_8' => 'Class 8',
        'class_9' => 'Class 9',
        'class_10' => 'Class 10',
        'class_11' => 'Class 11',
        'class_12' => 'Class 12',
    ];
}

/**
 * Get class display name from class value
 */
function getClassName($classValue)
{
    $classes = getClassList();
    return isset($classes[$classValue]) ? $classes[$classValue] : $classValue;
}