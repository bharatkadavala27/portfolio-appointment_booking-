@extends('layouts.admin')

@section('content')

<div class="card">
    <h5 class="card-header">
        User Management
        <!-- Button for adding new user -->
        <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#addUserModal">
            Add User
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
                    <th>Email</th>
                    <th>Role</th>
                    <th>Date Added</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if ($user->role == 0)
                                Doctor ({{$user->doctor_type ?? 'N/A'}})
                            @elseif ($user->role == 1)
                                Receptionist
                            @else
                                Unknown
                            @endif
                        </td>
                        <td>{{ $user->created_at ? $user->created_at->format('d-M-Y') : 'N/A' }}</td>
                        <td>
                            <i class="ti tabler-edit text-warning me-2 editUserBtn"
                               style="cursor: pointer;"
                               data-id="{{ $user->id }}"></i>

                            <i class="ti tabler-trash text-danger"
                               style="cursor: pointer;"
                               data-id="{{ $user->id }}"
                               data-bs-toggle="modal"
                               data-bs-target="#deleteUserModal"></i>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Include modals -->
@include('admin.user.modals.create')
@include('admin.user.modals.edit')
@include('admin.user.modals.delete')

@endsection
