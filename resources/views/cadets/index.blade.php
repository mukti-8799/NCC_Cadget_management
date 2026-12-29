@extends('layouts.app')

@section('title', 'Cadet Directory & Database')

@section('content')

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold heading-font text-dark mb-1">
                <i class="bi bi-person-lines-fill text-primary me-2"></i>NCC Cadet Directory & Database
            </h2>
            <p class="text-muted mb-0">Manage enrolled NCC cadets, update service credentials, and track training records.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('cadets.export', request()->query()) }}" class="btn btn-outline-secondary d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
            </a>
            <a href="{{ route('cadets.create') }}" class="btn btn-ncc-gold d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-person-plus-fill"></i> Enroll New Cadet
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg">
            <div class="card stat-card bg-white p-3 border-start border-4 border-primary">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Total Cadets</span>
                        <h3 class="fw-bold text-dark mb-0">{{ $stats['total'] }}</h3>
                    </div>
                    <div class="stat-icon text-primary"><i class="bi bi-people-fill"></i></div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg">
            <div class="card stat-card bg-white p-3 border-start border-4 border-success">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Army Wing</span>
                        <h3 class="fw-bold text-success mb-0">{{ $stats['army'] }}</h3>
                    </div>
                    <div class="stat-icon text-success"><i class="bi bi-shield-shaded"></i></div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg">
            <div class="card stat-card bg-white p-3 border-start border-4" style="border-color: #0d2b45 !important;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Navy Wing</span>
                        <h3 class="fw-bold mb-0" style="color: #0d2b45;">{{ $stats['navy'] }}</h3>
                    </div>
                    <div class="stat-icon" style="color: #0d2b45;"><i class="bi bi-water"></i></div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg">
            <div class="card stat-card bg-white p-3 border-start border-4 border-info">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Air Wing</span>
                        <h3 class="fw-bold text-info mb-0">{{ $stats['air'] }}</h3>
                    </div>
                    <div class="stat-icon text-info"><i class="bi bi-airplane-fill"></i></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg">
            <div class="card stat-card bg-white p-3 border-start border-4 border-warning">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Active Strength</span>
                        <h3 class="fw-bold text-warning mb-0">{{ $stats['active'] }}</h3>
                    </div>
                    <div class="stat-icon text-warning"><i class="bi bi-award-fill"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="card card-custom mb-4">
        <div class="card-body p-4">
            <form action="{{ route('cadets.index') }}" method="GET" class="row g-3 align-items-end" id="searchFilterForm">
                <!-- Search Input -->
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-1">Search Cadet</label>
                    <div class="input-group shadow-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" 
                               name="search" 
                               class="form-control border-start-0" 
                               placeholder="Search by name, roll no, college..." 
                               value="{{ request('search') }}">
                    </div>
                </div>

                <!-- Wing Filter -->
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-1">Wing</label>
                    <select name="wing" class="form-select shadow-sm" onchange="this.form.submit()">
                        <option value="">All Wings</option>
                        <option value="Army" {{ request('wing') == 'Army' ? 'selected' : '' }}>Army</option>
                        <option value="Navy" {{ request('wing') == 'Navy' ? 'selected' : '' }}>Navy</option>
                        <option value="Air Force" {{ request('wing') == 'Air Force' ? 'selected' : '' }}>Air Force</option>
                    </select>
                </div>

                <!-- Rank Filter -->
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-1">Rank</label>
                    <select name="rank" class="form-select shadow-sm" onchange="this.form.submit()">
                        <option value="">All Ranks</option>
                        @foreach ($ranks as $rank)
                            <option value="{{ $rank }}" {{ request('rank') == $rank ? 'selected' : '' }}>{{ $rank }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-1">Status</label>
                    <select name="status" class="form-select shadow-sm" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="Passed Out" {{ request('status') == 'Passed Out' ? 'selected' : '' }}>Passed Out</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="col-6 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-ncc-primary flex-grow-1 shadow-sm">
                        <i class="bi bi-funnel-fill me-1"></i> Filter
                    </button>
                    @if (request()->hasAny(['search', 'wing', 'rank', 'status', 'category', 'unit_id']))
                        <a href="{{ route('cadets.index') }}" class="btn btn-outline-secondary shadow-sm" title="Clear Filters">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Cadet Records Table Card -->
    <div class="card card-custom">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom">
            <div>
                <h5 class="fw-bold mb-0 text-dark">Cadet Roster</h5>
                <small class="text-muted">Showing {{ $cadets->firstItem() ?? 0 }} to {{ $cadets->lastItem() ?? 0 }} of {{ $cadets->total() }} total enrolled cadets</small>
            </div>
            @if (request()->hasAny(['search', 'wing', 'rank', 'status']))
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                    <i class="bi bi-filter me-1"></i> Filter Active: {{ $cadets->total() }} results
                </span>
            @endif
        </div>

        <div class="card-body p-0">
            @include('cadets.partials.table', ['cadets' => $cadets])
        </div>

        @if ($cadets->hasPages())
            <div class="card-footer bg-white py-3 px-4 border-top d-flex justify-content-center justify-content-md-end">
                {{ $cadets->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <!-- Quick View Cadet Modal -->
    <div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header text-white" style="background: linear-gradient(135deg, #0d2b45 0%, #1a446c 100%);">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-person-badge fs-4 text-warning"></i>
                        <h5 class="modal-title fw-bold heading-font mb-0">Cadet Profile Dossier</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" id="quickViewContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <a href="#" id="modalFullProfileBtn" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-card-text me-1"></i> Open Full Dossier
                    </a>
                    <a href="#" id="modalEditBtn" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square me-1"></i> Edit Records
                    </a>
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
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
    const cadetsBaseUrl = @json(url('cadets'));

    function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Quick View Modal Ajax Fetch
    function openQuickView(cadetId) {
        const modalEl = document.getElementById('quickViewModal');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        const contentDiv = document.getElementById('quickViewContent');
        const fullProfileBtn = document.getElementById('modalFullProfileBtn');
        const editBtn = document.getElementById('modalEditBtn');
        const cadetUrl = `${cadetsBaseUrl}/${encodeURIComponent(cadetId)}`;

        contentDiv.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted mt-2">Fetching cadet dossier...</p>
            </div>
        `;

        fullProfileBtn.href = cadetUrl;
        editBtn.href = `${cadetUrl}/edit`;

        modal.show();

        fetch(cadetUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            const cadet = data.cadet;

            const wingBadge = cadet.wing === 'Army' ? '<span class="badge badge-army">Army</span>' :
                           (cadet.wing === 'Navy' ? '<span class="badge badge-navy">Navy</span>' : '<span class="badge badge-airforce">Air Force</span>');

            const statusBadge = cadet.status === 'Active' ? '<span class="badge bg-success">Active</span>' :
                             (cadet.status === 'Inactive' ? '<span class="badge bg-warning text-dark">Inactive</span>' : '<span class="badge bg-secondary">Passed Out</span>');

            contentDiv.innerHTML = `
                <div class="row g-4">
                    <div class="col-md-4 text-center border-end">
                        <img src="${escapeHtml(data.photo_url)}" alt="${escapeHtml(cadet.name)}" class="avatar-lg mb-3">
                        <h5 class="fw-bold text-dark mb-1">${escapeHtml(cadet.name)}</h5>
                        <div class="badge bg-dark px-3 py-1 mb-2">${escapeHtml(cadet.rank)}</div>
                        <div>${wingBadge} <span class="badge bg-secondary">${escapeHtml(cadet.category)}</span> ${statusBadge}</div>
                        <div class="mt-3 p-2 bg-light rounded text-start small">
                            <div><strong>Roll No:</strong> <span class="font-monospace text-primary">${escapeHtml(cadet.roll_number)}</span></div>
                            <div><strong>Enrollment:</strong> <span class="font-monospace">${escapeHtml(cadet.enrollment_no || 'N/A')}</span></div>
                            <div><strong>Joined:</strong> ${escapeHtml(data.joined_date_formatted || 'N/A')}</div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size: 0.8rem; letter-spacing: 0.5px;">Institutional &amp; Service Details</h6>
                        <div class="row g-2 mb-3 small">
                            <div class="col-sm-6">
                                <span class="text-muted d-block">NCC Unit:</span>
                                <strong class="text-dark"><i class="bi bi-shield text-warning me-1"></i>${escapeHtml(data.unit_name)}</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block">College / Institute:</span>
                                <strong class="text-dark">${escapeHtml(cadet.college)}</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block">Course &amp; Year:</span>
                                <strong class="text-dark">${escapeHtml(cadet.course || 'N/A')} (Year ${escapeHtml(cadet.year)})</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block">Certificate Level:</span>
                                <strong class="text-dark">Certificate "${escapeHtml(cadet.ncc_certificate)}"</strong>
                            </div>
                        </div>

                        <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size: 0.8rem; letter-spacing: 0.5px;">Personal &amp; Contact</h6>
                        <div class="row g-2 small mb-3">
                            <div class="col-sm-6">
                                <span class="text-muted d-block">Phone:</span>
                                <strong class="text-dark"><i class="bi bi-telephone text-primary me-1"></i>${escapeHtml(cadet.phone)}</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block">Email:</span>
                                <strong class="text-dark"><i class="bi bi-envelope text-primary me-1"></i>${escapeHtml(cadet.email || 'N/A')}</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block">Blood Group:</span>
                                <strong class="text-danger"><i class="bi bi-droplet-fill me-1"></i>${escapeHtml(cadet.blood_group || 'N/A')}</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block">Date of Birth:</span>
                                <strong class="text-dark">${escapeHtml(data.dob_formatted || 'N/A')}</strong>
                            </div>
                            <div class="col-12">
                                <span class="text-muted d-block">Address:</span>
                                <span class="text-dark">${escapeHtml(cadet.address || 'N/A')}</span>
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded border">
                            <span class="text-muted d-block small fw-bold text-uppercase">Camps Attended:</span>
                            <span class="text-dark small">${escapeHtml(cadet.camp_attended || 'None recorded yet.')}</span>
                        </div>
                    </div>
                </div>
            `;
        })
        .catch(() => {
            contentDiv.innerHTML = `
                <div class="alert alert-danger mb-0">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Failed to load cadet details. Please try again.
                </div>
            `;
        });
    }

    // Delete confirmation modal handler
    function confirmDelete(actionUrl, cadetName, cadetRoll) {
        document.getElementById('deleteForm').action = actionUrl;
        document.getElementById('deleteCadetName').textContent = cadetName;
        document.getElementById('deleteCadetRoll').textContent = cadetRoll;
        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal'));
        modal.show();
    }
</script>
@endsection

