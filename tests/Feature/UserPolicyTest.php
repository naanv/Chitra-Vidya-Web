<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserPolicyTest extends TestCase
{
    use RefreshDatabase;

    private UserPolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();
        $this->policy = new UserPolicy;
    }

    public function test_only_admin_can_view_any_users(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();
        $kontributor = User::factory()->create();

        $this->assertTrue($this->policy->viewAny($admin));
        $this->assertFalse($this->policy->viewAny($editor));
        $this->assertFalse($this->policy->viewAny($kontributor));
    }

    public function test_last_active_admin_cannot_be_demoted(): void
    {
        $admin = User::factory()->admin()->create();

        // Only 1 admin in system
        $this->assertFalse($this->policy->updateRole($admin, $admin, UserRole::Kontributor));
        $this->assertFalse($this->policy->updateRole($admin, $admin, UserRole::Editor));
    }

    public function test_admin_can_be_demoted_if_another_active_admin_exists(): void
    {
        $admin1 = User::factory()->admin()->create();
        $admin2 = User::factory()->admin()->create();

        // 2 admins in system
        $this->assertTrue($this->policy->updateRole($admin1, $admin2, UserRole::Editor));
    }

    public function test_last_active_admin_cannot_be_deactivated(): void
    {
        $admin = User::factory()->admin()->create();

        $this->assertFalse($this->policy->toggleActive($admin, $admin));
    }

    public function test_last_active_admin_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();

        $this->assertFalse($this->policy->delete($admin, $admin));
    }

    public function test_only_admin_can_create_users(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();
        $kontributor = User::factory()->create();

        $this->assertTrue($this->policy->create($admin));
        $this->assertFalse($this->policy->create($editor));
        $this->assertFalse($this->policy->create($kontributor));
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin1 = User::factory()->admin()->create();
        $admin2 = User::factory()->admin()->create();

        $this->assertFalse($this->policy->delete($admin1, $admin1));
        $this->assertTrue($this->policy->delete($admin1, $admin2));
    }

    public function test_non_admin_cannot_manage_roles_or_users(): void
    {
        $editor = User::factory()->editor()->create();
        $target = User::factory()->create();

        $this->assertFalse($this->policy->updateRole($editor, $target, UserRole::Admin));
        $this->assertFalse($this->policy->toggleActive($editor, $target));
        $this->assertFalse($this->policy->delete($editor, $target));
    }
}
