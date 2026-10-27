<?php

namespace Tests\Feature;

use App\Enums\MemberGroup;
use App\Models\AcademicPeriod;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicAboutTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_user_can_view_about_page(): void
    {
        $period = AcademicPeriod::create([
            'name' => '2026/2027',
            'is_active' => true,
        ]);

        Member::create([
            'group' => MemberGroup::Guru,
            'nickname' => 'Pak Budi',
            'full_name' => 'Drs. I Made Budiarta, M.Pd.',
            'subject_or_position' => 'Guru Produktif Perhotelan',
            'is_visible' => true,
        ]);

        Member::create([
            'period_id' => $period->id,
            'group' => MemberGroup::Osis,
            'nickname' => 'Arya',
            'full_name' => 'I Kadek Arya',
            'role_title' => 'Ketua Umum OSIS',
            'is_visible' => true,
        ]);

        Member::create([
            'period_id' => $period->id,
            'group' => MemberGroup::Jurnalistik,
            'nickname' => 'Sintya',
            'full_name' => 'Ni Putu Sintya Dewi',
            'role_title' => 'Pemimpin Redaksi',
            'is_visible' => true,
        ]);

        Member::create([
            'group' => MemberGroup::Founder,
            'nickname' => 'Founder Agus',
            'full_name' => 'Agus Pratama',
            'role_title' => 'Perintis Media Sekolah',
            'founder_batch' => 'Angkatan 2021',
            'is_visible' => true,
        ]);

        $response = $this->get(route('about'));

        $response->assertOk();
        $response->assertSeeText('Tentang Chitra Vidya');
        $response->assertSeeText('Pak Budi');
        $response->assertSeeText('Arya');
        $response->assertSeeText('Sintya');
        $response->assertSeeText('Founder Agus');
    }

    public function test_search_guru_by_name_filters_results(): void
    {
        Member::create([
            'group' => MemberGroup::Guru,
            'nickname' => 'Pak Budi',
            'full_name' => 'Drs. I Made Budiarta, M.Pd.',
            'subject_or_position' => 'Guru Produktif Perhotelan',
            'is_visible' => true,
        ]);

        Member::create([
            'group' => MemberGroup::Guru,
            'nickname' => 'Bu Wayan',
            'full_name' => 'Ni Wayan Sukmawati, S.Pd.',
            'subject_or_position' => 'Guru Bahasa Inggris',
            'is_visible' => true,
        ]);

        $response = $this->get(route('about', ['guru_q' => 'Budi']));

        $response->assertOk();
        $response->assertSeeText('Pak Budi');
        $response->assertDontSeeText('Bu Wayan');
    }

    public function test_hidden_member_is_not_displayed_to_public(): void
    {
        Member::create([
            'group' => MemberGroup::Guru,
            'nickname' => 'Guru Rahasia',
            'full_name' => 'Guru Tidak Tampil',
            'subject_or_position' => 'Matematika',
            'is_visible' => false,
        ]);

        $response = $this->get(route('about'));

        $response->assertOk();
        $response->assertDontSeeText('Guru Rahasia');
    }
}
