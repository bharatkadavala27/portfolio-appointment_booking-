@extends('layouts.admin')

@section('content')

<div class="card">
    <h5 class="card-header">
        Patient Management
        <!-- Button for adding new patient -->
        <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#addPatientModal">
            Add Patient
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
        <table class="dt-column-search table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <!-- <th>Date of Birth</th> -->
                    <th>Age</th>
                    <th>Age Type</th>
                    <th>Date of Joining</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($patients as $patient)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $patient->name }}</td>
                        <td>{{ $patient->phone }}</td>
                        <!-- <td>
                            @if($patient->date_of_birth)
                                {{$patient->created_at ?? 'N/A'}}
                            @else
                                N/A
                            @endif
                           
                        </td> -->
                         <td>{{$patient->age}}</td>
                        <!-- <td>
                            @if($patient->date_of_birth)
                                {{ \Carbon\Carbon::parse($patient->date_of_birth)->age }} years
                            @else
                                N/A
                            @endif
                        </td> -->
                        <td>{{ $patient->age_type ?? 'N/A' }}</td>
                        <td>{{ $patient->created_at ?? 'N/A' }}</td> 
                        <td>
                            <i class="ti tabler-edit text-warning me-2 editPatientBtn"
                            style="cursor: pointer;"
                            data-id="{{ $patient->id }}"></i>

                            <i class="ti tabler-trash text-danger"
                            style="cursor: pointer;"
                            data-bs-toggle="modal"
                            data-bs-target="#deletePatientModal"
                            data-id="{{ $patient->id }}"></i>
                            <a href="{{ url('admin/make-prescription/' . $patient->id) }}"
                                class="btn btn-sm btn-success me-2"
                                title="Make Prescription">
                                 Prescription
                            </a>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

<!-- Include modals -->
@include('admin.patient.modals.create')
@include('admin.patient.modals.edit')
@include('admin.patient.modals.delete')

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const params = new URLSearchParams(window.location.search);
        const shouldOpenModal = params.get('add_patient');

        if (shouldOpenModal === '1') {
            const modalEl = document.getElementById('addPatientModal');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        }
    });
</script>
@endsection
