<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//home controller---------------------------------------------------------------------
$routes->get('/', 'Home::index');
$routes->get('/about', 'Home::about');
$routes->get('/services', 'Home::services');
$routes->get('/products', 'Home::products');
$routes->get('/terms-and-conditions', 'Home::terms');
$routes->post('/add-review', 'Home::add_review');
$routes->get('/clinic-calendar', 'Home::clinic_calendar');

//filter
$routes->post('/filter-prod', 'Home::filter_prod');

//auth controller----------------------------------------------------------------------
//login-signup-fgot pages -get
$routes->get('/login', 'AuthController::loginPage');
$routes->get('/signup', 'AuthController::signupPage');
$routes->get('/forgotpass/email', 'AuthController::fgot_email');
$routes->get('/forgotpass/otp', 'AuthController::fgot_otp');
$routes->get('/forgotpass/cpass', 'AuthController::fgot_cpass');
$routes->get('/logout', 'AuthController::logout');
//post
$routes->post('/login/validate', 'AuthController::login');
$routes->post('/signup/validate', 'AuthController::signup');
$routes->post('/forgotpass/validate-email', 'AuthController::validateEmail');
$routes->post('/forgotpass/validate-otp', 'AuthController::validateOtp');
$routes->post('/forgotpass/validatePassword', 'AuthController::validatePassword');


//vet_ownercontroller--------------------------------------------------------------------
//get
$routes->get('/clinic/dashboard', 'OwnerController::index');//dashboard


//petowners
$routes->get('/clinic/petowners', 'OwnerController::petowners');
$routes->get('/clinic/manage-petowners', 'OwnerController::manage_petowners');
$routes->get('/clinic/manage-pet', 'OwnerController::manage_pet');
$routes->get('/clinic/petowners/arhive-petowner', 'OwnerController::archive_petowner');
$routes->get('/clinic/manage-pet/arhive-pet', 'OwnerController::archive_pet');
$routes->get('/clinic/add-service-log', 'OwnerController::serviceLog');
$routes->get('/clinic/pet-record', 'OwnerController::pet_record');

//staff
$routes->get('/clinic/staff', 'OwnerController::staff');
$routes->get('/clinic/staff/archive-staff', 'OwnerController::archive_staff');

//user-entry
$routes->get('/clinic/user-entries-petowners', 'OwnerController::userEntry_petowner');
$routes->get('/clinic/user-entries-petowners/decline', 'OwnerController::decline_owners_entry');
$routes->get('/clinic/user-entries-petowners/accept', 'OwnerController::accept_owners_entry');
$routes->get('/clinic/user-entries-staffs', 'OwnerController::userEntry_staff');
$routes->get('/clinic/user-entries-staffs/decline', 'OwnerController::decline_staff_entry');
$routes->get('/clinic/user-entries-staffs/accept', 'OwnerController::accept_staff_entry');

//petmedrec
$routes->get('/clinic/pet-records', 'OwnerController::petRecords');


//notifs
$routes->get('/clinic/notifRead', 'OwnerController::notifRead');

//post
$routes->post('/clinic/update-profile', 'OwnerController::update_profile'); 
$routes->post('/clinic/announce', 'OwnerController::announce'); 

//pet-owner
$routes->post('/clinic/manage-petowners/add-pet', 'OwnerController::add_pet');
$routes->post('/clinic/manage-petowners/update-petowner', 'OwnerController::update_petowner');
$routes->post('/clinic/manage-pet/update-pet', 'OwnerController::update_pet');
$routes->post('/clinic/add-service-log', 'OwnerController::add_serviceLog');
$routes->post('/clinic/add-product-used', 'OwnerController::add_product_used');


//staff
$routes->post('/clinic/staff/update-staff', 'OwnerController::update_staff');

//filters
$routes->post('/clinic/filter', 'OwnerController::petowner_search');
$routes->post('/clinic/filter/staff', 'OwnerController::staff_search');
$routes->post('/clinic/filter/staff_entry', 'OwnerController::staff_entry_search');
$routes->post('/clinic/filter/owner_entry', 'OwnerController::owner_entry_search');
$routes->post('/clinic/filter/pet-record', 'OwnerController::pet_record_filter');


//AppoinmentController----------------------------------------------------------------------
//appointments
//get
$routes->get('/clinic/appointments', 'AppointmentController::appointments');
$routes->get('/clinic/appointments/app-record', 'AppointmentController::app_record');

//post
$routes->post('/clinic/appointments/app-done', 'AppointmentController::app_done');
//filter
$routes->post('/clinic/appointments/filter-app', 'AppointmentController::filter_app');


//schedules
//get
$routes->get('/clinic/schedules', 'AppointmentController::schedules');

//post
$routes->post('/clinic/schedules/addSched', 'AppointmentController::addSched');
$routes->post('/clinic/schedules/quickSched', 'AppointmentController::quickSched');
$routes->post('/clinic/schedules/editSched', 'AppointmentController::editSched');

//filter
$routes->post('/clinic/schedules/filterSched', 'AppointmentController::filterSched');


//ProductController--------------------------------------------------------------------------
//get
$routes->get('/clinic/products', 'ProductController::products');
$routes->get('/clinic/prodCat', 'ProductController::prodCat');
$routes->get('/clinic/products/manageProd', 'ProductController::manageProd');
$routes->get('/clinic/products/archiveProd', 'ProductController::archiveProd');
$routes->get('/clinic/products-expiry', 'ProductController::prodExpiry');
$routes->get('/clinic/products-sold', 'ProductController::prodSold');
$routes->get('/clinic/products/returnProd', 'ProductController::returnProd');

