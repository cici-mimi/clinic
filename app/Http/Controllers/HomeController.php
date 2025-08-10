<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Availability;
use Illuminate\Http\Request;
use App\Models\Doctor;

class HomeController extends Controller
{
    public function profile($id)
    {
        $doctor = Doctor::find($id);

        return view('home.profile',compact ('doctor'));
    }

    //  public function appointment_create()
    //  {
    //     $availableSlots = Availability::where('is_booked',false)->orderBy('date')->get();
    //     return view('home.create',compact('availableSlots'));
    //  }

    //  public function appointment_Store(Request $request)
    //  {
    //     $request->validate([
    //         'patient_name'=>'required|string|max:255',
    //         'email'=>'required|email',
    //         'phone'=>'required',
    //         'appointment_date'=>'required|date',
    //         'appointment_time'=>'required',
    //     ]);

    //     Appointment::create($request->all());

    //     Availability::where('date',$request->appointment_date)
    //         ->where('time',$request->appointment_time)
    //         ->update(['is_booked'=>true]);

    //     return redirect()->back();
    //  }
}
