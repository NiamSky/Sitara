<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\LandCertificate;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use App\Models\Person;

class OverviewController extends Controller
{
    /**
     * Display the admin dashboard with overview data
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get total certificate count
        $certificateCount = LandCertificate::count();

        // Get total user count
        $userCount = User::count();

        // Get certificate counts by class
        $classCounts = LandCertificate::select('class', DB::raw('count(*) as count'))
            ->groupBy('class')
            ->pluck('count', 'class')
            ->toArray();

        // Get user counts by role
        $roleCounts = Role::withCount('users')
            ->orderBy('users_count', 'desc')
            ->pluck('users_count', 'name')
            ->toArray();

        // Get recent certificates - DIUBAH dari take(5) menjadi take(2)
        $recentCertificates = LandCertificate::with('person')
            ->orderBy('created_at', 'desc')
            ->take(2) // Batasi menjadi hanya 2 sertifikat terbaru
            ->get();

        // Get certificate counts by person name
        $personCounts = Person::withCount('landCertificates')
            ->orderBy('land_certificates_count', 'desc')
            ->take(10)
            ->get(['id', 'name', 'land_certificates_count']);

        return view('dashboard.page.home', compact(
            'certificateCount',
            'userCount',
            'classCounts',
            'roleCounts',
            'recentCertificates',
            'personCounts'
        ));
    }
}
