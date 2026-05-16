@extends('layouts.admin')

@section('content')

{{-- Patient Info Card Header --}}
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <div class="fs-4 fw-bold">{{ $appointment->patient->name }}</div>
            <div class="fs-5 text-muted">{{ $appointment->patient->phone }}</div>
        </div>
        <a href="{{ url('/admin/prescriptions/create/' . $appointment->id) }}" class="btn btn-sm btn-success">
            + Create Prescription
        </a>
    </div>

    {{-- Prescription History Table --}}
    <div class="card-body">
        @if($appointment->patient->prescriptions->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Appointment Date</th>
                            <th>Appointment Time</th>
                            <th>Prescripted At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($appointment->patient->prescriptions as $prescription)
                            <tr>
                                <td>{{ optional($prescription->appointment)->date }}</td>
                                <td>{{ optional($prescription->appointment)->time }}</td>
                                <td>{{ $prescription->created_at->format('d-m-Y h:i A') }}</td>
                                <td>
                                    <a href="{{ url('/admin/prescriptions/show/' . $prescription->id) }}" target="_blank" class="btn btn-sm btn-primary">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p>No previous prescriptions found for this patient.</p>
        @endif
    </div>
</div>

@endsection
