<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        return view('admin.users.index', [
            'users' => User::query()->orderBy('name')->paginate(25),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('admin.users.create', [
            'roles' => UserRole::cases(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        $user->role = UserRole::from($data['role']);
        $user->is_active = $request->boolean('is_active', true);
        $user->email_verified_at = now();
        $user->save();

        $this->auditLogger->log('user.created', $request->user(), $user, [
            'role' => $user->role->value,
            'is_active' => $user->is_active,
        ], $request);

        return redirect()
            ->route('admin.users.edit', $user)
            ->with('status', "Akun pengelola {$user->name} berhasil dibuat.");
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return view('admin.users.edit', [
            'managedUser' => $user,
            'roles' => UserRole::cases(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $previousRole = $user->role;
        $targetActive = $request->boolean('is_active');

        if ($request->user()->is($user) && ! $targetActive) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->role = UserRole::from($data['role']);
        $user->is_active = $targetActive;
        $user->save();

        $this->auditLogger->log('user.updated', $request->user(), $user, [
            'from_role' => $previousRole?->value,
            'to_role' => $user->role->value,
            'is_active' => $user->is_active,
        ], $request);

        return redirect()
            ->route('admin.users.edit', $user)
            ->with('status', "Akun {$user->name} berhasil diperbarui.");
    }
}
