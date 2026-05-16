    <!-- Create Appointment Modal -->
    <div class="modal fade" id="addAppointmentModal" tabindex="-1" aria-labelledby="addAppointmentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ url('admin/appointments/store') }}" method="POST" id="addAppointmentForm">
                    @csrf
<input type="hidden" id="appointment_id" name="appointment_id">
<meta name="csrf-token" content="{{ csrf_token() }}">

                    <div class="modal-header">
                        <h5 class="modal-title">Add Appointment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <!-- Patient Name + Phone -->
                        <div class="row mb-3">
                            <div class="col-md-6 position-relative">
                                <label for="patient_name">Patient Name</label>
                                <input type="text" class="form-control" id="patient_name" name="patient_name"
                                    autocomplete="off">
                                <input type="hidden" id="patient_id" name="patient_id">
                                <div id="patient_suggestions" class="dropdown-menu w-100" style="display: none;"></div>
                                <div id="patient_name_error" class="error-message"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="phone">Phone</label>
                                <input type="text" name="phone" id="appointmentPhone" class="form-control" maxlength="10">
                                <div id="phone_error" class="error-message"></div>
                            </div>
                        </div>

                        <!-- Date + Time -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Date</label>
                                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}">
                                <div id="date_error" class="error-message"></div>
                            </div>
                            <div class="col-md-6">
                                <label>Time</label>
                                    <!-- allow seconds by adding step=1 and defaulting to H:i:s -->
                                    <input type="time" name="time" class="form-control" value="{{ date('H:i:s') }}" step="1">
                                <div id="time_error" class="error-message"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Age</label>
                                <input type="text" name="age" id="ageDisplay" class="form-control">
                                <div id="age_error" class="error-message"></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="yearSelect">Age Type</label>
                                <select id="yearSelect" name="age_type" class="form-control">
                                    <option value="" hidden>Select</option>
                                    <option value="year" selected>Year</option>
                                    <option value="month">Month</option>
                                    <option value="day">Day</option>
                                </select>
                                <div id="age_type_error" class="error-message"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label>Address</label>
                                <input type="text" name="address" id="addressDisplay" class="form-control">
                                <div id="address_error" class="error-message"></div>
                            </div>

                        
                        </div>

                        <!-- Doctor + Doctor Type -->
                        <div class="mb-3 position-relative row">
                            <div class="col-md-6">
                                <label for="doctor_name">Doctor</label>
                                <input type="text" id="doctor_name" name="doctor_name" class="form-control"
                                    autocomplete="off">
                                <input type="hidden" id="doctor_id" name="doctor_id">
                                <div id="doctor_suggestions" class="dropdown-menu w-100" style="display: none;"></div>
                                <div id="doctor_name_error" class="error-message"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="doctor_type">Doctor Type</label>
                                <input type="text" id="doctor_type" name="doctor_type" class="form-control" readonly>
                            </div>
                        </div>

                        <!-- Note -->
                        <div class="mb-3">
                            <label>Note (optional)</label>
                            <textarea name="note" class="form-control" rows="1"></textarea>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label>Status</label>
                            <input type="hidden" name="status" value="scheduled">
                            <select class="form-control" disabled>
                                <option value="scheduled" selected>Scheduled</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button> 
                        {{-- <button type="button" class="btn btn-primary" id="printLetterHeadBtn">LetterHead</button>document.getElementById('printLetterHeadBtn') --}}
                        <button type="button" class="btn btn-primary" 
        id="printLetterHeadBtn" 
        data-appointment-id="{{ $appointment->id ?? '' }}">
    LetterHead
