@extends('layouts.admin')

@section('content')

<div class="card">
    <h5 class="card-header">
        {{ $label }}
    </h5>

    @if ($appointments->isEmpty())
        <div class="card-body">
            <div class="alert alert-info text-center mb-0">
                No appointments found.
            </div>
        </div>
    @else
        <div class="card-datatable text-nowrap table-responsive">
            <table class="dt-column-search table table-bordered">
                <thead>
                    <tr>
                        <th>Token NO.</th>
                        <th>Patient Name</th>
                        <th>Phone</th>
                        <th>Appointment Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->token_number }}</td>
                            <td>{{ $appointment->patient->name }}</td>
                            <td>{{ $appointment->patient->phone }}</td>
                            <td>{{ \Carbon\Carbon::parse($appointment->date)->format('d-M-Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}</td>
                            <td>
                                @php
                                    $status = $appointment->status ?? 'N/A';
                                    switch ($status) {
                                        case 'scheduled':
                                            $badgeClass = 'badge bg-primary';
                                            break;
                                        case 'taken':
                                            $badgeClass = 'badge bg-info';
                                            break;
                                        case 'completed':
                                            $badgeClass = 'badge bg-success';
                                            break;
                                        case 'missed':
                                            $badgeClass = 'badge bg-danger';
                                            break;
                                        case 'cancelled':
                                            $badgeClass = 'badge bg-secondary';
                                            break;
                                        default:
                                            $badgeClass = 'badge bg-dark';
                                    }
                                @endphp
                                <span class="{{ $badgeClass }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            <td>
    <div class="d-flex align-items-center">
        {{-- Edit Icon --}}
        <i class="ti tabler-edit text-warning me-2 editAppointmentBtn"
            style="cursor: pointer; font-size: 1.25rem;"
            data-id="{{ $appointment->id }}"></i>

        {{-- Delete Icon --}}
        <i class="ti tabler-trash text-danger me-2"
            style="cursor: pointer; font-size: 1.25rem;"
            data-bs-toggle="modal"
            data-bs-target="#deleteAppointmentModal"
            data-id="{{ $appointment->id }}"></i>




        {{-- Prescription Button --}}
        <a href="{{ url('admin/prescriptions/create/' . $appointment->id) }}"
            class="btn btn-sm btn-success me-2"
            title="{{ $appointment->status == 'completed' ? 'View Prescription' : 'Make Prescription' }}">
            {{ $appointment->status == 'completed' ? 'View Prescription' : 'Make Prescription' }}
        </a>
        {{-- WhatsApp Reminder Icon (only if not completed) --}}
        {{-- @if ($appointment->status != 'completed')
            <a
                href="https://wa.me/91{{ $appointment->patient->phone }}?text={{ urlencode('Hello ' . $appointment->patient->name . ', this is a reminder that your appointment is scheduled for ' . \Carbon\Carbon::parse($appointment->date)->format('d-m-Y') . ' at ' . \Carbon\Carbon::parse($appointment->time)->format('h:i A') . '. Please arrive on time. Thank you!') }}"
                target="_blank"
                class="text-success me-2"
                title="Send WhatsApp Reminder"
                style="font-size: 1.25rem;"
            >
                <i class="ti tabler-brand-whatsapp"></i>
            </a>
        @endif --}}
        @if ($appointment->status != 'completed')
        <a
            href="https://wa.me/91{{ $appointment->patient->phone }}?text={{ urlencode('Hello ' . $appointment->patient->name . ', this is a reminder that your appointment is scheduled for ' . \Carbon\Carbon::parse($appointment->date)->format('d-m-Y') . ' at ' . \Carbon\Carbon::parse($appointment->time)->format('h:i A') . '. Please arrive on time. Thank you!') }}"
            target="_blank"
            class="btn btn-sm btn-info"
            title="Send WhatsApp Reminder"
        >
            Send Reminder
        </a>
    @endif
    </div>
</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@include('admin.appointment.modals.create')
@include('admin.appointment.modals.edit')
@include('admin.appointment.modals.delete')

@endsection
