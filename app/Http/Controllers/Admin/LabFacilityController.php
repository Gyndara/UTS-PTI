<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lab;
use App\Models\LabFacility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LabFacilityController extends Controller
{
    /**
     * Display a listing of laboratory facilities with optional lab and keyword filters.
     */
    public function index(Request $request): View
    {
        $labId = $request->query('lab_id');
        $search = trim((string) $request->query('search', ''));

        $query = LabFacility::query()
            ->with('lab')
            ->orderBy('lab_id')
            ->orderBy('name');

        if ($labId !== null && $labId !== '') {
            $query->where('lab_id', (int) $labId);
        }

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        $facilities = $query->get();
        $labs = Lab::query()->orderBy('code')->get();

        return view('admin.lab-facilities.index', [
            'facilities' => $facilities,
            'labs' => $labs,
            'selectedLabId' => $labId ? (int) $labId : null,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new laboratory facility.
     */
    public function create(Request $request): View
    {
        $selectedLabId = $request->query('lab_id');
        $labs = Lab::query()->orderBy('code')->get();

        return view('admin.lab-facilities.create', [
            'facility' => new LabFacility([
                'lab_id' => $selectedLabId ? (int) $selectedLabId : null,
                'quantity' => 1,
            ]),
            'labs' => $labs,
        ]);
    }

    /**
     * Store a newly created laboratory facility in the database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFacility($request);

        $facility = LabFacility::create($validated);

        return redirect()
            ->route('admin.lab-facilities.index', ['lab_id' => $facility->lab_id])
            ->with('success', "Fasilitas \"{$facility->name}\" berhasil ditambahkan.");
    }

    /**
     * Display the specified laboratory facility.
     */
    public function show(LabFacility $labFacility): View
    {
        $labFacility->load('lab');

        return view('admin.lab-facilities.show', [
            'facility' => $labFacility,
        ]);
    }

    /**
     * Show the form for editing the specified laboratory facility.
     */
    public function edit(LabFacility $labFacility): View
    {
        $labs = Lab::query()->orderBy('code')->get();

        return view('admin.lab-facilities.edit', [
            'facility' => $labFacility,
            'labs' => $labs,
        ]);
    }

    /**
     * Update the specified laboratory facility in the database.
     */
    public function update(Request $request, LabFacility $labFacility): RedirectResponse
    {
        $validated = $this->validateFacility($request);

        $labFacility->update($validated);

        return redirect()
            ->route('admin.lab-facilities.index', ['lab_id' => $labFacility->lab_id])
            ->with('success', "Fasilitas \"{$labFacility->name}\" berhasil diperbarui.");
    }

    /**
     * Remove the specified laboratory facility from the database.
     */
    public function destroy(LabFacility $labFacility): RedirectResponse
    {
        $name = $labFacility->name;
        $labId = $labFacility->lab_id;
        $labFacility->delete();

        return redirect()
            ->route('admin.lab-facilities.index', ['lab_id' => $labId])
            ->with('success', "Fasilitas \"{$name}\" berhasil dihapus.");
    }

    /**
     * Validate facility attributes consistently for store and update.
     *
     * @return array<string, mixed>
     */
    private function validateFacility(Request $request): array
    {
        return $request->validate([
            'lab_id' => ['required', 'integer', 'exists:labs,id'],
            'name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
