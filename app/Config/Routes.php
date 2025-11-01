<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */
////////////////////////////////////////////////////////Admin Routes//////////////////////////////////////
$routes->get('/Triovista/login', 'AdminControllers\AdminController::Adminlogin');//login views
$routes->post('/Triovista/authlogin', 'AdminControllers\AuthController::login');//login logic
$routes->get('/Triovista/dashboard/logout', 'AdminControllers\AuthController::logout');//logout logic that redirects to login views
$routes->get('/Triovista/dashboard', 'AdminControllers\AdminController::Admindashboard');
$routes->get('/Triovista/units/create', 'AdminControllers\AdminController::create_units');// units views
$routes->post('/Triovista/units/add', 'AdminControllers\AdminController::add_units');//add units
$routes->post('/Triovista/units/update', 'AdminControllers\AdminController::update_unit');
$routes->get('/Triovista/units/delete/(:segment)', 'AdminControllers\AdminController::delete_unit/$1');
$routes->get('/Triovista/units/edit/(:any)', 'AdminControllers\AdminController::edit_unit/$1');// views
$routes->get('/Triovista/inquiries/delete/(:num)', 'AdminControllers\AdminController::delete_inquiries/$1');// delete 
$routes->post('/Triovista/inquiries/mark-as-read/(:num)', 'AdminControllers\AdminController::markAsRead/$1');
$routes->post('Triovista/appointments/update-status', 'AdminControllers\AdminController::updatestatus');
$routes->post('Triovista/appointments/assign-agent', 'AdminControllers\AdminController::assignagent');
$routes->post('Triovista/appointments/confirm-schedule', 'AdminControllers\AdminController::confirmSchedule');
$routes->get('Triovista/appointments/records', 'AdminControllers\AdminController::records');



$routes->post('/Triovista/users/user-add', 'AdminControllers\AdminController::add_user');//add new admins or agent
$routes->get('/Triovista/users/create', 'AdminControllers\AdminController::create_user');//add new admins or agent


// We get a performance increase by specifying the default
// route since we don't have to scan directories.

///////////////////////////////////////User Routes///////////////////////////////////////////
$routes->get('/', 'UserControllers\Home::policy');
$routes->get('/Triovista/index', 'UserControllers\Home::index');
$routes->get('/Triovista/index/quiz', 'UserControllers\Home::quiz');
$routes->get('/Triovista/units/view/(:segment)', 'UserControllers\Home::view/$1');
$routes->post('/Triovista/units/set/booking', 'UserControllers\Home::book');
$routes->post('/Triovista/index/submit-inquiry', 'UserControllers\Home::submit');

;
/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
