<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(fn ($users) => $users->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%"));
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $role = $request->string('role')->toString();

                $query->where('role', $role);
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->string('status')->toString() === 'active'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'filters' => $request->only(['search', 'role', 'status']),
        ]);
    }

    public function create()
    {
        return view('admin.users.form', ['user' => null, 'roles' => ['superadmin', 'admin', 'seller']]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['password'] = $request->input('password');
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dibuat.');
    }

    public function edit(User $user)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);
        $this->authorizeTarget($user);

        return view('admin.users.form', [
            'user' => $user,
            'roles' => auth()->user()->role === 'superadmin'
                ? ['superadmin', 'admin', 'seller']
                : ['seller'],
        ]);
    }

    public function update(Request $request, User $user)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);
        $this->authorizeTarget($user);
        abort_if($user->id === auth()->id(), 403, 'Role akun sendiri tidak dapat diubah.');
        $data = $this->validated($request);

        if ($request->filled('password')) {
            $data['password'] = $request->input('password');
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function toggle(User $user)
    {
        $this->authorizeTarget($user);
        abort_if($user->id === auth()->id(), 403, 'Akun sendiri tidak dapat dinonaktifkan.');
        abort_if($user->role === 'superadmin', 403, 'Akun superadmin tidak dapat dinonaktifkan.');
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'Status pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_unless(auth()->user()->role === 'superadmin', 403);
        abort_if($user->id === auth()->id() || $user->role === 'superadmin', 403, 'Akun ini tidak dapat dihapus.');
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    private function authorizeTarget(User $user): void
    {
        if (auth()->user()->role !== 'superadmin') {
            abort_if(in_array($user->role, ['admin', 'superadmin'], true), 403);
        } else {
            abort_if($user->id === auth()->id(), 403);
        }
    }

    private function validated(Request $request, bool $creating = false): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($request->route('user'))],
            'role' => ['required', Rule::in(auth()->user()->role === 'superadmin' ? ['superadmin', 'admin', 'seller'] : ['seller'])],
            'is_active' => ['nullable', 'boolean'],
        ];

        if ($creating) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        } else {
            $rules['password'] = ['nullable', 'string', 'min:8', 'confirmed'];
        }

        return $request->validate($rules);
    }
}