</button>
                            {{-- <button type="button" class="btn btn-primary" id="savePrintBtn">Save & Print</button> --}}

                  
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Styles -->
    <style>
        .dropdown-menu {
            max-height: 300px;
            overflow-y: auto;
            z-index: 1051;
        }

        .dropdown-item {
            cursor: pointer;
            padding: 0.5rem 1rem;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: none;
        }

        .form-control.error {
            /* border-color: #dc3545; */
            /* box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25); */
        }
    </style>

    <!-- Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // LetterHead button: save and print in one click
        
            // Form validation function
            function validateForm() {
                let isValid = true;
                clearAllErrors();

                // Patient Name validation
                const patientName = document.getElementById('patient_name').value.trim();
                if (!patientName) {
                    showError('patient_name', 'Patient Name is required');
                    isValid = false;
                }

                // Phone validation
                const phone = document.getElementById('appointmentPhone').value.trim();
                if (!phone) {
                    showError('appointmentPhone', 'Phone is required');
                    isValid = false;
                } else if (phone.length !== 10 || !/^\d{10}$/.test(phone)) {
                    showError('appointmentPhone', 'Phone must be 10 digits');
                    isValid = false;
                }

                // Date validation
                const date = document.querySelector('input[name="date"]').value;
                if (!date) {
                    showError('date', 'Date is required');
                    isValid = false;
                }

                // Time validation
                const time = document.querySelector('input[name="time"]').value;
                if (!time) {
                    showError('time', 'Time is required');
                    isValid = false;
                }

                // Age validation
                const age = document.getElementById('ageDisplay').value.trim();
                if (!age) {
                    showError('ageDisplay', 'Age is required');
                    isValid = false;
                } else if (isNaN(age) || age <= 0) {
                    showError('ageDisplay', 'Age must be a valid number');
                    isValid = false;
                }

                // Age Type validation
                const ageType = document.getElementById('yearSelect').value;
                if (!ageType) {
                    showError('yearSelect', 'Age Type is required');
                    isValid = false;
                }

                // Doctor validation
                const doctorName = document.getElementById('doctor_name').value.trim();
                if (!doctorName) {
                    showError('doctor_name', 'Doctor is required');
                    isValid = false;
                }

                return isValid;
            }

            function showError(fieldId, message) {
                const field = document.getElementById(fieldId);
                const errorDiv = document.getElementById(fieldId + '_error') || 
                            document.getElementById(fieldId.replace('appointment', '').toLowerCase() + '_error') ||
                            document.getElementById(fieldId.replace('Display', '').toLowerCase() + '_error') ||
                            document.getElementById(fieldId.replace('yearSelect', 'age_type') + '_error');
                
                if (field) {
                    field.classList.add('error');
                }
                if (errorDiv) {
                    errorDiv.textContent = message;
                    errorDiv.style.display = 'block';
                }
            }

            function clearAllErrors() {
                // Remove error classes from form controls
                document.querySelectorAll('.form-control.error').forEach(el => {
                    el.classList.remove('error');
                });
                
                // Hide all error messages
                document.querySelectorAll('.error-message').forEach(el => {
                    el.style.display = 'none';
                    el.textContent = '';
                });
            }

            // Add form submit event listener
            document.getElementById('addAppointmentForm').addEventListener('submit', function(e) {
                if (!validateForm()) {
                    e.preventDefault();
                    return false;
                }
            });

            // Clear errors when user starts typing
            document.querySelectorAll('.form-control').forEach(input => {
                input.addEventListener('input', function() {
                    if (this.classList.contains('error')) {
                        this.classList.remove('error');
                        const errorDiv = document.getElementById(this.id + '_error') || 
                                    document.getElementById(this.id.replace('appointment', '').toLowerCase() + '_error') ||
                                    document.getElementById(this.id.replace('Display', '').toLowerCase() + '_error') ||
                                    document.getElementById(this.id.replace('yearSelect', 'age_type') + '_error');
                        if (errorDiv) {
                            errorDiv.style.display = 'none';
                        }
                    }
                });
            });

            // PATIENT autocomplete — only when input is typed
            setupAutocomplete({
                inputId: 'patient_name',
                hiddenId: 'patient_id',
                dropdownId: 'patient_suggestions',
                url: '/admin/patients/search',
                valueFields: ['name', 'phone'],
                triggerOnFocus: false,
                onSelect: function (item) {
                        document.getElementById('appointmentPhone').value = item.phone;
                    if (item.age && !isNaN(item.age)) {
                        document.getElementById('ageDisplay').value = item.age;
                    } else if (item.date_of_birth) {
                        const age = calculateAge(item.date_of_birth);
                        document.getElementById('ageDisplay').value = age;
                    } else {
                        document.getElementById('ageDisplay').value = '';
                    }
                    // Set age type if available
                    if (item.age_type) {
                        document.getElementById('yearSelect').value = item.age_type;
                    } else {
                        document.getElementById('yearSelect').value = '';
                    }
                        // Set address if available
                        if (item.address) {
                            document.getElementById('addressDisplay').value = item.address;
                        } else {
                            document.getElementById('addressDisplay').value = '';
                        }
                }
            });

            // DOCTOR autocomplete — always fetch all doctors, on focus and input (show all suggestions)
            setupAutocomplete({
                inputId: 'doctor_name',
                hiddenId: 'doctor_id',
                dropdownId: 'doctor_suggestions',
                url: '/admin/doctors/search',
                valueFields: ['name', 'doctor_type'],
                triggerOnFocus: true,
                forceQueryEmpty: true,  // Always fetch all doctors
                onSelect: function (item) {
                    document.getElementById('doctor_type').value = item.doctor_type || '';
                }
            });

            // Clear doctor_type & doctor_id when user types in doctor_name without selection
            const doctorInput = document.getElementById('doctor_name');
            doctorInput.addEventListener('input', function () {
                document.getElementById('doctor_type').value = '';
                document.getElementById('doctor_id').value = '';
            });

            function setupAutocomplete({ inputId, hiddenId, dropdownId, url, valueFields, triggerOnFocus = false, onSelect = null, forceQueryEmpty = false }) {
                const input = document.getElementById(inputId);
                const hidden = document.getElementById(hiddenId);
                const dropdown = document.getElementById(dropdownId);
                let mouseDown = false;

                if (!input) return;

                input.addEventListener('input', function () {
                    const queryToSend = forceQueryEmpty ? '' : this.value.trim();
                    fetchSuggestions(queryToSend);
                });

                if (triggerOnFocus) {
                    input.addEventListener('focus', function () {
                        const queryToSend = forceQueryEmpty ? '' : this.value.trim();
                        fetchSuggestions(queryToSend);
                    });
                }

                input.addEventListener('blur', function () {
                    setTimeout(() => {
                        if (!mouseDown) dropdown.style.display = 'none';
                        mouseDown = false;
                    }, 200);
                });

                function fetchSuggestions(query) {
                    fetch(`${url}?query=${encodeURIComponent(query)}`)
                        .then(res => res.json())
                        .then(data => {
                            dropdown.innerHTML = '';
                            if (data.length) {
                                data.forEach(item => {
                                    const a = document.createElement('a');
                                    a.href = '#';
                                    a.classList.add('dropdown-item');
                                    a.textContent = valueFields.map(f => item[f]).join(' - ');
                                    a.dataset.id = item.id;

                                    a.addEventListener('mousedown', () => mouseDown = true);
                                    a.addEventListener('click', function (e) {
                                        e.preventDefault();
                                        input.value = item.name;
                                        hidden.value = item.id;
                                        if (onSelect) onSelect(item);
                                        dropdown.style.display = 'none';
                                        mouseDown = false;
                                    });

                                    dropdown.appendChild(a);
                                });
                                dropdown.style.display = 'block';
                            } else {
                                dropdown.style.display = 'none';
                            }
                        });
                }
            }

            // Auto-fill doctor if logged-in user is a doctor
            @if(auth()->check() && auth()->user()->role == 0)
                document.getElementById('doctor_name').value = "{{ auth()->user()->name }}";
                document.getElementById('doctor_id').value = "{{ auth()->user()->id }}";
                document.getElementById('doctor_type').value = "{{ auth()->user()->doctor_type ?? '' }}";
            @endif

            function calculateAge(dob) {
                const birthDate = new Date(dob);
                const today = new Date();
                let age = today.getFullYear() - birthDate.getFullYear();
                const m = today.getMonth() - birthDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                return age;
            }
        });
    </script>
    <!-- QZ removed (not used) -->
    <script>
        // Print LetterHead (Modal Button) — delegated handler
        // Uses event delegation so it works even if modal is injected dynamically.
        // ==========================
        (function() {
            console.debug('LetterHead: setting up delegated click listener');

            document.addEventListener('click', function (e) {
                // Find the closest element matching the button id
                let target = null;
                try {
                    if (e.target && e.target.closest) {
                        target = e.target.closest('#printLetterHeadBtn');
                    } else if (e.target && e.target.id === 'printLetterHeadBtn') {
                        target = e.target;
                    }
                } catch (err) {
                    console.error('LetterHead: delegation error', err);
                    return;
                }

                if (!target) return; // not our button
                e.preventDefault();
                console.debug('LetterHead: click detected', target);

                const form = document.getElementById('addAppointmentForm');
                if (!form) {
                    console.debug('LetterHead: addAppointmentForm not found');
                    return;
                }

                // Validate form using browser's built-in checkValidity
                if (!form.checkValidity()) {
                    console.debug('LetterHead: form invalid; running reportValidity');
                    form.reportValidity();
                    return;
                }

                const formData = new FormData(form);
                console.debug('LetterHead: posting to', form.action);

                // AJAX save appointment
                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(function (res) {
                    console.debug('LetterHead: save response status', res.status);
                    return res.json().catch(function (err) {
                        console.error('LetterHead: failed to parse save JSON', err);
                        throw err;
                    });
                })
                .then(function (data) {
                    console.debug('LetterHead: save response data', data);
                    if (data && data.success && data.appointment_id) {
                        document.getElementById('appointment_id').value = data.appointment_id;
                        const lhUrl = '/admin/appointments/' + data.appointment_id + '/letterhead';
                        console.debug('LetterHead: fetching letterhead from', lhUrl);

                        return fetch(lhUrl)
                            .then(function (res) {
                                console.debug('LetterHead: letterhead fetch status', res.status);
                                return res.text();
                            })
                            .then(function (html) {
                                console.debug('LetterHead: letterhead HTML length', html ? html.length : 0);
                                // Print using hidden iframe
                                try {
                                    var iframe = document.createElement('iframe');
                                    iframe.style.position = 'absolute';
                                    iframe.style.width = '0';
                                    iframe.style.height = '0';
                                    iframe.style.border = '0';
                                    document.body.appendChild(iframe);

                                    var doc = iframe.contentWindow.document;
                                    doc.open();
                                    doc.write(html);
                                    doc.close();

                                    setTimeout(function() {
                                        try {
                                            iframe.contentWindow.focus();
                                            var printResult = iframe.contentWindow.print();
                                            console.debug('LetterHead: print invoked', printResult);
                                        } catch (printErr) {
                                            console.error('LetterHead: print error', printErr);
                                        }
                                        document.body.removeChild(iframe);

                                        sessionStorage.setItem('appointmentSuccess', 'Appointment saved and Letterhead printed successfully');
                                        window.location.href = '/admin/appointments/index';
                                    }, 500);
                                } catch (err) {
                                    console.error('LetterHead: error building iframe/printing', err);
                                    alert('Error printing Letterhead.');
                                }
                            });
                    } else {
                        console.error('LetterHead: save returned failure', data);
                        alert('Failed to save appointment. Please check your data.');
                    }
                })
                .catch(function (err) {
                    console.error('LetterHead: save error', err);
                    alert('Error saving appointment.');
                });
            });
        })();



    </script>
    <script>
    // Save & Print button: send form via AJAX to server-side printing endpoint
    (function(){
        const btn = document.getElementById('savePrintBtn');
        if (!btn) return;

        btn.addEventListener('click', function(e) {
            e.preventDefault();

            const form = document.getElementById('addAppointmentForm');
            if (!form) return;

            // Basic browser validation
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // Additional checks (mirror earlier validateForm rules)
            const phone = document.getElementById('appointmentPhone').value.trim();
            if (!/^[0-9]{10}$/.test(phone)) {
                alert('Phone must be 10 digits');
                return;
            }
            const age = document.getElementById('ageDisplay').value.trim();
            if (!age || isNaN(age) || Number(age) <= 0) {
                alert('Age is required and must be a valid number');
                return;
            }
            const doctorName = document.getElementById('doctor_name').value.trim();
            if (!doctorName) {
                alert('Doctor is required');
                return;
            }

            // Disable button while processing
            btn.disabled = true;
            const originalText = btn.textContent;
            btn.textContent = 'Saving & Printing...';

            const fd = new FormData(form);

            fetch('/admin/save-print', {
                method: 'POST',
                body: fd,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.textContent = originalText;

                if (data && data.success) {
                    // Optionally set appointment_id
                    if (data.appointment_id) {
                        document.getElementById('appointment_id').value = data.appointment_id;
                    }

                    // Server has attempted printing. Redirect back to index with message.
                    sessionStorage.setItem('appointmentSuccess', 'Appointment saved and printed successfully');
                    window.location.href = '/admin/appointments/index';
                } else {
                    console.error('Save & Print failed', data);
                    alert('Failed to save and print appointment.');
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.textContent = originalText;
                console.error(err);
                alert('Error saving and printing appointment.');
            });
        });
    })();
    </script>
