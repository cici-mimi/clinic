<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SoapController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatsController;

route::get('/',[AdminController::class, 'home'])->name('mainhomepage');

// Route::get('/', [AdminController::class, 'homepage'])->name('userdashboard');

route::get('/home',[AdminController::class, 'index'])->name('home');

Route::get('/userprofile', [AdminController::class, 'userprofile'])->name('userprofile');
Route::get('/userprescriptions', [AdminController::class, 'userPrescriptions'])->name('userprescriptions');
Route::get('/user_bookings', [BookingController::class, 'userBookings'])->name('user_bookings');

route::get('/patient_info',[AdminController::class, 'patients'])->name('patient_info');
// route::get('/view_prescription',action: [AdminController::class, 'prescription'])->name('view_prescription');
route::get('/medicine',[AdminController::class, 'store'])->name('medicine');
route::get('/vaccine',[AdminController::class, 'vaccine_store'])->name( 'vaccine');
route::post( '/add_prescription',[AdminController::class, 'add_prescription'])->name( 'add_prescription'); 
// Route::get('/add-prescription', [AdminController::class, 'add_prescription'])->name('add_prescription_form');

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

//booking
Route::get('/create_slots', [BookingController::class, 'createSlot'])->name('create_slots');
Route::post('/store_slots', [BookingController::class, 'storeSlot'])->name('store_slots');
Route::get('/index_slots', [BookingController::class, 'indexSlots'])->name('index_slots');
Route::get('/edit_slot/{id}',[BookingController::class,'slot_edit'])->name('edit_slot');
Route::get('/delete_slot/{id}',[BookingController::class,'slot_delete'])->name('delete_slot');
Route::put('/update_slot/{id}', [BookingController::class, 'slot_update'])->name('slot_update');


//for showing the patients done booking
Route::get('/patient_info', [BookingController::class, 'indexBookings'])->name('patient_info');
Route::get('/patient_info/{id}/edit', [BookingController::class, 'editBooking'])->name('edit_booking');
Route::post('/patient_info/{id}', [BookingController::class, 'updateBooking'])->name('update_booking');

Route::post('/patient_info', [BookingController::class, 'storeBooking'])->name('store_booking');
Route::get('/delete_booking/{id}',[BookingController::class,'booking_delete'])->name('delete_booking');


//user side booking
Route::get('/booking_form', [BookingController::class, 'create_booking'])->name('booking_form');
Route::post('/booking_store', [BookingController::class, 'store_booking'])->name('booking_store');
// Route::post('/booking', [BookingController::class, 'store'])->name('booking_store');

Route::get('/booking/{id}', [BookingController::class, 'showBooking'])->name('booking_show');
// Route::post('/booking', [BookingController::class, 'store'])->name('booking_store');



// Show the form to enter booking ID or contact number
Route::get('/check-booking', [BookingController::class, 'checkBookingForm'])->name('check_booking_form');

// Handle the form submission and show booking info
Route::post('/check-booking', [BookingController::class, 'checkBooking'])->name('check_booking');


// ----------------------
// Level 1 - Attendance / Logbook Date List
// ----------------------
Route::get('/logbooks', [AdminController::class, 'attendance'])->name('logbook-dates');
Route::post('/logbooks/store-date', [AdminController::class, 'storeDate'])->name('storeDate');

// ----------------------
// Level 2 - Log Entries for a Specific Date
// ----------------------
Route::get('/logbooks/{dateId}', [AdminController::class, 'entries'])->name('entries');
Route::post('/logbooks/{date}/store-entry', [AdminController::class, 'storeEntry'])->name('storeEntry');

// Update a log entry
Route::post('/logbooks/{date}/update-entry/{id}', [AdminController::class, 'updateEntry']);

// Delete a log entry
Route::delete('/logbooks/{date}/delete-entry/{id}', [AdminController::class, 'deleteEntry']);


// ---------------------------
// PATIENT LIST ROUTES (CRUD)
// ---------------------------
Route::get('/patients', [SoapController::class, 'patientList'])->name('patientlist.index'); // list/search patients
Route::post('/patients', [SoapController::class, 'patientStore'])->name('patientlist.store'); // add patient
Route::put('/patients/{patient}', [SoapController::class, 'patientUpdate'])->name('patientlist.update'); // update patient
Route::delete('/patients/{patient}', [SoapController::class, 'patientDestroy'])->name('patientlist.destroy'); // delete patient

// ---------------------------
// SOAP ROUTES (per patient)
// ---------------------------
Route::get('/soap/{patient}', [SoapController::class, 'soapindex'])->name('soap.index'); // list SOAP notes for patient
Route::get('/soap/{patient}/create', [SoapController::class, 'soapCreate'])->name('soap.create'); // add SOAP form
Route::post('/soap/{patient}', [SoapController::class, 'soapStore'])->name('soap.store'); // store SOAP
Route::get('/soap/{patient}/{soap}/edit', [SoapController::class, 'soapEdit'])->name('soap.edit'); // edit SOAP form
Route::put('/soap/{patient}/{soap}', [SoapController::class, 'soapUpdate'])->name('soap.update'); // update SOAP
Route::delete('/soap/{patient}/{soap}', [SoapController::class, 'soapDestroy'])->name('soap.destroy'); // delete SOAP




Route::get('/admin/logbook-stats', [AdminController::class, 'logbookStats']);

Route::get('/about', function () {
    return view('home.about');
})->name('about');

// route::get('/services', function () {
//     return view('home.services');
// })->name('services');

Route::get('/services_page', [AdminController::class, 'services_page'])->name('services_page');

//chats
Route::get('/user/chats', [UserController::class, 'chats'])->name('userchats');
Route::get('/chat/messages/{adminId}', [UserController::class, 'chatMessages'])->name('chat_messages');
Route::post('/send-message', [ChatsController::class, 'sendMessageFromUserToAdmin'])->name('send_message');
Route::get('/chats', [UserController::class, 'adminChats'])->name('adminchats');
Route::get('/chat/messages/{userId}', [UserController::class, 'adminChatMessages'])->name('admin_chat_messages');