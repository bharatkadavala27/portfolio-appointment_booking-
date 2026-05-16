@extends('layouts.admin')

@section('content')
<div class="card">
    <h5 class="card-header">Hospital Details</h5>

  
    @if ($errors->any())
        <div class="alert alert-danger m-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="card-body">
        <!-- Add enctype for file upload -->
        <form method="POST" action="{{ route('admin.hospital.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="{{ old('name', $hospital->name ?? '') }}" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $hospital->email ?? '') }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $hospital->phone ?? '') }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Website</label>
                    <input type="text" name="website" value="{{ old('website', $hospital->website ?? '') }}" class="form-control">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" required>{{ old('address', $hospital->address ?? '') }}</textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label">City</label>
                    <input type="text" name="city" value="{{ old('city', $hospital->city ?? '') }}" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">State</label>
                    <input type="text" name="state" value="{{ old('state', $hospital->state ?? '') }}" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Pincode</label>
                    <input type="text" name="pincode" value="{{ old('pincode', $hospital->pincode ?? '') }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Capacity</label>
                    <input type="number" name="capacity" value="{{ old('capacity', $hospital->capacity ?? '') }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-control">
                        <option value="General" {{ old('type', $hospital->type ?? '') == 'General' ? 'selected' : '' }}>General</option>
                        <option value="Specialty" {{ old('type', $hospital->type ?? '') == 'Specialty' ? 'selected' : '' }}>Specialty</option>
                        <option value="Clinic" {{ old('type', $hospital->type ?? '') == 'Clinic' ? 'selected' : '' }}>Clinic</option>
                        <option value="Research" {{ old('type', $hospital->type ?? '') == 'Research' ? 'selected' : '' }}>Research</option>
                    </select>
                </div>

                <!-- New Logo Input -->
                <div class="col-md-6">
                    <label class="form-label">Hospital Logo</label>
                    <input type="file" name="logo" class="form-control" accept="image/*">
                    
                  @if (!empty($hospital->logo))
    <div class="mt-2">
        <img src="{{ asset('uploads/hospitals/' . $hospital->logo) }}" class="img-thumbnail" width="120">

        <button type="button" class="btn btn-danger btn-sm mt-2" id="removeLogoBtn">
            Remove Logo
        </button>
    </div>
@endif

                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Save Details</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const removeBtn = document.getElementById("removeLogoBtn");

        if (removeBtn) {
            removeBtn.addEventListener("click", function () {

                if (!confirm("Are you sure you want to remove the logo?")) {
                    return;
                }

                fetch("{{ route('admin.hospital.removeLogo') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert("Logo removed successfully.");
                        location.reload(); // Just reload UI, not full form submit
                    } else {
                        alert("Something went wrong!");
                    }
                })
                .catch(error => console.log(error));
            });
        }
    });
</script>

@endsection
