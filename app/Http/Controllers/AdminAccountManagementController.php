<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminAccountManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');
        if (! in_array($status, ['all', 'active', 'inactive'], true)) {
            $status = 'all';
        }

        $admins = User::query()->where('role', 'admin')
            ->when($status !== 'all', fn ($query) => $query->where('is_active', $status === 'active'))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($nested) use ($search): void {
                    $nested->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')->paginate(12)->withQueryString();

        $totalCount = User::query()->where('role', 'admin')->count();
        $activeCount = User::query()->where('role', 'admin')->where('is_active', true)->count();
        $inactiveCount = $totalCount - $activeCount;

        return view('admin.administrators.index', compact('admins', 'search', 'status', 'totalCount', 'activeCount', 'inactiveCount'));
    }

    public function create(): View
    {
        $administrator = new User();
        $isEditing = false;
        return view('admin.administrators.form', compact('administrator', 'isEditing'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ], ['password.min' => 'Use a temporary password with at least 12 characters.']);

        $administrator = new User();
        $administrator->name = trim($validated['name']);
        $administrator->email = mb_strtolower(trim($validated['email']));
        $administrator->password = Hash::make($validated['password']);
        $administrator->role = 'admin';
        $administrator->is_active = true;
        $administrator->save();

        return redirect()->route('admin.administrators.index')->with('success', 'Administrator account created. Share the temporary password privately and ask the new administrator to change it after signing in.');
    }

    public function edit(User $administrator): View
    {
        $this->ensureAdministrator($administrator);
        $isEditing = true;
        return view('admin.administrators.form', compact('administrator', 'isEditing'));
    }

    public function update(Request $request, User $administrator): RedirectResponse
    {
        $this->ensureAdministrator($administrator);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($administrator->id)],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
        ], ['password.min' => 'If resetting the password, use at least 12 characters.']);

        $administrator->name = trim($validated['name']);
        $administrator->email = mb_strtolower(trim($validated['email']));
        if (! empty($validated['password'])) {
            $administrator->password = Hash::make($validated['password']);
        }
        $administrator->save();

        return redirect()->route('admin.administrators.index')->with('success', 'Administrator profile updated.' . (! empty($validated['password']) ? ' Password reset completed.' : ''));
    }

    public function toggleStatus(Request $request, User $administrator): RedirectResponse
    {
        $this->ensureAdministrator($administrator);
        if ((int) $administrator->id === (int) $request->user()->id) {
            return back()->with('error', 'You cannot deactivate the administrator account you are currently using.');
        }

        if ((bool) $administrator->is_active) {
            $activeCount = User::query()->where('role', 'admin')->where('is_active', true)->count();
            if ($activeCount <= 1) {
                return back()->with('error', 'The last active administrator cannot be deactivated. Create or reactivate another administrator first.');
            }
        }

        $administrator->is_active = ! (bool) $administrator->is_active;
        $administrator->save();

        return redirect()->route('admin.administrators.index')->with('success', $administrator->is_active ? 'Administrator account reactivated.' : 'Administrator account deactivated. Existing academic records are preserved.');
    }

    private function ensureAdministrator(User $administrator): void
    {
        abort_unless($administrator->role === 'admin', 404, 'Administrator account not found.');
    }
}
