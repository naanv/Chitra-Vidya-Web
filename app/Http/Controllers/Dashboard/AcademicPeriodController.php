<?php

namespace App\Http\Controllers\Dashboard;

use App\Actions\AcademicPeriod\SaveAcademicPeriodAction;
use App\Actions\Member\CopyPeriodMembersAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Period\CopyPeriodMembersRequest;
use App\Http\Requests\Period\StorePeriodRequest;
use App\Http\Requests\Period\UpdatePeriodRequest;
use App\Models\AcademicPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AcademicPeriodController extends Controller
{
    public function index(): View
    {
        $this->authorize('create', AcademicPeriod::class);

        $periods = AcademicPeriod::withCount('members')
            ->orderByDesc('name')
            ->get();

        return view('dashboard.periods.index', compact('periods'));
    }

    public function store(StorePeriodRequest $request, SaveAcademicPeriodAction $action): RedirectResponse
    {
        $this->authorize('create', AcademicPeriod::class);

        $action->execute($request->user(), $request->validated());

        return redirect()->route('dashboard.periods.index')
            ->with('status', 'Periode kepengurusan baru berhasil ditambahkan.');
    }

    public function update(UpdatePeriodRequest $request, AcademicPeriod $period, SaveAcademicPeriodAction $action): RedirectResponse
    {
        $this->authorize('update', $period);

        $action->execute($request->user(), $request->validated(), $period);

        return redirect()->route('dashboard.periods.index')
            ->with('status', 'Periode kepengurusan berhasil diperbarui.');
    }

    public function copyMembers(CopyPeriodMembersRequest $request, CopyPeriodMembersAction $action): RedirectResponse
    {
        $sourcePeriod = AcademicPeriod::findOrFail($request->input('source_period_id'));
        $targetPeriod = AcademicPeriod::findOrFail($request->input('target_period_id'));

        $this->authorize('update', $targetPeriod);

        $count = $action->execute($request->user(), $sourcePeriod, $targetPeriod);

        return redirect()->route('dashboard.periods.index')
            ->with('status', "Berhasil menyalin {$count} anggota pengurus dari periode {$sourcePeriod->name} ke {$targetPeriod->name}.");
    }
}
