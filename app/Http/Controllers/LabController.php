<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class LabController extends Controller
{
    /**
     * Display the laboratory catalog with search and role-based active filtering.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $isAdmin = $request->user()->isAdmin();
        $hasFacilitiesTable = Schema::hasTable('lab_facilities');

        $query = Lab::query()->orderBy('code');

        if (! $isAdmin) {
            $query->where('is_active', true);
        }

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($hasFacilitiesTable) {
            $query->withCount('facilities');
        }

        $labs = $query->get();

        return view('labs.index', [
            'labs' => $labs,
            'search' => $search,
            'hasFacilitiesTable' => $hasFacilitiesTable,
        ]);
    }

    /**
     * Display details for a specific laboratory.
     */
    public function show(Request $request, Lab $lab): View
    {
        if (! $request->user()->isAdmin() && ! $lab->is_active) {
            abort(404);
        }

        $hasFacilitiesTable = Schema::hasTable('lab_facilities');
        $facilities = $hasFacilitiesTable
            ? DB::table('lab_facilities')->where('lab_id', $lab->id)->orderBy('name')->get()
            : collect();

        return view('labs.show', [
            'lab' => $lab,
            'facilities' => $facilities,
            'hasFacilitiesTable' => $hasFacilitiesTable,
        ]);
    }
}
