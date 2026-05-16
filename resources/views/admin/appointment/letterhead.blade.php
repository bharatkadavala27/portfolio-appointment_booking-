<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor's Letter Pad</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
<style>
    /* Basic Setup and Body Styles */
    body {
        background-color: #eef2f7;
        font-family: 'Lato', sans-serif;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #333;
        min-height: 100vh;
    }

    /* A4 Page Container - Fixed Height Layout */
    .page {
        background-color: #ffffff;
        width: 210mm;
        height: 297mm;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    /* Token Number - Top Right Corner */
    .token-number {
        position: absolute;
        top: 20px;
        right: 20px;
        background: #0d47a1;
        color: white;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        z-index: 10;
    }

    /* Decorative Shapes */
    .top-decoration {
        position: absolute;
        top: -80px;
        left: -80px;
        width: 400px;
        height: 250px;
        background: linear-gradient(to top right, rgba(205, 228, 245, 0), rgba(205, 228, 245, 0.7));
        border-radius: 50%;
        z-index: 0;
    }

    /* Header Section - Enhanced */
    header {
        padding: 40px 50px 20px 50px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        position: relative;
        z-index: 2;
        flex-shrink: 0;
        /* height: 160px; */
    }

    .doctor-hospital-info {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        height: 100%;
        flex: 1;
    }

    .doctor-details {
        margin-bottom: 15px;
    }

    .doctor-details h1 {
        font-size: 28px;
        color: #0d47a1;
        margin: 0;
        font-weight: 900;
    }

    .doctor-details p {
        font-size: 14px;
        color: #555;
        margin: 5px 0 0 0;
        letter-spacing: 2px;
        font-weight: 700;
    }

    .hospital-info {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .hospital-info p {
        margin: 0;
        font-size: 13px;
        color: #666;
        line-height: 1.4;
    }

    .hospital-info .address {
        font-weight: 600;
        color: #444;
    }

    .hospital-info .phone {
        font-weight: 600;
        color: #0d47a1;
    }

  

    .hospital-logo {
        display: flex;
        align-items: center;
    }

    .hospital-logo img {
        width: 120px;
        height: auto;
        max-height: 120px;
        object-fit: contain;
    }

    .hospital-logo svg {
        width: 50px;
        height: auto;
        color: #0d47a1;
    }

    /* Horizontal Divider after header */
    .header-divider {
        width: 100%;
        height: 3px;
        background: linear-gradient(to right, #0d47a1, #42a5f5, #0d47a1);
        margin: 0;
        flex-shrink: 0;
    }

    /* Main Content Area - Flexible Height */
    main {
        flex: 1;
        padding: 30px 50px 20px 50px;
        position: relative;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .watermark {
        position: absolute;
        top: 64%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 0;
    }

    .watermark img {
        width: 350px;
        height: auto;
        opacity: 0.06;
        color: #42a5f5;
    }

    .patient-info {
        position: relative;
        z-index: 1;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .info-row {
        display: flex;
        align-items: center;
        margin-bottom: 4px;
        font-size: 16px;
    }

    .info-row label {
        flex-shrink: 0;
        margin-right: 15px;
        min-width: 120px;
        font-weight: bold;
        color: #444;
    }

    .info-row .line {
        flex-grow: 1;
        border-bottom: 1px solid #ccc;
        height: 1px;
        min-height: 25px;
        display: flex;
        align-items: flex-end;
        padding-bottom: 3px;
        font-size: 14px;
    }

    .info-row.half {
        display: flex;
        justify-content: space-between;
    }

    .info-row.half .field {
        display: flex;
        align-items: baseline;
        width: 48%;
    }

    /* Patient Details Divider */
    .patient-divider {
        width: 100%;
        height: 1px;
        background: linear-gradient(to right, transparent, #ccc, transparent);
        margin: 20px 0;
        flex-shrink: 0;
    }

    /* Content/Prescription Area - Flexible */
    .content-area {
        margin: 20px 0;
        flex: 1;
        position: relative;
        z-index: 1;
        line-height: 1.8;
        font-size: 14px;
        overflow: hidden;
        min-height: 200px;
        border: 1px dashed #ddd;
        border-radius: 5px;
        padding: 20px;
        background: rgba(248, 250, 252, 0.5);
    }

    .content-placeholder {
        color: #999;
        font-style: italic;
        text-align: center;
        margin-top: 60px;
    }

    /* Signature Area - Fixed Height */
    .signature-area {
        padding: 20px 50px;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        position: relative;
        z-index: 1;
        flex-shrink: 0;
        height: 30px;
    }

    .signature-line {
        width: 250px;
        border-bottom: 1px solid #333;
    }

    .signature-area p {
        margin-top: 8px;
        font-size: 12px;
        letter-spacing: 1px;
        color: #555;
        font-weight: 600;
    }

    .signature-area img {
        max-width: 200px;
        max-height: 60px;
        object-fit: contain;
    }

    /* Footer Section - Fixed Height */
    footer {
        position: relative;
        width: 100%;
        overflow: hidden;
        flex-shrink: 0;
        height: 120px;
        margin-top: auto;
    }

    .footer-wave {
        position: absolute;
        top: -80px;
        left: 0;
        width: 100%;
        z-index: 0;
    }

    .footer-content {
        position: relative;
        background: #1976d2;
        color: white;
        padding: 20px 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        z-index: 1;
        height: 100%;
        box-sizing: border-box;
    }

    .hospital-brand h2 {
        margin: 0;
        font-size: 24px;
        font-weight: 900;
    }

    .hospital-brand p {
        margin: 0;
        font-size: 12px;
        letter-spacing: 1px;
    }

    .divider {
        width: 1.5px;
        height: 50px;
        background-color: rgba(255, 255, 255, 0.7);
        margin: 0 10px;
    }

    .contact-details {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px 10px;
        font-size: 12px;
    }

    .contact-item {
        display: flex;
        align-items: center;
    }

    .contact-item .icon {
        width: 20px;
        height: 20px;
        margin-right: 10px;
    }

    /* Print-specific styles */
    @media print {
        body {
            background-color: #fff;
            padding: 0;
            min-height: auto;
        }

        .page {
            box-shadow: none;
            width: 100%;
            height: 100vh;
        }

        header, footer {
            break-inside: avoid;
        }

        .watermark img {
            width: 350px;
            height: auto;
            opacity: 0.06;
            color: #42a5f5;
        }

        .watermark {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
    @media print {
    img {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .watermark img {
        opacity: 0.06 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .hospital-logo img {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}


    @page {
        size: A4;
        margin: 0;
    }
</style>
</head>
<body>

  <div class="page">
    <!-- Token Number in Top Right Corner -->
    <div class="token-number">
      #{{ $appointment->token_number ?? '44' }}
    </div>

    <div class="top-decoration"></div>

    <header>
      <div class="doctor-hospital-info">
        <div class="doctor-details">
          <h1>{{ $doctor->name ?? 'Dr. Doctor Name' }}</h1>
          <p>{{ $doctor->doctor_type ?? 'QUALIFICATION' }}</p>
        </div>
        <div class="hospital-info">
          <p class="address">{{ $hospital->address ?? 'Hospital Address, City, State - Pincode' }}</p>
          <p class="phone">📞 {{ $hospital->phone ?? '+91-XXXXXXXXXX' }}</p>
        </div>
      </div>
      
      
      <div class="hospital-logo">
        @if(!empty($hospital->logo) && file_exists(public_path('uploads/hospitals/' . $hospital->logo)))
          <img src="{{ asset('uploads/hospitals/' . $hospital->logo) }}" alt="{{ $hospital->name ?? 'Hospital' }} Logo">
        @else
          <!-- Default logo placeholder -->
          <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="60" cy="60" r="50" fill="#0d47a1" opacity="0.1"/>
            <path d="M60 20L60 100M20 60L100 60" stroke="#0d47a1" stroke-width="8" stroke-linecap="round"/>
            <circle cx="60" cy="60" r="45" stroke="#0d47a1" stroke-width="2"/>
          </svg>
        @endif
      </div>
    </header>

    <!-- Header Divider -->
    <div class="header-divider"></div>

    <main>
      <div class="watermark">
        @if(!empty($hospital->logo) && file_exists(public_path('uploads/hospitals/' . $hospital->logo)))
          <img src="{{ asset('uploads/hospitals/' . $hospital->logo) }}" alt="Watermark Logo">
        @else
          <!-- Default watermark -->
          <svg width="350" height="350" viewBox="0 0 350 350" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="175" cy="175" r="150" fill="#42a5f5" opacity="0.03"/>
            <path d="M175 50L175 300M50 175L300 175" stroke="#42a5f5" stroke-width="20" stroke-linecap="round" opacity="0.05"/>
            <circle cx="175" cy="175" r="140" stroke="#42a5f5" stroke-width="4" opacity="0.05"/>
          </svg>
        @endif
      </div>

      <div class="patient-info">
        <div class="info-row">
          <label>Patient Name:</label>
          <div class="line">{{ $appointment->patient->name ?? '' }}</div>
        </div>
        <div class="info-row">
          <label>Address:</label>
          <div class="line">{{ $appointment->patient->address ?? '' }}</div>
        </div>
        <div class="info-row half">
          <div class="field">
            <label>Age:</label>
           <div class="line">{{ $appointment->patient->age ?? '' }} {{ $appointment->patient->age_type ?? '' }}</div>
          </div>
          <div class="field">
            <label>Date:</label>
            <div class="line">{{ $appointment->patient->date ?? date('d/m/Y') }}</div>
          </div>
        </div>
        <div class="info-row">
          <label>Diagnosis:</label>
          <div class="line">{{ $appointment->note ?? '' }}</div>
        </div>

        <!-- Patient Details Divider -->
        {{-- <div class="patient-divider"></div> --}}

      
      </div>
    </main>

    <div class="signature-area">
      @if($doctor->signature && file_exists(public_path('uploads/signatures/' . $doctor->signature)))
        <img src="{{ asset('uploads/signatures/' . $doctor->signature) }}" alt="Doctor Signature">
      @else
        <div class="signature-line"></div>
      @endif
      <p>{{ $doctor->name ?? 'DOCTOR NAME' }}</p>
    </div>

    <footer>
      <div class="footer-wave">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
          <path fill="#1976d2" fill-opacity="1" d="M0,128L60,149.3C120,171,240,213,360,208C480,203,600,149,720,138.7C840,128,960,160,1080,165.3C1200,171,1320,149,1380,138.7L1440,128L1440,320L0,320Z"></path>
        </svg>
      </div>
      <div class="footer-content">
        <div class="hospital-brand">
          <h2>{{ strtoupper($hospital->name ?? 'HOSPITAL NAME') }}</h2>
          <p>{{ strtoupper($hospital->slogan ?? 'HEALTHCARE EXCELLENCE') }}</p>
        </div>
        <div class="divider"></div>
        <div class="contact-details">
          <span>📞 {{ $hospital->phone ?? 'Phone Number' }}</span>
          <span>✉ {{ $hospital->email ?? 'Email Address' }}</span>
          <span>📍 {{ $hospital->address ?? 'Hospital Address' }}</span>
          <span>🌐 {{ $hospital->website ?? 'www.website.com' }}</span>
        </div>
      </div>
    </footer>
  </div>
</body>
</html>