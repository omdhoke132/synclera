<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FacultyManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');
        if (! in_array($status, ['all', 'active', 'inactive'], true)) {
            $status = 'all';
        }

        $query = User::query()
            ->where('role', 'faculty')
            ->select('users.*')
            ->selectSub(function ($subquery): void {
                $subquery->from('class_sessions')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('class_sessions.faculty_user_id', 'users.id');
            }, 'sessions_count')
            ->when($status !== 'all', fn ($builder) => $builder->where('is_active', $status === 'active'))
            ->when($search !== '', function ($builder) use ($search): void {
                $builder->where(function ($nested) use ($search): void {
                    $nested->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            });

        $faculties = $query->orderBy('name')->paginate(12)->withQueryString();
        $totalCount = User::query()->where('role', 'faculty')->count();
        $activeCount = User::query()->where('role', 'faculty')->where('is_active', true)->count();
        $inactiveCount = $totalCount - $activeCount;

        return view('admin.faculty.index', compact('faculties', 'search', 'status', 'totalCount', 'activeCount', 'inactiveCount'));
    }

    public function create(): View
    {
        $faculty = new User();
        $isEditing = false;

        return view('admin.faculty.form', compact('faculty', 'isEditing'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ], [
            'password.min' => 'Use a temporary password with at least 12 characters.',
        ]);

        $faculty = new User();
        $faculty->name = trim($validated['name']);
        $faculty->email = mb_strtolower(trim($validated['email']));
        $faculty->password = Hash::make($validated['password']);
        $faculty->role = 'faculty';
        $faculty->is_active = true;
        $faculty->save();

        return redirect()->route('admin.faculty.index')->with('success', 'Faculty account created. Share the temporary password privately and ask the faculty member to change it after signing in.');
    }

    public function edit(User $faculty): View
    {
        $this->ensureFaculty($faculty);
        $isEditing = true;

        return view('admin.faculty.form', compact('faculty', 'isEditing'));
    }

    public function update(Request $request, User $faculty): RedirectResponse
    {
        $this->ensureFaculty($faculty);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($faculty->id)],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
        ], [
            'password.min' => 'If resetting the password, use at least 12 characters.',
        ]);

        $faculty->name = trim($validated['name']);
        $faculty->email = mb_strtolower(trim($validated['email']));
        if (! empty($validated['password'])) {
            $faculty->password = Hash::make($validated['password']);
        }
        $faculty->save();

        return redirect()->route('admin.faculty.index')->with('success', 'Faculty profile updated.' . (! empty($validated['password']) ? ' Password reset completed; share it privately.' : ''));
    }

    public function toggleStatus(User $faculty): RedirectResponse
    {
        $this->ensureFaculty($faculty);
        $faculty->is_active = ! (bool) $faculty->is_active;
        $faculty->save();

        return redirect()->route('admin.faculty.index')->with(
            'success',
            $faculty->is_active
                ? 'Faculty account reactivated.'
                : 'Faculty account deactivated. New logins are blocked and protected pages will end any existing session. Assigned sessions and attendance history are preserved.'
        );
    }

    private function ensureFaculty(User $faculty): void
    {
        abort_unless($faculty->role === 'faculty', 404, 'Faculty account not found.');
    }
}
