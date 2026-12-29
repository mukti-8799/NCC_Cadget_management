<div class="table-responsive">
    <table class="table table-hover table-custom align-middle mb-0">
        <thead>
            <tr>
                <th style="width: 50px;">#</th>
                <th>Cadet</th>
                <th>Roll / Reg No</th>
                <th>Wing & Div</th>
                <th>Rank</th>
                <th>College / Unit</th>
                <th>Contact</th>
                <th>Status</th>
                <th class="text-end" style="min-width: 140px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cadets as $index => $cadet)
                <tr>
                    <td class="text-muted fw-medium">{{ $cadets->firstItem() + $index }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ $cadet->photo_url }}" alt="{{ $cadet->name }}" class="avatar-img shadow-sm">
                            <div>
                                <a href="{{ route('cadets.show', $cadet) }}" class="fw-bold text-dark text-decoration-none hover-primary">
                                    {{ $cadet->name }}
                                </a>
                                <div class="small text-muted">
                                    <i class="bi bi-gender-ambiguous"></i> {{ $cadet->gender }} &bull; 
                                    <span class="badge bg-light text-dark border">{{ $cadet->blood_group ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="fw-semibold text-primary font-monospace">{{ $cadet->roll_number }}</div>
                        @if ($cadet->enrollment_no)
                            <small class="text-muted font-monospace">{{ $cadet->enrollment_no }}</small>
                        @endif
                    </td>
                    <td>
                        <div>
                            @if ($cadet->wing === 'Army')
                                <span class="badge badge-army"><i class="bi bi-shield-fill me-1"></i> Army</span>
                            @elseif ($cadet->wing === 'Navy')
                                <span class="badge badge-navy"><i class="bi bi-water me-1"></i> Navy</span>
                            @else
                                <span class="badge badge-airforce"><i class="bi bi-airplane-fill me-1"></i> Air Force</span>
                            @endif
                            <span class="badge bg-secondary-subtle text-secondary border ms-1">{{ $cadet->category }}</span>
                        </div>
                        <small class="text-muted">Cert: <strong class="text-dark">{{ $cadet->ncc_certificate }}</strong></small>
                    </td>
                    <td>
                        <span class="badge bg-dark-subtle text-dark border fw-medium px-2 py-1">
                            {{ $cadet->rank }}
                        </span>
                    </td>
                    <td>
                        <div class="fw-medium text-truncate" style="max-width: 220px;" title="{{ $cadet->college }}">
                            {{ $cadet->college }}
                        </div>
                        <small class="text-muted d-block text-truncate" style="max-width: 220px;">
                            <i class="bi bi-flag-fill text-warning me-1"></i>{{ $cadet->unit?->name ?? 'No Unit Assigned' }}
                        </small>
                    </td>
                    <td>
                        <div><i class="bi bi-telephone text-muted me-1"></i><span class="font-monospace">{{ $cadet->phone }}</span></div>
                        @if ($cadet->email)
                            <small class="text-muted text-truncate d-block" style="max-width: 170px;"><i class="bi bi-envelope text-muted me-1"></i>{{ $cadet->email }}</small>
                        @endif
                    </td>
                    <td>
                        @if ($cadet->status === 'Active')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                <i class="bi bi-check-circle-fill me-1"></i> Active
                            </span>
                        @elseif ($cadet->status === 'Inactive')
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                <i class="bi bi-pause-circle-fill me-1"></i> Inactive
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">
                                <i class="bi bi-award-fill me-1"></i> Passed Out
                            </span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm shadow-sm" role="group">
                            <!-- Quick View Modal Trigger -->
                            <button type="button" 
                                    class="btn btn-outline-secondary" 
                                    title="Quick Preview"
                                    onclick="openQuickView({{ $cadet->id }})">
                                <i class="bi bi-eye"></i>
                            </button>

                            <!-- Full Profile Link -->
                            <a href="{{ route('cadets.show', $cadet) }}" 
                               class="btn btn-outline-primary" 
                               title="Full Profile">
                                <i class="bi bi-card-text"></i>
                            </a>

                            @if ($cadet->is_passed_out)
                                <!-- Certificate Link (Passed Out only) -->
                                <a href="{{ route('cadets.certificate', $cadet) }}"
                                   class="btn btn-outline-success"
                                   title="Generate Certificate">
                                    <i class="bi bi-award"></i>
                                </a>
                            @endif

                            <!-- Edit Link -->
                            <a href="{{ route('cadets.edit', $cadet) }}" 
                               class="btn btn-outline-warning text-dark" 
                               title="Edit Cadet">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <!-- Delete Trigger -->
                            <button type="button" 
                                    class="btn btn-outline-danger" 
                                    title="Delete Cadet"
                                    onclick="confirmDelete('{{ route('cadets.destroy', $cadet) }}', '{{ addslashes($cadet->name) }}', '{{ $cadet->roll_number }}')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center py-5">
                        <div class="py-4">
                            <i class="bi bi-person-x display-3 text-muted"></i>
                            <h5 class="mt-3 text-dark fw-bold">No Cadets Found</h5>
                            <p class="text-muted mb-3">Try adjusting your search query or clear the active filters.</p>
                            <a href="{{ route('cadets.index') }}" class="btn btn-sm btn-outline-secondary me-2">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                            </a>
                            <a href="{{ route('cadets.create') }}" class="btn btn-sm btn-ncc-gold">
                                <i class="bi bi-plus-circle"></i> Add New Cadet
                            </a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

