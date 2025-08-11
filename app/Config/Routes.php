<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::register');
$routes->post('/register', 'AuthController::registerPost');

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::loginPost');

$routes->get('/dashboard/admin', 'DashboardController::admin', ['filter' => 'auth']);
$routes->get('/dashboard/employee', 'DashboardController::employee', ['filter' => 'auth']);

$routes->get('/logout', 'AuthController::logout');

// Employee Management Routes (Admin only)



// $routes->get('/employees', 'EmployeeController::index', ['filter' => 'auth']);
// $routes->post('/employees/create', 'EmployeeController::create', ['filter' => 'auth']);
// $routes->post('/employees/update/(:num)', 'EmployeeController::update/$1', ['filter' => 'auth']);
// $routes->get('/employees/delete/(:num)', 'EmployeeController::delete/$1', ['filter' => 'auth']);

// Employee Management Routes
$routes->group('employees', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'EmployeeController::index');               // List all employees
    $routes->post('create', 'EmployeeController::create');        // Create new employee
    $routes->post('update/(:num)', 'EmployeeController::update/$1'); // Update employee
    $routes->get('delete/(:num)', 'EmployeeController::delete/$1');  // Delete employee
});



$routes->group('attendance', function($routes) {
    $routes->get('/', 'AttendanceController::index');
    $routes->get('add', 'AttendanceController::create');
    $routes->post('store', 'AttendanceController::store');
    $routes->get('report', 'AttendanceController::report');
});


$routes->group('leave', function($routes) {
    $routes->get('/', 'LeaveController::index'); // List all leave requests
    $routes->get('request', 'LeaveController::create'); // Leave request form
    $routes->post('store', 'LeaveController::store'); // Save leave request
    $routes->get('approve/(:num)', 'LeaveController::approve/$1'); // Approve leave
    $routes->get('reject/(:num)', 'LeaveController::reject/$1'); // Reject leave
});


$routes->group('payroll', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->get('/', 'PayrollController::index');
    $routes->match(['get','post'], 'create', 'PayrollController::create');
    $routes->get('view/(:num)', 'PayrollController::view/$1');
});

$routes->group('documents', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->get('/', 'DocumentController::index');
    $routes->match(['get','post'], 'upload', 'DocumentController::upload');
    $routes->get('download/(:num)', 'DocumentController::download/$1');
});


// $routes->group('announcements', ['namespace' => 'App\Controllers'], function($routes) {
// $routes->get('/', 'AnnouncementsController::index');
// $routes->match(['get', 'post'], 'announcements/create', 'AnnouncementsController::create');
// $routes->get('announcements/delete/(:num)', 'AnnouncementsController::delete/$1');
// });

// $routes->group('', ['filter' => 'auth'], function($routes) {
//   $routes->get('announcements', 'AnnouncementsController::index');
//     $routes->get('announcements/create', 'AnnouncementsController::create');
//     $routes->post('announcements/store', 'AnnouncementsController::store');
//     $routes->get('announcements/edit/(:num)', 'AnnouncementsController::edit/$1');
//     $routes->post('announcements/update/(:num)', 'AnnouncementsController::update/$1');
//     $routes->get('announcements/delete/(:num)', 'AnnouncementsController::delete/$1');
// });


$routes->get('announcements', 'AnnouncementsController::index');















