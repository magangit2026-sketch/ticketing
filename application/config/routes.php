<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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
$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = 'auth';
$route['login_action'] = 'auth/login_action';
$route['logout'] = 'auth/logout';

$route['dashboard'] = 'dashboard';

$route['request'] = 'request_service';
$route['request/create'] = 'request_service/create';
$route['request/store'] = 'request_service/store';
$route['request/history'] = 'request_service/history';
$route['request/detail/(:num)'] = 'request_service/detail/$1';
$route['request/edit_status/(:num)'] = 'request_service/edit_status/$1';
$route['request/update_status/(:num)'] = 'request_service/update_status/$1';

$route['approval'] = 'approval';
$route['approval_history'] = 'approval_history';


$route['kategori'] = 'kategori';
$route['kategori/create'] = 'kategori/create';
$route['kategori/store'] = 'kategori/store';
$route['kategori/edit/(:num)'] = 'kategori/edit/$1';
$route['kategori/update/(:num)'] = 'kategori/update/$1';
$route['kategori/delete/(:num)'] = 'kategori/delete/$1';