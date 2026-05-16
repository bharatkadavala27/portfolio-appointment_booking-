<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editUserForm" method="POST" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" id="edit_user_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" id="edit_user_email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" id="edit_user_role" class="form-control" required>
                            <option value="">Select Role</option>
                            <option value="doctor">Doctor</option>
                            <option value="receptionist">Receptionist</option>
                        </select>
                    </div>

                    <div class="mb-3" id="editDoctorTypeDiv" style="display: none;">
                        <label>Doctor Type</label>
                        <input type="text" name="doctor_type" id="edit_doctor_type" class="form-control" placeholder="Enter doctor type">
                    </div>

                    <div class="mb-3">
                        <label>Password <small class="text-muted">(Leave blank to keep current password)</small></label>
                        <input type="password" name="password" id="edit_user_password" class="form-control" autocomplete="new-password">
                    </div>

                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" id="edit_user_password_confirm" class="form-control" autocomplete="new-password">
                        <div class="invalid-feedback" id="confirmPasswordError" style="display:none;">
                            Passwords do not match.
                        </div>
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
        // Show/hide doctor_type input based on role select
        $('#edit_user_role').on('change', function() {
            if ($(this).val() === 'doctor') {
                $('#editDoctorTypeDiv').show();
            } else {
                $('#editDoctorTypeDiv').hide();
                $('#edit_doctor_type').val('');
            }
        });

        // Button click to fetch user data and open modal
        $('.editUserBtn').on('click', function () {
            let id = $(this).data('id');

            $.ajax({
                url: '/admin/users/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#edit_user_name').val(data.name);
                    $('#edit_user_email').val(data.email);
                    $('#edit_user_password').val('');  // clear password field on modal open
                    $('#edit_user_password_confirm').val('');
                    $('#confirmPasswordError').hide();

                    $('#editUserForm').attr('action', '/admin/users/update/' + data.id);

                    $('#edit_user_role').val(data.role);
                    if (data.role === 'doctor') {
                        $('#editDoctorTypeDiv').show();
                        $('#edit_doctor_type').val(data.doctor_type);
                    } else {
                        $('#editDoctorTypeDiv').hide();
                        $('#edit_doctor_type').val('');
                    }

                    $('#editUserModal').modal('show');
                },
                error: function() {
                    alert('Failed to fetch user details.');
                }
            });
        });

        // Client-side confirm password validation before submit
        $('#editUserForm').on('submit', function(e) {
            const password = $('#edit_user_password').val();
            const confirmPassword = $('#edit_user_password_confirm').val();

            if (password !== confirmPassword) {
                e.preventDefault();
                $('#confirmPasswordError').show();
                $('#edit_user_password_confirm').addClass('is-invalid');
            } else {
                $('#confirmPasswordError').hide();
                $('#edit_user_password_confirm').removeClass('is-invalid');
            }
        });
    });
</script>
