<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Support\Carbon;

class PatientController extends Controller
{
    public function index()
    {
        // Fetch all patients from the database
        $patients = Patient::all();
        // Pass the patients data to the view
        return view('admin.patient.index', compact('patients'));

    }

    public function store(Request $request)
    {
        // Validate inputs
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|size:10',
            // 'date_of_birth' => 'required|date',
            // 'joining_date' => 'required|date',
            'address' => 'nullable|string|max:510',
            'age' => 'required|integer',
            'age_type' => 'required|string|in:year,month,day',
        ]);

        // Create and save patient
        $patient = new Patient();
        $patient->name = $request->name;
        $patient->phone = $request->phone;
        // $patient->date_of_birth = $request->date_of_birth;
        // $patient->joining_date = $request->joining_date;
        $patient->age = $request->age;
        $patient->age_type = $request->age_type; // New field for age type
        $patient->address = $request->address; // New field for address
        $patient->save();

        // Redirect back with success message
        return redirect('admin/patients/index')->with('success', 'Patient added successfully.');
    }

    public function edit($id)
    {
        $patient = Patient::find($id);

        if (!$patient) {
            return response()->json(['error' => 'Patient not found'], 404);
        }

        return response()->json($patient);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|digits:10',
            // 'date_of_birth' => 'required|date',
            // 'joining_date' => 'required|date',
            // 'address' => 'nullable|string|max:510',
            'age' => 'required|integer',
            'age_type' => 'required|string|in:year,month,day',
        ]);

        $patient = Patient::findOrFail($id);

        $patient->update([
            'name' => $request->name,
            'phone' => $request->phone,
            // 'date_of_birth' => $request->date_of_birth,
            // 'joining_date' => $request->joining_date,
            'age' => $request->age,
            'age_type' => $request->age_type,
            'address' => $request->address,
        ]);

        return redirect()->back()->with('success', 'Patient updated successfully.');
    }


    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return redirect()->back()->with('success', 'Patient deleted successfully.');
    }


    public function makePrescription($patientId)
    {
        // Find the latest pending appointment for patient
        $appointment = Appointment::where('patient_id', $patientId)
            ->where('status', 'scheduled') // or whatever status means "no prescription yet"
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->first();

        if (!$appointment) {
            // No pending appointment found — create a new one
            $appointment = Appointment::create([
                'patient_id' => $patientId,
                'date' => Carbon::now()->toDateString(),
                'time' => Carbon::now()->format('H:i:s'),
                'status' => 'scheduled',
            ]);
        }

        // Redirect to prescription create page for this appointment
        return redirect()->to(url('admin/prescriptions/create/' . $appointment->id));
    }

}
