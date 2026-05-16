<!-- Edit Patient Modal -->
<div class="modal fade" id="editPatientModal" tabindex="-1" aria-labelledby="editPatientModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPatientModalLabel">Edit Patient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editPatientForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" id="edit_phone" name="phone" class="form-control"
                            onkeypress="validatePhone(event)" oninput="enforcePhoneLength(this)" maxlength="10"
                            required>
                        <small id="editPhoneError" class="text-danger d-none">Phone number must be exactly 10
                            digits.</small>
                    </div>


                    <div class="mb-3">
    <label>Address</label>
    <input type="text" name="address" id="edit_address" class="form-control" required>
    <small id="editAddressError" class="text-danger d-none">Address is required.</small>
</div>



                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Age</label>
                            <input type="text" id="edit_ageDisplay" class="form-control" name="age">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_age_type">Age Type</label>
                            <select id="edit_age_type" name="age_type" class="form-control" required>
                                <option value="" hidden>Select</option>
                                <option value="year">Year</option>
                                <option value="month">Month</option>
                                <option value="day">Day</option>
                            </select>
                        </div>
                    </div>


                    <div class="mb-3">
                        <label>Joining Date</label>
                        <input type="date" name="joining_date" id="edit_joining_date" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- AJAX + Validation Script -->
<script>
    $(document).ready(function () {
        // Use event delegation for dynamically loaded edit buttons
        $(document).on('click', '.editPatientBtn', function () {
            let id = $(this).data('id');

            $.ajax({
                url: '/admin/patients/' + id,
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#edit_name').val(data.name);
                    $('#edit_phone').val(data.phone);
                    // Use created_at for joining date
                    let joiningDate = data.created_at ? data.created_at.split('T')[0] : '';
                    $('#edit_joining_date').val(joiningDate);
                    let ageVal = (data.age !== undefined && data.age !== null) ? String(data.age) : '';
                    $('#edit_ageDisplay').val(ageVal);
                    $('#edit_age_type').val(data.age_type || '');
                    $('#editPatientForm').attr('action', '/admin/patients/update/' + id);
                    $('#editPatientModal').modal('show');
                    $('#edit_address').val(data.address || '');

                },
                error: function () {
                    alert('Failed to fetch patient details.');
                }
            });
        });
    });

    function validatePhone(event) {
        let char = String.fromCharCode(event.which);
        if (!char.match(/[0-9]/)) {
            event.preventDefault();
        }
    }

    function enforcePhoneLength(input) {
        let phoneError = document.getElementById("editPhoneError");
        input.value = input.value.replace(/\D/g, '');
        phoneError.classList.toggle("d-none", input.value.length === 10);
    }
</script>