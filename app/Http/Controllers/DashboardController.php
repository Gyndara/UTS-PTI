<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the role-specific dashboard with live database statistics.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return view('dashboard.index', [
                'user' => $user,
                'roleView' => 'admin',
                'stats' => $this->getAdminStats(),
                'recentBookings' => $this->getRecentBookings(),
                'tablesReady' => $this->getTableAvailability(),
            ]);
        }

        return view('dashboard.index', [
            'user' => $user,
            'roleView' => 'mahasiswa',
            'stats' => $this->getMahasiswaStats($user->id),
            'recentBookings' => $this->getRecentBookings($user->id),
            'tablesReady' => $this->getTableAvailability(),
        ]);
    }

    /**
     * Query dashboard statistics for admin from the database.
     *
     * @return array<string, int>
     */
    private function getAdminStats(): array
    {
        $hasLabs = Schema::hasTable('labs');
        $hasFacilities = Schema::hasTable('lab_facilities');
        $hasBookings = Schema::hasTable('bookings');

        return [
            'totalLabs' => $hasLabs ? DB::table('labs')->count() : 0,
            'totalFacilities' => $hasFacilities ? DB::table('lab_facilities')->count() : 0,
            'totalBookings' => $hasBookings ? DB::table('bookings')->count() : 0,
            'pendingBookings' => $hasBookings
                ? DB::table('bookings')->where('status', 'menunggu')->count()
                : 0,
            'totalMahasiswa' => DB::table('users')->where('role', User::ROLE_MAHASISWA)->count(),
        ];
    }

    /**
     * Query dashboard statistics for the authenticated mahasiswa from the database.
     *
     * @return array<string, int>
     */
    private function getMahasiswaStats(int $userId): array
    {
        $hasLabs = Schema::hasTable('labs');
        $hasBookings = Schema::hasTable('bookings');

        return [
            'totalBookings' => $hasBookings
                ? DB::table('bookings')->where('user_id', $userId)->count()
                : 0,
            'pendingBookings' => $hasBookings
                ? DB::table('bookings')->where('user_id', $userId)->where('status', 'menunggu')->count()
                : 0,
            'approvedBookings' => $hasBookings
                ? DB::table('bookings')->where('user_id', $userId)->where('status', 'disetujui')->count()
                : 0,
            'activeLabs' => $hasLabs
                ? DB::table('labs')->where('is_active', true)->count()
                : 0,
        ];
    }

    /**
     * Fetch the latest bookings from the database (optionally scoped to a student).
     */
    private function getRecentBookings(?int $userId = null): Collection
    {
        if (! Schema::hasTable('bookings') || ! Schema::hasTable('labs')) {
            return collect();
        }

        $query = DB::table('bookings')
            ->join('labs', 'bookings.lab_id', '=', 'labs.id')
            ->join('users', 'bookings.user_id', '=', 'users.id')
            ->select([
                'bookings.id',
                'bookings.booking_date',
                'bookings.start_time',
                'bookings.end_time',
                'bookings.purpose',
                'bookings.participants',
                'bookings.status',
                'labs.code as lab_code',
                'labs.name as lab_name',
                'users.name as user_name',
            ])
            ->orderByDesc('bookings.created_at')
            ->orderByDesc('bookings.id')
            ->limit(5);

        if ($userId !== null) {
            $query->where('bookings.user_id', $userId);
        }

        return $query->get();
    }

    /**
     * Report which module tables have been migrated so UI notes remain accurate.
     *
     * @return array<string, bool>
     */
    private function getTableAvailability(): array
    {
        return [
            'labs' => Schema::hasTable('labs'),
            'lab_facilities' => Schema::hasTable('lab_facilities'),
            'bookings' => Schema::hasTable('bookings'),
        ];
    }
}
