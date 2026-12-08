<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Hanya Administrator yang dapat mengelola pengguna.');

        $query = User::withCount('shipments')->latest();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('organization', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(12)->withQueryString();
        $roleCounts = [
            'ADMIN' => User::where('role', 'ADMIN')->count(),
            'OPERATOR' => User::where('role', 'OPERATOR')->count(),
            'CUSTOMER' => User::where('role', 'CUSTOMER')->count(),
        ];

        return view('admin.users.index', compact('users', 'roleCounts'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Hanya Administrator yang dapat menambah pengguna.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'organization' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:ADMIN,OPERATOR,CUSTOMER'],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $created = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'organization' => $validated['organization'],
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'USER_CREATED',
            'entity_type' => 'User',
            'entity_id' => $created->id,
            'old_payload' => null,
            'new_payload' => [
                'name' => $created->name,
                'email' => $created->email,
                'role' => $created->role,
                'organization' => $created->organization,
            ],
            'ip_address' => $request->ip() ?? '127.0.0.1',
        ]);

        return back()->with('success', "Akun {$created->name} ({$created->role}) berhasil ditambahkan.");
    }

    public function updateRole(Request $request, User $user)
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Hanya Administrator yang dapat mengubah peran pengguna.');

        $validated = $request->validate([
            'role' => ['required', 'in:ADMIN,OPERATOR,CUSTOMER'],
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== 'ADMIN') {
            return back()->withErrors(['role' => 'Anda tidak dapat menurunkan peran akun Administrator Anda sendiri.']);
        }

        $oldRole = $user->role;
        if ($oldRole === $validated['role']) {
            return back()->with('success', 'Peran pengguna tidak berubah.');
        }

        $user->update(['role' => $validated['role']]);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'USER_ROLE_UPDATED',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'old_payload' => ['role' => $oldRole],
            'new_payload' => ['role' => $validated['role']],
            'ip_address' => $request->ip() ?? '127.0.0.1',
        ]);

        return back()->with('success', "Peran {$user->name} diperbarui dari {$oldRole} ke {$validated['role']}.");
    }
}
