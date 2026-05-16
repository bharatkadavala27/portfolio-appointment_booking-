<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Appointment;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;

class AppointmentsController extends Controller
{
    /**
     * Show the letterhead print view for an appointment.
     */
    public function letterhead($id)
    {
        $appointment = Appointment::with(['patient', 'doctor'])->findOrFail($id);
        $doctor = Auth::user();
    
        return view('admin.appointment.letterhead', compact('appointment', 'doctor'));
    }
    public function index()
    {
        // Fetch all appointments with their associated patients
        $appointments = Appointment::with('patient')->get();
        $patients = Patient::all();
        // Pass the appointments to the view
        return view('admin.appointment.index', compact('appointments','patients'));

    }

  public function store(Request $request)
{
        $rules = [
        'patient_name' => 'required|string|max:255',
        'date' => 'required|date',
        // Accept time with seconds (H:i or H:i:s). We'll normalize to H:i:s before saving.
        'time' => ['required', function($attribute, $value, $fail) {
            // allow H:i or H:i:s (24-hour) and optional AM/PM handled later
            if (!preg_match('/^\d{1,2}:\d{2}(:\d{2})?(\s*[AaPp][Mm])?$/', trim($value))) {
                $fail('The '.$attribute.' must be a valid time (HH:MM or HH:MM:SS).');
            }
        }],
        'note' => 'nullable|string|max:255',
        'status' => 'in:scheduled,completed,missed,cancelled',
        'doctor_id' => 'required|exists:users,id', 
        'age' => 'required|integer',
        'age_type' => 'required|string|in:year,month,day',
    ];

    // Always validate phone and address. If patient is new then phone is required; for existing patient we still require phone in the appointment form.
    $rules['phone'] = 'required|digits:10';
    $rules['address'] = 'nullable|string|max:255';

    $request->validate($rules);

    // Create patient if not exists, otherwise update existing patient's address (and phone/age if provided)
    $patientId = $request->patient_id;
    if (!$patientId) {
        $patient = Patient::create([
            'name' => $request->patient_name,
            'phone' => $request->phone,
            'age' => $request->age,
            'age_type' => $request->age_type,
            'address' => $request->address,
        ]);
        $patientId = $patient->id;
    } else {
        // If patient exists, update address/phone/age/age_type when provided in the appointment form
        $patient = Patient::find($patientId);
        if ($patient) {
            $updated = false;
            if ($request->filled('address') && $patient->address !== $request->input('address')) {
                $patient->address = $request->input('address');
                $updated = true;
            }
            // Optionally update phone/age/age_type if present in the form
            if ($request->filled('phone') && $patient->phone !== $request->input('phone')) {
                $patient->phone = $request->input('phone');
                $updated = true;
            }
            if ($request->filled('age') && $patient->age != $request->input('age')) {
                $patient->age = $request->input('age');
                $updated = true;
            }
            if ($request->filled('age_type') && $patient->age_type !== $request->input('age_type')) {
                $patient->age_type = $request->input('age_type');
                $updated = true;
            }
            if ($updated) {
                $patient->save();
            }
        }
    }

    $tokenNumber = Appointment::whereDate('date', $request->date)->max('token_number');
    $tokenNumber = $tokenNumber ? $tokenNumber + 1 : 1;

    // Normalize time to H:i:s
    try {
        $timeNormalized = Carbon::parse($request->time)->format('H:i:s');
    } catch (\Exception $e) {
        // fallback: if parsing fails, use provided value but ensure :00 seconds
        $t = trim($request->time);
        if (preg_match('/^\d{1,2}:\d{2}$/', $t)) {
            $timeNormalized = $t.':00';
        } else {
            $timeNormalized = $t;
        }
    }

    $appointment = Appointment::create([
        'patient_id' => $patientId,
        'doctor_id' => $request->doctor_id,
        'date' => $request->date,
        'time' => $timeNormalized,
        'note' => $request->note,
        'status' => $request->status,
        'token_number' => $tokenNumber,
    ]);

    // 👉 If AJAX (LetterHead button), return JSON
    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'appointment_id' => $appointment->id
        ]);
    }

    // 👉 Otherwise, normal redirect
    return redirect()
        ->route('appointments.index')
        ->with('success', 'Appointment saved successfully');
}






   public function edit($id)
{
    $appointment = Appointment::with(['patient', 'doctor'])->findOrFail($id);

    return response()->json([
        'id'           => $appointment->id,
        'patient_id'   => $appointment->patient_id,
        'doctor_id'    => $appointment->doctor_id,
        'doctor_name'  => $appointment->doctor->name ?? '',
        'doctor_type'  => $appointment->doctor->doctor_type ?? '',
        'phone'        => $appointment->patient->phone ?? '',
        'name'         => $appointment->patient->name ?? '',
        'date'         => $appointment->date,
        'time'         => $appointment->time,
        'age'          => $appointment->patient->age ?? '',
        'age_type'    => $appointment->patient->age_type ?? '',
          'address'    => $appointment->patient->address ?? '', // ✅
        'note'         => $appointment->note,
        'status'       => $appointment->status,
        'doctor' => [
            'id'   => $appointment->doctor_id,
            'name' => $appointment->doctor->name ?? '',
            'type' => $appointment->doctor->doctor_type ?? '',
        ],
    ]);
}



    public function update(Request $request, $id)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id'  => 'nullable|exists:users,id',  // added doctor validation (nullable if optional)
            'date'       => 'required|date',
            'time'       => ['required', function($attribute, $value, $fail) {
                if (!preg_match('/^\d{1,2}:\d{2}(:\d{2})?(\s*[AaPp][Mm])?$/', trim($value))) {
                    $fail('The '.$attribute.' must be a valid time (HH:MM or HH:MM:SS).');
                }
            }],
            // 'age'        => 'required|integer', // Make age optional
            // 'age_type'  => 'required|string|in:year,month,day', // Make age_type optional
            'note'       => 'nullable|string|max:255',
            'status'     => 'required|in:scheduled,arrived,taken,completed,missed,cancelled',
        ]);

        $appointment = Appointment::findOrFail($id);

        // Update patient details if present in the request
        $patient = $appointment->patient;
        $patientUpdated = false;
        if ($patient) {
            if ($request->has('name')) {
                $patient->name = $request->input('name');
                $patientUpdated = true;
            }
            if ($request->has('phone')) {
                $patient->phone = $request->input('phone');
                $patientUpdated = true;
            }
            if ($request->has('age')) {
                $patient->age = $request->input('age');
                $patientUpdated = true;
            }
            if ($request->has('age_type')) {
                $patient->age_type = $request->input('age_type');
                $patientUpdated = true;
            }
            if ($request->has('address')) {
                $patient->address = $request->input('address');
                $patientUpdated = true;
            }


              if ($request->has('address')) {   // ✅ include address here
        $patient->address = $request->input('address');
        $updated = true;
    }


            if ($patientUpdated) {
                $patient->save();
            }
               if ($request->has('address')) {              // ✅ added
        $patient->address = $request->input('address');
        $patientUpdated = true;
    }
        }

        $date = $request->input('date');
        $time = $request->input('time');
        // Normalize time to H:i:s
        try {
            $timeNormalized = Carbon::parse($time)->format('H:i:s');
        } catch (\Exception $e) {
            if (preg_match('/^\d{1,2}:\d{2}$/', trim($time))) {
                $timeNormalized = trim($time) . ':00';
            } else {
                $timeNormalized = trim($time);
            }
        }
        $requestedDateTime = Carbon::parse($date . ' ' . $time);
        $startRange = $requestedDateTime->copy()->subMinutes(30);
        $endRange = $requestedDateTime->copy()->addMinutes(30);

        $conflict = Appointment::whereDate('date', $date)
            // ->whereTime('time', '>=', $startRange->format('H:i:s'))
            // ->whereTime('time', '<', $endRange->format('H:i:s'))
            ->where('status', '!=', 'completed')
            ->where('id', '!=', $id)  // Exclude current appointment itself
            ->exists();

        // if ($conflict) {
        //     return redirect()->back()->withErrors([
        //         'time' => 'Another appointment is already scheduled within 30 minutes of the selected time.'
        //     ])->withInput();
        // }
        $dateChanged = $appointment->date != $date;

        // If date is changed, regenerate the token number
        if ($dateChanged) {
            $newTokenNumber = Appointment::whereDate('date', $date)->max('token_number');
            $newTokenNumber = $newTokenNumber ? $newTokenNumber + 1 : 1;
            $appointment->token_number = $newTokenNumber;
        }

        $appointment->update([
            'patient_id' => $request->input('patient_id'),
            'doctor_id'  => $request->input('doctor_id'),  // updated doctor id
            'date'       => $date,
            'time'       => $timeNormalized,
            'note'       => $request->input('note'),
            'status'     => $request->input('status'),
        ]);

        if ($dateChanged) {
            $appointment->save(); // to persist token_number change
        }

        return redirect()->back()->with('success', 'Appointment updated successfully.');
    }


    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return redirect()->back()->with('success', 'Appointment deleted successfully.');

    }


