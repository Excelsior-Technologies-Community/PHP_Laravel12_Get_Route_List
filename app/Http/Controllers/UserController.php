<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Activitylog\Facades\Activity;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $statusFilter = $request->query('status');

        $users = User::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                });
            })
            ->when($statusFilter === 'trashed', function ($query) {
                $query->onlyTrashed();
            })
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();
        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        try {
            activity()
                ->causedBy(auth()->user())
                ->withProperties(['user_id' => $user->id])
                ->log('User created: ' . $user->name);
        } catch (\Exception $e) {
        }

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $user->loadCount(['posts', 'comments']);
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        try {
            activity()
                ->causedBy(auth()->user())
                ->withProperties(['user_id' => $user->id])
                ->log('User updated: ' . $user->name);
        } catch (\Exception $e) {
        }

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $name = $user->name;

        try {
            activity()
                ->causedBy(auth()->user())
                ->withProperties(['user_id' => $user->id])
                ->log('User deleted: ' . $user->name);
        } catch (\Exception $e) {
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', "User '{$name}' deleted successfully.");
    }

    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('users.index')
            ->with('success', "User '{$user->name}' restored successfully.");
    }

    public function searchAjax(Request $request)
    {
        $search = $request->query('q');

        $users = User::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                });
            })
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get(['id', 'name', 'email']);

        return response()->json($users);
    }
}
