<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Medicine;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\PrescriptionMedicine;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{

    public function index($id)
    {
        $appointment = Appointment::with(['patient.prescriptions.appointment'])->findOrFail($id); // find the appointment by id
        if (!$appointment) {
            return redirect()->back()->with('error', 'Appointment not found.');
        }

        // Fetch all medicines for the dropdown

        $medicines = Medicine::all(); // for dropdown
        return view('admin.prescriptions.index', compact('appointment', 'medicines'));

    }

    public function create($id)
    {
        $appointment = Appointment::with(['patient.prescriptions.appointment'])->findOrFail($id); // find the appointment by id
        if (!$appointment) {
            return redirect()->back()->with('error', 'Appointment not found.');
        }

        // Fetch all medicines for the dropdown

        $medicines = Medicine::all(); // for dropdown
        return view('admin.prescriptions.create', compact('appointment', 'medicines'));
    }

 public function store(Request $request)
{
    $request->validate([
        'patient_id' => 'required|exists:patients,id',
        'appointment_id' => 'required|exists:appointments,id',
        'diagnosis' => 'required|string',
        'notes' => 'nullable|string',
        'address' => 'nullable|string|max:1000',
        'medicines' => 'array|min:1',
        'medicines.*.medicine_name' => 'required|string',
        'medicines.*.dosage' => 'string',
        'medicines.*.duration' => 'nullable|string',
        'medicines.*.instruction' => 'nullable|string',
       'attachments' => 'nullable|array',  // ✅ validate that it's an array
    'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf', // ✅ validate each file
    ]);

    // ✅ Create the prescription
    $prescription = Prescription::create([
        'patient_id' => $request->patient_id,
        'appointment_id' => $request->appointment_id,
        'diagnosis' => $request->diagnosis,
        'notes' => $request->notes,
        'prescribed_at' => Carbon::now(),
    ]);

    // ✅ Add associated medicines (allow new medicines)
    foreach ($request->medicines as $med) {
        $medicine = null;

        if (!empty($med['medicine_id']) && Medicine::find($med['medicine_id'])) {
            $medicine = Medicine::find($med['medicine_id']);
        } else {
            $medicine = Medicine::firstOrCreate(
                [
                    'name' => $med['medicine_name'],
                    'dosage' => $med['dosage'],
                    'days' => $med['duration'],
                    'instruction' => $med['instruction'] ?? null,
                ],
                [
                    'category_id' => 1, // default category
                    'description' => '',
                    'type' => 'Tablet',
                    'price' => 0.00,
                ]
            );
        }

        $prescription->medicines()->create([
            'medicine_id' => $medicine->id,
            'dosage' => $med['dosage'],
            'duration' => $med['duration'],
            'instructions' => $med['instruction'] ?? null,
        ]);
    }

    // ✅ Save files if uploaded
 // ✅ Save files into attachments column
if ($request->hasFile('attachments')) {
    $attachments = [];

    foreach ($request->file('attachments') as $file) {
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('prescriptions', $filename, 'public');

        $attachments[] = [
            'file_path' => 'prescriptions/' . $filename,
            'original_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'uploaded_at' => now()->toDateTimeString(),
        ];
    }

    $prescription->attachments = $attachments;
    $prescription->save();
}


    // ✅ Mark appointment as completed
    $appointment = Appointment::find($request->appointment_id);
    if ($appointment) {
        $appointment->status = 'completed';
        $appointment->save();
    }

    // Update patient address if provided
    if ($request->filled('address')) {
        $patient = Patient::find($request->patient_id);
        if ($patient) {
            $patient->address = $request->input('address');
            $patient->save();
        }
    }

    return redirect()->route('admin.dashboard')
        ->with('open_in_new_tab', true)
        ->with('prescription_url', route('admin.prescriptions.show', $prescription->id))
        ->with('success', 'Prescription created successfully.');
}

    public function createWA()
    {
        $medicines = Medicine::all();
        return view('admin.prescriptions.createWA', compact('medicines'));
    }

public function storeWA(Request $request)
{
    // Base validation rules
    $rules = [
        'patient_name' => 'required|string|max:255',
        'date_of_birth' => 'nullable|date',
        'joining_date' => 'nullable|date',
        'address' => 'nullable|string|max:1000',
        'diagnosis' => 'required|string',
        'notes' => 'nullable|string',
        'medicines' => 'array|min:1',
        'medicines.*.dosage' => 'string',
        'medicines.*.instruction' => 'nullable|string',
        'attachments' => 'nullable|array',  // Add file validation
        'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx', // Add file validation
    ];

    // Conditionally add unique phone validation
    if (!$request->filled('patient_id')) {
        $rules['patient_phone'] = 'required|string|max:15';
    } else {
        $rules['patient_phone'] = 'required|string|max:15';
    }

    // Validate the request
    $request->validate($rules);

    // Check if patient_id is provided
    $patientId = $request->input('patient_id');

    if (!$patientId || !Patient::find($patientId)) {
        // Create new patient
        $newPatient = Patient::create([
            'name' => $request->input('patient_name'),
            'phone' => $request->input('patient_phone'),
            'age' => $request->input('age'),
            'age_type' => $request->input('age_type', 'year'),
            'date_of_birth' => $request->input('date_of_birth'),
            'joining_date' => $request->input('joining_date') ?? now(),
            'address' => $request->input('address'),
        ]);
        $patientId = $newPatient->id;
    } else {
        // Update age and age_type for existing patient
        $patient = Patient::find($patientId);
        $patient->age = $request->input('age');
        $patient->age_type = $request->input('age_type', 'year');
        if ($request->filled('address')) {
            $patient->address = $request->input('address');
        }
        $patient->save();
    }

    // 1. Create appointment
    $appointment = Appointment::create([
        'patient_id' => $patientId,
        'date' => now()->format('Y-m-d'),
        'time' => now()->format('H:i:s'),
        'status' => 'completed',
    ]);

    // 2. Create prescription
    $prescription = Prescription::create([
        'patient_id' => $patientId,
        'appointment_id' => $appointment->id,
        'diagnosis' => $request->diagnosis,
        'notes' => $request->notes,
        'prescribed_at' => now(),
    ]);

    // 3. Attach medicines
    foreach ($request->medicines as $med) {
        // Find or create medicine by name, dosage, days, instruction
        $medicine = \App\Models\Medicine::firstOrCreate(
            [
                'name' => $med['medicine_name'],
                'dosage' => $med['dosage'],
                'days' => $med['duration'],
                'instruction' => $med['instruction'] ?? null,
            ],
            [
                'category_id' => 1, // or set default category
                'description' => '',
                'type' => 'Tablet',
                'price' => 0.00,
            ]
        );
        $prescription->medicines()->create([
            'medicine_id' => $medicine->id,
            'dosage' => $med['dosage'],
            'duration' => $med['duration'],
            'instructions' => $med['instruction'] ?? null,
        ]);
    }

    // 4. Handle file uploads using existing attachments column
    if ($request->hasFile('attachments')) {
        $attachments = [];
        foreach ($request->file('attachments') as $file) {
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('prescriptions', $filename, 'public');
            
            $attachments[] = [
                'file_path' => 'prescriptions/' . $filename,
                'original_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'uploaded_at' => now()->toDateTimeString(),
            ];
        }
        
        $prescription->attachments = $attachments;
        $prescription->save();
    }

    return redirect()->route('admin.dashboard')
        ->with('open_in_new_tab', true)
        ->with('prescription_url', route('admin.prescriptions.show', $prescription->id))
        ->with('success', 'Prescription created successfully.');
}




    public function show($id)
    {
        $prescription = Prescription::with(['patient', 'appointment', 'medicines'])->findOrFail($id);

        // Assuming you have the authenticated doctor or set it via relation
    $doctor = Auth::user(); // or $prescription->doctor

        // Example: Hospital name from config or setting
        $hospitalName = config('app.name', 'Hospital Care');

        return view('admin.prescriptions.show', compact('prescription', 'doctor', 'hospitalName'));
    }

    public function sendWhatsapp($id)
    {
        $prescription = Prescription::with(['patient', 'medicines.medicine'])->findOrFail($id);

        $patient = $prescription->patient;
        $doctorName = User::where('role', 0)->value('name');
        $date = $prescription->created_at->format('d-m-Y');
        $time = $prescription->created_at->format('h:i A');

        // Build medicine list
        $medicinesText = '';
        foreach ($prescription->medicines as $index => $med) {
            $medicinesText .= ($index + 1) . ". " . $med->medicine->name . " (" . $med->medicine->type . ")\n";
            $medicinesText .= "   Dosage: " . $med->dosage . "\n";
            $medicinesText .= "   Duration: " . $med->duration . "\n";
            $medicinesText .= "   Instructions: " . (isset($med->instructions) ? $med->instructions : 'N/A') . "\n\n";
        }

            $message = "
            *PRESCRIPTION DETAILS*

            *Doctor:* {$doctorName}
            *Patient:* {$patient->name}
            *Phone:* {$patient->phone}
            *Date:* {$date}
            *Time:* {$time}

            *Diagnosis:*
            {$prescription->diagnosis}

            *Notes:*
            " . ($prescription->notes ?? 'No additional notes') . "

            *Medicines Prescribed:*
            {$medicinesText}

            Thank you for choosing our clinic. Please follow the medication instructions carefully.
            ";


        $encodedMessage = urlencode($message);
        $whatsappUrl = "https://wa.me/91{$patient->phone}?text={$encodedMessage}";

        return redirect()->away($whatsappUrl);
    }

    public function searchMedicine(Request $request)
    {
        $search = $request->get('query');

        $medicines = Medicine::where('name', 'LIKE', "%{$search}%")
                        ->orWhere('type', 'LIKE', "%{$search}%")
                        ->limit(10)
                        ->get()
                        ->map(function($medicine) {
                            return [
                                'id' => $medicine->id,
                                'name' => $medicine->name,
                                'type' => $medicine->type,
                                'label' => "{$medicine->name} ({$medicine->type})"
                            ];
                        });

        return response()->json($medicines);
    }

    public function dosageSuggestions(Request $request)
    {
        $query = $request->input('query');
    $dosages = DB::table('prescription_medicines')
            ->where('dosage', 'like', '%' . $query . '%')
            ->distinct()
            ->pluck('dosage')
            ->filter()
            ->values();
        return response()->json($dosages);
    }

        public function attachments($id)
    {
        $prescription = Prescription::findOrFail($id);

        $attachments = collect($prescription->attachments)->map(function ($file) {
            return [
                'file_path' => $file['file_path'],
                'original_name' => $file['original_name'] ?? basename($file['file_path']),
                'uploaded_at' => \Carbon\Carbon::parse($file['uploaded_at'])->format('d-m-Y H:i'),
                'file_url' => asset('storage/' . $file['file_path']),
            ];
        })->toArray();

        return view('admin.prescriptions.attachments', [
            'attachments' => $attachments
        ]);
    }

    /**
     * Delete a single attachment by index from a prescription
     */
    public function deleteAttachment(Request $request, $id, $index)
    {
        $prescription = Prescription::findOrFail($id);

        $attachments = $prescription->attachments ?? [];

        if (!isset($attachments[$index])) {
            return redirect()->back()->with('error', 'Attachment not found.');
        }

        $file = $attachments[$index];

        // Delete file from storage if exists
        try {
            if (!empty($file['file_path']) && Storage::disk('public')->exists($file['file_path'])) {
                Storage::disk('public')->delete($file['file_path']);
            }
        } catch (\Exception $e) {
            // Log but continue
            logger()->error('Failed to delete attachment file: ' . $e->getMessage());
        }

        // Remove from attachments array and reindex
        array_splice($attachments, $index, 1);
        $prescription->attachments = $attachments;
        $prescription->save();

        return redirect()->back()->with('success', 'Attachment deleted successfully.');
    }


}
