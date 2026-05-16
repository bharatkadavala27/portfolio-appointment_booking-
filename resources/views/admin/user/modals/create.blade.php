<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ url('admin/users/store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" id="roleSelect" class="form-control" required>
                            <option value="">Select Role</option>
                            <option value="doctor">Doctor</option>
                            <option value="receptionist">Receptionist</option>
                        </select>
                    </div>

                    <div class="mb-3" id="doctorTypeDiv" style="display: none;">
                        <label>Doctor Type</label>
                        <input type="text" name="doctor_type" class="form-control" placeholder="Enter doctor type">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>


                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('roleSelect').addEventListener('change', function () {
        const doctorTypeDiv = document.getElementById('doctorTypeDiv');
        if (this.value === 'doctor') {
            doctorTypeDiv.style.display = 'block';
            doctorTypeDiv.querySelector('input').setAttribute('required', 'required');
        } else {
            doctorTypeDiv.style.display = 'none';
            doctorTypeDiv.querySelector('input').removeAttribute('required');
            doctorTypeDiv.querySelector('input').value = '';
        }
    });
</script>
