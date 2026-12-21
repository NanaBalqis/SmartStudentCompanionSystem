<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::index');
$routes->get('/home', 'HomeController::index');

$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::attemptRegister');

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/logout', 'AuthController::logout');

$routes->get('/my-analysis', 'StressController::index');

//askAI
$routes->post('/askAI', 'StressController::askAI');
$routes->post('/ai-advisor/start', 'ChatController::start');
$routes->get('/ai-advisor', 'ChatController::index');
$routes->post('/ai-advisor/send', 'ChatController::send');
$routes->get('/ai-advisor/clear', 'ChatController::clear');

//studyplan
$routes->post('/generateStudyPlan', 'StressController::generateStudyPlan');

//prediction
$routes->post('/predict', 'StressController::predict');

//askAI
$routes->post('/askAI', 'StressController::askAI');

//progress
$routes->get('/progress', 'ProgressController::index');

//history
$routes->get('/history', 'HistoryController::index');
$routes->get('/history/print/(:num)', 'HistoryController::printRecord/$1');
$routes->get('/history/print-all', 'HistoryController::printAllRecords');

$routes->get('/wellness-tips', 'WellnessController::index');

$routes->get('/support-services', 'SupportController::index');

//reminder
$routes->get('/send-daily-reminders', 'ReminderController::sendDailyReminders');