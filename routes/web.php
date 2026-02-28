<?php

/** @var \App\Core\Router $router */

// Auth Routes
$router->add('GET', '/login', 'AuthController@showLogin');
$router->add('POST', '/login', 'AuthController@login', ['CSRFMiddleware']);
$router->add('GET', '/logout', 'AuthController@logout');

// Dashboard
$router->add('GET', '/', 'DashboardController@index', ['AuthMiddleware', 'ShiftMiddleware']);

// Shift Routes
$router->add('GET', '/shifts/open', 'ShiftController@open', ['AuthMiddleware']);
$router->add('POST', '/shifts/open', 'ShiftController@storeOpen', ['AuthMiddleware', 'CSRFMiddleware']);
$router->add('GET', '/shifts/close', 'ShiftController@close', ['AuthMiddleware']);
$router->add('POST', '/shifts/close', 'ShiftController@storeClose', ['AuthMiddleware', 'CSRFMiddleware']);

// Admin Staff Routes
$router->add('GET', '/admin/staff', 'StaffController@index', ['AuthMiddleware', 'AdminMiddleware']);
$router->add('GET', '/admin/staff/create', 'StaffController@create', ['AuthMiddleware', 'AdminMiddleware']);
$router->add('POST', '/admin/staff/create', 'StaffController@store', ['AuthMiddleware', 'AdminMiddleware', 'CSRFMiddleware']);
$router->add('GET', '/admin/staff/edit/{id}', 'StaffController@edit', ['AuthMiddleware', 'AdminMiddleware']);
$router->add('POST', '/admin/staff/edit/{id}', 'StaffController@update', ['AuthMiddleware', 'AdminMiddleware', 'CSRFMiddleware']);

// Admin Room Routes
$router->add('GET', '/admin/rooms', 'RoomController@index', ['AuthMiddleware', 'AdminMiddleware']);
$router->add('GET', '/admin/rooms/create', 'RoomController@create', ['AuthMiddleware', 'AdminMiddleware']);
$router->add('POST', '/admin/rooms/create', 'RoomController@store', ['AuthMiddleware', 'AdminMiddleware', 'CSRFMiddleware']);
$router->add('GET', '/admin/rooms/edit/{id}', 'RoomController@edit', ['AuthMiddleware', 'AdminMiddleware']);
$router->add('POST', '/admin/rooms/edit/{id}', 'RoomController@update', ['AuthMiddleware', 'AdminMiddleware', 'CSRFMiddleware']);
$router->add('GET', '/admin/rooms/utilization/{id}', 'RoomController@utilization', ['AuthMiddleware', 'AdminMiddleware']);

// Admin Customer Routes
$router->add('GET', '/admin/customers', 'CustomerController@index', ['AuthMiddleware', 'AdminMiddleware']);
$router->add('GET', '/admin/customers/create', 'CustomerController@create', ['AuthMiddleware', 'AdminMiddleware']);
$router->add('POST', '/admin/customers/create', 'CustomerController@store', ['AuthMiddleware', 'AdminMiddleware', 'CSRFMiddleware']);
$router->add('GET', '/admin/customers/show/{id}', 'CustomerController@show', ['AuthMiddleware', 'AdminMiddleware']);
$router->add('POST', '/admin/customers/edit/{id}', 'CustomerController@update', ['AuthMiddleware', 'AdminMiddleware', 'CSRFMiddleware']);

// Admin Membership Routes
$router->add('GET', '/admin/memberships', 'MembershipController@index', ['AuthMiddleware', 'AdminMiddleware']);
$router->add('GET', '/admin/memberships/create', 'MembershipController@create', ['AuthMiddleware', 'AdminMiddleware']);
$router->add('POST', '/admin/memberships/create', 'MembershipController@store', ['AuthMiddleware', 'AdminMiddleware', 'CSRFMiddleware']);
$router->add('GET', '/admin/memberships/edit/{id}', 'MembershipController@edit', ['AuthMiddleware', 'AdminMiddleware']);
$router->add('POST', '/admin/memberships/edit/{id}', 'MembershipController@update', ['AuthMiddleware', 'AdminMiddleware', 'CSRFMiddleware']);
$router->add('POST', '/admin/memberships/subscribe', 'MembershipController@subscribe', ['AuthMiddleware', 'AdminMiddleware', 'CSRFMiddleware']);

// Staff Booking Routes
$router->add('GET', '/bookings', 'BookingController@index', ['AuthMiddleware']);
$router->add('GET', '/bookings/confirm/{id}', 'BookingController@confirm', ['AuthMiddleware']);
$router->add('GET', '/bookings/cancel/{id}', 'BookingController@cancel', ['AuthMiddleware']);

// POS Session Routes
$router->add('GET', '/pos/sessions', 'SessionController@index', ['AuthMiddleware', 'ShiftMiddleware']);
$router->add('GET', '/pos/sessions/create', 'SessionController@create', ['AuthMiddleware', 'ShiftMiddleware']);
$router->add('POST', '/pos/sessions/create', 'SessionController@store', ['AuthMiddleware', 'ShiftMiddleware', 'CSRFMiddleware']);
$router->add('GET', '/pos/sessions/show/{id}', 'SessionController@show', ['AuthMiddleware', 'ShiftMiddleware']);
$router->add('GET', '/pos/sessions/checkout/{id}', 'PaymentController@showCheckout', ['AuthMiddleware', 'ShiftMiddleware']);
$router->add('POST', '/pos/sessions/checkout/{id}', 'PaymentController@processCheckout', ['AuthMiddleware', 'ShiftMiddleware', 'CSRFMiddleware']);

// Quick Sale POS Routes
$router->add('GET', '/pos/quick-sale', 'QuickSaleController@index', ['AuthMiddleware', 'ShiftMiddleware']);

// Admin Report Routes
$router->add('GET', '/admin/reports/revenue', 'ReportController@revenue', ['AuthMiddleware', 'AdminMiddleware']);

// Admin Settings Routes
$router->add('GET', '/admin/settings', 'SettingsController@index', ['AuthMiddleware', 'AdminMiddleware']);
$router->add('POST', '/admin/settings', 'SettingsController@store', ['AuthMiddleware', 'AdminMiddleware', 'CSRFMiddleware']);

// Public Portal Routes
$router->add('GET', '/public', 'PublicController@home');
$router->add('GET', '/public/rooms', 'PublicController@rooms');
$router->add('GET', '/public/booking', 'PublicBookingController@showBookingForm');
$router->add('POST', '/public/booking', 'PublicBookingController@storeBooking', ['CSRFMiddleware']);
$router->add('GET', '/public/booking/success/{token}', 'PublicBookingController@success');

// API Routes
$router->add('GET', '/api/notifications', 'NotificationApiController@index', ['AuthMiddleware']);
$router->add('GET', '/api/sessions/bill/{id}', 'SessionApiController@getBill', ['AuthMiddleware']);
$router->add('POST', '/api/sessions/update-party/{id}', 'SessionApiController@updatePartySize', ['AuthMiddleware', 'CSRFMiddleware']);
$router->add('GET', '/api/customers/{id}/status', 'SessionApiController@getCustomerStatus', ['AuthMiddleware']);
