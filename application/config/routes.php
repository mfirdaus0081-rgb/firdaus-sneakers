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
$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Public routes
$route['produk'] = 'products/index';
$route['produk/(:any)'] = 'products/detail/$1';
$route['tentang-kami'] = 'about/index';

$route['keranjang'] = 'cart/index';
$route['keranjang/tambah'] = 'cart/add';
$route['keranjang/update'] = 'cart/update';
$route['keranjang/hapus'] = 'cart/remove';
$route['keranjang/checkout'] = 'cart/checkout';

// Admin routes
$route['admin'] = 'admin/dashboard/index';
$route['admin/login'] = 'admin/auth/login';
$route['admin/logout'] = 'admin/auth/logout';

$route['admin/kategori'] = 'admin/categories/index';
$route['admin/kategori/tambah'] = 'admin/categories/create';
$route['admin/kategori/edit/(:num)'] = 'admin/categories/edit/$1';
$route['admin/kategori/hapus/(:num)'] = 'admin/categories/delete/$1';

$route['admin/produk'] = 'admin/products/index';
$route['admin/produk/tambah'] = 'admin/products/create';
$route['admin/produk/edit/(:num)'] = 'admin/products/edit/$1';
$route['admin/produk/hapus/(:num)'] = 'admin/products/delete/$1';

$route['admin/pengaturan'] = 'admin/settings/index';
