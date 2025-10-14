<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Booking;
use App\Models\Logbook;
use App\Models\Vaccine;
use App\Models\Medicine;
use App\Models\Services;
use App\Models\LogbookDate;

use Carbon\Carbon;

use App\Models\Prescription;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Contracts\Service\ServiceCollectionInterface;



class AdminController extends Controller
{
    public function index()
    {
        if (Auth::id()) {
            $usertype = Auth::user()->usertype;

            if ($usertype == 'user') {
                $doctor = Doctor::all();
                return view('home.services_page', compact('doctor'));
            } 
            else if ($usertype == 'admin') {
                // --- Total Counts ---
                $user = User::count();
                $appointment = Booking::count();

                // --- Today's Counts ---
                $todays_users = User::whereDate('created_at', today())->count();
                $todays_appointments = Booking::whereDate('created_at', today())->count();

                //pending counts for monitor purposes
                $pending = Booking::where('status', 'pending')->count();

                // --- Appointments Last 7 Days ---
                $appointmentsData = Booking::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                    ->where('created_at', '>=', now()->subDays(6))
                    ->groupBy('date')
                    ->orderBy('date', 'asc')
                    ->pluck('count', 'date');

                $dates = [];
                $counts = [];
                foreach (range(6, 0) as $i) {
                    $day = now()->subDays($i)->toDateString();
                    $dates[] = $day;
                    $counts[] = $appointmentsData[$day] ?? 0;
                }

                // --- Users Last 7 Days ---
                $usersData = User::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                    ->where('created_at', '>=', now()->subDays(6))
                    ->groupBy('date')
                    ->orderBy('date', 'asc')
                    ->pluck('count', 'date');

                $user_dates = [];
                $user_counts = [];
                foreach (range(6, 0) as $i) {
                    $day = now()->subDays($i)->toDateString();
                    $user_dates[] = $day;
                    $user_counts[] = $usersData[$day] ?? 0;
                }

                return view('admin.index', compact(
                    'user',
                    'appointment',
                    'todays_users',
                    'todays_appointments',
                    'dates',
                    'counts',
                    'user_dates',
                    'user_counts',
                    'pending'
                ));
            } 
            else {
                return redirect()->back();
            }
        }
    }


    public function home()
    {

        $doctor = Doctor::all();
        return view('home.index',compact('doctor'));
    }

    public function patients()
    {
        $users = User::paginate(10);
        return view('admin.patient_info',compact('users'));    
    }

    // public function prescription()
    // {   
        
    //     return view('admin.view_prescription');
    // }

    public function medicine()
    {
        return view('admin.medicine');
    }

    public function vaccine()
    {
        return view('admin.vaccine');

    }


    public function add_prescription(Request $request)
    {
        $data = new Prescription(); 

        $data->user_id = $request->user_id; // 👈 This connects the prescription to the user

        $data->patient_name = $request->patient_name;
        $data->birthdate = $request->birthdate;
        $data->medication = $request->medication;
        $data->strength = $request->strength;
        $data->route = $request->route;
        $data->amount = $request->amount;
        $data->frequency = $request->frequency;
        $data->why = $request->why;
        $data->start_date = $request->start_date;
        $data->end_date = $request->end_date;
        $data->status = $request->status;

        $data->save();

        return redirect()->back();

    }

//     public function view_prescription()
// {
//     $data = Prescription::all(); // fetch all prescription records
//     return view('admin.prescription', compact('data')); // pass $data to the Blade view
// }

    public function view()
    {
        $users = Prescription::all();
        return view('admin.prescriptions',compact('users'));
    }   

    public function show()
    {
        $presc = User::all(); // keep your original variable

        $deletedCount = 0;

        foreach ($presc as $user) {
            // Delete if missing critical info
            if (!$user->first_name || !$user->last_name) {
                $user->delete(); // or forceDelete() if needed
                $deletedCount++;
            }
        }

        // Refresh the list after cleanup
        $presc = User::all();

        // Flash a warning if any were deleted
        if ($deletedCount > 0) {
            session()->flash('warning', "$deletedCount user(s) were removed due to missing or invalid data.");
        }

        return view('admin.view_prescription', compact('presc'));

    }


