<?php

defined('BASEPATH') or exit('No direct script access allowed');

$autoload['packages'] = [];

$autoload['libraries'] = array(
    'database', 'session', 'form_validation',
    'AppSecurity', 'encryption', 'MY_Form_validation'
);

$autoload['drivers'] = [];

$autoload['helper'] = array(
    'url', 'app', 'html', 'db', 'form',
    'ckeditor', 'module', 'language', 'file','common'
);

$autoload['config'] = [];

$autoload['language'] = [];

$autoload['model'] = array('admin/common_model');
