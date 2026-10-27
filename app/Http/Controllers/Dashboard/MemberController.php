<?php

namespace App\Http\Controllers\Dashboard;

use App\Actions\Member\DeleteMemberAction;
use App\Actions\Member\SaveMemberAction;
use App\Enums\MemberGroup;
use App\Http\Controllers\Controller;
use App\Http\Requests\Member\StoreMemberRequest;
use App\Http\Requests\Member\UpdateMemberRequest;
use App\Models\AcademicPeriod;
use App\Models\Member;
use App\Models\MemberUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('create', Member::class);

        $selectedGroup = $request->input('group', MemberGroup::Guru->value);
        $selectedPeriodId = $request->input('period_id');

        $activePeriod = AcademicPeriod::where('is_active', true)->first();
        if (! $selectedPeriodId && $activePeriod && in_array($selectedGroup, [MemberGroup::Osis->value, MemberGroup::Jurnalistik->value])) {
            $selectedPeriodId = $activePeriod->id;
        }

        $query = Member::with(['period', 'unit'])
            ->where('group', $selectedGroup);

        if ($selectedPeriodId && in_array($selectedGroup, [MemberGroup::Osis->value, MemberGroup::Jurnalistik->value])) {
            $query->where('period_id', $selectedPeriodId);
        }

        if ($request->filled('q')) {
            $search = '%'.$request->input('q').'%';
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', $search)
                    ->orWhere('nickname', 'like', $search)
                    ->orWhere('subject_or_position', 'like', $search)
                    ->orWhere('role_title', 'like', $search);
            });
        }

        $members = $query->orderBy('sort_order')->orderBy('full_name')->paginate(15)->withQueryString();
        $periods = AcademicPeriod::orderByDesc('name')->get();

        return view('dashboard.members.index', compact(
            'members',
            'periods',
            'selectedGroup',
            'selectedPeriodId'
        ));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Member::class);

        $group = $request->input('group', MemberGroup::Guru->value);
        $periods = AcademicPeriod::orderByDesc('name')->get();
        $units = MemberUnit::orderBy('number')->get();

        return view('dashboard.members.create', compact('group', 'periods', 'units'));
    }

    public function store(StoreMemberRequest $request, SaveMemberAction $action): RedirectResponse
    {
        $this->authorize('create', Member::class);

        $member = $action->execute($request->user(), $request->validated());

        return redirect()->route('dashboard.members.index', [
            'group' => $member->group->value,
            'period_id' => $member->period_id,
        ])->with('status', 'Data anggota berhasil ditambahkan.');
    }

    public function edit(Member $member): View
    {
        $this->authorize('update', $member);

        $periods = AcademicPeriod::orderByDesc('name')->get();
        $units = MemberUnit::where('group', $member->group->value)->orderBy('number')->get();

        return view('dashboard.members.edit', compact('member', 'periods', 'units'));
    }

    public function update(UpdateMemberRequest $request, Member $member, SaveMemberAction $action): RedirectResponse
    {
        $this->authorize('update', $member);

        $action->execute($request->user(), $request->validated(), $member);

        return redirect()->route('dashboard.members.index', [
            'group' => $member->group->value,
            'period_id' => $member->period_id,
        ])->with('status', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member, DeleteMemberAction $action): RedirectResponse
    {
        $this->authorize('delete', $member);

        $group = $member->group->value;
        $periodId = $member->period_id;

        $action->execute(request()->user(), $member);

        return redirect()->route('dashboard.members.index', [
            'group' => $group,
            'period_id' => $periodId,
        ])->with('status', 'Data anggota berhasil dihapus.');
    }
}
