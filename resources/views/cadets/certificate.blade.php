<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NCC Certificate - {{ $cadet->name }} ({{ $cadet->roll_number }})</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        @page {
            size: A4 landscape;
            margin: 6mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #e9edf2;
            color: #1c2836;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Screen-only Top Toolbar */
        .cert-toolbar {
            background-color: #0d2b45;
            color: #ffffff;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .cert-canvas {
            display: flex;
            justify-content: center;
            padding: 28px 16px 44px;
        }

        /* Exact Landscape A4 Sheet */
        .cert-sheet {
            width: 285mm;
            min-height: 196mm;
            background-color: #fffdf7;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(13, 43, 69, 0.22);
            padding: 7mm;
            display: flex;
            flex-direction: column;
        }

        /* Top Tri-color NCC Bar */
        .cert-tricolor {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(
                90deg,
                #d32f2f 0%, #d32f2f 33.333%,
                #0d2b45 33.333%, #0d2b45 66.666%,
                #0288d1 66.666%, #0288d1 100%
            );
        }

        /* Bottom Tri-color NCC Bar */
        .cert-tricolor-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(
                90deg,
                #d32f2f 0%, #d32f2f 33.333%,
                #0d2b45 33.333%, #0d2b45 66.666%,
                #0288d1 66.666%, #0288d1 100%
            );
        }

        /* Double Formal Border */
        .cert-frame-outer {
            border: 3px solid #0d2b45;
            padding: 4px;
            flex: 1;
            display: flex;
            position: relative;
        }

        .cert-frame-inner {
            border: 1.6px solid #c5962c;
            padding: 9mm 13mm 8mm;
            flex: 1;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 2;
        }

        /* Decorative Corner Brackets */
        .corner {
            position: absolute;
            width: 22px;
            height: 22px;
            border: 3px solid #c5962c;
            z-index: 3;
        }
        .corner-tl { top: 8px; left: 8px; border-right: none; border-bottom: none; }
        .corner-tr { top: 8px; right: 8px; border-left: none; border-bottom: none; }
        .corner-bl { bottom: 8px; left: 8px; border-right: none; border-top: none; }
        .corner-br { bottom: 8px; right: 8px; border-left: none; border-top: none; }

        /* Centered Genuine NCC Watermark */
        .cert-watermark {
            position: absolute;
            top: 52%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 112mm;
            opacity: 0.055;
            pointer-events: none;
            z-index: 1;
        }

        /* Header */
        .cert-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1.5px solid #d5ccb4;
            padding-bottom: 10px;
            gap: 16px;
        }

        .cert-logo {
            height: 76px;
            width: auto;
            object-fit: contain;
        }

        .cert-org-title {
            font-family: 'Cinzel', serif;
            font-size: 24px;
            font-weight: 700;
            color: #0d2b45;
            letter-spacing: 1.5px;
            line-height: 1.15;
            margin: 0;
        }

        .cert-motto {
            font-size: 11.5px;
            font-weight: 600;
            color: #9e2a2b;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .cert-directorate {
            font-size: 12px;
            color: #425266;
            font-weight: 500;
            margin-top: 3px;
        }

        .cert-photo-box {
            width: 78px;
            height: 92px;
            border: 2px solid #0d2b45;
            padding: 2px;
            background: #ffffff;
            flex-shrink: 0;
        }

        .cert-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Title Banner */
        .cert-title-wrap {
            text-align: center;
            margin: 12px 0 8px;
        }

        .cert-badge-level {
            display: inline-block;
            background-color: #0d2b45;
            color: #f5c24b;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 4px 16px;
            border-radius: 999px;
            margin-bottom: 6px;
        }

        .cert-main-title {
            font-family: 'Cinzel', serif;
            font-size: 28px;
            font-weight: 700;
            color: #0d2b45;
            letter-spacing: 2px;
            margin: 0;
        }

        .cert-main-title span {
            color: #9e2a2b;
        }

        /* Certificate Body Copy */
        .cert-body {
            text-align: center;
            font-size: 15px;
            line-height: 1.75;
            color: #24303e;
            padding: 4px 16px;
        }

        .cert-cadet-name {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 38px;
            font-weight: 700;
            font-style: italic;
            color: #0d2b45;
            line-height: 1.1;
            margin: 4px 0 6px;
            border-bottom: 1.5px solid #c5962c;
            display: inline-block;
            padding: 0 28px 2px;
        }

        .cert-highlight {
            font-weight: 700;
            color: #0d2b45;
        }

        /* Details Strip */
        .cert-details-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            background: rgba(13, 43, 69, 0.035);
            border: 1px solid #d7ceb8;
            border-radius: 4px;
            padding: 9px 14px;
            margin: 10px 8px 6px;
            text-align: center;
        }

        .cert-detail-label {
            font-size: 9.5px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #607083;
            font-weight: 600;
        }

        .cert-detail-value {
            font-size: 12.5px;
            font-weight: 700;
            color: #0d2b45;
            margin-top: 2px;
        }

        .mono {
            font-family: 'IBM Plex Mono', monospace;
        }

        .cert-camps {
            text-align: center;
            font-size: 12px;
            color: #425266;
            margin: 4px 12px 0;
        }

        /* Footer & Signatures */
        .cert-footer {
            display: grid;
            grid-template-columns: 1.25fr 0.7fr 1fr 1fr;
            align-items: end;
            gap: 16px;
            margin-top: 14px;
            padding-top: 8px;
        }

        .cert-meta {
            font-size: 11px;
            color: #4a5968;
            line-height: 1.6;
        }

        .cert-seal {
            width: 74px;
            height: 74px;
            border-radius: 50%;
            border: 2px dashed #c5962c;
            background: radial-gradient(circle, #fff8e2 0%, #f7e6b0 100%);
            color: #0d2b45;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            text-align: center;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 0.7px;
            line-height: 1.25;
            text-transform: uppercase;
        }

        .cert-seal .seal-star {
            color: #9e2a2b;
            font-size: 12px;
            margin: 1px 0;
        }

        .cert-sig {
            text-align: center;
        }

        .cert-sig-line {
            border-top: 1.3px solid #0d2b45;
            margin-top: 28px;
            padding-top: 5px;
            font-size: 11.5px;
            font-weight: 700;
            color: #0d2b45;
        }

        .cert-sig-sub {
            font-size: 10px;
            color: #5a6a7b;
        }

        /* Print Media */
        @media print {
            body {
                background: #ffffff;
            }
            .cert-toolbar {
                display: none !important;
            }
            .cert-canvas {
                padding: 0;
            }
            .cert-sheet {
                box-shadow: none;
                width: 100%;
                min-height: 196mm;
                height: 196mm;
            }
        }
    </style>
</head>
<body>

    <!-- Screen-Only Action Toolbar -->
    <div class="cert-toolbar no-print">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ auth()->user()?->isUser() ? route('user.portal') : route('cadets.show', $cadet) }}" class="btn btn-sm btn-outline-light">
                <i class="bi bi-arrow-left me-1"></i> Back to Profile
            </a>
            <span class="small text-white-50">
                <i class="bi bi-patch-check-fill text-warning me-1"></i>
                Official Certificate Preview &middot; <strong class="text-white">{{ $cadet->certificate_number }}</strong>
            </span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-warning fw-semibold px-3" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i> Print / Save as PDF
            </button>
        </div>
    </div>

    <!-- Certificate Sheet -->
    <div class="cert-canvas">
        <div class="cert-sheet">
            <div class="cert-tricolor"></div>
            <div class="cert-tricolor-bottom"></div>

            <div class="cert-frame-outer">
                <div class="corner corner-tl"></div>
                <div class="corner corner-tr"></div>
                <div class="corner corner-bl"></div>
                <div class="corner corner-br"></div>

                <img src="{{ asset('images/ncc-logo.png') }}" alt="" class="cert-watermark" aria-hidden="true">

                <div class="cert-frame-inner">
                    <!-- Top Header -->
                    <div class="cert-header">
                        <img src="{{ asset('images/ncc-logo.png') }}" alt="National Cadet Corps Emblem" class="cert-logo">

                        <div class="text-center flex-grow-1">
                            <h1 class="cert-org-title">NATIONAL CADET CORPS</h1>
                            <div class="cert-motto">एकता और अनुशासन &bull; UNITY AND DISCIPLINE</div>
                            <div class="cert-directorate">
                                {{ $cadet->unit?->state ?? 'Gujarat' }} Directorate
                                @if ($cadet->unit?->group_hq)
                                    &bull; {{ $cadet->unit->group_hq }}
                                @endif
                                &bull; {{ $cadet->unit?->name ?? 'NCC Unit' }}
                            </div>
                        </div>

                        <div class="cert-photo-box">
                            <img src="{{ $cadet->photo_url }}" alt="{{ $cadet->name }}">
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="cert-title-wrap">
                        <div class="cert-badge-level">
                            {{ $cadet->wing }} Wing &bull; {{ $cadet->category }} Division
                        </div>
                        @if ($cadet->ncc_certificate !== 'None')
                            <h2 class="cert-main-title">CERTIFICATE <span>&ldquo;{{ $cadet->ncc_certificate }}&rdquo;</span></h2>
                        @else
                            <h2 class="cert-main-title">CERTIFICATE OF <span>COMPLETION</span></h2>
                        @endif
                    </div>

                    <!-- Body Statement -->
                    <div class="cert-body">
                        <div>This is to certify that</div>
                        <div class="cert-cadet-name">{{ $cadet->name }}</div>
                        <div>
                            holding the rank of <span class="cert-highlight">{{ $cadet->rank }}</span>
                            in the <span class="cert-highlight">{{ $cadet->wing }} Wing ({{ $cadet->category }})</span>,
                            enrolled at <span class="cert-highlight">{{ $cadet->college }}</span>
                            @if ($cadet->course)
                                ({{ $cadet->course }})
                            @endif
                            under <span class="cert-highlight">{{ $cadet->unit?->name ?? 'National Cadet Corps' }}</span>,
                            has successfully completed the prescribed NCC training curriculum and has been duly declared
                            <span class="cert-highlight">Passed Out</span>
                            @if ($cadet->ncc_certificate !== 'None')
                                with NCC <span class="cert-highlight">Certificate &ldquo;{{ $cadet->ncc_certificate }}&rdquo;</span> qualification.
                            @else
                                in recognition of dedicated service and discipline.
                            @endif
                        </div>
                    </div>

                    <!-- Structured Details Strip -->
                    <div class="cert-details-grid">
                        <div>
                            <div class="cert-detail-label">Roll No / Cadet ID</div>
                            <div class="cert-detail-value mono">{{ $cadet->roll_number }}</div>
                        </div>
                        <div>
                            <div class="cert-detail-label">Enrollment No</div>
                            <div class="cert-detail-value mono">{{ $cadet->enrollment_no ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <div class="cert-detail-label">Date of Birth</div>
                            <div class="cert-detail-value">{{ $cadet->date_of_birth?->format('d M, Y') ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <div class="cert-detail-label">Enrolled Since</div>
                            <div class="cert-detail-value">{{ $cadet->joined_date?->format('d M, Y') ?? 'N/A' }}</div>
                        </div>
                    </div>

                    @if ($cadet->camp_attended)
                        <div class="cert-camps">
                            <strong>Camps &amp; Expeditions Attended:</strong> {{ $cadet->camp_attended }}
                        </div>
                    @endif

                    <!-- Footer & Signatures -->
                    <div class="cert-footer">
                        <div class="cert-meta">
                            <div><strong>Certificate No:</strong> <span class="mono">{{ $cadet->certificate_number }}</span></div>
                            <div><strong>Date of Issue:</strong> {{ date('d F, Y') }}</div>
                            <div><strong>Place:</strong> {{ $cadet->unit?->district ?? 'Gujarat' }}, {{ $cadet->unit?->state ?? 'India' }}</div>
                        </div>

                        <div>
                            <div class="cert-seal">
                                <span>Verified</span>
                                <span class="seal-star">&#9733;</span>
                                <span>NCC<br>{{ $cadet->unit?->state ?? 'Gujarat' }}</span>
                            </div>
                        </div>

                        <div class="cert-sig">
                            <div class="cert-sig-line">Associate NCC Officer</div>
                            <div class="cert-sig-sub">{{ $cadet->college }}</div>
                        </div>

                        <div class="cert-sig">
                            <div class="cert-sig-line">Commanding Officer</div>
                            <div class="cert-sig-sub">{{ $cadet->unit?->name ?? 'NCC Battalion' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
