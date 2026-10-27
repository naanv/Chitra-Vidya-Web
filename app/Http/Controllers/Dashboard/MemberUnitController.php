<?php

namespace App\Http\Controllers\Dashboard;

use App\Actions\MemberUnit\SaveMemberUnitAction;
use App\Enums\UnitGroup;
use App\Http\Controllers\Controller;
use App\Http\Requests\MemberUnit\StoreMemberUnitRequest;
use App\Models\MemberUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemberUnitController extends Controller
{
    public function index(): View
    {
        $this->authorize('create', MemberUnit::class);

        $osisUnits = MemberUnit::where('group', UnitGroup::Osis)
            ->withCount('members')
            ->orderBy('number')
            ->get();

        $jurnalistikUnits = MemberUnit::where('group', UnitGroup::Jurnalistik)
            ->withCount('members')
            ->orderBy('number')
            ->get();

        return view('dashboard.units.index', compact('osisUnits', 'jurnalistikUnits'));
    }

    public function store(StoreMemberUnitRequest $request, SaveMemberUnitAction $action): RedirectResponse
    {
        $this->authorize('create', MemberUnit::class);

        $action->execute($request->user(), $request->validated());

        return redirect()->route('dashboard.units.index')
            ->with('status', 'Bidang/divisi berhasil disimpan.');
    }

    public function update(StoreMemberUnitRequest $request, MemberUnit $unit, SaveMemberUnitAction $action): RedirectResponse
    {
        $this->authorize('update', $unit);

        $action->execute($request->user(), $request->validated(), $unit);

        return redirect()->route('dashboard.units.index')
            ->with('status', 'Bidang/divisi berhasil diperbarui.');
    }
}
