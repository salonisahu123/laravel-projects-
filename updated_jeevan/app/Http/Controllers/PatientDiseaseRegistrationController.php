<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PatientDiseaseRegistration;
use App\Models\Hospital;

class PatientDiseaseRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($company)
    {
        $patients = PatientDiseaseRegistration::whereRaw("LOWER(REPLACE(blood_bank_name, ' ', '')) = LOWER(REPLACE(?, ' ', ''))", [$company])
            ->orderBy('created_at', 'asc')
            ->get();
        return view('report-analytics.disease-registration.index', compact('patients', 'company'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($company)
    {
         $hospitals = Hospital::where('blood_bank_name',$company)->get();
        return view('report-analytics.disease-registration.create', compact('company','hospitals'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $company)
    {
        $request->validate([
            'disease_name'      => 'required',
            'first_name' => ['required', 'regex:/^[A-Za-z\s]+$/'],
            'middle_name' => ['nullable', 'regex:/^[A-Za-z\s]+$/'],
            'last_name' => ['required', 'regex:/^[A-Za-z\s]+$/'],
            'hospital_name' => 'required|string|max:255',
            'age' => 'required',
            'age_unit' => 'required',
            'mobile' => 'required|digits:10',
            'date' => 'required',
            'guardian_mobile_no' => 'nullable',
            'guardian_first_name' =>  ['required', 'regex:/^[A-Za-z\s]+$/'],
             'guardian_middle_name' => ['nullable', 'regex:/^[A-Za-z\s]+$/'],
              'guardian_last_name' =>  ['nullable', 'regex:/^[A-Za-z\s]+$/'],
               'address' => 'nullable',
        ]);

        $data = $request->all();
        $data['blood_bank_name'] = $company;
        PatientDiseaseRegistration::create($data);
        
                       \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'New Patient Disease Create',
        'created_at'     => now()
    ]);


        return redirect()->route('patient-disease-registrations.index', $company)
                         ->with('success', 'Patient Disease Registration saved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($company, $id)
    {
         $patient = PatientDiseaseRegistration::findOrFail($id);
        return view('report-analytics.disease-registration.show', compact('patient', 'company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($company,$id)
    {
          $patient = PatientDiseaseRegistration::findOrFail($id);
        $hospitals = Hospital::where('blood_bank_name',$company)->get();
        return view('report-analytics.disease-registration.edit', compact('patient', 'company','hospitals'));
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, $company, $id)
{
   
     $patient_disease_registration = PatientDiseaseRegistration::findOrFail($id);
    // ✅ Validation
    $request->validate([
        'disease_name'      => 'required',
        'first_name'        => ['required', 'regex:/^[A-Za-z\s]+$/'],
        'middle_name'       => ['nullable', 'regex:/^[A-Za-z\s]+$/'],
        'last_name'         => ['nullable', 'regex:/^[A-Za-z\s]+$/'],
        'hospital_name'     => 'required|string|max:255',
        'age' => 'required',
        'age_unit' => 'required',
        'mobile'            => 'required|string|max:20',
        'date' => 'nullable',
        'guardian_mobile_no' => 'required',
            'guardian_first_name' =>  ['required', 'regex:/^[A-Za-z\s]+$/'],
             'guardian_middle_name' => ['nullable', 'regex:/^[A-Za-z\s]+$/'],
              'guardian_last_name' =>  ['nullable', 'regex:/^[A-Za-z\s]+$/'],
               'address' => 'nullable',
    ]);
    // ✅ Update only allowed fields
    $patient_disease_registration->update([
        'disease_name'       => $request->disease_name,
        'first_name'         => $request->first_name,
        'middle_name'        => $request->middle_name,
        'age'                => $request->age,
        'age_unit'           => $request->age_unit,
        'last_name'          => $request->last_name,
        'hospital_name'      => $request->hospital_name,
        'mobile'             => $request->mobile,
        'date'               => $request->date ?? $patient_disease_registration->date,
        'guardian_mobile_no' => $request->guardian_mobile_no,
        'guardian_first_name'=> $request->guardian_first_name,
        'guardian_middle_name'=> $request->guardian_middle_name,
        'guardian_last_name' => $request->guardian_last_name,
        'address'            => $request->address,
        'blood_bank_name'    => $company,
    ]);

                          \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'Patient Disease Update',
        'created_at'     => now()
    ]);
    

    // ✅ Redirect back to index with success message
    return redirect()->route('patient-disease-registrations.index', $company)
                     ->with('success', 'Patient Disease Registration updated successfully.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($company,$id)
    {
         $patient_disease_registration = PatientDiseaseRegistration::findOrFail($id);
        $patient_disease_registration->delete();
                      \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'Patient Disease Delete',
        'created_at'     => now()
    ]);
        return redirect()->route('patient-disease-registrations.index', $company)
                         ->with('success', 'Patient Disease Registration deleted successfully.');
    }
    
public function getPatientsByDisease($company, Request $request)
{
    $disease = $request->disease_name;

    $patients = PatientDiseaseRegistration::where('disease_name', $disease)
                  ->select('id','first_name','last_name','middle_name','mobile')
                  ->get();

    return response()->json($patients);
}


}
