<!-- Include this in your Blade file, for example: resources/views/admin/appointments/index.blade.php -->

<!-- Edit Appointment Modal -->
<div class="modal fade" id="editAppointmentModal" tabindex="-1" aria-labelledby="editAppointmentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editAppointmentForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <!-- Row: Patient + Phone -->
                    <div class="row mb-3">
                        <div class="col-md-6 position-relative">
                            <label>Patient</label>
                            <input type="text" class="form-control" id="edit_patient_name" name="patient_name"
                                autocomplete="off" required>
                            <input type="hidden" id="edit_patient_id" name="patient_id">
                            <input type="hidden" id="edit_name_hidden" name="name">
                            <div id="edit_patient_suggestions" class="dropdown-menu w-100" style="display: none;"></div>
                        </div>
                        <div class="col-md-6">
                            <label>Phone</label>
                            <input type="text" id="edit_phone" name="phone" class="form-control" maxlength="10"
                                required>
                        </div>
                    </div>

                    <!-- Row: Date + Time -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Date</label>
                            <input type="date" name="date" id="edit_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label>Time</label>
                            <!-- allow seconds by adding step=1 -->
                            <input type="time" name="time" id="edit_time" class="form-control" required step="1">
                        </div>
                    </div>

                    <!-- Row: Age + Age Type -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Age</label>
                            <input type="text" name="age" id="edit_age" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_age_type">Age Type</label>
                            <select id="edit_age_type" name="age_type" class="form-control">
                                <option value="year">Year</option>
                                <option value="month">Month</option>
                                <option value="day">Day</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row: Address -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label>Address</label>
                            <input type="text" id="edit_address" name="address" class="form-control">
                        </div>
                    </div>

                    <!-- Row: Doctor + Doctor Type -->
                    <div class="row mb-3">
                        <div class="col-md-6 position-relative">
                            <label>Doctor</label>
                            <input type="text" id="edit_doctor_name" name="doctor_name" class="form-control"
                                autocomplete="off">
                            <input type="hidden" id="edit_doctor_id" name="doctor_id">
                            <div id="edit_doctor_suggestions" class="dropdown-menu w-100" style="display: none;"></div>
                        </div>
                        <div class="col-md-6">
                            <label>Doctor Type</label>
                            <input type="text" id="edit_doctor_type" name="doctor_type" class="form-control" readonly>
                        </div>
                    </div>

                    <!-- Note -->
                    <div class="mb-3">
                        <label>Note</label>
                        <textarea name="note" id="edit_note" class="form-control" rows="2"></textarea>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" id="edit_status" class="form-control" required>
                            <option value="" disabled>Select Status</option>
                            <option value="scheduled">Scheduled</option>
                            <option value="completed">Completed</option>
                            <option value="missed">Missed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Update</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // ====================== PATIENT AUTOCOMPLETE ======================
        const editPatientInput = document.getElementById('edit_patient_name');
        const editPatientIdInput = document.getElementById('edit_patient_id');
        const editPhoneInput = document.getElementById('edit_phone');
        const editSuggestionsBox = document.getElementById('edit_patient_suggestions');
        
        let isMouseDownOnEditSuggestion = false;

        document.addEventListener('click', function (e) {
            if (!editPatientInput.contains(e.target)) {
                editSuggestionsBox.style.display = 'none';
            }
        });

        editPatientInput.addEventListener('input', function () {
            fetch(`/admin/patients/search?query=${encodeURIComponent(this.value.trim())}`)
                .then(res => res.json())
                .then(data => {
                    editSuggestionsBox.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(patient => {
                            const item = document.createElement('a');
                            item.href = '#';
                            item.className = 'dropdown-item';
                            item.textContent = `${patient.name} (${patient.phone})`;
                            item.dataset.id = patient.id;
                            item.dataset.name = patient.name;
                            item.dataset.phone = patient.phone;

                            item.addEventListener('mousedown', () => isMouseDownOnEditSuggestion = true);
                            item.addEventListener('click', function (e) {
                                e.preventDefault();
                                editPatientInput.value = this.dataset.name;
                                editPatientIdInput.value = this.dataset.id;
                                editPhoneInput.value = this.dataset.phone;
                                editSuggestionsBox.style.display = 'none';
                            });

                            editSuggestionsBox.appendChild(item);
                        });
                        editSuggestionsBox.style.display = 'block';
                    } else {
                        editSuggestionsBox.style.display = 'none';
                    }
                });
        });

        editPatientInput.addEventListener('blur', () => {
            setTimeout(() => {
                if (!isMouseDownOnEditSuggestion) {
                    editSuggestionsBox.style.display = 'none';
                }
                isMouseDownOnEditSuggestion = false;
            }, 200);
        });

        // ====================== DOCTOR AUTOCOMPLETE ======================
        const editDoctorInput = document.getElementById('edit_doctor_name');
        const editDoctorIdInput = document.getElementById('edit_doctor_id');
        const editDoctorTypeInput = document.getElementById('edit_doctor_type');
        const editDoctorBox = document.getElementById('edit_doctor_suggestions');
        let isMouseDownOnEditDoctor = false;

        editDoctorInput.addEventListener('input', function () {
            fetch(`/admin/doctors/search?query=${encodeURIComponent(this.value.trim())}`)
                .then(res => res.json())
                .then(data => {
                    editDoctorBox.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(doctor => {
                            const item = document.createElement('a');
                            item.href = '#';
                            item.className = 'dropdown-item';
                            item.textContent = `${doctor.name} (${doctor.doctor_type})`;
                            item.dataset.id = doctor.id;
                            item.dataset.name = doctor.name;
                            item.dataset.type = doctor.doctor_type;

                            item.addEventListener('mousedown', () => isMouseDownOnEditDoctor = true);
                            item.addEventListener('click', function (e) {
                                e.preventDefault();
                                editDoctorInput.value = this.dataset.name;
                                editDoctorIdInput.value = this.dataset.id;
                                editDoctorTypeInput.value = this.dataset.type;
                                editDoctorBox.style.display = 'none';
                            });

                            editDoctorBox.appendChild(item);
                        });

                        editDoctorBox.style.display = 'block';
                    } else {
                        editDoctorBox.style.display = 'none';
                    }
                });
        });

        editDoctorInput.addEventListener('blur', () => {
            setTimeout(() => {
                if (!isMouseDownOnEditDoctor) {
                    editDoctorBox.style.display = 'none';
                }
                isMouseDownOnEditDoctor = false;
            }, 200);
        });

        // ====================== OPEN EDIT MODAL ======================
        $(document).on('click', '.editAppointmentBtn', function () {
            const id = $(this).data('id');

            $.ajax({
                url: `/admin/appointments/${id}`,
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    console.log('Appointment data:', data); // Debug log
                    
                    $('#editAppointmentForm').attr('action', '/admin/appointments/update/' + id);

                    // Patient
                    const patientName = data.patient?.name || data.name || '';
                    $('#edit_patient_name').val(patientName);
                    $('#edit_patient_id').val(data.patient_id);
                    $('#edit_phone').val(data.patient?.phone || data.phone || '');
                    $('#edit_name_hidden').val(patientName);

                    // Age and Age Type - Fixed the field IDs
                    $('#edit_age').val(data.age || '');
                    $('#edit_age_type').val(data.age_type || '');

                    // Doctor (use multiple fallbacks: data.doctor object or top-level fields)
                    const doctorName = data.doctor?.name || data.doctor_name || data.doctor?.full_name || '';
                    const doctorId = data.doctor?.id || data.doctor_id || data.doctor_id || '';
                    const doctorType = data.doctor?.doctor_type || data.doctor?.type || data.doctor_type || '';

                    $('#edit_doctor_name').val(doctorName);
                    $('#edit_doctor_id').val(doctorId);
                    $('#edit_doctor_type').val(doctorType);

                    // Others
                    $('#edit_date').val(data.date || '');
                    // Normalize time into HH:MM:SS (24-hour) to satisfy <input type="time" with seconds)
                    function pad(n) { return n.toString().padStart(2, '0'); }
                    function formatTimeForInput(timeStr) {
                        if (!timeStr) return '';
                        timeStr = timeStr.toString().trim();

                        // ISO datetime or 'YYYY-MM-DD HH:MM:SS'
                        // try to capture HH:MM:SS or HH:MM
                        let isoMatch = timeStr.match(/(\d{2}:\d{2}:\d{2})|(\d{2}:\d{2})/);
                        if (isoMatch && !/[AaPp][Mm]/.test(timeStr)) {
                            // If full HH:MM:SS matched use that, otherwise append :00
                            if (isoMatch[1]) return isoMatch[1];
                            if (isoMatch[2]) return isoMatch[2] + ':00';
                        }

                        // 12-hour with AM/PM, e.g., '02:36:53 PM' or '2:36 PM'
                        let m = timeStr.match(/(\d{1,2}):(\d{2})(?::(\d{2}))?\s*([APap][Mm])/);
                        if (m) {
                            let hr = parseInt(m[1], 10);
                            const min = m[2];
                            const sec = m[3] || '00';
                            const ampm = m[4].toLowerCase();
                            if (ampm === 'pm' && hr !== 12) hr += 12;
                            if (ampm === 'am' && hr === 12) hr = 0;
                            return pad(hr) + ':' + min + ':' + pad(sec);
                        }

                        // Fallback: match any H:MM(:SS) pattern
                        let any = timeStr.match(/(\d{1,2}):(\d{2})(?::(\d{2}))?/);
                        if (any) {
                            let hr = parseInt(any[1], 10);
                            const min = any[2];
                            const sec = any[3] || '00';
                            return pad(hr) + ':' + min + ':' + pad(sec);
                        }

                        return '';
                    }

                    $('#edit_time').val(formatTimeForInput(data.time || data.time_string || ''));
                    $('#edit_note').val(data.note || '');
                    $('#edit_status').val(data.status || '');
                    // Address
                    $('#edit_address').val(data.address || '');

                    $('#editAppointmentModal').modal('show');
                },
                error: function (xhr) {
                    console.error('Error loading appointment:', xhr.responseText);
                    alert('Failed to load appointment details.');
                }
            });
        });

        // Keep hidden name field in sync with patient name input
        $('#edit_patient_name').on('input', function() {
            $('#edit_name_hidden').val($(this).val());
        });
    });
</script>