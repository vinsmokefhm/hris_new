<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'login';
$route['404_override'] = 'Err_/index';
$route['translate_uri_dashes'] = FALSE;

$route['logout'] = "logout/index";

$route['Dashboard'] = "Dashboard/index";

$route['menu_header'] = "s_admin/menu_header";
$route['save_menu_header'] = "s_admin/menu_header/simpan";
$route['update_menu_header/(:any)'] = "s_admin/menu_header/update/$1";
$route['delete_menu_header/(:any)'] = "s_admin/menu_header/delete/$1";

$route['menu_parent'] = "s_admin/menu_parent";
$route['save_menu_parent'] = "s_admin/menu_parent/simpan";
$route['update_menu_parent/(:any)'] = "s_admin/menu_parent/update/$1";
$route['delete_menu_parent/(:any)'] = "s_admin/menu_parent/delete/$1";

$route['get_parent'] = "s_admin/menu_parent/get_parent_by_header";


$route['menu_func'] = "s_admin/menu_func/index";
// $route['add_menu_func'] = "s_admin/menu_func/tambah_data";
$route['save_func'] = "s_admin/menu_func/simpan_func";
$route['edit_func/(:any)'] = "s_admin/menu_func/edit_func/$1";
$route['update_func'] = "s_admin/menu_func/update_func";
$route['delete_func'] = "s_admin/menu_func/delete_func";

$route['users'] = "s_admin/data_user/index";
$route['edit_user/(:any)'] = "s_admin/data_user/edit/$1";