public function filter(Request $request)
{
    $type = $request->get('type');
    $label = '';
    $appointments = collect();

    $isDoctor = Auth::check() && Auth::user()->role == 0;
    $doctorId = Auth::id();

    if ($type === 'today') {
        $date = Carbon::today();
        $appointments = Appointment::whereDate('date', $date)
            ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
            ->orderBy('token_number')
            ->get();
        $label = "Today's Appointments";
    } elseif ($type === 'tomorrow') {
        $date = Carbon::tomorrow();
        $appointments = Appointment::whereDate('date', $date)
            ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
            ->orderBy('token_number')
            ->get();
        $label = "Tomorrow's Appointments";
    } elseif ($type === 'week') {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $appointments = Appointment::whereBetween('date', [$startOfWeek, $endOfWeek])
            ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
            ->orderBy('date')
            ->orderBy('token_number')
            ->get();
        $label = "This Week's Appointments";
    } elseif ($type === 'pending') {
        $appointments = Appointment::where('status', '!=', 'completed')
            ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
            ->orderBy('date')
            ->orderBy('token_number')
            ->get();
        $label = "Pending Appointments";
    } else {
        return redirect()->back()->with('error', 'Invalid filter type specified.');
    }

    $patients = Patient::all();

    return view('admin.appointment.filter', compact('appointments', 'label', 'patients'));
}


    // public function checkConflict(Request $request)
    // {
    //     $request->validate([
    //         'date' => 'required|date',
    //         'time' => 'required|date_format:H:i',
    //     ]);

    //     $dateTime = Carbon::parse($request->date . ' ' . $request->time);
    //     $start = $dateTime->copy()->subMinutes(30);
    //     $end = $dateTime->copy()->addMinutes(30);

    //     $conflict = Appointment::whereDate('date', $request->date)
    //         ->whereTime('time', '>=', $start->format('H:i:s'))
    //         ->whereTime('time', '<', $end->format('H:i:s'))
    //         ->exists();

    //     return response()->json(['conflict' => $conflict]);
    // }

    public function searchPatients(Request $request)
    {
        $query = $request->input('query');

        $patients = Patient::when($query, function ($q) use ($query) {
                return $q->where('name', 'like', "%{$query}%")
                        ->orWhere('phone', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get();

        return response()->json($patients);
    }

    public function searchDoctors(Request $request)
    {
        $query = $request->query('query');

        $doctors = User::where('role', 0)
            ->when($query, function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('name', 'like', "%{$query}%")
                        ->orWhere('email', 'like', "%{$query}%");
                });
            })
            ->select('id', 'name', 'doctor_type')
            ->limit(10)
            ->get();

        return response()->json($doctors);
    }


    /**
     * Store appointment and generate + print PDF (Windows).
     */
    public function storeAndPrint(Request $request)
    {
        // Basic validation similar to store
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => ['required', function($attribute, $value, $fail) {
                if (!preg_match('/^\d{1,2}:\d{2}(:\d{2})?(\s*[AaPp][Mm])?$/', trim($value))) {
                    $fail('The '.$attribute.' must be a valid time (HH:MM or HH:MM:SS).');
                }
            }],
            'doctor_id' => 'required|exists:users,id',
            'phone' => 'required|digits:10',
            'age' => 'required|integer',
            'age_type' => 'required|string|in:year,month,day',
        ]);

        // Create or update patient
        $patientId = $request->patient_id;
        if (!$patientId) {
            $patient = Patient::create([
                'name' => $request->patient_name,
                'phone' => $request->phone,
                'age' => $request->age,
                'age_type' => $request->age_type,
                'address' => $request->address ?? null,
            ]);
            $patientId = $patient->id;
        } else {
            $patient = Patient::find($patientId);
            if ($patient) {
                if ($request->filled('phone')) $patient->phone = $request->phone;
                if ($request->filled('address')) $patient->address = $request->address;
                if ($request->filled('age')) $patient->age = $request->age;
                if ($request->filled('age_type')) $patient->age_type = $request->age_type;
                $patient->save();
            }
        }

        // Token number
        $tokenNumber = Appointment::whereDate('date', $request->date)->max('token_number');
        $tokenNumber = $tokenNumber ? $tokenNumber + 1 : 1;

        // Normalize time
        try {
            $timeNormalized = Carbon::parse($request->time)->format('H:i:s');
        } catch (\Exception $e) {
            $timeNormalized = $request->time;
        }

        $appointment = Appointment::create([
            'patient_id' => $patientId,
            'doctor_id' => $request->doctor_id,
            'date' => $request->date,
            'time' => $timeNormalized,
            'note' => $request->note ?? null,
            'status' => $request->status ?? 'scheduled',
            'token_number' => $tokenNumber,
        ]);

        // Prepare view data
        $clinic_address = config('app.clinic_address') ?? null;
        $clinic_phone = config('app.clinic_phone') ?? null;

        $pdf = Pdf::loadView('admin.appointment.pdf.thermalpdf', compact('appointment', 'clinic_address', 'clinic_phone'));

        // Save temp PDF
        $printsDir = storage_path('app/prints');
        if (!File::exists($printsDir)) {
            File::makeDirectory($printsDir, 0755, true);
        }
        $pdfPath = $printsDir . DIRECTORY_SEPARATOR . 'appointment_' . $appointment->id . '.pdf';
        $pdf->save($pdfPath);

        // Windows print: optionally set default printer (by share/name) then print and restore original default
        $printer = $request->input('printer'); // optional printer name or share

        // If no printer provided, ensure a default printer exists for the server process
        if (empty($printer)) {
            $checkCmd = 'powershell -NoProfile -ExecutionPolicy Bypass -Command "(Get-WmiObject -Class Win32_Printer | Where-Object {$_.Default -eq $true}).Name"';
            exec($checkCmd . ' 2>&1', $checkOutput, $checkReturn);
            $defaultPrinter = trim(implode("\n", $checkOutput));

            if (empty($defaultPrinter)) {
                // No default printer available for the web server user — return error so caller can take action
                return response()->json([
                    'success' => false,
                    'error' => 'No default printer configured for the server process. Please set a default printer for the web server user or provide a printer parameter.',
                    'print_output' => $checkOutput,
                    'print_return' => $checkReturn,
                ], 500);
            }
        }

        // Escape single quotes for embedding into PS single-quoted strings
        $escapedPdf = str_replace("'", "''", $pdfPath);
        $escapedPrinter = $printer ? str_replace("'", "''", $printer) : '';

        if ($escapedPrinter) {
            // Build a PowerShell script that saves current default, sets new default via rundll32, prints, then restores
            $psScript = "\$orig = (Get-WmiObject -Class Win32_Printer | Where-Object { \$_.Default -eq \$true }).Name; ";
            $psScript .= "try { ";
            $psScript .= "if ('{$escapedPrinter}' -ne '' -and \$orig -ne '{$escapedPrinter}') { & rundll32 printui.dll,PrintUIEntry /y /n '{$escapedPrinter}'; Start-Sleep -Milliseconds 300 } ";
            $psScript .= "Start-Process -FilePath '{$escapedPdf}' -Verb Print -PassThru | Out-Null; Start-Sleep -Seconds 1; ";
            $psScript .= "} catch { Write-Output \"PRINT_ERROR: \$_\" } finally { if (\$orig -and \$orig -ne '{$escapedPrinter}') { & rundll32 printui.dll,PrintUIEntry /y /n \"\$orig\" } }";
        } else {
            // Simple print command when no printer specified
            $psScript = "Start-Process -FilePath '{$escapedPdf}' -Verb Print -PassThru | Out-Null";
        }

        // Encode script for PowerShell -EncodedCommand (UTF-16LE)
        $encoded = base64_encode(mb_convert_encoding($psScript, 'UTF-16LE'));
        $cmd = 'powershell -NoProfile -ExecutionPolicy Bypass -EncodedCommand ' . $encoded;

        exec($cmd . ' 2>&1', $output, $returnVar);

        return response()->json([
            'success' => true,
            'appointment_id' => $appointment->id,
            'pdf_path' => $pdfPath,
            'print_return' => $returnVar,
            'print_output' => $output,
        ]);
    }

}
