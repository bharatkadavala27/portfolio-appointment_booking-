<div class="modal fade" id="addPatientModal" tabindex="-1" aria-labelledby="addPatientModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPatientModalLabel">Add Patient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('admin/patients/store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="patientName">Name</label>
                        <input type="text" name="name" id="patientName" class="form-control">
                        <small id="nameError" class="text-danger d-none">Name is required.</small>
                    </div>


                    <div class="mb-3">
                        <label for="patientPhone">Phone</label>
                        <input type="text" id="patientPhone" name="phone" class="form-control"
                            onkeypress="validatePhone(event)" oninput="enforcePhoneLength(this)" maxlength="10">
                        <small id="patientPhoneError" class="text-danger d-none">Phone number must be exactly 10
                            digits.</small>
                    </div>

                        <div class="mb-3">
                        <label for="patientAddress">Address</label>
                        <input type="text" id="patientAddress" name="address" class="form-control">
                        <small id="patientAddressError" class="text-danger d-none">Address is required.</small>
                    </div>


                    <div class="row">
                        {{-- <div class="col-md-6 mb-3">
                            <label>Date of Birth</label>
                            <input type="date" name="date_of_birth" id="dobInput" class="form-control" required>
                        </div> --}}

                        <div class="col-md-6 mb-3">
                            <label for="ageDisplay">Age</label>
                            <input type="text" name="age" id="ageDisplay" class="form-control">
                            <small id="ageError" class="text-danger d-none">Age is required.</small>
                        </div>


                        <div class="col-md-6 mb-3">
                            <label for="yearSelect">Age Type</label>
                            <select id="yearSelect" name="age_type" class="form-control">
                                <option value="" hidden>Select</option>
                                <option value="year" selected>Year</option>
                                <option value="month">Month</option>
                                <option value="day">Day</option>
                            </select>
                            <small id="ageTypeError" class="text-danger d-none">Select age type.</small>
                        </div>



                    </div>


                    {{-- <div class="mb-3">
                        <label>Joining Date</label>
                        <input type="date" name="joining_date" class="form-control" value="{{ date('Y-m-d') }}"
                            required>
                    </div> --}}

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function validatePhone(event) {
        var char = String.fromCharCode(event.which);
        if (!char.match(/[0-9]/)) {
            event.preventDefault();
        }
    }

    function enforcePhoneLength(input) {
        let phoneError = document.getElementById("patientPhoneError");
        input.value = input.value.replace(/\D/g, '');
        phoneError.classList.toggle("d-none", input.value.length === 10);
    }

    // Calculate age when DOB changes
    document.addEventListener('DOMContentLoaded', function () {
        const dobInput = document.getElementById('dobInput');
        const ageDisplay = document.getElementById('ageDisplay');

        dobInput.addEventListener('change', function () {
            const dob = new Date(this.value);
            if (!isNaN(dob)) {
                const today = new Date();
                let age = today.getFullYear() - dob.getFullYear();
                const m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                ageDisplay.value = age + " years";
            } else {
                ageDisplay.value = '';
            }
        });
    });



    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('form[action="{{ url('admin/patients/store') }}"]');

        form.addEventListener('submit', function (e) {
            let hasError = false;

            // Get all fields and error elements
            const name = document.getElementById('patientName');
            const phone = document.getElementById('patientPhone');
            const age = document.getElementById('ageDisplay');
            const ageType = document.getElementById('yearSelect');

            const nameError = document.getElementById('nameError');
            const phoneError = document.getElementById('patientPhoneError');
            const ageError = document.getElementById('ageError');
            const ageTypeError = document.getElementById('ageTypeError');

            // Validate Name
            if (name.value.trim() === '') {
                nameError.classList.remove('d-none');
                hasError = true;
            } else {
                nameError.classList.add('d-none');
            }

            // Validate Phone
            const phoneValue = phone.value.replace(/\D/g, '');
            if (phoneValue.length !== 10) {
                phoneError.classList.remove('d-none');
                hasError = true;
            } else {
                phoneError.classList.add('d-none');
            }

            // Validate Age
            if (age.value.trim() === '') {
                ageError.classList.remove('d-none');
                hasError = true;
            } else {
                ageError.classList.add('d-none');
            }

            // Validate Age Type
            if (ageType.value === '') {
                ageTypeError.classList.remove('d-none');
                hasError = true;
            } else {
                ageTypeError.classList.add('d-none');
            }

            // If any error, prevent form submission
            if (hasError) {
                e.preventDefault();
            }
        });
    });


</script>