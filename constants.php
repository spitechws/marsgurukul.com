<?php

require_once 'modules.php';


//User Roles
const USER_ROLE_SUPERADMIN = 1;
const USER_ROLE_ADMIN = 2;
const USER_ROLE_OPERATOR = 3;
const USER_ROLES = [
    USER_ROLE_SUPERADMIN => 'SuperAdmin',
    USER_ROLE_ADMIN => 'Admin',
    USER_ROLE_OPERATOR => 'Operator',
];

const STATUS_ARRAY = [
    0 => 'Inactive',
    1 => 'Active'
];

const YESNO_ARRAY = [
    1 => 'Yes',
    0 => 'No'
];

const CATEGORY_MASTER = [
    CATEGORY_POST => 'Post'
];

const FILE_FORMAT = 'jpg|jpeg|png|gif|bmp|pdf|docx|doc';
const DEFAULT_MEDIA_DIR = 'content';

const GALLERY_CATEGORY = [
    "gallary" => 'Gallery',
];

const RESETABLE_TABLES = [
    "content",
    "career",
    "download",
    "enquiry",
    "gallery",
    "facility",
    "job_application",
    "subscriber",
    "post_category",
    "post",
    "page_component",
    "topper",
    "testimonial",
    "user_permission"
];

const BUTTON_DELETE = 'Delete';
const BUTTON_EDIT = 'Edit';
const BUTTON_SAVE = 'Save';
const BUTTON_CANCEL = 'Cancel';
const BUTTON_CLOSE = 'Close';
const CONTROL_LABEL = 'col-md-3 control-label';
const SERVICE_UNAVAILABLE = 'HTTP/1.1 503 Service Unavailable.';
const STATUS = 'status';
const IS_ERROR = 'is_error';

const APP_SETTINGS = [
    'certified_teachers' => 'Certified Teachers Counter',
    'acres_campus' => 'Acres Campus Counter',
    'satisfied_parents' => 'Satisfied Parents Counter',
    'facebook_posts_iframe' => 'Facebook Posts iframe',
    'site_name' => 'Site Name',
    'site_contact' => 'Contact Number',
    'site_email' => 'Email Id',
    'site_address' => 'Address',
    'syllabus_link' => 'Syllabus Link',
    'results_link' => 'Results Link',
    'facebook' => 'Facebook',
    'youtube' => 'Youtube',
    'popup_active' => 'Popup Active (1=Yes, 0=No)',
];

const UPLOAD_SINGLE_PDF = [
    'fees_structure' => 'Fees Structure (.pdf)',
    'prospectus' => 'Prospectus (.pdf)',
    'mess_fees' => 'Mess fees (.pdf)',
    'academic_calendar' => 'Academic Calendar',
    'cbsc_mandatory_disclosure' => ' CBSE Mandatory Disclosure',
];

const CONSTACT_DESIGNATION_LIST = [
    'president' => 'President',
    'vice_president' => 'Vice President',
    'principal' => 'Principal',
    'administrator' => 'Administrator',
    'secretary' => 'Secretary',
    'tresurer' => 'Tresurer',
    'director' => 'Director',
    'academic_incharge' => 'Academic Incharge',
    'wing_incharge' => 'Wing Incharge',
    'hod' => 'HOD',
    'teacher' => 'Teacher',
];

const STAFF_SECTION_LIST = [
    'academic' => 'Academic',
    'administration' => 'Administration',
];

const DEPARTMENT_LIST = [
    'hindi' => 'HINDI',
    'english' => 'ENGLISH',
    'mathematics' => 'MATHEMATICS',
    'sanskrit' => 'SANSKRIT',
    'science' => 'SCIENCE',
    'social_science' => 'SOCIAL SCIENCE',
    'computer_science' => 'COMPUTER SCIENCE',
    'sports' => 'SPORTS',
    'healt_wellness' => 'HEALTH WELLNESS',
    'library' => 'LIBRARY',
    'commerce' => 'COMMERCE',
    'exam_department' => 'EXAM DEPARTMENT',
    'academic_checkpoint_incharges' => 'ACADEMIC CHECKPOINT INCHARGES',
    'performing_arts' => 'PERFORMING ARTS',
    'pre_primary_tearcher' => 'PRE-PRIMARY TEACHER',
    'coordinator' => 'COORDINATOR',
    'club_activity' => 'CLUB ACTIVITY',
];

const CONSTACT_TITLE = [
    'Mr' => 'Mr',
    'Mrs' => 'Mrs',
    'Ms' => 'Ms',
];


//used for superadmin > category master
const CATEGORY_DESIGNATION = 'designation';
const CATEGORY_DEPARTMENT = 'department';
const CATEGORY_POST = 'post';
const CATEGORY_SUBJECT = 'subject';
