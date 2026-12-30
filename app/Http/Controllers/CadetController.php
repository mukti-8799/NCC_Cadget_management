<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCadetRequest;
use App\Http\Requests\UpdateCadetRequest;
use App\Models\Cadet;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class CadetController extends Controller
{
    /**
     * Display a listing of the cadets with search, filter, and pagination.
     */
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        $query = Cadet::with('unit');

        // 1. Text Search across name, roll number, enrollment number, college, email, phone
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('roll_number', 'like', "%{$search}%")
                  ->orWhere('enrollment_no', 'like', "%{$search}%")
                  ->orWhere('college', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // 2. Filters
        if ($wing = $request->input('wing')) {
            $query->where('wing', $wing);
        }

        if ($rank = $request->input('rank')) {
            $query->where('rank', $rank);
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($unitId = $request->input('unit_id')) {
            $query->where('unit_id', $unitId);
        }

        if ($certificate = $request->input('certificate')) {
            $query->where('ncc_certificate', $certificate);
        }

        // 3. Sorting
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $allowedSorts = ['name', 'roll_number', 'joined_date', 'created_at', 'rank', 'wing'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest();
        }

        // 4. Paginate
        $cadets = $query->paginate(8)->withQueryString();

        // 5. Statistics for dashboard widgets
        $stats = [
            'total' => Cadet::count(),
            'army' => Cadet::where('wing', 'Army')->count(),
            'navy' => Cadet::where('wing', 'Navy')->count(),
            'air' => Cadet::where('wing', 'Air Force')->count(),
            'active' => Cadet::where('status', 'Active')->count(),
        ];

        // 6. Filter dropdown data
        $units = Unit::orderBy('name')->get();
        $ranks = Cadet::distinct()->pluck('rank')->sort()->values();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('cadets.partials.table', compact('cadets'))->render(),
                'pagination' => (string) $cadets->links('pagination::bootstrap-5'),
                'total' => $cadets->total(),
            ]);
        }

        return view('cadets.index', compact('cadets', 'stats', 'units', 'ranks'));
    }

    /**
     * Show the form for creating a new cadet.
     */
    public function create(): View
    {
        $units = Unit::orderBy('name')->get();
        return view('cadets.create', compact('units'));
    }

    /**
     * Store a newly created cadet in storage.
     */
    public function store(StoreCadetRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $loginEmail = $validated['login_email'];
        $password = $validated['password'];
        unset($validated['login_email'], $validated['password']);

        // Default contact email to login email if not separately entered
        if (empty($validated['email'])) {
            $validated['email'] = $loginEmail;
        }

        // Handle Photo Upload
        if ($request->hasFile('photo')) {
            $uploadPath = public_path('uploads/cadets');
            if (!File::isDirectory($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }

            $file = $request->file('photo');
            $fileName = 'cadet_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);
            $validated['photo'] = $fileName;
        }

        $cadet = DB::transaction(function () use ($validated, $loginEmail, $password) {
            $cadet = Cadet::create($validated);

            User::create([
                'name' => $cadet->name,
                'email' => $loginEmail,
                'password' => $password,
                'role' => 'user',
                'cadet_id' => $cadet->id,
            ]);

            return $cadet;
        });

        return redirect()->route('cadets.index')
            ->with('success', "Cadet \"{$cadet->name}\" ({$cadet->roll_number}) enrolled with login ID \"{$loginEmail}\"!");
    }

    /**
     * Display the specified cadet.
     */
    public function show(Request $request, Cadet $cadet): View|\Illuminate\Http\JsonResponse
    {
        $cadet->load(['unit', 'user']);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'cadet' => $cadet,
                'unit_name' => $cadet->unit?->name ?? 'Unassigned',
                'photo_url' => $cadet->photo_url,
                'joined_date_formatted' => $cadet->joined_date?->format('d M, Y'),
                'dob_formatted' => $cadet->date_of_birth?->format('d M, Y'),
            ]);
        }

        return view('cadets.show', compact('cadet'));
    }

    /**
     * Show the form for editing the specified cadet.
     */
    public function edit(Cadet $cadet): View
    {
        $cadet->load('user');
        $units = Unit::orderBy('name')->get();
        return view('cadets.edit', compact('cadet', 'units'));
    }

    /**
     * Update the specified cadet in storage.
     */
    public function update(UpdateCadetRequest $request, Cadet $cadet): RedirectResponse
    {
        $validated = $request->validated();

        $loginEmail = $validated['login_email'];
        $newPassword = $validated['password'] ?? null;
        unset($validated['login_email'], $validated['password']);

        if (empty($validated['email'])) {
            $validated['email'] = $loginEmail;
        }

        // Handle Photo Upload
        if ($request->hasFile('photo')) {
            $uploadPath = public_path('uploads/cadets');
            if (!File::isDirectory($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }

            // Remove old photo if exists
            if ($cadet->photo && File::exists($uploadPath . '/' . $cadet->photo)) {
                File::delete($uploadPath . '/' . $cadet->photo);
            }

            $file = $request->file('photo');
            $fileName = 'cadet_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);
            $validated['photo'] = $fileName;
        }

        DB::transaction(function () use ($cadet, $validated, $loginEmail, $newPassword) {
            $cadet->update($validated);

            $user = $cadet->user;
            if ($user) {
                $userData = [
                    'name' => $cadet->name,
                    'email' => $loginEmail,
                ];
                if (! empty($newPassword)) {
                    $userData['password'] = $newPassword;
                }
                $user->update($userData);
            } else {
                User::create([
                    'name' => $cadet->name,
                    'email' => $loginEmail,
                    'password' => $newPassword ?: 'cadet123',
                    'role' => 'user',
                    'cadet_id' => $cadet->id,
                ]);
            }
        });

        return redirect()->route('cadets.index')
            ->with('success', "Cadet \"{$cadet->name}\" records and login credentials updated successfully!");
    }

    /**
     * Remove the specified cadet from storage.
     */
    public function destroy(Cadet $cadet): RedirectResponse
    {
        $name = $cadet->name;
        $roll = $cadet->roll_number;

        // Delete photo if exists
        if ($cadet->photo) {
            $photoPath = public_path('uploads/cadets/' . $cadet->photo);
            if (File::exists($photoPath)) {
                File::delete($photoPath);
            }
        }

        DB::transaction(function () use ($cadet) {
            $cadet->user?->delete();
            $cadet->delete();
        });

        return redirect()->route('cadets.index')
            ->with('success', "Cadet \"{$name}\" ({$roll}) and linked login account were removed from the directory.");
    }

    /**
     * Export cadets to CSV file.
     */
    public function export(Request $request)
    {
        $query = Cadet::with('unit');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('roll_number', 'like', "%{$search}%")
                  ->orWhere('enrollment_no', 'like', "%{$search}%")
                  ->orWhere('college', 'like', "%{$search}%");
            });
        }
        if ($wing = $request->input('wing')) {
            $query->where('wing', $wing);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $cadets = $query->get();

        $filename = "ncc_cadets_" . date('Y-m-d_His') . ".csv";
        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($cadets) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Roll No', 'Enrollment No', 'Name', 'Rank', 'Wing', 'Category',
                'Unit', 'College', 'Year', 'Phone', 'Email', 'Blood Group',
                'Certificate', 'Camps Attended', 'Status', 'Joined Date'
            ]);

            foreach ($cadets as $c) {
                fputcsv($file, [
                    $c->roll_number,
                    $c->enrollment_no,
                    $c->name,
                    $c->rank,
                    $c->wing,
                    $c->category,
                    $c->unit?->name,
                    $c->college,
                    $c->year,
                    $c->phone,
                    $c->email,
                    $c->blood_group,
                    $c->ncc_certificate,
                    $c->camp_attended,
                    $c->status,
                    $c->joined_date?->format('Y-m-d'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Display printable NCC Certificate for a Passed Out cadet.
     * Protected by EnsureCadetPassedOut ('passed.out') middleware.
     */
    public function certificate(Cadet $cadet): View
    {
        $cadet->load('unit');

        return view('cadets.certificate', compact('cadet'));
    }
}

