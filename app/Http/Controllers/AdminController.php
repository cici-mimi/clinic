<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\support\Facades\Auth;

use App\Models\Prescription;
use App\Models\Medicine;
use App\Models\Vaccine;
use App\Models\Services;
use App\Models\Doctor;
use App\Models\Availability;
use App\Models\Appointment;



use Symfony\Contracts\Service\ServiceCollectionInterface;



class AdminController extends Controller
{
    public function index()
    {
        if(Auth::id()) 
            {
            $usertype = Auth::user()->usertype;
            
            if($usertype=='user')
            {
                $doctor = Doctor::all();
                return view('home.index',compact('doctor'));
            }
            else if($usertype=='admin')
            {
                return view('admin.index');
            }
            else
            {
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
        $presc = User::all();
        return view('admin.view_prescription', compact('presc'));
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


//     Public function admin_index()
//     {
//         $availabilities = Availability::where('is_booked',false)->orderBy('date')->get();
//         return view('admin.availabilities.index',compact('availabilities'));

//     }

//     public function admin_store(Request $request)
// {
//     $request->validate([
//         'date' => 'required|date',
//         'time' => 'required',
//     ]);

//     Availability::create([
//         'date' => $request->date,
//         'time' => $request->time,
//         'is_booked' => false,
//     ]);

//     return redirect()->route('admin.availabilities.index')->with('success', 'Slot added!');
// }

//     public function patients_appointment()
//     {
//         return view('admin.booked');
//     }

//     public function admin_appointments()
//     {
//         $appointments = Appointment::with('slot')->orderBy('appointment_date')->get();
//         return view('admin.booked', compact('appointments'));
//     }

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






}
