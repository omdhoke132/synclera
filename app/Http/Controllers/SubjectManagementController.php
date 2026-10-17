<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SubjectManagementController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');
        if (! in_array($status, ['all', 'active', 'inactive'], true)) {
            $status = 'all';
        }

        $query = Subject::query()
            ->with('createdBy')
            ->withCount(['students', 'classSessions']);

        if ($user->role === 'faculty') {
            // Faculty can see active subjects as a catalog, plus their own inactive subjects.
            $query->where(function ($nested) use ($user): void {
                $nested->where('is_active', true)->orWhere('created_by', $user->id);
            });
        }

        if ($status !== 'all') {
            $query->where('is_active', $status === 'active');
        }

        if ($search !== '') {
            $query->where(function ($nested) use ($search): void {
                $nested->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%");
            });
        }

        $subjects = $query->orderBy('semester')->orderBy('name')->paginate(12)->withQueryString();

        return view('subjects.index', compact('subjects', 'search', 'status'));
    }

    public function create(): View
    {
        $subject = new Subject([
            'department' => 'BCA',
            'semester' => 1,
            'required_attendance_percent' => 75,
            'is_active' => true,
        ]);
        $isEditing = false;

        return view('subjects.form', compact('subject', 'isEditing'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeTextFields($request);
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32', 'alpha_dash', Rule::unique('subjects', 'code')],
            'name' => ['required', 'string', 'max:150'],
            'department' => ['required', 'string', 'max:100'],
            'semester' => ['required', 'integer', 'between:1,12'],
            'required_attendance_percent' => ['required', 'integer', 'between:1,100'],
        ], [
            'code.unique' => 'That subject code already exists. Choose a unique code.',
            'code.alpha_dash' => 'Use letters, numbers, dashes, or underscores in the subject code.',
        ]);

        try {
            Subject::query()->create($validated + [
                'is_active' => true,
                'created_by' => $request->user()->id,
            ]);
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() === '23000') {
                throw ValidationException::withMessages([
                    'code' => 'That subject code already exists. Refresh the list and choose a unique code.',
                ]);
            }
            throw $exception;
        }

        return redirect()->route('subjects.manage.index')
            ->with('success', 'Subject created successfully. Admin can assign it to student enrolments and schedule classes.');
    }

    public function edit(Request $request, Subject $subject): View
    {
        $this->ensureCanEdit($request, $subject);
        $isEditing = true;

        return view('subjects.form', compact('subject', 'isEditing'));
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $this->ensureCanEdit($request, $subject);
        $this->normalizeTextFields($request);

        $rules = [
            'code' => ['required', 'string', 'max:32', 'alpha_dash', Rule::unique('subjects', 'code')->ignore($subject->id)],
            'name' => ['required', 'string', 'max:150'],
            'department' => ['required', 'string', 'max:100'],
            'semester' => ['required', 'integer', 'between:1,12'],
            'required_attendance_percent' => ['required', 'integer', 'between:1,100'],
        ];
        if ($request->user()->role === 'admin') {
            $rules['is_active'] = ['required', 'boolean'];
        }

        $validated = $request->validate($rules, [
            'code.unique' => 'That subject code already exists. Choose a unique code.',
            'code.alpha_dash' => 'Use letters, numbers, dashes, or underscores in the subject code.',
        ]);

        $subject->fill($validated);
        $subject->save();

        return redirect()->route('subjects.manage.index')->with('success', 'Subject details updated successfully. Existing attendance history was preserved.');
    }

    public function toggleStatus(Request $request, Subject $subject): RedirectResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'Only administrators can activate or deactivate subjects.');

        $subject->is_active = ! $subject->is_active;
        $subject->save();

        return redirect()->route('subjects.manage.index')->with(
            'success',
            $subject->is_active
                ? 'Subject activated. It is available for new enrolments and scheduled classes.'
                : 'Subject deactivated. Existing attendance and session history were preserved.'
        );
    }

    private function normalizeTextFields(Request $request): void
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code', ''))),
            'name' => trim((string) $request->input('name', '')),
            'department' => trim((string) $request->input('department', '')),
        ]);
    }

    private function ensureCanEdit(Request $request, Subject $subject): void
    {
        $user = $request->user();
        abort_unless(
            $user->role === 'admin' || ($user->role === 'faculty' && (int) $subject->created_by === (int) $user->id),
            403,
            'Faculty can edit only subjects they created. Administrators can manage all subjects.'
        );
    }
}
