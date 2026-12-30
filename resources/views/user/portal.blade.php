@extends('layouts.app')

@section('title', 'My Cadet Portal')

@section('styles')
<style>
    /* Genuine CR80 NCC ID Card Styles */
    .id-cards-wrapper {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
    }

    .ncc-id-card {
        width: 380px;
        height: 240px;
        background-color: #ffffff;
        border: 1.5px solid #0d2b45;
        border-radius: 10px;
        overflow: hidden;
        position: relative;
        display: flex;
        flex-direction: column;
        box-shadow: 0 8px 22px rgba(13, 43, 69, 0.16);
        font-family: 'Inter', sans-serif;
        color: #18222f;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .id-card-side-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: #64748b;
        text-align: center;
        margin-bottom: 6px;
    }

    .id-tricolor {
        height: 5px;
        width: 100%;
        flex-shrink: 0;
        background: linear-gradient(
            90deg,
            #d32f2f 0%, #d32f2f 33.333%,
            #0d2b45 33.333%, #0d2b45 66.666%,
            #0288d1 66.666%, #0288d1 100%
        );
    }

    .id-front-header {
        background: #0d2b45;
        color: #ffffff;
        padding: 7px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-shrink: 0;
    }

    .id-front-header img {
        height: 36px;
        width: auto;
        object-fit: contain;
        flex-shrink: 0;
    }

    .id-front-org {
        font-family: 'Rajdhani', sans-serif;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.8px;
        line-height: 1.05;
        margin: 0;
    }

    .id-front-sub {
        font-size: 8.5px;
        color: rgba(255, 255, 255, 0.82);
        letter-spacing: 0.4px;
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .id-tag-pill {
        background: #f5a623;
        color: #0d2b45;
        font-size: 7.5px;
        font-weight: 800;
        letter-spacing: 0.6px;
        padding: 2px 6px;
        border-radius: 3px;
        text-transform: uppercase;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .id-front-body {
        position: relative;
        flex: 1;
        display: flex;
        gap: 11px;
        padding: 10px 12px 6px;
        align-items: stretch;
        overflow: hidden;
    }

    .id-watermark {
        position: absolute;
        top: 52%;
        left: 58%;
        transform: translate(-50%, -50%);
        height: 118px;
        opacity: 0.06;
        pointer-events: none;
        z-index: 0;
    }

    .id-photo-col {
        width: 78px;
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        position: relative;
        z-index: 1;
    }

    .id-photo-frame {
        width: 76px;
        height: 92px;
        border: 1.5px solid #0d2b45;
        border-radius: 4px;
        padding: 2px;
        background: #ffffff;
    }

    .id-photo-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 2px;
    }

    .id-blood-pill {
        width: 100%;
        text-align: center;
        background: #fdf2f2;
        color: #b91c1c;
        border: 1px solid #f5c2c2;
        font-size: 8.5px;
        font-weight: 700;
        padding: 2px 4px;
        border-radius: 3px;
        line-height: 1.2;
    }

    .id-info-col {
        flex: 1;
        min-width: 0;
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .id-cadet-name {
        font-size: 13.5px;
        font-weight: 800;
        color: #0d2b45;
        text-transform: uppercase;
        line-height: 1.15;
        letter-spacing: 0.2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .id-rank-line {
        font-size: 9px;
        font-weight: 700;
        color: #b45309;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        margin-bottom: 3px;
    }

    .id-fields {
        font-size: 9px;
        line-height: 1.48;
    }

    .id-field-row {
        display: flex;
        gap: 4px;
        align-items: baseline;
    }

    .id-field-label {
        width: 56px;
        flex-shrink: 0;
        color: #64748b;
        font-weight: 600;
        font-size: 8px;
        text-transform: uppercase;
    }

    .id-field-val {
        color: #18222f;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .id-front-footer {
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 5px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-shrink: 0;
    }

    .id-barcode {
        height: 18px;
        width: 118px;
        background: repeating-linear-gradient(
            90deg,
            #0d2b45 0px, #0d2b45 2px,
            transparent 2px, transparent 4px,
            #0d2b45 4px, #0d2b45 5px,
            transparent 5px, transparent 8px,
            #0d2b45 8px, #0d2b45 11px,
            transparent 11px, transparent 13px
        );
        opacity: 0.85;
    }

    .id-validity {
        font-size: 7.5px;
        font-weight: 700;
        color: #0d2b45;
        text-transform: uppercase;
        text-align: right;
        line-height: 1.25;
    }

    .id-back-header {
        background: #f1f5f9;
        border-bottom: 1.5px solid #cbd5e1;
        padding: 7px 12px;
        text-align: center;
        flex-shrink: 0;
    }

    .id-back-unit {
        font-size: 10.5px;
        font-weight: 800;
        color: #0d2b45;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        line-height: 1.2;
    }

    .id-back-hq {
        font-size: 8px;
        color: #475569;
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    .id-back-body {
        flex: 1;
        padding: 9px 12px 6px;
        font-size: 8.8px;
        line-height: 1.48;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .id-back-note {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 4px;
        padding: 4px 7px;
        font-size: 7.4px;
        color: #78350f;
        line-height: 1.3;
        text-align: center;
    }

    .id-back-sigs {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 12px;
        padding-top: 8px;
    }

    .id-sig-box {
        flex: 1;
        text-align: center;
        border-top: 1px solid #0d2b45;
        padding-top: 3px;
        margin-top: 18px;
        font-size: 7.5px;
        font-weight: 700;
        color: #0d2b45;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .id-back-footer {
        background: #0d2b45;
        color: #f5c24b;
        font-size: 7.5px;
        font-weight: 600;
        letter-spacing: 1px;
        text-align: center;
        padding: 4px 8px;
        text-transform: uppercase;
        flex-shrink: 0;
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 14mm;
        }
        body * {
            visibility: hidden !important;
        }
        #idCardPrintArea,
        #idCardPrintArea * {
            visibility: visible !important;
        }
        #idCardPrintArea {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            display: flex !important;
            justify-content: center !important;
            align-items: flex-start !important;
            gap: 10mm !important;
            padding: 10mm 0 !important;
            background: #ffffff !important;
        }
        .id-card-side-label {
            display: none !important;
        }
        .ncc-id-card {
            box-shadow: none !important;
            width: 85.6mm !important;
            height: 54mm !important;
            border-radius: 3mm !important;
            border: 0.4mm dashed #475569 !important;
            break-inside: avoid;
        }
    }
</style>
@endsection

@section('content')

    <!-- Portal Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 no-print">
        <div>
            <h2 class="fw-bold heading-font text-dark mb-1">
                <i class="bi bi-person-badge-fill text-primary me-2"></i>My Cadet Portal
            </h2>
            <p class="text-muted mb-0">View your official NCC service profile, ID card, certificate status, and manage your password.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if ($cadet)
                @if ($cadet->is_passed_out)
                    <a href="{{ route('user.certificate') }}" class="btn btn-success fw-medium">
                        <i class="bi bi-award-fill me-1"></i> View Certificate
                    </a>
                @else
                    <button type="button" class="btn btn-outline-secondary" disabled title="Certificate is only available once your status is Passed Out">
                        <i class="bi bi-lock-fill me-1"></i> Certificate (Passed Out Only)
                    </button>
                @endif
                <button type="button" class="btn btn-outline-dark" onclick="openIdCardModal()">
                    <i class="bi bi-person-vcard-fill me-1"></i> Print ID Card
                </button>
            @endif
            <button type="button" class="btn btn-ncc-gold" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                <i class="bi bi-key-fill me-1"></i> Change Password
            </button>
        </div>
    </div>

    @if (! $cadet)
        <div class="card card-custom p-5 text-center mb-4">
            <i class="bi bi-person-exclamation display-4 text-warning mb-3"></i>
            <h4 class="fw-bold heading-font text-dark">Cadet Profile Not Linked Yet</h4>
            <p class="text-muted mb-0">Your login account (<strong>{{ $user->email }}</strong>) does not have a cadet dossier linked yet. Please contact the NCC Administrator.</p>
        </div>
    @else
        <!-- Quick Summary Row -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card stat-card p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted text-uppercase fw-semibold">Current Rank</div>
                            <div class="fw-bold text-dark fs-6 mt-1">{{ $cadet->rank }}</div>
                        </div>
                        <i class="bi bi-star-fill text-warning stat-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card stat-card p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted text-uppercase fw-semibold">NCC Wing</div>
                            <div class="fw-bold text-dark fs-6 mt-1">{{ $cadet->wing }} ({{ $cadet->category }})</div>
                        </div>
                        <i class="bi bi-shield-fill text-primary stat-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card stat-card p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted text-uppercase fw-semibold">Certificate</div>
                            <div class="fw-bold text-dark fs-6 mt-1">
                                {{ $cadet->ncc_certificate !== 'None' ? 'Certificate "' . $cadet->ncc_certificate . '"' : 'Enrolled' }}
                            </div>
                        </div>
                        <i class="bi bi-award-fill text-success stat-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card stat-card p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted text-uppercase fw-semibold">Status</div>
                            <div class="fw-bold mt-1">
                                <span class="badge {{ $cadet->status_badge_class }} px-2 py-1">{{ $cadet->status }}</span>
                            </div>
                        </div>
                        <i class="bi bi-check-circle-fill text-info stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Official Cadet Profile Card -->
        <div class="card card-custom overflow-hidden mb-5">
            <!-- Card Ribbon Header -->
            <div class="p-4 text-white position-relative" style="background: linear-gradient(135deg, #0d2b45 0%, #15395b 100%);">
                <div class="row align-items-center g-4">
                    <div class="col-auto text-center">
                        <img src="{{ $cadet->photo_url }}" alt="{{ $cadet->name }}" class="avatar-lg border-3 border-warning shadow">
                    </div>
                    <div class="col">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            @if ($cadet->wing === 'Army')
                                <span class="badge badge-army px-3 py-1"><i class="bi bi-shield-fill me-1"></i> Army Wing</span>
                            @elseif ($cadet->wing === 'Navy')
                                <span class="badge badge-navy px-3 py-1"><i class="bi bi-water me-1"></i> Navy Wing</span>
                            @else
                                <span class="badge badge-airforce px-3 py-1"><i class="bi bi-airplane-fill me-1"></i> Air Force Wing</span>
                            @endif

                            <span class="badge bg-warning text-dark px-3 py-1 fw-bold">{{ $cadet->rank }}</span>
                            <span class="badge bg-secondary px-2 py-1">{{ $cadet->category }} (Division)</span>
                            <span class="badge {{ $cadet->status_badge_class }} px-3 py-1">{{ $cadet->status }}</span>
                        </div>

                        <h2 class="fw-bold mb-1 text-white heading-font">{{ $cadet->name }}</h2>
                        <div class="text-white-50 small">
                            <span class="me-3"><i class="bi bi-flag-fill text-warning me-1"></i>{{ $cadet->unit?->name ?? 'Direct Unit' }}</span>
                            <span><i class="bi bi-geo-alt-fill text-warning me-1"></i>{{ $cadet->unit?->district ?? 'Gujarat' }}, {{ $cadet->unit?->state ?? 'India' }}</span>
                        </div>
                    </div>
                    <div class="col-md-auto text-md-end text-white border-start-md border-white-50 ps-md-4">
                        <div class="small text-white-50 text-uppercase fw-bold">Cadet ID / Roll No</div>
                        <div class="fs-4 fw-bold font-monospace text-warning">{{ $cadet->roll_number }}</div>
                        @if ($cadet->enrollment_no)
                            <small class="text-white-50 font-monospace d-block">{{ $cadet->enrollment_no }}</small>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Body Content -->
            <div class="card-body p-4 p-lg-5">
                <div class="row g-4">
                    <!-- Service Credentials -->
                    <div class="col-lg-6">
                        <div class="p-4 rounded-3 border bg-light h-100">
                            <div class="d-flex align-items-center gap-2 mb-3 border-bottom pb-2">
                                <i class="bi bi-award-fill text-warning fs-5"></i>
                                <h5 class="fw-bold text-dark mb-0 heading-font">NCC Service &amp; Training Records</h5>
                            </div>

                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <span class="text-muted small d-block">NCC Wing</span>
                                    <strong class="text-dark">{{ $cadet->wing }} Wing</strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted small d-block">Sub-Division / Category</span>
                                    <strong class="text-dark">{{ $cadet->category }}</strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted small d-block">Current Rank</span>
                                    <strong class="text-primary">{{ $cadet->rank }}</strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted small d-block">Certificate Qualified</span>
                                    <strong class="text-dark">Certificate "{{ $cadet->ncc_certificate }}"</strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted small d-block">Date of Enrollment</span>
                                    <strong class="text-dark">{{ $cadet->joined_date?->format('d F, Y') }}</strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted small d-block">Assigned Unit</span>
                                    <strong class="text-dark">{{ $cadet->unit?->name ?? 'Unassigned' }}</strong>
                                </div>
                                <div class="col-12">
                                    <span class="text-muted small d-block mb-1">Camps &amp; Expeditions Attended</span>
                                    @if ($cadet->camp_attended)
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach (explode(',', $cadet->camp_attended) as $camp)
                                                <span class="badge bg-white text-dark border px-2 py-1 shadow-sm">
                                                    <i class="bi bi-check-circle-fill text-success me-1"></i>{{ trim($camp) }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted small fst-italic">No camps recorded yet.</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Personal & Academic Profile -->
                    <div class="col-lg-6">
                        <div class="p-4 rounded-3 border bg-light h-100">
                            <div class="d-flex align-items-center gap-2 mb-3 border-bottom pb-2">
                                <i class="bi bi-mortarboard-fill text-primary fs-5"></i>
                                <h5 class="fw-bold text-dark mb-0 heading-font">Academic, Contact &amp; Login Profile</h5>
                            </div>

                            <div class="row g-3">
                                <div class="col-sm-12">
                                    <span class="text-muted small d-block">College / School / Institution</span>
                                    <strong class="text-dark">{{ $cadet->college }}</strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted small d-block">Course &amp; Branch</span>
                                    <strong class="text-dark">{{ $cadet->course ?? 'Not Specified' }}</strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted small d-block">Current Year of Study</span>
                                    <strong class="text-dark">Year {{ $cadet->year }}</strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted small d-block">Mobile Contact</span>
                                    <strong class="text-dark font-monospace"><i class="bi bi-telephone text-primary me-1"></i>+91 {{ $cadet->phone }}</strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted small d-block">Login Email ID</span>
                                    <strong class="text-dark"><i class="bi bi-envelope text-primary me-1"></i>{{ $user->email }}</strong>
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-muted small d-block">Gender</span>
                                    <strong class="text-dark">{{ $cadet->gender }}</strong>
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-muted small d-block">Blood Group</span>
                                    <strong class="text-danger"><i class="bi bi-droplet-fill me-1"></i>{{ $cadet->blood_group ?? 'N/A' }}</strong>
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-muted small d-block">Date of Birth</span>
                                    <strong class="text-dark">{{ $cadet->date_of_birth?->format('d M, Y') }}</strong>
                                </div>
                                <div class="col-12">
                                    <span class="text-muted small d-block">Permanent Address</span>
                                    <span class="text-dark">{{ $cadet->address }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer bar -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 pt-4 mt-4 border-top">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i> Need to update any personal or NCC record? Please contact your Battalion Administrator.
                    </small>
                    <small class="text-muted">
                        <i class="bi bi-clock-history me-1"></i> Last Updated: {{ $cadet->updated_at?->format('d M, Y h:i A') }}
                    </small>
                </div>
            </div>
        </div>

        <!-- CR80 NCC ID Card Modal -->
        <div class="modal fade" id="idCardModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header text-white" style="background: #0d2b45;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-person-vcard-fill fs-5 text-warning"></i>
                            <h5 class="modal-title fw-bold heading-font mb-0">My NCC Cadet Identity Card (CR80 Print Ready)</h5>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body bg-light p-4">
                        <div id="idCardPrintArea" class="id-cards-wrapper">
                            <!-- FRONT SIDE -->
                            <div>
                                <div class="id-card-side-label">Front Side</div>
                                <div class="ncc-id-card">
                                    <div class="id-tricolor"></div>
                                    <div class="id-front-header">
                                        <div class="d-flex align-items-center gap-2 min-w-0">
                                            <img src="{{ asset('images/ncc-logo.png') }}" alt="NCC Emblem">
                                            <div style="min-width: 0;">
                                                <div class="id-front-org">NATIONAL CADET CORPS</div>
                                                <div class="id-front-sub">{{ $cadet->unit?->state ?? 'Gujarat' }} Dte &bull; {{ $cadet->unit?->name ?? 'NCC Unit' }}</div>
                                            </div>
                                        </div>
                                        <span class="id-tag-pill">ID Card</span>
                                    </div>

                                    <div class="id-front-body">
                                        <img src="{{ asset('images/ncc-logo.png') }}" alt="" class="id-watermark" aria-hidden="true">
                                        <div class="id-photo-col">
                                            <div class="id-photo-frame">
                                                <img src="{{ $cadet->photo_url }}" alt="{{ $cadet->name }}">
                                            </div>
                                            <div class="id-blood-pill">
                                                <i class="bi bi-droplet-fill"></i> {{ $cadet->blood_group ?? 'N/A' }}
                                            </div>
                                        </div>
                                        <div class="id-info-col">
                                            <div>
                                                <div class="id-cadet-name" title="{{ $cadet->name }}">{{ $cadet->name }}</div>
                                                <div class="id-rank-line">{{ $cadet->rank }} &bull; {{ $cadet->wing }} ({{ $cadet->category }})</div>
                                            </div>
                                            <div class="id-fields">
                                                <div class="id-field-row">
                                                    <span class="id-field-label">Roll No</span>
                                                    <span class="id-field-val font-monospace">{{ $cadet->roll_number }}</span>
                                                </div>
                                                <div class="id-field-row">
                                                    <span class="id-field-label">Reg. No</span>
                                                    <span class="id-field-val font-monospace">{{ $cadet->enrollment_no ?? 'N/A' }}</span>
                                                </div>
                                                <div class="id-field-row">
                                                    <span class="id-field-label">DOB</span>
                                                    <span class="id-field-val">{{ $cadet->date_of_birth?->format('d-m-Y') ?? 'N/A' }}</span>
                                                </div>
                                                <div class="id-field-row">
                                                    <span class="id-field-label">Joined</span>
                                                    <span class="id-field-val">{{ $cadet->joined_date?->format('d-m-Y') ?? 'N/A' }}</span>
                                                </div>
                                                <div class="id-field-row">
                                                    <span class="id-field-label">Institute</span>
                                                    <span class="id-field-val" title="{{ $cadet->college }}">{{ $cadet->college }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="id-front-footer">
                                        <div>
                                            <div class="id-barcode" aria-hidden="true"></div>
                                            <div style="font-size: 6.8px; color: #475569; letter-spacing: 0.7px;" class="font-monospace">{{ $cadet->roll_number }}</div>
                                        </div>
                                        <div class="id-validity">
                                            @if ($cadet->status === 'Passed Out')
                                                <div style="color: #15803d;">Status: Passed Out</div>
                                                <div>Cert: {{ $cadet->ncc_certificate }}</div>
                                            @else
                                                <div>Valid Upto: {{ $cadet->joined_date ? $cadet->joined_date->copy()->addYears(3)->format('M Y') : 'N/A' }}</div>
                                                <div style="color: #475569;">Status: {{ $cadet->status }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- BACK SIDE -->
                            <div>
                                <div class="id-card-side-label">Back Side</div>
                                <div class="ncc-id-card">
                                    <div class="id-tricolor"></div>
                                    <div class="id-back-header">
                                        <div class="id-back-unit">{{ $cadet->unit?->name ?? 'National Cadet Corps Unit' }}</div>
                                        <div class="id-back-hq">
                                            {{ $cadet->unit?->group_hq ?? 'Gujarat Group HQ' }} &bull; {{ $cadet->unit?->district ?? 'Gujarat' }}, {{ $cadet->unit?->state ?? 'India' }}
                                        </div>
                                    </div>
                                    <div class="id-back-body">
                                        <div class="id-fields">
                                            <div class="id-field-row">
                                                <span class="id-field-label">Mobile</span>
                                                <span class="id-field-val font-monospace">+91 {{ $cadet->phone }}</span>
                                            </div>
                                            <div class="id-field-row">
                                                <span class="id-field-label">Email</span>
                                                <span class="id-field-val">{{ $user->email }}</span>
                                            </div>
                                            <div class="id-field-row">
                                                <span class="id-field-label">Course</span>
                                                <span class="id-field-val">{{ $cadet->course ?? 'N/A' }} (Year {{ $cadet->year }})</span>
                                            </div>
                                            <div class="id-field-row">
                                                <span class="id-field-label">Cert</span>
                                                <span class="id-field-val">{{ $cadet->ncc_certificate !== 'None' ? 'Certificate "' . $cadet->ncc_certificate . '"' : 'Enrolled (In Progress)' }}</span>
                                            </div>
                                            <div class="id-field-row" style="align-items: flex-start;">
                                                <span class="id-field-label">Address</span>
                                                <span class="id-field-val" style="white-space: normal; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; line-height: 1.25;">{{ $cadet->address }}</span>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="id-back-note">
                                                This identity card is non-transferable and remains the property of NCC. If found, please return to the nearest NCC Unit or Police Station.
                                            </div>
                                            <div class="id-back-sigs">
                                                <div class="id-sig-box">Cadet Signature</div>
                                                <div class="id-sig-box">Commanding Officer</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="id-back-footer">
                                        एकता और अनुशासन &bull; Unity and Discipline
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-white">
                        <small class="text-muted me-auto">
                            <i class="bi bi-info-circle me-1"></i> Prints both Front &amp; Back at standard CR80 pocket card size (85.6 &times; 54 mm).
                        </small>
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-ncc-primary btn-sm px-3" onclick="window.print()">
                            <i class="bi bi-printer-fill me-1"></i> Print ID Card
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header text-white" style="background: #0d2b45;">
                    <h5 class="modal-title fw-bold heading-font mb-0">
                        <i class="bi bi-key-fill text-warning me-2"></i>Change Account Password
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('user.password.update') }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-dark">Login Email ID</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->email }}" readonly disabled>
                        </div>

                        <div class="mb-3">
                            <label for="current_password" class="form-label small fw-semibold text-dark">Current Password <span class="text-danger">*</span></label>
                            <input type="password"
                                   id="current_password"
                                   name="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror"
                                   placeholder="Enter current password"
                                   autocomplete="current-password"
                                   required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label small fw-semibold text-dark">New Password <span class="text-danger">*</span></label>
                            <input type="password"
                                   id="new_password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimum 6 characters"
                                   autocomplete="new-password"
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-1">
                            <label for="new_password_confirmation" class="form-label small fw-semibold text-dark">Confirm New Password <span class="text-danger">*</span></label>
                            <input type="password"
                                   id="new_password_confirmation"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Re-enter new password"
                                   autocomplete="new-password"
                                   required>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-ncc-primary px-4">
                            <i class="bi bi-check-circle-fill me-1"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    function openIdCardModal() {
        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('idCardModal'));
        modal.show();
    }

    @if ($errors->has('current_password') || $errors->has('password'))
        document.addEventListener('DOMContentLoaded', function () {
            const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('changePasswordModal'));
            modal.show();
        });
    @endif
</script>
@endsection
