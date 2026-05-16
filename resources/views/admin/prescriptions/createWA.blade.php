@extends('layouts.admin')

@section('content')

    <div class="card">
        <div class="card-header">Create Prescription</div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/admin/prescriptions/store-wa') }}" method="POST" id="prescriptionForm" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="patient_id" id="patient_id" value="{{ $patient->id ?? '' }}">

                {{-- Patient Name with AJAX suggestion --}}
                <div class="row mb-3">
                    <div class="col-md-6 position-relative">
                        <label for="patient_name">Patient Name</label>
                        <input type="text" name="patient_name" id="patient_name" class="form-control" autocomplete="off"
                            value="{{ old('patient_name', $patient->name ?? '') }}">
                        <div id="patient_suggestions" class="dropdown-menu w-100" style="display: none;"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="patient_phone">Phone</label>
                        <input type="text" name="patient_phone" id="patient_phone" class="form-control" maxlength="10"
                            value="{{ old('patient_phone', $patient->phone ?? '') }}" onkeypress="validatePhone(event)"
                            oninput="enforcePhoneLength(this)">
                        <small id="patientPhoneError" class="text-danger d-none">Phone number must be 10 digits.</small>
                    </div>
                </div>

                {{-- Age and Joining Date --}}
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="address">Address</label>
                        <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $patient->address ?? '') }}">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="age">Age</label>
                        <input type="number" id="age" name="age" class="form-control" min="0" max="150" value="{{ old('age', $patient->age ?? '') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="age_type">Age Type</label>
                        <select id="age_type" name="age_type" class="form-control">
                            <option value="" hidden>Select</option>
                            <option value="year" {{ old('age_type', $patient->age_type ?? 'year') == 'year' ? 'selected' : '' }}>Year</option>
                            <option value="month" {{ old('age_type', $patient->age_type ?? '') == 'month' ? 'selected' : '' }}>Month</option>
                            <option value="day" {{ old('age_type', $patient->age_type ?? '') == 'day' ? 'selected' : '' }}>Day</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="joining_date">Date of Joining</label>
                        <input type="date" name="joining_date" id="joining_date" class="form-control" value="{{ old('joining_date', isset($patient->created_at) ? \Carbon\Carbon::parse($patient->created_at)->format('Y-m-d') : \Carbon\Carbon::now()->format('Y-m-d')) }}">
                    </div>
                </div>

                {{-- Diagnosis and Notes --}}
                <div class="mb-3">
                    <label for="diagnosis">Diagnosis</label>
                    <textarea name="diagnosis" id="diagnosis" class="form-control">{{ old('diagnosis') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="notes">Notes</label>
                    <textarea name="notes" id="notes" class="form-control">{{ old('notes') }}</textarea>
                </div>

                  {{-- File Upload --}}
    <div class="mb-3">
        <label for="attachments">Attach Files (Reports, Scans, etc.)</label>
        <input type="file" name="attachments[]" id="attachments" class="form-control" multiple>
        <small class="text-muted">You can upload multiple files (PDF, JPG, PNG, etc.)</small>
    </div>

                <hr>
                <h5>Medicines</h5>
                <div id="medicineRepeater">
                    @if(old('medicines'))
                        {{-- Rows will be rendered by JS below --}}
                    @else
                        <div class="medicine-group row mb-2">
                            <div class="col-md-3 position-relative">
                                <input type="text" class="form-control medicine-input" name="medicines[0][medicine_name]"
                                    placeholder="Search Medicine" autocomplete="off">
                                <input type="hidden" name="medicines[0][medicine_id]" class="medicine-id">
                                <div class="autocomplete-suggestions"></div>
                            </div>
                            <div class="col-md-2 position-relative">
                                <input type="text" class="form-control dosage-input" name="medicines[0][dosage]"
                                    placeholder="Dosage" autocomplete="off">
                                <div class="autocomplete-suggestions"></div>
                            </div>
                            <div class="col-md-2 position-relative">
                                <input type="text" class="form-control days-input" name="medicines[0][duration]"
                                    placeholder="Days" autocomplete="off">
                                <div class="autocomplete-suggestions"></div>
                            </div>
                            <div class="col-md-3 position-relative">
                                <input type="text" name="medicines[0][instruction]" class="form-control instruction-input"
                                    placeholder="Instruction" autocomplete="off">
                                <div class="autocomplete-suggestions"></div>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger remove-medicine">Remove</button>
                            </div>
                        </div>
                    @endif
                </div>

                <button type="button" class="btn btn-info mb-3" id="addMedicine">Add Another Medicine</button>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Save Prescription</button>
                </div>
                <div class="mt-3">

                </div>
            </form>
        </div>
    </div>

    <style>
        .dropdown-menu {
            max-height: 300px;
            overflow-y: auto;
        }

        .dropdown-item {
            cursor: pointer;
            padding: 0.5rem 1rem;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        input[readonly] {
            background-color: #f8f9fa;
            cursor: not-allowed;
        }

        .autocomplete-suggestions {
            position: absolute;
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            z-index: 9999;
            width: calc(100% - 2px);
            max-height: 200px;
            overflow-y: auto;
            display: none;
            margin-top: -1px;
        }

        .autocomplete-suggestions div {
            padding: 8px 12px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }

        .autocomplete-suggestions div:last-child {
            border-bottom: none;
        }

        .autocomplete-suggestions div:hover,
        .autocomplete-suggestions div.active {
            background: #f5f5f5;
        }

        .autocomplete-suggestions .text-muted {
            color: #6c757d;
            cursor: default;
        }

        .autocomplete-suggestions .text-danger {
            color: #dc3545;
            cursor: default;
        }
    </style>

    <script>
        // Phone validation
        function validatePhone(event) {
            var char = String.fromCharCode(event.which);
            if (!char.match(/[0-9]/)) {
                event.preventDefault();
            }
        }

        function enforcePhoneLength(input) {
            let phoneError = document.getElementById("patientPhoneError");
            input.value = input.value.replace(/\D/g, ''); // Remove non-digits
            phoneError.classList.toggle("d-none", input.value.length === 10);
        }

        // Medicine repeater
        let medicineIndex = 1;

        document.getElementById('addMedicine').addEventListener('click', function () {
            const row = document.createElement('div');
            row.classList.add('medicine-group', 'row', 'mb-2');
            row.innerHTML = `
                <div class="col-md-3 position-relative">
                    <input type="text" class="form-control medicine-input" name="medicines[${medicineIndex}][medicine_name]" placeholder="Search Medicine" autocomplete="off" >
                    <input type="hidden" name="medicines[${medicineIndex}][medicine_id]" class="medicine-id">
                    <div class="autocomplete-suggestions"></div>
                </div>
                <div class="col-md-2 position-relative">
                    <input type="text" class="form-control dosage-input" name="medicines[${medicineIndex}][dosage]" placeholder="Dosage" autocomplete="off" >
                    <div class="autocomplete-suggestions"></div>
                </div>
                <div class="col-md-2 position-relative">
                    <input type="text" class="form-control days-input" name="medicines[${medicineIndex}][duration]" placeholder="Days" autocomplete="off" >
                    <div class="autocomplete-suggestions"></div>
                </div>
                <div class="col-md-3 position-relative">
                    <input type="text" name="medicines[${medicineIndex}][instruction]" class="form-control instruction-input" placeholder="Instruction" autocomplete="off">
                    <div class="autocomplete-suggestions"></div>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-medicine">Remove</button>
                </div>`;
            document.getElementById('medicineRepeater').appendChild(row);
            medicineIndex++;
        });

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-medicine')) {
                e.target.closest('.medicine-group').remove();
            }
        });

        // Medicine autocomplete
        $(document).on('input', '.medicine-input', function () {
            const input = $(this);
            const query = input.val().trim();
            const container = input.closest('.col-md-3');
            const suggestionBox = container.find('.autocomplete-suggestions');


            if (query.length === 0) {
                suggestionBox.hide();
                return;
            }

            suggestionBox.html('<div class="text-muted p-2">Searching...</div>').show();

            clearTimeout(input.data('timeout'));
            input.data('timeout', setTimeout(function () {
                $.ajax({
                    url: '{{ route("medicines.search") }}',
                    method: 'GET',
                    data: { query: query },
                    success: function (response) {
                        if (!Array.isArray(response)) {
                            suggestionBox.html('<div class="text-danger p-2">Invalid data format</div>').show();
                            return;
                        }

                        if (response.length === 0) {
                            suggestionBox.html('<div class="text-muted p-2">No medicines found</div>').show();
                            return;
                        }

                        let suggestions = '';
                        response.forEach(function (item) {
                            suggestions += `<div data-id="${item.id}" data-name="${item.name}">${item.label}</div>`;
                        });
                        suggestionBox.html(suggestions).show();
                    },
                    error: function () {
                        suggestionBox.html('<div class="text-danger p-2">Error loading results</div>').show();
                    }
                });
            }, 300));
        });

        $(document).on('click', '.autocomplete-suggestions div', function () {
            const selected = $(this);
            if (selected.hasClass('text-muted') || selected.hasClass('text-danger')) return;

            const container = selected.closest('.col-md-3');
            container.find('.medicine-input').val(selected.data('name'));
            container.find('.medicine-id').val(selected.data('id'));
            container.find('.autocomplete-suggestions').hide();
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest('.medicine-input, .autocomplete-suggestions').length) {
                $('.autocomplete-suggestions').hide();
            }
        });

        $(document).on('keydown', '.medicine-input', function (e) {
            const container = $(this).closest('.col-md-3');
            const suggestionBox = container.find('.autocomplete-suggestions');
            const suggestions = suggestionBox.find('div:not(.text-muted, .text-danger)');
            let active = suggestionBox.find('.active');

            if (!suggestionBox.is(':visible')) return;

            if (e.keyCode === 40) { // Down arrow
                e.preventDefault();
                if (!active.length) {
                    suggestions.first().addClass('active');
                } else {
                    active.removeClass('active');
                    if (active.next().length) {
                        active.next().addClass('active');
                    } else {
                        suggestions.first().addClass('active');
                    }
                }
            } else if (e.keyCode === 38) { // Up arrow
                e.preventDefault();
                if (!active.length) {
                    suggestions.last().addClass('active');
                } else {
                    active.removeClass('active');
                    if (active.prev().length) {
                        active.prev().addClass('active');
                    } else {
                        suggestions.last().addClass('active');
                    }
                }
            } else if (e.keyCode === 13) { // Enter
                e.preventDefault();
                if (active.length) {
                    container.find('.medicine-input').val(active.data('name'));
                    container.find('.medicine-id').val(active.data('id'));
                    suggestionBox.hide();
                }
            }
        });

        // Patient autocomplete
        const patientInput = document.getElementById('patient_name');
        const patientIdInput = document.getElementById('patient_id');
        const phoneInput = document.getElementById('patient_phone');
        const ageInput = document.getElementById('age');
        const ageTypeInput = document.getElementById('edit_age_type');
        const joiningDateInput = document.getElementById('joining_date');
        const suggestionsBox = document.getElementById('patient_suggestions');
        let isMouseDownOnSuggestion = false;

        function setReadonlyFields(state) {
            phoneInput.readOnly = state;
            // Always keep age and age_type editable
            ageInput.readOnly = false;
            document.getElementById('age_type').disabled = false;
            joiningDateInput.readOnly = state;
        }

        document.addEventListener('click', function (e) {
            if (!patientInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
                suggestionsBox.style.display = 'none';
            }   
        });

        patientInput.addEventListener('input', function () {
            fetchPatients(this.value.trim());
            patientIdInput.value = '';
            phoneInput.value = '';
            ageInput.value = '';
            document.getElementById('age_type').value = '';
            joiningDateInput.value = '';
            // Clear address when typing new name
            const addressInput = document.getElementById('address');
            if (addressInput) addressInput.value = '';
            setReadonlyFields(false);
        });

        patientInput.addEventListener('focus', function () {
            if (this.value.trim().length > 0) fetchPatients(this.value.trim());
        });

        function fetchPatients(query) {
            if (!query.length) {
                suggestionsBox.style.display = 'none';
                return;
            }
            fetch(`/admin/patients/search?query=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    suggestionsBox.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(patient => {
                            const item = document.createElement('a');
                            item.href = '#';
                            item.classList.add('dropdown-item');
                            item.textContent = `${patient.name} (${patient.phone})`;
                            item.addEventListener('mousedown', () => isMouseDownOnSuggestion = true);
                            item.addEventListener('click', e => {
                                e.preventDefault();
                                patientInput.value = patient.name;
                                patientIdInput.value = patient.id;
                                phoneInput.value = patient.phone;
                                ageInput.value = patient.age ?? '';
                                document.getElementById('age_type').value = patient.age_type ?? '';
                                joiningDateInput.value = patient.created_at ? patient.created_at.split('T')[0] : '';
                                // Populate address if available
                                const addressInput = document.getElementById('address');
                                if (addressInput) addressInput.value = patient.address ?? '';
                                setReadonlyFields(true);
                                suggestionsBox.style.display = 'none';
                                isMouseDownOnSuggestion = false;
                            });
                            suggestionsBox.appendChild(item);
                        });
                        suggestionsBox.style.display = 'block';
                    } else {
                        suggestionsBox.style.display = 'none';
                    }
                }).catch(console.error);
        }

        patientInput.addEventListener('blur', function () {
            setTimeout(() => {
                if (!isMouseDownOnSuggestion) suggestionsBox.style.display = 'none';
                isMouseDownOnSuggestion = false;
            }, 200);
        });

        // --- Medicine, Dosage, Duration, Instruction Suggestions ---
        function setupSuggestionInput(selector, field) {
            // Only keep for medicine_name and dosage
            if (field !== 'medicine_name' && field !== 'dosage') return;
            $(document).on('input', selector, function () {
                const input = $(this);
                const query = input.val().trim();
                const container = input.closest('.col-md-' + (field === 'instruction' ? '3' : '2'));
                let suggestionBox = container.find('.autocomplete-suggestions');
                if (!suggestionBox.length) {
                    suggestionBox = $('<div class="autocomplete-suggestions"></div>').appendTo(container);
                }
                if (query.length === 0) {
                    suggestionBox.hide();
                    return;
                }
                suggestionBox.html('<div class="text-muted p-2">Searching...</div>').show();
                clearTimeout(input.data('timeout'));
                input.data('timeout', setTimeout(function () {
                    $.ajax({
                        url: '/admin/medicine-suggestions',
                        method: 'GET',
                        data: { field: field, query: query },
                        success: function (response) {
                            if (!Array.isArray(response)) {
                                suggestionBox.html('<div class="text-danger p-2">Invalid data format</div>').show();
                                return;
                            }
                            if (response.length === 0) {
                                suggestionBox.html('<div class="text-muted p-2">No suggestions found</div>').show();
                                return;
                            }
                            let suggestions = '';
                            response.forEach(function (item) {
                                suggestions += `<div data-value="${item}">${item}</div>`;
                            });
                            suggestionBox.html(suggestions).show();
                        },
                        error: function () {
                            suggestionBox.html('<div class="text-danger p-2">Error loading results</div>').show();
                        }
                    });
                }, 300));
            });
            // Select suggestion
            $(document).on('click', selector + ' ~ .autocomplete-suggestions div', function () {
                const selected = $(this);
                if (selected.hasClass('text-muted') || selected.hasClass('text-danger')) return;
                const container = selected.closest('.col-md-' + (field === 'instruction' ? '3' : '2'));
                container.find(selector).val(selected.data('value'));
                container.find('.autocomplete-suggestions').hide();
            });
        }

        // Setup for only medicine_name and dosage
        setupSuggestionInput('.medicine-input', 'medicine_name');
        setupSuggestionInput('select[name*="[dosage]"]', 'dosage');

        // Hide suggestions on click outside
        $(document).on('click', function (e) {
            if (!$(e.target).closest('.autocomplete-suggestions, .medicine-input, select[name*="[dosage]"], select[name*="[duration]"], input[name*="[instruction]"]').length) {
                $('.autocomplete-suggestions').hide();
            }
        });

        function setupFieldAutocomplete(selector, field) {
            $(document).on('input', selector, function () {
                const input = $(this);
                const query = input.val().trim();
                const container = input.closest('.position-relative');
                let suggestionBox = container.find('.autocomplete-suggestions');
                if (!suggestionBox.length) {
                    suggestionBox = $('<div class="autocomplete-suggestions"></div>').appendTo(container);
                }
                if (query.length === 0) {
                    suggestionBox.hide();
                    return;
                }
                suggestionBox.html('<div class="text-muted p-2">Searching...</div>').show();
                clearTimeout(input.data('timeout'));
                input.data('timeout', setTimeout(function () {
                    $.ajax({
                        url: '/admin/medicine-field-suggestions',
                        method: 'GET',
                        data: { field: field, query: query },
                        success: function (response) {
                            if (!Array.isArray(response)) {
                                suggestionBox.html('<div class="text-danger p-2">Invalid data format</div>').show();
                                return;
                            }
                            if (response.length === 0) {
                                suggestionBox.html('<div class="text-muted p-2">No suggestions found</div>').show();
                                return;
                            }
                            let suggestions = '';
                            response.forEach(function (item) {
                                suggestions += `<div data-value="${item}">${item}</div>`;
                            });
                            suggestionBox.html(suggestions).show();
                        },
                        error: function () {
                            suggestionBox.html('<div class="text-danger p-2">Error loading results</div>').show();
                        }
                    });
                }, 300));
            });
            $(document).on('click', selector + ' ~ .autocomplete-suggestions div', function () {
                const selected = $(this);
                if (selected.hasClass('text-muted') || selected.hasClass('text-danger')) return;
                const container = selected.closest('.position-relative');
                container.find(selector).val(selected.data('value'));
                container.find('.autocomplete-suggestions').hide();
            });
        }
        setupFieldAutocomplete('.medicine-input', 'name');
        setupFieldAutocomplete('.dosage-input', 'dosage');
        $(document).on('click', function (e) {
            if (!$(e.target).closest('.autocomplete-suggestions, .medicine-input, .dosage-input, .days-input, .instruction-input').length) {
                $('.autocomplete-suggestions').hide();
            }
        });

        // --- Repopulate medicine fields after validation error ---
        $(function () {
            @if(old('medicines'))
                let oldMeds = @json(old('medicines'));
                $('#medicineRepeater').empty();
                Object.keys(oldMeds).forEach(function (i) {
                    let med = oldMeds[i];
                    let row = `<div class="medicine-group row mb-2">
                            <div class="col-md-3 position-relative">
                                <input type="text" class="form-control medicine-input" name="medicines[${i}][medicine_name]" value="${med.medicine_name ? med.medicine_name.replace(/&/g, '&amp;').replace(/\"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;') : ''}" placeholder="Search Medicine" autocomplete="off" required>
                                <input type="hidden" name="medicines[${i}][medicine_id]" class="medicine-id" value="${med.medicine_id ? med.medicine_id : ''}">
                                <div class="autocomplete-suggestions"></div>
                            </div>
                            <div class="col-md-2 position-relative">
                                <input type="text" class="form-control dosage-input" name="medicines[${i}][dosage]" value="${med.dosage ? med.dosage.replace(/&/g, '&amp;').replace(/\"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;') : ''}" placeholder="Dosage" autocomplete="off" required>
                                <div class="autocomplete-suggestions"></div>
                            </div>
                            <div class="col-md-2 position-relative">
                                <input type="text" class="form-control days-input" name="medicines[${i}][duration]" value="${med.duration ? med.duration.replace(/&/g, '&amp;').replace(/\"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;') : ''}" placeholder="Days" autocomplete="off" >
                                <div class="autocomplete-suggestions"></div>
                            </div>
                            <div class="col-md-3 position-relative">
                                <input type="text" name="medicines[${i}][instruction]" class="form-control instruction-input" value="${med.instruction ? med.instruction.replace(/&/g, '&amp;').replace(/\"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;') : ''}" placeholder="Instruction" autocomplete="off">
                                <div class="autocomplete-suggestions"></div>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger remove-medicine">Remove</button>
                            </div>
                        </div>`;
                    $('#medicineRepeater').append(row);
                });
                medicineIndex = Object.keys(oldMeds).length;
            @endif
        });

        // --- SUGGESTION KEYBOARD NAVIGATION ---
        $(document).on('keydown', '.medicine-input, .dosage-input, .days-input, .instruction-input', function (e) {
            const input = $(this);
            const container = input.closest('.position-relative, .col-md-3, .col-md-2');
            const suggestionBox = container.find('.autocomplete-suggestions:visible');
            const suggestions = suggestionBox.find('div:not(.text-muted, .text-danger)');
            let active = suggestionBox.find('.active');
            if (!suggestionBox.length || !suggestions.length) return;
            if (e.keyCode === 40) { // Down arrow
                e.preventDefault();
                if (!active.length) {
                    suggestions.first().addClass('active');
                } else {
                    active.removeClass('active');
                    if (active.next().length) {
                        active.next().addClass('active');
                    } else {
                        suggestions.first().addClass('active');
                    }
                }
                suggestionBox.find('.active')[0]?.scrollIntoView({ block: 'nearest' });
            } else if (e.keyCode === 38) { // Up arrow
                e.preventDefault();
                if (!active.length) {
                    suggestions.last().addClass('active');
                } else {
                    active.removeClass('active');
                    if (active.prev().length) {
                        active.prev().addClass('active');
                    } else {
                        suggestions.last().addClass('active');
                    }
                }
                suggestionBox.find('.active')[0]?.scrollIntoView({ block: 'nearest' });
            } else if (e.keyCode === 13) { // Enter
                if (active.length) {
                    e.preventDefault();
                    input.val(active.data('value'));
                    suggestionBox.hide();
                    // input.blur(); // Optional: remove focus after selection
                }
            }
        });

        // --- Dosage autocomplete ---
        $(document).on('input', '.dosage-input', function () {
            const input = $(this);
            const query = input.val().trim();
            const container = input.closest('.position-relative');
            let suggestionBox = container.find('.autocomplete-suggestions');
            if (!suggestionBox.length) {
                suggestionBox = $('<div class="autocomplete-suggestions"></div>').appendTo(container);
            }
            if (query.length === 0) {
                suggestionBox.hide();
                return;
            }
            suggestionBox.html('<div class="text-muted p-2">Searching...</div>').show();
            clearTimeout(input.data('timeout'));
            input.data('timeout', setTimeout(function () {
                $.ajax({
                    url: '/admin/dosage-suggestions',
                    method: 'GET',
                    data: { query: query },
                    success: function (response) {
                        if (!Array.isArray(response)) {
                            suggestionBox.html('<div class="text-danger p-2">Invalid data format</div>').show();
                            return;
                        }
                        if (response.length === 0) {
                            suggestionBox.html('<div class="text-muted p-2">No suggestions found</div>').show();
                            return;
                        }
                        let suggestions = '';
                        response.forEach(function (item) {
                            suggestions += `<div data-value="${item}">${item}</div>`;
                        });
                        suggestionBox.html(suggestions).show();
                    },
                    error: function () {
                        suggestionBox.html('<div class="text-danger p-2">Error loading results</div>').show();
                    }
                });
            }, 300));
        });
    </script>

@endsection