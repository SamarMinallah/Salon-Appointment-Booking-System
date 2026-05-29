<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\adminController;
use App\Http\Controllers\serviceController;
use App\Http\Controllers\staffController;
use App\Http\Controllers\bookingController;

Route::get('/', function () {
    return view('User.welcome');
})->name("welcome");
// for about route
Route::view("/aboutus","User.about")->name("aboutpage");
// for gallery
Route::view("/Gallery","User.Gallery")->name("gallerypage");
// for services
Route::view("/Services","User.Services")->name("servicespage");
// for admin panel
Route::get("/admin/panel",[adminController::class,"adminindex"])->name("adminindex");
// for view add service route
Route::view("admin/panel/service","Admin/Service2/addservice")->name("viewservice");
// for view fetch service route
Route::get("admin/service",[serviceController::class,"fetch"])->name("fetchservice");
// for inserting service
Route::post("admin/service",[serviceController::class,"insert"])->name("serviceinsert");
// edit service
Route::get("admin/service/edit{id}",[serviceController::class,"edit"])->name("editservice");
// update service
Route::post("admin/service/update{id}",[serviceController::class,"update"])->name("updateservice");
// delete service
Route::get("admin/service/delete{id}",[serviceController::class,"delete"])->name("deleteservice");
// / for view fetch staff route
Route::get("admin/staff",[staffController::class,"fetch"])->name("fetchstaff");
// / for view add staff route
Route::get("admin/panel/staff",[staffController::class,"index"])->name("viewstaff");
// insert
Route::post("admin/panel/staff/add",[staffController::class,"insert"])->name("staffinsert");
// edit staff
Route::get("admin/staff/edit{id}",[staffController::class,"edit"])->name("editstaff");
// update staff
Route::post("admin/staff/update{id}",[staffController::class,"update"])->name("updatestaff");
// delete staff
Route::get("admin/staff/delete{id}",[staffController::class,"delete"])->name("deletestaff");
// BOOKING Work
// getting services in select into form
// getting staff into form
Route::get('/booking', [bookingController::class,'index'])->name('servicesinform');
// for getting staff from booking controller
Route::post('/booking/get-staff', [BookingController::class, 'getStaff'])->name('booking.getStaff');
// for sunday validation
Route::post('/booking/check-date',[BookingController::class, 'checkDate'])->name('booking.checkDate');
// for fetching timeslots
Route::post('/booking/get-timeslots',[BookingController::class, 'getTimeslots'])->name('booking.getTimeslots');
// for posting whole data in table
Route::post('/booking/submit',[BookingController::class, 'insert'])->name('Bookinginsert');
// for fetch apponitments
Route::get("admin/booking/fetch",[bookingController::class,"fetchBookings"])->name("fetchbooking");
// / for view add time route
Route::view("admin/panel/appointment/add","Admin/Booking/addbooking")->name("viewbooking");
// for edit booking
Route::get("admin/booking/edit{id}",[bookingController::class,"edit"])->name("editbooking");
// update booking
Route::post("admin/booking/update{id}",[bookingController::class,"update"])->name("updatebooking");
// delete booking
Route::get("admin/booking/delete{id}",[bookingController::class,"delete"])->name("deletebooking");