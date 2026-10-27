<?php

namespace Tests\Feature;

use App\Enums\MemberGroup;
use App\Models\AcademicPeriod;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MemberCrudTest extends TestCase
{
    use RefreshDatabase;

    protected AcademicPeriod $period;

    protected function setUp(): void
    {
        parent::setUp();

        $this->period = AcademicPeriod::create([
            'name' => '2026/2027',
            'is_active' => true,
        ]);

        Storage::fake('public');
    }

    public function test_admin_can_create_guru_member(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('dashboard.members.store'), [
            'group' => MemberGroup::Guru->value,
            'nickname' => 'Pak Budi',
            'full_name' => 'Drs. I Made Budiarta, M.Pd.',
            'subject_or_position' => 'Guru Produktif Perhotelan',
            'sort_order' => 1,
            'is_visible' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('members', [
            'nickname' => 'Pak Budi',
            'full_name' => 'Drs. I Made Budiarta, M.Pd.',
            'group' => MemberGroup::Guru->value,
        ]);
    }

    public function test_admin_can_create_osis_member(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('dashboard.members.store'), [
            'group' => MemberGroup::Osis->value,
            'period_id' => $this->period->id,
            'nickname' => 'Ketua OSIS',
            'full_name' => 'Kadek Arya Wijaya',
            'role_title' => 'Ketua Umum OSIS',
            'sort_order' => 1,
            'is_visible' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('members', [
            'nickname' => 'Ketua OSIS',
            'group' => MemberGroup::Osis->value,
            'period_id' => $this->period->id,
        ]);
    }

    public function test_guru_requires_subject_or_position(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('dashboard.members.store'), [
            'group' => MemberGroup::Guru->value,
            'nickname' => 'Guru Tanpa Mapel',
            'full_name' => 'I Wayan Sudi, S.Pd.',
            'subject_or_position' => '',
        ]);

        $response->assertSessionHasErrors(['subject_or_position']);
    }

    public function test_osis_requires_period_id_and_role_title(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('dashboard.members.store'), [
            'group' => MemberGroup::Osis->value,
            'nickname' => 'Anggota Tanpa Periode',
            'full_name' => 'Ni Luh Putu Sintya',
            'period_id' => '',
            'role_title' => '',
        ]);

        $response->assertSessionHasErrors(['period_id', 'role_title']);
    }

    public function test_founder_group_enforces_maximum_of_six(): void
    {
        $admin = User::factory()->admin()->create();

        // Create 6 existing founders
        for ($i = 1; $i <= 6; $i++) {
            Member::create([
                'group' => MemberGroup::Founder,
                'nickname' => "Founder {$i}",
                'full_name' => "Nama Founder Ke-{$i}",
                'role_title' => 'Pendiri Jurnalistik',
                'is_visible' => true,
            ]);
        }

        $this->assertEquals(6, Member::byGroup(MemberGroup::Founder)->count());

        // Attempting to add 7th founder should fail
        $response = $this->actingAs($admin)->post(route('dashboard.members.store'), [
            'group' => MemberGroup::Founder->value,
            'nickname' => 'Founder 7',
            'full_name' => 'Founder Ketujuh Ilegal',
            'role_title' => 'Pendiri',
            'is_visible' => '1',
        ]);

        $response->assertSessionHasErrors(['group']);
    }

    public function test_contributor_cannot_manage_members(): void
    {
        $contributor = User::factory()->create();

        $response = $this->actingAs($contributor)->post(route('dashboard.members.store'), [
            'group' => MemberGroup::Guru->value,
            'nickname' => 'Guru',
            'full_name' => 'Nama Guru',
            'subject_or_position' => 'Fisika',
        ]);

        $response->assertForbidden();
    }
}
