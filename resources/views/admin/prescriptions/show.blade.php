<div class="container">
    <div class="prescription-box">
        {{-- Hospital Header --}}
        <div class="header position-relative">
    <h1 class="hospital-name">{{$hospital->name}}</h1>
    <h4 class="prescription-title">Prescription </h4>


</div>


        {{-- Doctor and Patient Info --}}
        <div class="info-section">
            <div class="info-block">
                <h5>Doctor Information</h5>
                <p><strong>Doctor:</strong> {{ $doctor->name ?? 'Dr. Unknown' }}</p>
                <p><strong>Date:</strong> {{ $prescription->created_at->format('d-m-Y') }}</p>
                <p><strong>Time:</strong> {{ $prescription->created_at->format('h:i A') }}</p>
                 @if(isset($prescription->appointment->token_number))
                <p><strong>Token No. #</strong> {{ $prescription->appointment->token_number }}</p>
                @endif
            </div>
            <div class="info-block">
                <h5>Patient Information</h5>
                <p><strong>Patient:</strong> {{ $prescription->patient->name ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $prescription->patient->phone ?? 'N/A' }}</p>

                {{-- Age from direct column --}}
                <p><strong>Age:</strong> 
                    {{ $prescription->patient->age ?? 'N/A' }}
                    @if($prescription->patient->age)
                        @php
                            $type = $prescription->patient->age_type ?? 'year';
                            $typeLabel = $type === 'year' ? 'years' : ($type === 'month' ? 'months' : ($type === 'day' ? 'days' : $type));
                        @endphp
                        {{ ' ' . $typeLabel }}
                    @endif
                </p>
                
                {{-- Joining Date from created_at --}}
                <p><strong>Joining Date:</strong> {{ $prescription->patient->created_at ? $prescription->patient->created_at->format('d-m-Y') : 'N/A' }}</p>
            </div>
        </div>

        <hr>

        {{-- Diagnosis and Notes --}}
        <div class="content-section">
            <h5>Diagnosis</h5>
            <p class="content-text">{{ $prescription->diagnosis ?? 'N/A' }}</p>
        </div>

        <div class="content-section">
            <h5>Notes</h5>
            <p class="content-text">{{ $prescription->notes ?? 'No additional notes.' }}</p>
        </div>

        <hr>

        {{-- Medicines Table --}}
        <div class="table-section">
            <h5>Medicines Prescribed</h5>
            <div class="table-responsive">
                <table class="prescription-table">
                    <thead>
                        <tr>
                            <th>Medicine Name</th>
                            <th>Type</th>
                            <th>Dosage</th>
                            <th>Duration</th>
                            <th>Instructions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prescription->medicines as $medicine)
                            <tr>
                                <td>{{ $medicine->medicine->name ?? 'N/A' }}</td>
                                <td>{{ $medicine->medicine->type ?? 'N/A' }}</td>
                                <td>{{ $medicine->dosage ?? 'N/A' }}</td>
                                <td>{{ $medicine->duration ? $medicine->duration . ' days' : 'N/A' }}</td>
                                <td>{{ $medicine->instructions ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No medicines prescribed.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Signature --}}
        <div class="signature-section">
            <p><em>Signed by:</em> <strong>{{ $doctor->name ?? 'Dr. Unknown' }}</strong></p>
        </div>

        {{-- Action Buttons --}}
        <div class="action-buttons">
            <a href="{{ url('admin/prescriptions/sendWhatsapp/'. $prescription->id) }}"
               class="btn btn-whatsapp" target="_blank">
                <span class="whatsapp-icon">📱</span> Send via WhatsApp
            </a>
            <button class="btn btn-print" onclick="window.print()">
                🖨️ Print (A2)
            </button>
        </div>
    </div>
</div>

<style>
/* Reset and Base Styles */
*,
*::before,
*::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Roboto', Arial, sans-serif;
}

.content-text {
    font-size: 0.95rem;
    color: #444;
    line-height: 1.6;
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    border-left: 4px solid #007bff;
    word-wrap: break-word;
    overflow-wrap: break-word;
}



/* Container */
.container {
    max-width: 900px;
    margin: 2rem auto;
    padding: 0 1rem;
}

/* Prescription Box */
.prescription-box {
    background: #ffffff;
    border-radius: 12px;
    padding: 2rem;
    border: 1px solid #e0e0e0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease-in-out;
}



