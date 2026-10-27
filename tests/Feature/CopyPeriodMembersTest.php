<?php

namespace Tests\Feature;

use App\Enums\MemberGroup;
use App\Models\AcademicPeriod;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CopyPeriodMembersTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_copy_members_from_previous_period(): void
    {
        $admin = User::factory()->admin()->create();

        $sourcePeriod = AcademicPeriod::create([
            'name' => '2025/2026',
            'is_active' => false,
        ]);

        $targetPeriod = AcademicPeriod::create([
            'name' => '2026/2027',
            'is_active' => true,
        ]);

        // Create members in source period
        Member::create([
            'period_id' => $sourcePeriod->id,
            'group' => MemberGroup::Osis,
            'nickname' => 'Arya',
            'full_name' => 'I Kadek Arya',
            'role_title' => 'Ketua OSIS',
            'is_visible' => true,
        ]);

        Member::create([
            'period_id' => $sourcePeriod->id,
            'group' => MemberGroup::Jurnalistik,
            'nickname' => 'Dewi',
            'full_name' => 'Ni Komang Dewi',
            'role_title' => 'Pemimpin Redaksi',
            'is_visible' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('dashboard.periods.copy-members'), [
            'source_period_id' => $sourcePeriod->id,
            'target_period_id' => $targetPeriod->id,
        ]);

        $response->assertRedirect(route('dashboard.periods.index'));

        // Verify copied members exist in target period
        $this->assertDatabaseHas('members', [
            'period_id' => $targetPeriod->id,
            'nickname' => 'Arya',
            'group' => MemberGroup::Osis->value,
        ]);

        $this->assertDatabaseHas('members', [
            'period_id' => $targetPeriod->id,
            'nickname' => 'Dewi',
            'group' => MemberGroup::Jurnalistik->value,
        ]);

        $this->assertEquals(2, Member::where('period_id', $targetPeriod->id)->count());
    }

    public function test_copying_to_same_period_fails_validation(): void
    {
        $admin = User::factory()->admin()->create();

        $period = AcademicPeriod::create([
            'name' => '2026/2027',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('dashboard.periods.copy-members'), [
            'source_period_id' => $period->id,
            'target_period_id' => $period->id,
        ]);

        $response->assertSessionHasErrors(['source_period_id']);
    }
}