    public function showAddPrescriptionForm()
    {
        // $users = User::all(); // If you want to select a user for the prescription
        return view('home.prescriptions', compact('users'));
    }
        

    public function add_medicine(Request $request)
    {
        $collection = new Medicine();

        $collection->name = $request->name;
        $collection->generic_name = $request->generic_name;
        $collection->description = $request->description;
        $collection->strength = $request->strength;
        $collection->form = $request->form;
        $collection->route = $request->route;
        $collection->manufacturer = $request->manufacturer;
        $collection->price = $request->price;
        $collection->stock_quantity = $request->stock_quantity;
        $collection->status = $request->status;

        $collection->save();

        return redirect()->back();
    }

    public function store()
    {
        $med = Medicine::all();
        return view('admin.medicine', compact('med'));
    }

    public function add_vaccine(Request $request)
    {
        $vaccine = new Vaccine();

        $vaccine->name = $request->name;
        $vaccine->manufacturer = $request->manufacturer;
        $vaccine->disease_targeted = $request->disease_targeted;
        $vaccine->dose_count = $request->dose_count;
        $vaccine->interval_days = $request->interval_days;
        $vaccine->age_group = $request->age_group;
        $vaccine->route = $request->route;
        $vaccine->form = $request->form;
        $vaccine->storage_temp = $request->storage_temp;
        $vaccine->expiry_date = $request->expiry_date;
        $vaccine->batch_number = $request->batch_number;
        $vaccine->price = $request->price;
        $vaccine->stock_quantity = $request->stock_quantity;
        $vaccine->description = $request->description;
        $vaccine->side_effects = $request->side_effects;
        $vaccine->notes = $request->notes;
        $vaccine->status = $request->status;

        $vaccine->save();

        return redirect()->back();


    }

    public function vaccine_store()
    {
        $vac = Vaccine::all();
        return view('admin.vaccine', compact('vac'));
    }

    public function vaccine_delete($id)
    {
        $data = Vaccine::find($id);

        $data->delete();

        return redirect()->back();

    }

    public function delete_medicine($id)
    {
        $data = Medicine::find($id);

        $data->delete();

        return redirect()->back();
    }

    public function delete_prescription($id)
        {
            $data = Prescription::find($id);

            $data->delete();

            return redirect()->back();
        }

    public function update_prescription($id)
    {
        $data = Prescription::find($id);
        return view('admin.update_prescription',compact('data'));
    }

    public function edit_prescription(request $request,$id)
    {
        $data = Prescription::find($id);

        $data->patient_name = $request->patient_name;
        $data->birthdate = $request->birthdate;
        $data->medication = $request->medication;
        $data->strength = $request->strength;
        $data->route = $request->route;
        $data->amount = $request->amount;
        $data->frequency = $request->frequency;
        $data->why = $request->why;
        $data->start_date = $request->start_date;
        $data->end_date = $request->end_date;
        $data->status = $request->status;

        $data->save();

        return redirect()->route('prescriptions')->with('success', 'Prescription updated successfully!');


    }

    public function update_vaccine($id)
    {
        $data = Vaccine::find($id);
        return view('admin.update_vaccine',compact('data'));
    }