/* Header */
.header {
    text-align: center;
    margin-bottom: 2rem;
}

.hospital-name {
    font-size: 2rem;
    font-weight: 700;
    color: #1a3c5e;
    letter-spacing: 1px;
}

.prescription-title {
    font-size: 1.25rem;
    font-weight: 400;
    color: #6c757d;
    margin-top: 0.5rem;
}

/* Info Section */
.info-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-bottom: 2rem;
}

.info-block h5 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1a3c5e;
    margin-bottom: 0.75rem;
}

.info-block p {
    font-size: 0.95rem;
    color: #333;
    line-height: 1.6;
}

.info-block p strong {
    color: #1a3c5e;
}

/* Content Section */
.content-section {
    margin-bottom: 2rem;
}

.content-section h5 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1a3c5e;
    margin-bottom: 0.75rem;
}

.content-text {
    font-size: 0.95rem;
    color: #444;
    line-height: 1.6;
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    border-left: 4px solid #007bff;
}

/* Table Section */
.table-section {
    margin-bottom: 2rem;
}

.table-responsive {
    overflow-x: auto;
}

.prescription-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
}

.prescription-table th,
.prescription-table td {
    padding: 12px 15px;
    border: 1px solid #e0e0e0;
    text-align: left;
}

.prescription-table th {
    background: #007bff;
    color: #ffffff;
    font-weight: 600;
}

.prescription-table tbody tr {
    transition: background 0.2s ease;
}

.prescription-table tbody tr:hover {
    background: #f1faff;
}

.prescription-table tbody tr:nth-child(even) {
    background: #f8f9fa;
}

.prescription-table td.text-center {
    text-align: center;
    color: #6c757d;
}

/* Signature Section */
.signature-section {
    text-align: right;
    margin-top: 2rem;
    font-size: 0.95rem;
    color: #333;
}

.signature-section strong {
    color: #1a3c5e;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
    margin-top: 2rem;
}

.btn {
    padding: 14px 24px; /* increased */
    font-size: 1.25rem;  /* increased */
    border: none;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s ease, transform 0.2s ease;
    min-width: 190px;
}

.btn-whatsapp {
    background: #25D366;
    color: #ffffff;
}

.btn-whatsapp:hover {
    background: #1ebe57;
    transform: translateY(-2px);
}

.btn-print {
    background: #007bff;
    color: #ffffff;
}

.btn-print:hover {
    background: #0056b3;
    transform: translateY(-2px);
}

.whatsapp-icon {
    margin-right: 8px;
    font-size: 1.2rem;
}

/* HR Styling */
hr {
    border: none;
    border-top: 2px solid #e0e0e0;
    margin: 2rem 0;
}

/* Responsive Design */
@media (max-width: 768px) {
    .info-section {
        grid-template-columns: 1fr;
    }
    .prescription-box {
        padding: 1.5rem;
    }
    .hospital-name {
        font-size: 1.5rem;
    }
    .prescription-title {
        font-size: 1rem;
    }
        .btn {
        font-size: 1rem;
        padding: 14px;
        width: 100%;
    }
        .action-buttons {
        flex-direction: column;
        align-items: stretch;
    }
}

/* Print Styles */
@media print {
    @page {
        size: A2;
        margin: 5mm;
    }
    body {
        margin: 0;
        padding: 0;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
        font-family: 'Roboto', Arial, sans-serif;
    }
    .container {
        max-width: 100%;
        width: 100%;
        margin: 0;
        padding: 5mm;
    }
    .prescription-box {
        box-shadow: none;
        border: none;
        padding: 0;
        background: #ffffff;
        width: 100%;
        min-height: 90%;
    }
    .action-buttons {
        display: none;
    }
    hr {
        border-top: 2px solid #e0e0e0;
    }
    .content-text {
        border-left: 4px solid #007bff;
        padding: 1rem;
        background: #f8f9fa;
        color: #444;
    }
    .prescription-table th {
        background: #007bff;
        color: #ffffff;
    }
    .prescription-table tbody tr:nth-child(even) {
        background: #f8f9fa;
    }
    .prescription-table th,
    .prescription-table td {
        border: 1px solid #e0e0e0;
    }
    .hospital-name {
        color: #1a3c5e;
    }
    .prescription-title {
        color: #6c757d;
    }
    .info-block p strong,
    .signature-section strong {
        color: #1a3c5e;
    }
}
</style>