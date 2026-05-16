@extends('layouts.admin')

@section('content')



<div class="card">
    <h5 class="card-header">
        Medicine Category Management
        <!-- Button for adding new category -->
        <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#addMedicineCategoryModal">
            Add Medicine Category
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
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Date Added</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($medicineCategories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $category->name }}</td>
                        {{-- <td>{{ $category->description ?? 'N/A' }}</td> --}}
{{--old data--}}
                        <td>
    @php
        $limit = 50; // characters to show in one line
        $short = Str::limit($category->description ?? '', $limit);
    @endphp

    @if(strlen($category->description ?? '') > $limit)
        <span id="shortDesc{{ $category->id }}">
            {{ $short }}
            <a href="#" onclick="toggleDesc(event, {{ $category->id }})"> Read more</a>
        </span>

        <span id="fullDesc{{ $category->id }}" class="d-none">
            {{ $category->description }}
            <a href="#" onclick="toggleDesc(event, {{ $category->id }})"> Read less</a>
        </span>
    @else
        {{ $category->description }}
    @endif
</td>

                        <td>{{ $category->created_at ? $category->created_at->format('d-M-Y') : 'N/A' }}</td>
                        <td>
                            <i class="ti tabler-edit text-warning me-2 editMedicineCategoryBtn"
                            style="cursor: pointer;"
                            data-id="{{ $category->id }}"></i>

                            <i class="ti tabler-trash text-danger"
                            style="cursor: pointer;"
                            data-id="{{ $category->id }}"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteMedicineCategoryModal"></i>
                        </td>


                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Include modals -->
@include('admin.medicine_categories.modals.create')
@include('admin.medicine_categories.modals.edit')
@include('admin.medicine_categories.modals.delete')

<script>
function toggleDesc(e, id) {
    e.preventDefault(); // prevent page jump
    const shortEl = document.getElementById('shortDesc' + id);
    const fullEl = document.getElementById('fullDesc' + id);

    if (!shortEl || !fullEl) return;

    // Toggle Bootstrap d-none class
    shortEl.classList.toggle('d-none');
    fullEl.classList.toggle('d-none');
}
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const params = new URLSearchParams(window.location.search);
        const shouldOpenModal = params.get('add_medicine-category');

        if (shouldOpenModal === '1') {
            const modalEl = document.getElementById('addMedicineCategoryModal');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        }
    });
</script>

@endsection