    public function edit_vaccine(Request $request,$id)
    {
        $data = Vaccine::find($id);

        $data->name = $request->name;
        $data->manufacturer = $request->manufacturer;
        $data->disease_targeted = $request->disease_targeted;
        $data->dose_count = $request->dose_count;
        $data->interval_days = $request->interval_days;
        $data->age_group = $request->age_group;
        $data->route = $request->route;
        $data->form = $request->form;
        $data->storage_temp = $request->storage_temp;
        $data->expiry_date = $request->expiry_date;
        $data->batch_number = $request->batch_number;
        $data->price = $request->price;
        $data->stock_quantity = $request->stock_quantity;
        $data->description = $request->description;
        $data->side_effects = $request->side_effects;
        $data->notes = $request->notes;
        $data->status = $request->status;

        $data->save();

        return redirect()->route('vaccine')->with('success', 'Vaccine updated successfully!');


    }

    public function update_medicine($id)
    {
        $data = Medicine::find($id);
        return view('admin.update_medicine',compact('data'));
    }


        public function edit_medicine(Request $request,$id)
    {
        $data = Medicine::find($id);

        $data->name = $request->name;
        $data->generic_name = $request->generic_name;
        $data->description = $request->description;
        $data->strength = $request->strength;
        $data->form = $request->form;
        $data->route = $request->route;
        $data->manufacturer = $request->manufacturer;
        $data->price = $request->price;
        $data->stock_quantity = $request->stock_quantity;
        $data->status = $request->status;

        $data->save();

        return redirect()->route('medicine')->with('success', 'Vaccine updated successfully!');

    }

    public function vaccine_price()
    {
        $data = Vaccine::all();
        $service = Services::all(); // add this line
        return view('home.check_prices', compact('data', 'service'));
    }

    public function service_price()
    {
        $service = Services::all();
        $data = Vaccine::all(); // add this line
        return view('home.check_prices', compact('service', 'data'));
    }

    public function services()

    {
        $service = Services::all();
        return view('admin.services',compact('service'));
    }

    public function add_service(Request $request)
    {
        $service = new Services();

        $service->name = $request->name;
        $service->price = $request->price;
        $service->age_group = $request->age_group;
        $service->is_active = $request->is_active;

        $service->save();

        return redirect()->back();

    }

    public function delete_service($id)
    {
        $service = Services::find($id);

        $service->delete();

        return redirect()->back();
    }

    public function edit_service(Request $request,$id)
    {
        $service = Services::find($id);

        $service->name = $request->name;
        $service->price = $request->price;
        $service->age_group = $request->age_group;
        $service->is_active = $request->is_active;

        $service->save();

        return redirect()->route('services')->with('success', 'Vaccine updated successfully!');

    }

    public function update_service($id)
    {
        $service = Services::find($id);
        return view('admin.update_service',compact('service'));
    }

    public function doctor_list()
    {
        $doctor = Doctor::all();
        return view('admin.doctor',compact('doctor'));
    }

    public function services_page()
    {
        // Fetch all doctors from the database
        $doctor = Doctor::all();
        
        // Pass the fetched data to the view
        return view('home.services_page', compact('doctor'));
    }

    public function add_doctor(Request $request)
    {
        $doctor = new Doctor();


        $doctor->first_name = $request->first_name;
        $doctor->last_name = $request->last_name;
        $doctor->profile = $request->profile;

        $photo = $request->photo;

        if($photo)
        {

            $photoname=time().'.'.$photo->getClientOriginalExtension();

            $request->photo->move('photo',$photoname);

            $doctor->photo=$photoname;

        }
        
        $doctor->save();

        return redirect()->back();

    }

    public function delete_doctor($id)
    {
        $doctor = Doctor::find($id);

        $doctor->delete();

        return redirect()->back();

    }

    public function update_doctor($id)
    {
        $doctor = Doctor::find($id);

        return view('admin.update_doctor',compact('doctor'));

    }

