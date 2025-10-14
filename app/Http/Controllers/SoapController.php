<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\SoapNote;

class SoapController extends Controller
{
    // ---------------------------
    // PATIENT CRUD
    // ---------------------------

    // List patients (alphabetical + search)
    public function patientList(Request $request)
    {
        $query = Patient::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
        }

        $patients = $query->orderBy('last_name')->orderBy('first_name')->get();

        return view('admin.patients', compact('patients'));
    }

    // Store new patient
    public function patientStore(Request $request)
    {
        $request->validate([
            'first_name'      => 'required|string|max:255',
            'last_name'       => 'required|string|max:255',
            'age'             => 'nullable|integer',
            'birthday'        => 'nullable|date',
            'sex'             => 'nullable|string|max:10',
            'contact_number'  => 'nullable|string|max:20',
            'address'         => 'nullable|string',
        ]);

        Patient::create($request->only([
            'first_name',
            'last_name',
            'age',
            'birthday',
            'sex',
            'contact_number',
            'address',
        ]));

        return redirect()->route('patientlist.index')->with('success', 'Patient added successfully!');
    }

    // Update patient
    public function patientUpdate(Request $request, Patient $patient)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'age'        => 'nullable|integer',
            'birthday'   => 'nullable|date',
            'sex'        => 'nullable|string|max:10',
            'contact_number' => 'nullable|string|max:20',
            'address'    => 'nullable|string',
        ]);

        $patient->update($request->only([
            'first_name', 'last_name', 'age', 'birthday', 'sex', 'contact_number', 'address'
        ]));

        return redirect()->route('patientlist.index')->with('success', 'Patient updated successfully!');
    }

    // Delete patient
    public function patientDestroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patientlist.index')->with('success', 'Patient deleted successfully!');
    }


    // ---------------------------
    // SOAP NOTES CRUD
    // ---------------------------

    // List SOAP notes for patient
    public function soapindex(Patient $patient)
    {
        $notes = $patient->soapNotes()->orderBy('created_at', 'desc')->get();
        return view('admin.soapindex', compact('patient', 'notes'));
    }

    // Show create form
    public function soapCreate(Patient $patient)
    {
        return view('admin.soapcreate', compact('patient'));
    }

    // Store new SOAP note
    public function soapStore(Request $request, Patient $patient)
    {
        $request->validate([
            'subjective' => 'nullable|string',
            'objective'  => 'nullable|string',
            'assessment' => 'nullable|string',
            'plan'       => 'nullable|string',
        ]);

        $patient->soapNotes()->create($request->only(['subjective', 'objective', 'assessment', 'plan']));

        return redirect()->route('soap.index', $patient)->with('success', 'SOAP note added successfully!');
    }

    // Show edit form
    public function soapEdit(Patient $patient, SoapNote $soap)
    {
        return view('admin.soapedit', compact('patient', 'soap'));
    }

    // Update SOAP note
    public function soapUpdate(Request $request, Patient $patient, SoapNote $soap)
    {
        $request->validate([
            'subjective' => 'nullable|string',
            'objective'  => 'nullable|string',
            'assessment' => 'nullable|string',
            'plan'       => 'nullable|string',
        ]);

        $soap->update($request->only(['subjective', 'objective', 'assessment', 'plan']));

        return redirect()->route('soap.index', $patient)->with('success', 'SOAP note updated successfully!');
    }

    // Delete SOAP note
    public function soapDestroy(Patient $patient, SoapNote $soap)
    {
        $soap->delete();
        return redirect()->route('soap.index', $patient)->with('success', 'SOAP note deleted successfully!');
    }
}
