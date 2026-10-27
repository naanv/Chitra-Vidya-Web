<?php

namespace App\Actions\Member;

use App\Enums\MemberGroup;
use App\Models\Member;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\ImageProcessor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveMemberAction
{
    public function __construct(
        protected ImageProcessor $imageProcessor
    ) {}

    /**
     * Create or update a member.
     */
    public function execute(User $actor, array $data, ?Member $member = null): Member
    {
        $group = $data['group'] instanceof MemberGroup ? $data['group'] : MemberGroup::from($data['group']);

        // Check max 6 active founders rule
        if ($group === MemberGroup::Founder) {
            $existingFoundersCount = Member::byGroup(MemberGroup::Founder)
                ->when($member, fn ($q) => $q->where('id', '!=', $member->id))
                ->count();

            if ($existingFoundersCount >= 6 && ($data['is_visible'] ?? true)) {
                throw ValidationException::withMessages([
                    'group' => 'Batas jumlah founder aktif adalah maksimal 6 orang.',
                ]);
            }
        }

        return DB::transaction(function () use ($actor, $data, $member, $group) {
            $isNew = $member === null;
            $member = $member ?? new Member;

            $member->group = $group;
            $member->nickname = $data['nickname'];
            $member->full_name = $data['full_name'];
            $member->subject_or_position = $data['subject_or_position'] ?? null;
            $member->role_title = $data['role_title'] ?? null;
            $member->founder_batch = $data['founder_batch'] ?? null;
            $member->period_id = in_array($group, [MemberGroup::Osis, MemberGroup::Jurnalistik]) ? ($data['period_id'] ?? null) : null;
            $member->unit_id = in_array($group, [MemberGroup::Osis, MemberGroup::Jurnalistik]) ? ($data['unit_id'] ?? null) : null;
            $member->sort_order = (int) ($data['sort_order'] ?? 0);
            $member->is_visible = (bool) ($data['is_visible'] ?? true);

            // Handle photo upload
            if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
                $photoPath = $this->imageProcessor->processAndStore(
                    $data['photo'],
                    'members',
                    800,
                    85
                );
                $member->photo = $photoPath;
            }

            $member->save();

            AuditLogger::log(
                $isNew ? 'member.created' : 'member.updated',
                $member,
                ['name' => $member->full_name, 'group' => $group->value],
                $actor
            );

            return $member;
        });
    }
}
