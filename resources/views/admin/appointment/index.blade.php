@extends('layouts.admin')

@section('content')

@if(request('success'))
    <div class="alert alert-solid-success d-flex align-items-center alert-dismissible fade show" role="alert">
        <span class="alert-icon rounded"><i class="ti tabler-user icon-md"></i></span>
        <strong>Success! </strong> {{ request('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    (function showAppointmentSuccess() {
        const msg = sessionStorage.getItem('appointmentSuccess');
        if (!msg) return;

        const container = document.createElement('div');
        container.className = 'alert alert-solid-success d-flex align-items-center alert-dismissible fade show';
        container.setAttribute('role', 'alert');
        container.innerHTML = `
            <span class="alert-icon rounded"><i class="ti tabler-user icon-md"></i></span>
            <strong>Success! </strong> ${msg}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;

        // Try to insert before .card; if it's not present yet, try a few fallbacks and retry a few times.
        let attempts = 6; // ~1.2s total with 200ms interval
        function tryInsert() {
            const card = document.querySelector('.card');
            if (card && card.parentNode) {
                card.parentNode.insertBefore(container, card);
                sessionStorage.removeItem('appointmentSuccess');
                return;
            }

            // fallback targets
            const main = document.querySelector('main') || document.querySelector('.container') || document.querySelector('#app') || document.body;
            try {
                if (main) {
                    if (typeof main.insertAdjacentElement === 'function') {
                        main.insertAdjacentElement('afterbegin', container);
                    } else {
                        main.insertBefore(container, main.firstChild);
                    }
                    sessionStorage.removeItem('appointmentSuccess');
                    return;
                }
            } catch (e) {
                // ignore and retry
            }

            attempts--;
            if (attempts > 0) setTimeout(tryInsert, 200);
            else {
                // as last resort, append to body
                document.body.insertBefore(container, document.body.firstChild);
                sessionStorage.removeItem('appointmentSuccess');
            }
        }

        tryInsert();
    })();
});
</script>



<div class="card">
    <h5 class="card-header">
        Appointment Management
        <!-- Button for adding new appointment -->
        <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#addAppointmentModal">
            Add Appointment
        </button>
    </h5>

    @if ($errors->any())
        <div class="alert alert-danger m-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Table -->
    <div class="card-datatable text-nowrap table-responsive">
        <table class="custom-table table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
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
                    <tr @if($appointment->status == 'completed') class="table-success" @endif>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $appointment->patient->name }}</td>
                        <td>{{ $appointment->patient->phone }}</td>
                        <td>{{ \Carbon\Carbon::parse($appointment->date)->format('d-M-Y') }}</td>
                        <td>{{ $appointment->time }}</td>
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
                            <i class="ti tabler-edit text-warning me-2 editAppointmentBtn"
                            style="cursor: pointer;"
                            data-id="{{ $appointment->id }}"></i>

                            <i class="ti tabler-trash text-danger"
                            style="cursor: pointer;"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteAppointmentModal"
                            data-id="{{ $appointment->id }}"></i>

                            <a href="{{ url('admin/prescriptions/create/' . $appointment->id) }}"
                            title="Make Prescription"
                            class="btn btn-sm btn-success me-2"
                            style="text-decoration: none;">
                            @if ($appointment->status == 'completed')
                            View Prescription
                            @else
                            Make Prescription
                            @endif
                            </a>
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
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Include modals -->
@include('admin.appointment.modals.create')
@include('admin.appointment.modals.edit')
@include('admin.appointment.modals.delete')

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const params = new URLSearchParams(window.location.search);
        const shouldOpenModal = params.get('add_appointment');

        if (shouldOpenModal === '1') {
            const modalEl = document.getElementById('addAppointmentModal');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        }
    });
</script>

@endsection