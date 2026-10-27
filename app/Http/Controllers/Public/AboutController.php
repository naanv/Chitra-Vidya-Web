<?php

namespace App\Http\Controllers\Public;

use App\Enums\MemberGroup;
use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Member;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(Request $request): View
    {
        // 1. Periods
        $periods = AcademicPeriod::orderByDesc('name')->get();
        $activePeriod = $periods->firstWhere('is_active', true) ?? $periods->first();

        $selectedPeriodId = $request->input('period_id', $activePeriod?->id);
        $selectedPeriod = $periods->firstWhere('id', (int) $selectedPeriodId) ?? $activePeriod;

        // 2. Guru with search & subject filter
        $guruQuery = Member::visible()->byGroup(MemberGroup::Guru);

        if ($request->filled('guru_q')) {
            $search = '%'.$request->input('guru_q').'%';
            $guruQuery->where(function ($q) use ($search) {
                $q->where('full_name', 'like', $search)
                    ->orWhere('nickname', 'like', $search)
                    ->orWhere('subject_or_position', 'like', $search);
            });
        }

        if ($request->filled('guru_mapel')) {
            $guruQuery->where('subject_or_position', $request->input('guru_mapel'));
        }

        $gurus = $guruQuery->orderBy('sort_order')->orderBy('full_name')->get();
        $subjects = Member::visible()->byGroup(MemberGroup::Guru)->pluck('subject_or_position')->filter()->unique()->values();

        // 3. OSIS Members for selected period
        $osisMembers = Member::visible()->byGroup(MemberGroup::Osis)
            ->where('period_id', $selectedPeriod?->id)
            ->with('unit')
            ->orderBy('sort_order')
            ->get();

        // 4. Jurnalistik Members for selected period
        $jurnalistikMembers = Member::visible()->byGroup(MemberGroup::Jurnalistik)
            ->where('period_id', $selectedPeriod?->id)
            ->with('unit')
            ->orderBy('sort_order')
            ->get();

        // 5. Founders
        $founders = Member::visible()->byGroup(MemberGroup::Founder)
            ->orderBy('sort_order')
            ->get();

        // 6. Settings
        $siteName = SiteSetting::get('site_name', 'Chitra Vidya');
        $schoolName = SiteSetting::get('school_name', 'SMK Pariwisata Triatma Jaya Badung');

        return view('public.about.index', compact(
            'periods',
            'selectedPeriod',
            'gurus',
            'subjects',
            'osisMembers',
            'jurnalistikMembers',
            'founders',
            'siteName',
            'schoolName'
        ));
    }
}
