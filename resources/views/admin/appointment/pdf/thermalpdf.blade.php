<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Appointment Slip</title>
    <style>
        /* Thermal printer friendly styling (narrow width) */
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
            padding: 8px;
            width: 280px; /* typical thermal paper width */
        }

        .center { text-align: center; }
        .bold { font-weight: 700; }
        .muted { color: #666; font-size: 11px; }
        hr { border: none; border-top: 1px dashed #444; margin: 8px 0; }

        .clinic-name { font-size: 14px; margin-bottom: 2px; }
        .clinic-info { font-size: 11px; margin-bottom: 6px; }

        .section { margin-bottom: 6px; }
        .label { font-size: 11px; color: #222; }
        .value { font-size: 13px; font-weight: 600; }

        .token { font-size: 22px; letter-spacing: 2px; margin: 6px 0; }
        .footer { font-size: 11px; margin-top: 8px; }

        /* ensure printed page fits narrow width */
        @page { size: 80mm auto; margin: 0; }
        @media print {
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="center">
        <div class="clinic-name">{{ config('app.name', 'Clinic') }}</div>
        @if(!empty($clinic_address))
            <div class="clinic-info muted">{{ $clinic_address }}</div>
        @endif
        @if(!empty($clinic_phone))
            <div class="clinic-info muted">Phone: {{ $clinic_phone }}</div>
        @endif
    </div>

    <hr/>

    <div class="section">
        <div class="label">Patient</div>
        <div class="value">{{ $appointment->patient->name ?? $appointment->patient_name ?? 'N/A' }}</div>
    </div>

    <div class="section">
        <div class="label">Token</div>
        <div class="token center">{{ $appointment->token_number ?? '' }}</div>
    </div>

    <div class="section">
        <div class="label">Doctor</div>
        <div class="value">{{ $appointment->doctor->name ?? $appointment->doctor_name ?? 'N/A' }}</div>
    </div>

    <div class="section">
        <div class="label">Date / Time</div>
        <div class="value">{{ optional($appointment->date)->format('Y-m-d') ?? $appointment->date ?? '' }} {{ 
            \Carbon\Carbon::parse($appointment->time ?? '')->format('h:i A') ?? '' }}</div>
    </div>

    @if(!empty($appointment->note))
    <div class="section">
        <div class="label">Note</div>
        <div class="value">{{ $appointment->note }}</div>
    </div>
    @endif

    <hr/>

    <div class="center footer muted">
        <div>Thank you for choosing {{ config('app.name', 'Clinic') }}</div>
    </div>
</body>
</html>