    public function edit_doctor(Request $request, $id)
    {
        $doctor = Doctor::find($id);

        if (!$doctor) {
            return redirect()->back()->with('error', 'Doctor not found.');
        }

        $doctor->first_name = $request->first_name;
        $doctor->last_name = $request->last_name;
        $doctor->profile = $request->profile;

        // Handle photo update
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');

            // Optional: delete old photo if it exists
            if ($doctor->photo && file_exists(public_path('photo/' . $doctor->photo))) {
                unlink(public_path('photo/' . $doctor->photo));
            }

            $photoname = time() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('photo'), $photoname);
            $doctor->photo = $photoname;
        }

        $doctor->save();

        return redirect()->route('doctor')->with('success', 'Doctor updated successfully.');
    }


    // Show all vaccines
        public function vaccine_list()
        {
            $vac = Vaccine::orderBy('name')->get();
            return view('admin.vaccine', compact('vac'));
        }

        // Handle search requests
        public function search(Request $request)
        {
            $query = $request->input('query');

            $vac = Vaccine::when($query, function($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                ->orWhere('manufacturer', 'like', '%' . $query . '%')
                ->orWhere('disease_targeted', 'like', '%' . $query . '%');
            })
            ->orderBy('name')
            ->get();

            return view('admin.vaccine', compact('vac'));
        }


        public function addprescription_list()
        {
            $presc = User::orderBy('name')->get();
            return view('admin.view_prescription', compact('presc'));
        }

        // Handle search requests
        public function userprescription_search(Request $request)
        {
            $query = $request->input('query');

            $presc = User::when($query, function($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%');
            })
            ->orderBy('name')
            ->get();

            return view('admin.view_prescription', compact('presc'));
        }

        public function prescription_list()
        {
            $users = Prescription::orderBy('patient_name')->get();
            return view('admin.prescriptions', compact('users'));
        }

        public function patient_prescription_search(Request $request)
        {
            $query = $request->input('query');

            $users = Prescription::when($query, function($q) use ($query) {
                $q->where('patient_name', 'like', '%' . $query . '%')
                ->orWhere('birthdate', 'like', '%' . $query . '%')
                ->orWhere('medication', 'like', '%' . $query . '%')
                ->orWhere('strength', 'like', '%' . $query . '%')
                ->orWhere('route', 'like', '%' . $query . '%')
                ->orWhere('amount', 'like', '%' . $query . '%')
                ->orWhere('frequency', 'like', '%' . $query . '%')
                ->orWhere('why', 'like', '%' . $query . '%')
                ->orWhere('start_date', 'like', '%' . $query . '%')
                ->orWhere('end_date', 'like', '%' . $query . '%');
            })
            ->orderBy('patient_name')
            ->get();

            return view('admin.prescriptions', compact('users'));
        }

        public function services_list()
        {
            $service = Services::orderBy('name')->get();
            return view('admin.services', compact('service'));
        }

        public function services_search(Request $request)
        {
            $query = $request->input('query');

            $service = Services::when($query, function($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                ->orWhere('age_group', 'like', '%' . $query . '%')
                ->orWhere('price', 'like', '%' . $query . '%');
            })
            ->orderBy('name')
            ->get();

            return view('admin.services', compact('service'));
        }

        public function medicine_list()
        {
            $med = Medicine::orderBy('name')->get();
            return view('admin.medicine', compact('med'));
        }

        public function medicine_search(Request $request)
        {
            $query = $request->input('query');

            $med = Medicine::when($query, function($q) use ($query) {
                $q->where('id', 'like', '%' . $query . '%')
                ->orWhere('name', 'like', '%' . $query . '%')
                ->orWhere('generic_name', 'like', '%' . $query . '%')
                ->orWhere('description', 'like', '%' . $query . '%')
                ->orWhere('strength', 'like', '%' . $query . '%')
                ->orWhere('form', 'like', '%' . $query . '%')
                ->orWhere('generic_name', 'like', '%' . $query . '%')
                ->orWhere('route', 'like', '%' . $query . '%')
                ->orWhere('manufacturer', 'like', '%' . $query . '%')
                ->orWhere('price', 'like', '%' . $query . '%')
                ->orWhere('stock_quantity', 'like', '%' . $query . '%')
                ->orWhere('status', 'like', '%' . $query . '%');
            })
            ->orderBy('name')
            ->get();

            return view('admin.medicine', compact('med'));
        }





    public function userprofile()
    {
        $user = Auth::user();
        
        $prescriptions = $user->prescriptions()->latest()->get();

        $info = Booking::where('user_id', $user->id)
        ->whereNotNull('height')
        ->whereNotNull('weight')
        ->latest()
        ->first();


        return view('home.userprofile', compact('user', 'prescriptions','info'));
    }


    public function userPrescriptions()
    {
        $user = Auth::user(); // still relies on user being logged in
        $prescriptions = $user ? $user->prescriptions()->latest()->get() : collect();



        return view('home.userprescriptions', compact('prescriptions'));
    }

