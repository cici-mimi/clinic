<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
route::get('/',[AdminController::class, 'home'])->name('mainhomepage');


route::get('/home',action: [AdminController::class, 'index'])->name('home');

route::get('/patient_info',[AdminController::class, 'patients'])->name('patient_info');
// route::get('/view_prescription',action: [AdminController::class, 'prescription'])->name('view_prescription');
route::get('/medicine',[AdminController::class, 'store'])->name('medicine');
route::get('/vaccine',[AdminController::class, 'vaccine_store'])->name( 'vaccine');
route::post( '/add_prescription',[AdminController::class, 'add_prescription'])->name( 'add_prescription'); 
route::get('/view_prescription',[AdminController::class,'show'])->name('view_prescription');
Route::get('/prescriptions', [AdminController::class, 'view'])->name('prescriptions');
Route::post('/add_medicine',[AdminController::class,'add_medicine'])->name('add_medicine');
Route::post('/add_vaccine',[AdminController::class,'add_vaccine'])->name('add_vaccine');
Route::get('/vaccine_delete/{id}',[AdminController::class,'vaccine_delete'])->name('vaccine_delete');
Route::get('/delete_medicine/{id}',[AdminController::class,'delete_medicine'])->name('delete_medicine');
Route::get('/delete_prescription/{id}',[AdminController::class,'delete_prescription'])->name('delete_prescription');
Route::get('/update_prescription/{id}',[AdminController::class,'update_prescription'])->name('update_prescription');
Route::post( '/edit_prescription/{id}',[AdminController::class,'edit_prescription'])->name('edit_prescription');
Route::get('/update_vaccine/{id}',[AdminController::class,'update_vaccine'])->name('update_vaccine');
Route::post('/edit_vaccine/{id}',[AdminController::class,'edit_vaccine'])->name('edit_vaccine');
Route::get('/update_medicine/{id}',[AdminController::class,'update_medicine'])->name('update_medicine');
Route::post('/edit_medicine/{id}', [AdminController::class,'edit_medicine'])->name('edit_medicine');
Route::get('/check_prices', [AdminController::class,'vaccine_price'])->name('check_prices');
Route::get('/check_prices',[AdminController::class,'service_price'])->name('check_prices');
Route::get('/services', [AdminController::class,'services'])->name('services');
Route::post('/add_service', [AdminController::class,'add_service'])->name('add_service');
Route::get('/delete_service/{id}',[AdminController::class,'delete_service'])->name('delete_service');
Route::get('/update_service/{id}',[AdminController::class,'update_service'])->name('update_service');
Route::post('/edit_service/{id}', [AdminController::class,'edit_service'])->name('edit_service');
Route::get('/doctor', [AdminController::class,'doctor_list'])->name('doctor');
Route::post('/add_doctor', [AdminController::class,'add_doctor'])->name('add_doctor');
Route::get('/delete_doctor/{id}', [AdminController::class,'delete_doctor'])->name('delete_doctor');
Route::get('/update_doctor/{id}', [AdminController::class,'update_doctor'])->name('update_doctor');
Route::post('/edit_doctor/{id}', [AdminController::class,'edit_doctor'])->name('edit_doctor');
Route::get('/profile/{id}', [HomeController::class,'profile'])->name('profile');
// Route::get('/booked', [AdminController::class,'patients_appointment'])->name('appointments');


// //patient routes
// Route::get('/appointment', [HomeController::class,'appointment_create'])->name('appointment.create');
// Route::post('/appointment', [HomeController::class,'appointment_store'])->name('appointment.store');
// // Admin routes
// Route::get('/admin/availabilities/add', [AdminController::class, 'admin_index'])->name('admin.availabilities.add');
// Route::post('/admin/availabilities/add', [AdminController::class, 'admin_store'])->name('admin.availabilities.store');
// Route::get('/admin/appointments', [AdminController::class, 'admin_appointments'])->name('admin.appointments.index');

//Vaccine
Route::get('/vaccines', [AdminController::class, 'vaccine_list'])->name('vaccine_list');
Route::get('/vaccines/search', [AdminController::class, 'search'])->name('vaccine_search');

//addingprescription
Route::get('/prescription', [AdminController::class, 'addprescription_list'])->name('user_prescription_list');
Route::get('/prescription/search', [AdminController::class, 'userprescription_search'])->name('user_prescription_search');

//prescription
Route::get('/listprescription', [AdminController::class, 'prescription_list'])->name('prescription_list');
Route::get('/listprescription/search', [AdminController::class, 'patient_prescription_search'])->name('patient_prescription_search');


//services
Route::get('/service_search', [AdminController::class, 'services_list'])->name('services_list');
Route::get('/listservice/search', [AdminController::class, 'services_search'])->name('services_search');


//medicine
Route::get('/medicine_search', [AdminController::class, 'medicine_list'])->name('medicine_list');
Route::get('/listmedicine/search', [AdminController::class, 'medicine_search'])->name('medicine_search');
