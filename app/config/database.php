<?php

defined('BASEPATH') or exit('No direct script access allowed');

$active_group = 'default';
$query_builder = true;
$db['default'] = array(
    'hostname' => APP_DB_HOST,
    'username' => APP_DB_USER,
    'password' => APP_DB_PASS,
    'database' => APP_DB_NAME,
    'dbport' => APP_DB_PORT,
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'dsn' => '',
    'pconnect' => false,
    'db_debug' => true,
    'cache_on' => false,
    'cachedir' => '',
    'char_set' => 'utf8',
    'dbcollat' => 'utf8_general_ci',
    'swap_pre' => '',
    'encrypt' => false,
    'compress' => false,
    'stricton' => false,
    'failover' => [],
    'save_queries' => true
);
