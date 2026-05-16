@extends('layouts.admin')

@section('content')

<div class="card">
    <h5 class="card-header">
        Medicine Management
        <!-- Button for adding new medicine -->
        <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#addMedicineModal">
            Add Medicine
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
                    <th>Medicine Name</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Date Added</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($medicines as $medicine)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $medicine->name }}</td>
                        <td>{{ $medicine->category->name ?? 'N/A' }}</td>
                        <td>{{ ucfirst($medicine->type) }}</td>
                        <td>{{ number_format($medicine->price, 2) }}</td>

                        <td>{{ $medicine->created_at ? $medicine->created_at->format('d-M-Y') : 'N/A' }}</td>
                        <td>
                            <i class="ti tabler-edit text-warning me-2 editMedicineBtn"
                            style="cursor: pointer;"
                            data-id="{{ $medicine->id }}"></i>

                            <i class="ti tabler-trash text-danger"
                            style="cursor: pointer;"
                            data-id="{{ $medicine->id }}"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteMedicineModal"></i>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Include modals -->
@include('admin.medicines.modals.create')
@include('admin.medicines.modals.edit')
@include('admin.medicines.modals.delete')


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const params = new URLSearchParams(window.location.search);
        const shouldOpenModal = params.get('add_medicine');

        if (shouldOpenModal === '1') {
            const modalEl = document.getElementById('addMedicineModal');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        }
    });
</script>

@endsection
