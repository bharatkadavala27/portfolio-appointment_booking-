<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use Carbon\Carbon;
use App\Models\Patient;
use App\Models\Medicine;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
public function index()
{
    $today = Carbon::today();
    $tomorrow = Carbon::tomorrow();
    $startOfWeek = Carbon::now()->startOfWeek();
    $endOfWeek = Carbon::now()->endOfWeek();

    $isDoctor = Auth::check() && Auth::user()->role == 0;
    $doctorId = Auth::id();

    // Today's appointments
    $todayAppointments = Appointment::whereDate('date', $today)
        ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
        ->get();

    // Tomorrow's appointments
    $tomorrowAppointments = Appointment::whereDate('date', $tomorrow)
        ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
        ->get();

    // This week's appointments
    $thisWeekAppointments = Appointment::whereBetween('date', [$startOfWeek, $endOfWeek])
        ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
        ->get();

    // Total pending appointments
    $totalPendingAppointments = Appointment::where('status', 'scheduled')
        ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
        ->get();

    // Total patients and medicines (not filtered)
    $totalPatients = Patient::count();
    $totalMedicines = Medicine::count();

    // Ongoing appointments today (count)
    $ongoingAppointmentsTodayCount = Appointment::whereDate('date', $today)
        ->whereIn('status', ['scheduled', 'arrived', 'taken'])
        ->whereDoesntHave('prescriptions')
        ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
        ->count();

    // Ongoing appointments today (list)
    $ongoingAppointmentsToday = Appointment::whereDate('date', $today)
        ->whereIn('status', ['scheduled', 'arrived', 'taken'])
        ->whereDoesntHave('prescriptions')
        ->when($isDoctor, fn($query) => $query->where('doctor_id', $doctorId))
        ->with('patient')
        ->orderBy('token_number')
        ->get();

    return view('admin.dashboard', compact(
        'todayAppointments',
        'tomorrowAppointments',
        'thisWeekAppointments',
        'totalPendingAppointments',
        'totalPatients',
        'totalMedicines',
        'ongoingAppointmentsToday',
        'ongoingAppointmentsTodayCount'
    ));
}

public function getOngoingAppointment(Request $request)
{
    $currentId = $request->id;
    $direction = $request->direction;

    $query = Appointment::whereDate('date', today())
        ->whereIn('status', ['scheduled', 'arrived', 'taken', 'missed'])
        ->orderBy('token_number');

    if (Auth::check() && Auth::user()->role == 0) {
        $query->where('doctor_id', Auth::id());
    }

    $appointments = $query->get();

    if ($appointments->isEmpty()) {
        return response()->json(['appointment' => null, 'has_previous' => false, 'has_next' => false]);
    }

    if (!$currentId) {
        $ongoingAppointment = $appointments->first();
    } else {
        $current = $appointments->where('id', $currentId)->first();

        if (!$current) {
            $ongoingAppointment = $appointments->first();
        } else {
            if ($direction === 'next') {
                $ongoingAppointment = $appointments
                    ->where('token_number', '>', $current->token_number)
                    ->first();
            } elseif ($direction === 'previous') {
                $ongoingAppointment = $appointments
                    ->where('token_number', '<', $current->token_number)
                    ->sortByDesc('token_number')
                    ->first();
            } else {
                $ongoingAppointment = $current;
            }
        }
    }

    if (!$ongoingAppointment) {
        return response()->json(['appointment' => null, 'has_previous' => false, 'has_next' => false]);
    }

    // Determine has_previous and has_next relative to the current ongoing appointment
    $first = $appointments->first();
    $last = $appointments->last();

    $hasPrevious = $ongoingAppointment->token_number > $first->token_number;
    $hasNext = $ongoingAppointment->token_number < $last->token_number;

    return response()->json([
        'appointment' => [
            'id' => $ongoingAppointment->id,
            'patient_name' => $ongoingAppointment->patient->name ?? 'Unknown',
            'date' => $ongoingAppointment->date,
            'token_number' => $ongoingAppointment->token_number,
            'time' => \Carbon\Carbon::parse($ongoingAppointment->time)->format('h:i A'),
            'url' => url('admin/prescriptions/create/' . $ongoingAppointment->id),
        ],
        'has_previous' => $hasPrevious,
        'has_next' => $hasNext,
    ]);
}



}


