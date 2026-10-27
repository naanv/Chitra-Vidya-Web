<?php

namespace App\Http\Controllers\Dashboard;

use App\Actions\Setting\SaveSiteSettingsAction;
use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    /**
     * Show site settings editor.
     */
    public function index(Request $request): View
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang dapat mengelola Pengaturan Situs.');
        }

        $settings = [
            'site_name' => SiteSetting::get('site_name', 'Chitra Vidya'),
            'publisher_name' => SiteSetting::get('publisher_name', 'Ekstrakurikuler Jurnalistik (Chitra Vidya) dan OSIS TJ STAR'),
            'school_name' => SiteSetting::get('school_name', 'SMK Pariwisata Triatma Jaya Badung'),
            'osis_name' => SiteSetting::get('osis_name', 'OSIS TJ STAR'),
            'school_url' => SiteSetting::get('school_url', 'https://smktriatmajaya.sch.id'),
            'invite_code' => SiteSetting::get('invite_code', 'CHITRAVIDYA2026'),
            'contact_email' => SiteSetting::get('contact_email', 'redaksi@chitravidya.sch.id'),
            'contact_phone' => SiteSetting::get('contact_phone', ''),
        ];

        return view('dashboard.settings.index', [
            'settings' => $settings,
        ]);
    }

    /**
     * Update site settings.
     */
    public function update(Request $request, SaveSiteSettingsAction $action): RedirectResponse
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang dapat mengelola Pengaturan Situs.');
        }

        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'publisher_name' => ['required', 'string', 'max:255'],
            'school_name' => ['required', 'string', 'max:150'],
            'osis_name' => ['required', 'string', 'max:100'],
            'school_url' => ['nullable', 'url', 'max:255'],
            'invite_code' => ['required', 'string', 'min:4', 'max:50'],
            'contact_email' => ['nullable', 'email', 'max:100'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
        ], [
            'site_name.required' => 'Nama situs wajib diisi.',
            'publisher_name.required' => 'Nama penerbit redaksi wajib diisi.',
            'school_name.required' => 'Nama sekolah wajib diisi.',
            'invite_code.required' => 'Kode undangan pendaftaran wajib diisi.',
            'invite_code.min' => 'Kode undangan minimal 4 karakter.',
        ]);

        $action->execute($request->user(), $validated);

        return back()->with('status', 'Pengaturan situs berhasil disimpan.');
    }
}
