@extends('layouts.app')

@section('title', 'Edit Cadet - ' . $cadet->name)

@section('content')

    <!-- Breadcrumb & Header -->
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('cadets.index') }}" class="text-decoration-none">Directory</a></li>
                <li class="breadcrumb-item"><a href="{{ route('cadets.show', $cadet) }}" class="text-decoration-none">{{ $cadet->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Records</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold heading-font text-dark mb-1">
                    <i class="bi bi-pencil-square text-warning me-2"></i>Update Cadet Records: {{ $cadet->name }}
                </h2>
                <p class="text-muted mb-0">Modify service rank, wing affiliation, camps, or contact details.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('cadets.show', $cadet) }}" class="btn btn-outline-primary">
                    <i class="bi bi-card-text me-1"></i> View Profile
                </a>
                <a href="{{ route('cadets.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Roster
                </a>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-5">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('cadets.update', $cadet) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                <!-- SECTION 1: LOGIN CREDENTIALS -->
                <div class="border-bottom pb-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-dark rounded-circle p-2"><i class="bi bi-key-fill text-warning"></i></span>
                        <div>
                            <h5 class="fw-bold text-dark mb-0 heading-font">1. Cadet Login Credentials</h5>
                            <small class="text-muted">Update the cadet's login Email ID or leave Password fields blank to keep the current password.</small>
                        </div>
                    </div>

                    <div class="row g-3 p-3 rounded-3 bg-light border">
                        <!-- Login Email ID -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Login Email ID <span class="text-danger">*</span></label>
                            <input type="email"
                                   name="login_email"
                                   class="form-control @error('login_email') is-invalid @enderror"
                                   value="{{ old('login_email', $cadet->user?->email ?? $cadet->email) }}"
                                   autocomplete="off"
                                   required>
                            @error('login_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">New Password <small class="text-muted fw-normal">(Optional)</small></label>
                            <input type="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Leave blank to keep unchanged"
                                   autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm New Password -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Confirm New Password</label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Re-enter new password"
                                   autocomplete="new-password">
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: CADET IDENTIFICATION -->
                <div class="border-bottom pb-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-primary rounded-circle p-2"><i class="bi bi-person-fill"></i></span>
                        <h5 class="fw-bold text-dark mb-0 heading-font">2. Personal & Division Details</h5>
                    </div>

                    <div class="row g-3">
                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Cadet Full Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="e.g. Aarav Sharma" 
                                   value="{{ old('name', $cadet->name) }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Roll Number / Cadet ID -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Cadet Roll No / ID <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="roll_number" 
                                   class="form-control font-monospace @error('roll_number') is-invalid @enderror" 
                                   placeholder="e.g. CAD-2024-001" 
                                   value="{{ old('roll_number', $cadet->roll_number) }}" 
                                   required>
                            @error('roll_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Enrollment Number -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Directorate Reg No</label>
                            <input type="text" 
                                   name="enrollment_no" 
                                   class="form-control font-monospace @error('enrollment_no') is-invalid @enderror" 
                                   placeholder="e.g. GUJ/24/SDA/10001" 
                                   value="{{ old('enrollment_no', $cadet->enrollment_no) }}">
                            @error('enrollment_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Date of Birth -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" 
                                   name="date_of_birth" 
                                   class="form-control @error('date_of_birth') is-invalid @enderror" 
                                   value="{{ old('date_of_birth', $cadet->date_of_birth?->format('Y-m-d')) }}" 
                                   required>
                            @error('date_of_birth')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Gender -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Gender <span class="text-danger">*</span></label>
                            <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                <option value="">-- Select Gender --</option>
                                <option value="Male" {{ old('gender', $cadet->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $cadet->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender', $cadet->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Division / Category -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Division / Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="SD" {{ old('category', $cadet->category) == 'SD' ? 'selected' : '' }}>SD (Senior Division - Boys)</option>
                                <option value="SW" {{ old('category', $cadet->category) == 'SW' ? 'selected' : '' }}>SW (Senior Wing - Girls)</option>
                                <option value="JD" {{ old('category', $cadet->category) == 'JD' ? 'selected' : '' }}>JD (Junior Division - Boys School)</option>
                                <option value="JW" {{ old('category', $cadet->category) == 'JW' ? 'selected' : '' }}>JW (Junior Wing - Girls School)</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: NCC SERVICE & WING DETAILS -->
                <div class="border-bottom pb-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-warning text-dark rounded-circle p-2"><i class="bi bi-shield-shaded"></i></span>
                        <h5 class="fw-bold text-dark mb-0 heading-font">3. NCC Wing & Service Credentials</h5>
                    </div>

                    <div class="row g-3">
                        <!-- Wing -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">NCC Wing <span class="text-danger">*</span></label>
                            <select name="wing" class="form-select @error('wing') is-invalid @enderror" required>
                                <option value="Army" {{ old('wing', $cadet->wing) == 'Army' ? 'selected' : '' }}>Army Wing</option>
                                <option value="Navy" {{ old('wing', $cadet->wing) == 'Navy' ? 'selected' : '' }}>Navy Wing</option>
                                <option value="Air Force" {{ old('wing', $cadet->wing) == 'Air Force' ? 'selected' : '' }}>Air Force Wing</option>
                            </select>
                            @error('wing')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Unit -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">NCC Unit / Battalion <span class="text-danger">*</span></label>
                            <select name="unit_id" class="form-select @error('unit_id') is-invalid @enderror" required>
                                <option value="">-- Select Unit --</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->id }}" {{ old('unit_id', $cadet->unit_id) == $unit->id ? 'selected' : '' }}>
                                        {{ $unit->name }} ({{ $unit->type }})
                                    </option>
                                @endforeach
                            </select>
                            @error('unit_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Rank -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Cadet Rank <span class="text-danger">*</span></label>
                            <select name="rank" class="form-select @error('rank') is-invalid @enderror" required>
                                @php
                                    $allRanks = [
                                        'Cadet',
                                        'Lance Corporal',
                                        'Corporal',
                                        'Sergeant',
                                        'Company Quarter Master Sergeant',
                                        'Company Sergeant Major',
                                        'Junior Under Officer',
                                        'Senior Under Officer',
                                    ];
                                @endphp
                                @foreach ($allRanks as $r)
                                    <option value="{{ $r }}" {{ old('rank', $cadet->rank) == $r ? 'selected' : '' }}>{{ $r }}</option>
                                @endforeach
                            </select>
                            @error('rank')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Certificate Level -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">NCC Certificate Level <span class="text-danger">*</span></label>
                            <select name="ncc_certificate" class="form-select @error('ncc_certificate') is-invalid @enderror" required>
                                <option value="None" {{ old('ncc_certificate', $cadet->ncc_certificate) == 'None' ? 'selected' : '' }}>None (Enrolled)</option>
                                <option value="A" {{ old('ncc_certificate', $cadet->ncc_certificate) == 'A' ? 'selected' : '' }}>Certificate 'A' (Passed)</option>
                                <option value="B" {{ old('ncc_certificate', $cadet->ncc_certificate) == 'B' ? 'selected' : '' }}>Certificate 'B' (Passed)</option>
                                <option value="C" {{ old('ncc_certificate', $cadet->ncc_certificate) == 'C' ? 'selected' : '' }}>Certificate 'C' (Passed)</option>
                            </select>
                            @error('ncc_certificate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Joined Date -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Enrolled / Joined Date <span class="text-danger">*</span></label>
                            <input type="date" 
                                   name="joined_date" 
                                   class="form-control @error('joined_date') is-invalid @enderror" 
                                   value="{{ old('joined_date', $cadet->joined_date?->format('Y-m-d')) }}" 
                                   required>
                            @error('joined_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Current Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="Active" {{ old('status', $cadet->status) == 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Inactive" {{ old('status', $cadet->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="Passed Out" {{ old('status', $cadet->status) == 'Passed Out' ? 'selected' : '' }}>Passed Out</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Camps Attended -->
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark">Camps Attended</label>
                            <input type="text" 
                                   name="camp_attended" 
                                   class="form-control @error('camp_attended') is-invalid @enderror" 
                                   placeholder="e.g. Annual Training Camp (ATC), Republic Day Camp (RDC Delhi)" 
                                   value="{{ old('camp_attended', $cadet->camp_attended) }}">
                            <small class="text-muted">Separate multiple camps with commas.</small>
                            @error('camp_attended')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- SECTION 4: ACADEMIC & CONTACT PROFILE -->
                <div class="border-bottom pb-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-success rounded-circle p-2"><i class="bi bi-mortarboard-fill"></i></span>
                        <h5 class="fw-bold text-dark mb-0 heading-font">4. Academic & Contact Information</h5>
                    </div>

                    <div class="row g-3">
                        <!-- College / School -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">College / Institution Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="college" 
                                   class="form-control @error('college') is-invalid @enderror" 
                                   value="{{ old('college', $cadet->college) }}" 
                                   required>
                            @error('college')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Course -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Course / Branch</label>
                            <input type="text" 
                                   name="course" 
                                   class="form-control @error('course') is-invalid @enderror" 
                                   value="{{ old('course', $cadet->course) }}">
                            @error('course')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Academic Year -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold text-dark">Year <span class="text-danger">*</span></label>
                            <select name="year" class="form-select @error('year') is-invalid @enderror" required>
                                <option value="1" {{ old('year', $cadet->year) == 1 ? 'selected' : '' }}>1st Year</option>
                                <option value="2" {{ old('year', $cadet->year) == 2 ? 'selected' : '' }}>2nd Year</option>
                                <option value="3" {{ old('year', $cadet->year) == 3 ? 'selected' : '' }}>3rd Year</option>
                                <option value="4" {{ old('year', $cadet->year) == 4 ? 'selected' : '' }}>4th Year</option>
                            </select>
                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Mobile Number <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">+91</span>
                                <input type="tel" 
                                       name="phone" 
                                       class="form-control font-monospace @error('phone') is-invalid @enderror" 
                                       maxlength="10"
                                       value="{{ old('phone', $cadet->phone) }}" 
                                       required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-5">
                            <label class="form-label fw-semibold text-dark">Email Address</label>
                            <input type="email" 
                                   name="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $cadet->email) }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Blood Group -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Blood Group</label>
                            <select name="blood_group" class="form-select @error('blood_group') is-invalid @enderror">
                                <option value="">-- Unknown --</option>
                                @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                                    <option value="{{ $bg }}" {{ old('blood_group', $cadet->blood_group) == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                                @endforeach
                            </select>
                            @error('blood_group')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Residential Address -->
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark">Permanent Residential Address <span class="text-danger">*</span></label>
                            <textarea name="address" 
                                      rows="2" 
                                      class="form-control @error('address') is-invalid @enderror" 
                                      required>{{ old('address', $cadet->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- SECTION 5: CADET PHOTOGRAPH -->
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-secondary rounded-circle p-2"><i class="bi bi-camera-fill"></i></span>
                        <h5 class="fw-bold text-dark mb-0 heading-font">5. Cadet Uniform Photograph</h5>
                    </div>

                    <div class="row align-items-center g-4">
                        <div class="col-auto text-center">
                            <div class="position-relative">
                                <img id="photoPreview" 
                                     src="{{ $cadet->photo_url }}" 
                                     alt="{{ $cadet->name }}" 
                                     class="avatar-lg border shadow-sm">
                            </div>
                        </div>
                        <div class="col">
                            <label class="form-label fw-semibold text-dark">Change Photo (Max 2MB, JPG/PNG/WebP)</label>
                            <input type="file" 
                                   name="photo" 
                                   id="photoInput" 
                                   class="form-control @error('photo') is-invalid @enderror" 
                                   accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted d-block mt-1">Leave empty to keep current photograph.</small>
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- FORM BUTTONS -->
                <div class="d-flex justify-content-end gap-3 pt-3 border-top">
                    <a href="{{ route('cadets.index') }}" class="btn btn-light px-4">Cancel</a>
                    <button type="submit" class="btn btn-warning px-5 shadow-sm fw-bold">
                        <i class="bi bi-check-circle-fill me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    // Live Image Preview Handler
    document.getElementById('photoInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photoPreview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    // Focus & scroll to the first invalid field when server validation fails
    document.addEventListener('DOMContentLoaded', function() {
        const firstInvalid = document.querySelector('.is-invalid');
        if (firstInvalid) {
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstInvalid.focus({ preventScroll: true });
        }
    });
</script>
@endsection

