<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::with('admin')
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
}
