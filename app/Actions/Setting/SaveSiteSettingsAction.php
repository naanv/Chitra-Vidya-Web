<?php

namespace App\Actions\Setting;

use App\Models\SiteSetting;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;

class SaveSiteSettingsAction
{
    /**
     * Save site settings.
     */
    public function execute(User $actor, array $settings): void
    {
        if (! $actor->isAdmin()) {
            throw new AuthorizationException('Hanya Administrator yang berwenang mengubah Pengaturan Situs.');
        }

        $allowedKeys = [
            'site_name',
            'publisher_name',
            'school_name',
            'osis_name',
            'school_url',
            'invite_code',
            'contact_email',
            'contact_phone',
        ];

        $updated = [];
        foreach ($settings as $key => $value) {
            if (in_array($key, $allowedKeys, true)) {
                $trimmed = is_string($value) ? trim($value) : $value;
                SiteSetting::set($key, $trimmed);
                $updated[$key] = $trimmed;
            }
        }

        AuditLogger::log('settings.updated', null, $updated, $actor);
    }
}