/**
 * Display a list of logbook dates, optionally filtered by a search query.
 *
 * This method handles incoming requests to view attendance records.
 * If a 'query' parameter is present in the request, it filters the logbook
 * dates by matching the query against the 'date' or 'weekday' fields.
 * Otherwise, it returns all logbook dates ordered by the most recent.
 *
 */

    public function attendance(Request $request)
    {
        $query = $request->input('query');

        if ($query) {
            // Filter by date or weekday containing the search query
            $dates = LogbookDate::where('date', 'like', "%$query%")
                        ->orWhere('weekday', 'like', "%$query%")
                        ->orderBy('date', 'desc')
                        ->get();
        } else {
            $dates = LogbookDate::orderBy('date', 'desc')->get();
        }

        return view('admin.logbook-dates', compact('dates'));
    }


    public function logbookStats()
    {
        $today = Carbon::today()->toDateString();

        // Count today's logbook entries using created_at
        $logbookToday = Logbook::whereDate('created_at', $today)->count();

        // Weekly logbook counts
        $weekDates = [];
        $logbookCounts = [];

        foreach (range(6, 0) as $i) {
            $day = Carbon::today()->subDays($i)->toDateString();
            $weekDates[] = $day;
            $logbookCounts[] = Logbook::whereDate('created_at', $day)->count();
        }

        return response()->json([
            'today' => $logbookToday,
            'weekDates' => $weekDates,
            'logbookCounts' => $logbookCounts,
        ]);
    }




        // --- Level 1: Save new date via AJAX
    public function storeDate(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'weekday' => 'required|string|max:20',
        ]);

        $logDate = LogbookDate::create([
            'date' => $request->date,
            'weekday' => $request->weekday,
        ]);

        return response()->json(['success' => true, 'date' => $logDate->date]);
    }

    // --- Level 2: Show log entries for a date
    public function entries($dateId)
    {
        $logDate = LogbookDate::findOrFail($dateId);

        $query = Logbook::where('logbook_date_id', $logDate->id);

        if ($search = request('search')) {
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('age', 'like', "%{$search}%");
            });
        }

        $logs = $query->orderBy('id')->get();

        return view('admin.logbook-entries', compact('logs', 'logDate'));
    }



    // --- Level 2: Store a log entry
    public function storeEntry(Request $request, $date)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'age'        => 'required|integer|min:1',
        ]);

        // Find the logbook date record
        $logDate = LogbookDate::where('date', $date)->firstOrFail();

        $log = Logbook::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'age'        => $request->age,
            'phone_number' => $request->phone_number, // New field
            'address' => $request->address,           // New field
            'logbook_date_id' => $logDate->id, // associate the logbook entry
            'date' => $logDate->date,          // optional
        ]);

        return response()->json([
            'success' => true,
            'log' => $log
        ]);
    }


    public function updateEntry(Request $request, $date, $id) {
        $log = Logbook::findOrFail($id);
        $log->update($request->all());
        return response()->json(['success' => true]);
    }

    public function deleteEntry($date, $id) {
        $log = Logbook::findOrFail($id);
        $log->delete();
        return response()->json(['success' => true]);
    }

    
}