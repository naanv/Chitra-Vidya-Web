<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLoggerTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_logger_records_authenticated_action(): void
    {
        $user = User::factory()->create();

        $log = AuditLogger::log('profile.updated', $user, [
            'field' => 'name',
            'old' => 'Old Name',
            'new' => 'New Name',
        ], $user);

        $this->assertDatabaseHas('audit_logs', [
            'id' => $log->id,
            'user_id' => $user->id,
            'action' => 'profile.updated',
            'target_type' => User::class,
            'target_id' => $user->id,
        ]);

        $this->assertEquals('Old Name', $log->properties['old']);
        $this->assertEquals('New Name', $log->properties['new']);
        $this->assertNotNull($log->created_at);
    }

    public function test_audit_logger_records_system_action(): void
    {
        $setting = SiteSetting::create([
            'key' => 'test_key',
            'value' => 'initial_value',
        ]);

        $log = AuditLogger::log('setting.updated', $setting, [
            'key' => 'test_key',
            'new_value' => 'changed',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'id' => $log->id,
            'user_id' => null,
            'action' => 'setting.updated',
            'target_type' => SiteSetting::class,
            'target_id' => $setting->id,
        ]);
    }
}