//post
$routes->post('/clinic/prodCat/addprodCat', 'ProductController::addprodCat');
$routes->post('/clinic/products/addProduct', 'ProductController::addProduct');
$routes->post('/clinic/products/editProduct', 'ProductController::editProduct');
$routes->post('/clinic/products/addStock', 'ProductController::addStock');
$routes->post('/clinic/products/editStock', 'ProductController::editStock');
$routes->post('/clinic/prodCat/editprodCat', 'ProductController::editprodCat');
$routes->post('/clinic/products/checkout', 'ProductController::checkout');

//filter
$routes->post('/clinic/products/filterProd', 'ProductController::filterProd');
$routes->post('/clinic/products/filterStock', 'ProductController::filterStock');
$routes->post('/clinic/products/filterProducts', 'ProductController::filterProducts');
$routes->post('/clinic/products/filterDate', 'ProductController::filterDate');



//ServiceController--------------------------------------------------------------------------
//get
$routes->get('/clinic/servCat', 'ServiceController::servCat');
$routes->get('/clinic/services', 'ServiceController::services');
$routes->get('/clinic/services/archiveServ', 'ServiceController::archiveServ');

//post
$routes->post('/clinic/services/addServ', 'ServiceController::addServ');
$routes->post('/clinic/services/editServ', 'ServiceController::editServ');
$routes->post('/clinic/services/addservCat', 'ServiceController::addservCat');
$routes->post('/clinic/servCat/editservCat', 'ServiceController::editservCat');

//filter
$routes->post('/clinic/services/filterServ', 'ServiceController::filterServ');


//ReportController------------------------------------------------------------------------------
//get
$routes->get('/clinic/reports', 'ReportController::reports');
$routes->get('/clinic/common-cases', 'ReportController::common_cases');
$routes->get('/clinic/prod-reports', 'ReportController::prod_reports');
$routes->get('/clinic/expiring', 'ReportController::expiring');
$routes->get('/clinic/low-stocks', 'ReportController::low_stocks');


//post
$routes->post('/clinic/expiring/processed', 'ReportController::processed');

//filters
$routes->post('/clinic/reports/filter', 'ReportController::filt_rep');
$routes->post('/clinic/common-cases/filter', 'ReportController::filt_com');
$routes->post('/clinic/product-performance/filter', 'ReportController::filt_prod');


//SettingController-----------------------------------------------------------------------------
//get
$routes->get('/clinic/changePass', 'SettingController::changePass');
$routes->get('/clinic/archives', 'SettingController::archives');
$routes->get('/clinic/archives/pets', 'SettingController::archive_pets');
$routes->get('/clinic/archives/staffs', 'SettingController::archive_staffs');
$routes->get('/clinic/archives/products', 'SettingController::archive_products');
$routes->get('/clinic/notif', 'SettingController::notifs');
$routes->get('/clinic/user-activities', 'SettingController::user_activities');
$routes->get('/clinic/archives/services', 'SettingController::arc_servs');

//restore-get
$routes->get('/clinic/archives/restore', 'SettingController::restore_petowner');
$routes->get('/clinic/archives/restore-pet', 'SettingController::restore_pet');
$routes->get('/clinic/archives/restore-staff', 'SettingController::restore_staff');
$routes->get('/clinic/archives/restore-product', 'SettingController::restore_product');
$routes->get('/clinic/archives/restore-service', 'SettingController::restore_service');
$routes->get('/clinic/archives/clear-notif', 'SettingController::clear_notif');
$routes->get('/clinic/archives/clear-activities', 'SettingController::clear_activities');
$routes->get('/clinic/archives/delete', 'SettingController::del_user');
$routes->get('/clinic/archive-pet/delete', 'SettingController::del_pet');


//post
$routes->post('/clinic/changePass-attempt', 'SettingController::changePass_attempt');


//PetownerController-------------------------------------------------------------------------------
//get
$routes->get('/petowner/home', 'PetownerController::home');
$routes->get('/petowner/manage-pet', 'PetownerController::manage_pet');
$routes->get('/petowner/appointments', 'PetownerController::appointments');
$routes->get('/petowner/book-appointment', 'PetownerController::book_appointment');
$routes->get('/petowner/changepass', 'PetownerController::changepass');
$routes->get('/petowner/products-view', 'PetownerController::products');

//post
$routes->post('/petowner/book', 'PetownerController::book');
$routes->post('/petowner/update-pet', 'PetownerController::update_pet');
$routes->post('/petowner/add-pet', 'PetownerController::add_pet');

//filter
$routes->post('/petowner/filter-book', 'PetownerController::filter_book');
$routes->post('/petowner/filter-prod', 'PetownerController::filter_prod');

//notif
$routes->get('/petowner/notifRead', 'PetownerController::notifRead');


//AppsendController------------------------------------------------------------------
$routes->get('/clinic/email-send', 'AppsendController::scan_send');
$routes->get('/clinic/expiry-scan', 'AppsendController::expiry_scan');
$routes->get('/clinic/app-scan', 'AppsendController::app_scan');
$routes->get('/clinic/sched-scan', 'AppsendController::sched_scan');
$routes->get('/clinic/pet-scan', 'AppsendController::pet_scan');



//pdf
$routes->get('/clinic/pdf/report', 'ReportController::pdf_report');
$routes->get('/clinic/pdf/common-cases', 'ReportController::pdf_cases');
$routes->get('/clinic/pdf/products', 'ReportController::pdf_products');
$routes->get('/clinic/pdf/low-stocks', 'ReportController::pdf_low_stocks');
$routes->get('/clinic/pdf/expiring', 'ReportController::pdf_expiring');


