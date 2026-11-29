<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lab;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LabController extends Controller
{
    /**
     * Display a table listing of all laboratories for admin management.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $hasFacilitiesTable = Schema::hasTable('lab_facilities');

        $query = Lab::query()->orderBy('code');

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($hasFacilitiesTable) {
            $query->withCount('facilities');
        }

        $labs = $query->get();

        return view('admin.labs.index', [
            'labs' => $labs,
            'search' => $search,
            'hasFacilitiesTable' => $hasFacilitiesTable,
        ]);
    }

    /**
     * Show the form for creating a new laboratory.
     */
    public function create(): View
    {
        return view('admin.labs.create', [
            'lab' => new Lab(['is_active' => true]),
        ]);
    }

    /**
     * Store a newly created laboratory in the database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateLab($request);

        $lab = Lab::create($validated);

        return redirect()
            ->route('admin.labs.index')
            ->with('success', "Laboratorium {$lab->code} ({$lab->name}) berhasil ditambahkan.");
    }

    /**
     * Display the specified laboratory details for admin.
     */
    public function show(Lab $lab): View
    {
        $hasFacilitiesTable = Schema::hasTable('lab_facilities');
        if ($hasFacilitiesTable) {
            $lab->load(['facilities' => fn ($query) => $query->orderBy('name')]);
        }

        $bookingCount = Schema::hasTable('bookings')
            ? DB::table('bookings')->where('lab_id', $lab->id)->count()
            : 0;

        return view('admin.labs.show', [
            'lab' => $lab,
            'facilities' => $hasFacilitiesTable ? $lab->facilities : collect(),
            'hasFacilitiesTable' => $hasFacilitiesTable,
            'bookingCount' => $bookingCount,
        ]);
    }

    /**
     * Show the form for editing the specified laboratory.
     */
    public function edit(Lab $lab): View
    {
        return view('admin.labs.edit', [
            'lab' => $lab,
        ]);
    }

    /**
     * Update the specified laboratory in the database.
     */
    public function update(Request $request, Lab $lab): RedirectResponse
    {
        $validated = $this->validateLab($request, $lab);

        $lab->update($validated);

        return redirect()
            ->route('admin.labs.index')
            ->with('success', "Data laboratorium {$lab->code} berhasil diperbarui.");
    }

    /**
     * Remove the specified laboratory if it has no dependent bookings.
     */
    public function destroy(Lab $lab): RedirectResponse
    {
        if (Schema::hasTable('bookings')) {
            $hasActiveBookings = DB::table('bookings')
                ->where('lab_id', $lab->id)
                ->whereIn('status', ['menunggu', 'disetujui'])
                ->exists();

            if ($hasActiveBookings) {
                return redirect()
                    ->route('admin.labs.index')
                    ->with('error', "Laboratorium {$lab->code} tidak dapat dihapus karena masih memiliki booking aktif (menunggu/disetujui). Nonaktifkan laboratorium jika tidak digunakan.");
            }

            $hasAnyBookings = DB::table('bookings')
                ->where('lab_id', $lab->id)
                ->exists();

            if ($hasAnyBookings) {
                return redirect()
                    ->route('admin.labs.index')
                    ->with('error', "Laboratorium {$lab->code} tidak dapat dihapus karena masih memiliki riwayat booking. Silakan nonaktifkan status laboratorium sebagai gantinya.");
            }
        }

        try {
            $code = $lab->code;
            $lab->delete();

            return redirect()
                ->route('admin.labs.index')
                ->with('success', "Laboratorium {$code} berhasil dihapus.");
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.labs.index')
                ->with('error', "Laboratorium {$lab->code} tidak dapat dihapus karena masih terhubung dengan data lain.");
        }
    }

    /**
     * Validate laboratory attributes consistently for create and update operations.
     *
     * @return array<string, mixed>
     */
    private function validateLab(Request $request, ?Lab $lab = null): array
    {
        $request->merge([
            'code' => Str::upper(trim((string) $request->input('code'))),
        ]);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('labs', 'code')->ignore($lab?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
