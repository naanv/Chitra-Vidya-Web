<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StyleguideController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Hanya di lokal atau untuk admin
        if (! app()->environment('local') && (! $user || ! $user->isAdmin())) {
            abort(403, 'Akses ke halaman styleguide dibatasi hanya untuk Administrator atau di lingkungan lokal.');
        }

        return view('dashboard.styleguide');
    }
}
