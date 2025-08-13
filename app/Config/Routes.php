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


 



// Settings
// Settings routes
$routes->group('settings', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->get('/', 'SettingsController::index');
    $routes->match(['get','post'], 'profile', 'SettingsController::profile');
    $routes->match(['get','post'], 'change-password', 'SettingsController::changePassword');
    $routes->match(['get','post'], 'system', 'SettingsController::system');
});
$routes->get('settings/profile', 'SettingsController::profile');
$routes->post('settings/profile', 'SettingsController::updateProfile');

$routes->get('settings/system', 'SettingsController::system');
$routes->post('settings/system', 'SettingsController::updateSystem');





// $routes->group('empemployee', ['filter' => 'auth'], function($routes) {
//     $routes->get('empattendance', 'AttendanceController::index');
//     $routes->get('empleave', 'AttendanceController::leave');
//     $routes->post('empleave/apply', 'AttendanceController::applyLeave');
// });
// Employee Dashboard Routes
$routes->group('employee', ['filter' => 'auth'], function($routes) {
    // Attendance
    $routes->get('attendance', 'EmpAttendanceController::attendance');
    $routes->post('attendance/save', 'EmpAttendanceController::saveAttendance');

    // Leave
    $routes->get('leave', 'EmpAttendanceController::leave');
    $routes->post('leave/apply', 'EmpAttendanceController::applyLeave');
});


// Tasks & Projects
// Employee - protected with auth filter
// Employee pages (requires auth filter if you use one)
// Employee pages (requires auth filter if you use one)
$routes->group('employee', ['filter' => 'auth'], function($routes) {
    $routes->get('tasks', 'Employee\TaskController::index');
    $routes->get('tasks/create', 'Employee\TaskController::create');
    $routes->post('tasks/store', 'Employee\TaskController::store');
    $routes->get('tasks/edit/(:num)', 'Employee\TaskController::edit/$1');
    $routes->post('tasks/update/(:num)', 'Employee\TaskController::update/$1');
    $routes->get('tasks/delete/(:num)', 'Employee\TaskController::delete/$1');
    $routes->get('tasks/mark-complete/(:num)', 'Employee\TaskController::markComplete/$1');
});

$routes->group('employee', ['filter' => 'auth'], function($routes) {
    $routes->get('stats', 'Employee\StatsController::index');
});

$routes->get('announcement', 'AnnouncementsController::index');


$routes->group('announcements', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Announcements::index'); // All announcements
    $routes->get('view/(:num)', 'Announcements::view/$1'); // Single announcement
    $routes->get('urgent', 'Announcements::urgent'); // Urgent announcements
});


$routes->group('salary-slips', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'SalarySlipController::index'); // List all slips
    $routes->get('view/(:num)', 'SalarySlipController::view/$1'); // View single slip
    $routes->get('download/(:num)', 'SalarySlipController::download/$1'); // Download PDF
});













































