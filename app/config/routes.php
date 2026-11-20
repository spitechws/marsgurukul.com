<?php

defined('BASEPATH') or exit('No direct script access allowed');

$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = false;

$aAdmin = [
    "admin",
    "admin_dashboard",
    "common",
    "superadmin",
    "admin_user",
    "admin_component",
    "admin_cms",
    "admin_gallery",
    "admin_banner",
    'admin_post',
    'admin_current_openings',
];

$aAdmin = array_merge($aAdmin, array_keys(MODULES));

foreach ($aAdmin as $controller) {
    $route["$controller/(:any)"] = "admin/$controller/$1";
    $route["$controller"] = "admin/$controller/index/";
    $route["$controller/(:any)/(:any)"] = "admin/$controller/$1/$2";
    $route["$controller/(:any)/(:any)/(:any)"] = "admin/$controller/$1/$2/$3";
}

$route["home_ajax/(:any)"] = "home/Home_ajax/$1";
$route["home_ajax"] = "home/Home_ajax/index/";

$str_admin = implode("|", array_map(function ($c) { return preg_quote($c, '#') . '(/|$)'; }, $aAdmin));
$route['^(?!' . $str_admin . ').*'] = "home/$0";
