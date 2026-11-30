<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::with(['admin', 'enrollments.items.course'])
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('student_number', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function activate(User $user)
    {
        $user->activate();

        return redirect()->route('admin.users.index')
            ->with('success', 'User activated successfully.');
    }

    public function deactivate(User $user)
    {
        $user->deactivate();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deactivated successfully.');
    }

    public function edit(User $user)
    {
        $admin = $user->admin;

        return view('admin.users.edit', compact('user', 'admin'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
        ]);

        $user->update(['role' => 'admin']);

        $user->admin()->updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Admin profile updated successfully.');
    }

    public function requirements(User $user): View
    {
        if ($user->role !== 'student') {
            abort(404);
        }

        $requirements = Course::whereRaw("LOWER(TRIM(course_code)) LIKE 'req-%'")
            ->orderBy('course_code')
            ->get();

        $passedIds = DB::table('student_courses')
            ->where('user_id', $user->id)
            ->where('status', 'passed')
            ->pluck('course_id')
            ->all();

        return view('admin.users.requirements', compact('user', 'requirements', 'passedIds'));
    }

    public function updateRequirements(Request $request, User $user): RedirectResponse
    {
        if ($user->role !== 'student') {
            abort(404);
        }

        $selectedIds = array_map('intval', $request->input('requirement_ids', []));

        $requirementIds = Course::whereRaw("LOWER(TRIM(course_code)) LIKE 'req-%'")->pluck('id');

        foreach ($requirementIds as $reqId) {
            if (in_array($reqId, $selectedIds, true)) {
                DB::table('student_courses')->updateOrInsert(
                    ['user_id' => $user->id, 'course_id' => $reqId],
                    [
                        'status' => 'passed',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            } else {
                DB::table('student_courses')
                    ->where('user_id', $user->id)
                    ->where('course_id', $reqId)
                    ->delete();
            }
        }

        return redirect()->route('admin.users.index')
            ->with('status', "Updated admission requirements for {$user->name}.");
    }
}
