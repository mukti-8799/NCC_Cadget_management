@extends('layouts.app')

@section('title', 'Cadet Dossier - ' . $cadet->name)

@section('styles')
<style>
    @media print {
        .navbar-ncc, footer, .no-print {
            display: none !important;
        }
        body {
            background-color: #ffffff !important;
        }
        .card-custom {
            box-shadow: none !important;
            border: 1px solid #ccc !important;
        }
    }
</style>
@endsection

@section('content')

    <!-- Breadcrumb & Header -->
    <div class="mb-4 no-print">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('cadets.index') }}" class="text-decoration-none">Directory</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $cadet->name }}</li>
            </ol>
        </nav>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h2 class="fw-bold heading-font text-dark mb-1">
                    <i class="bi bi-person-badge-fill text-primary me-2"></i>Cadet Service Dossier
                </h2>
                <p class="text-muted mb-0">Official service record and verification document for NCC Cadet.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @if ($cadet->is_passed_out)
                    <a href="{{ route('cadets.certificate', $cadet) }}" class="btn btn-success fw-medium">
                        <i class="bi bi-award-fill me-1"></i> Generate Certificate
                    </a>
                @else
                    <button type="button" class="btn btn-outline-secondary" disabled title="Certificate is only available for Passed Out cadets">
                        <i class="bi bi-lock-fill me-1"></i> Certificate (Passed Out Only)
                    </button>
                @endif
                <button type="button" class="btn btn-outline-dark" onclick="window.print()">
                    <i class="bi bi-printer-fill me-1"></i> Print ID Card
                </button>
                <a href="{{ route('cadets.edit', $cadet) }}" class="btn btn-warning text-dark fw-medium">
                    <i class="bi bi-pencil-square me-1"></i> Edit Records
                </a>
                <a href="{{ route('cadets.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Roster
                </a>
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

                        @if ($cadet->status === 'Active')
                            <span class="badge bg-success px-3 py-1"><i class="bi bi-check-circle-fill me-1"></i> Active Cadet</span>
                        @elseif ($cadet->status === 'Inactive')
                            <span class="badge bg-warning text-dark px-3 py-1"><i class="bi bi-pause-circle-fill me-1"></i> Inactive</span>
                        @else
                            <span class="badge bg-secondary px-3 py-1"><i class="bi bi-award-fill me-1"></i> Passed Out</span>
                        @endif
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

        <!-- Dossier Body Content -->
        <div class="card-body p-4 p-lg-5">
            <div class="row g-4">
                <!-- Column 1: Service Credentials -->
                <div class="col-lg-6">
                    <div class="p-4 rounded-3 border bg-light h-100">
                        <div class="d-flex align-items-center gap-2 mb-3 border-bottom pb-2">
                            <i class="bi bi-award-fill text-warning fs-5"></i>
                            <h5 class="fw-bold text-dark mb-0 heading-font">NCC Service & Training Records</h5>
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
                                <span class="text-muted small d-block mb-1">Camps & Expeditions Attended</span>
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

                <!-- Column 2: Personal & Academic Profile -->
                <div class="col-lg-6">
                    <div class="p-4 rounded-3 border bg-light h-100">
                        <div class="d-flex align-items-center gap-2 mb-3 border-bottom pb-2">
                            <i class="bi bi-mortarboard-fill text-primary fs-5"></i>
                            <h5 class="fw-bold text-dark mb-0 heading-font">Academic & Contact Profile</h5>
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-12">
                                <span class="text-muted small d-block">College / School / Institution</span>
                                <strong class="text-dark">{{ $cadet->college }}</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted small d-block">Course & Branch</span>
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
                                <span class="text-muted small d-block">Email Address</span>
                                <strong class="text-dark"><i class="bi bi-envelope text-primary me-1"></i>{{ $cadet->email ?? 'N/A' }}</strong>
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

            <!-- Card Bottom Bar: Timestamps & Controls -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 pt-4 mt-4 border-top">
                <small class="text-muted">
                    <i class="bi bi-clock-history me-1"></i> Record Created: {{ $cadet->created_at?->format('d M, Y h:i A') }} &bull; Last Updated: {{ $cadet->updated_at?->format('d M, Y h:i A') }}
                </small>

                <div class="d-flex gap-2 no-print">
                    <a href="{{ route('cadets.edit', $cadet) }}" class="btn btn-warning btn-sm px-3">
                        <i class="bi bi-pencil-square me-1"></i> Edit Cadet
                    </a>
                    <button type="button" 
                            class="btn btn-outline-danger btn-sm px-3" 
                            onclick="confirmDelete('{{ route('cadets.destroy', $cadet) }}', '{{ addslashes($cadet->name) }}', '{{ $cadet->roll_number }}')">
                        <i class="bi bi-trash-fill me-1"></i> Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-body p-4 text-center">
                    <div class="text-danger mb-3">
                        <i class="bi bi-exclamation-octagon-fill display-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Confirm Cadet Removal</h5>
                    <p class="text-muted mb-3">
                        Are you sure you want to delete <strong id="deleteCadetName" class="text-dark"></strong> 
                        (<span id="deleteCadetRoll" class="font-monospace text-primary"></span>)? 
                        This action cannot be undone.
                    </p>
                    <form id="deleteForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger px-4 shadow-sm">
                                <i class="bi bi-trash-fill me-1"></i> Delete Permanently
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    function confirmDelete(actionUrl, cadetName, cadetRoll) {
        document.getElementById('deleteForm').action = actionUrl;
        document.getElementById('deleteCadetName').textContent = cadetName;
        document.getElementById('deleteCadetRoll').textContent = cadetRoll;
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }
</script>
@endsection

