<?php

namespace App\Http\Controllers\Dashboard;

use App\Actions\User\ToggleUserActiveAction;
use App\Actions\User\UpdateUserRoleAction;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of all users.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $query = User::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('kelas_atau_mapel', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('dashboard.users.index', [
            'users' => $users,
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Update the user's role.
     */
    public function updateRole(Request $request, User $user, UpdateUserRoleAction $action): RedirectResponse
    {
        $this->authorize('viewAny', User::class);

        $validated = $request->validate([
            'role' => ['required', Rule::enum(UserRole::class)],
        ], [
            'role.required' => 'Peran pengguna wajib dipilih.',
            'role.Illuminate\Validation\Rules\Enum' => 'Peran yang dipilih tidak sah.',
        ]);

        $action->execute($request->user(), $user, UserRole::from($validated['role']));

        return back()->with('status', 'Peran pengguna berhasil diperbarui.');
    }

    /**
     * Toggle the user's active status.
     */
    public function toggleActive(Request $request, User $user, ToggleUserActiveAction $action): RedirectResponse
    {
        $this->authorize('viewAny', User::class);

        $action->execute($request->user(), $user);

        return back()->with('status', 'Status akun pengguna berhasil diubah.');
    }
}
