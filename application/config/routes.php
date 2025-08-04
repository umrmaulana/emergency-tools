<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['dashboard'] = 'dashboard/index';
$route['dashboard/chart-data'] = 'dashboard/get_chart_data';

// Module routes
$route['location'] = 'location/index';
$route['report'] = 'report/index';
// Equipment types management (formerly master equipment types)
$route['equipments'] = 'equipments/index';
$route['equipments/save'] = 'equipments/save';
$route['equipments/delete/(:num)'] = 'equipments/delete/$1';
$route['equipments/get/(:num)'] = 'equipments/get/$1';
// Master Equipment (individual equipment items)
$route['master-equipment'] = 'master_equipment/index';
$route['master-equipment/save'] = 'master_equipment/save';
$route['master-equipment/delete/(:num)'] = 'master_equipment/delete/$1';
$route['master-equipment/get/(:num)'] = 'master_equipment/get_equipment/$1';
$route['master-equipment/get-by-code/(:any)'] = 'master_equipment/get_by_code/$1';
$route['master-equipment/generate-code'] = 'master_equipment/generate_code';
$route['master-equipment/generate-qrcode'] = 'master_equipment/generate_qrcode';
$route['master-equipment/generate-qrcode-image'] = 'master_equipment/generate_qrcode_image';
$route['master-equipment/download-qrcode/(:any)'] = 'master_equipment/download_qrcode/$1';
$route['master-equipment/validate-qrcode'] = 'master_equipment/validate_qrcode';
$route['master-checksheet'] = 'master_checksheet/index';
$route['master-checksheet/save'] = 'master_checksheet/save';
$route['master-checksheet/delete/(:num)'] = 'master_checksheet/delete/$1';
$route['master-checksheet/get/(:num)'] = 'master_checksheet/get/$1';
$route['master-checksheet/get-equipment-by-code/(:any)'] = 'master_checksheet/get_equipment_by_code/$1';
$route['settings'] = 'settings/index';
$route['user-management'] = 'user_management/index';
$route['user-management/save'] = 'user_management/save_user';
$route['user-management/delete/(:num)'] = 'user_management/delete_user/$1';

$route['default_controller'] = 'auth/login';
// $route['default_controller'] = 'welcome';
