<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Manajemen pengguna.
 *  - Admin Pusat        : semua pengguna, semua peran, semua gudang.
 *  - Admin Gudang Cabang: hanya pengguna di gudangnya, peran mekanik / admin gudang,
 *                         selalu ditetapkan ke gudangnya sendiri.
 */
class UserController extends Controller
{
    /** Gudang tugas bila pelaku adalah admin gudang cabang; null bila Admin Pusat. */
    private function scopeWarehouse(User $actor): ?string
    {
        if ($actor->role === User::ROLE_ADMIN_GUDANG) {
            abort_if(! $actor->warehouse_id, 403, 'Akun Anda belum ditetapkan ke gudang. Hubungi Admin Pusat.');
            return $actor->warehouse_id;
        }

        return null;
    }

    private function allowedRoles(?string $scope): array
    {
        return $scope !== null
            ? [User::ROLE_ADMIN_GUDANG, User::ROLE_MEKANIK]
            : [User::ROLE_ADMIN, User::ROLE_ADMIN_GUDANG, User::ROLE_MEKANIK];
    }

    /** Gudang wajib diisi untuk admin gudang cabang dan mekanik. */
    private function warehouseRequired(Request $request)
    {
        return Rule::requiredIf(fn () => in_array($request->input('role'), [User::ROLE_ADMIN_GUDANG, User::ROLE_MEKANIK], true));
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->payload($request));
    }

    public function store(Request $request): JsonResponse
    {
        $scope = $this->scopeWarehouse($request->user());

        $request->merge(['username' => Str::lower(trim((string) $request->input('username')))]);
        if ($scope !== null) {
            $request->merge(['warehouse_id' => $scope]);   // admin cabang selalu ke gudangnya sendiri
        }

        $data = $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'username'     => ['required', 'string', 'max:40', 'alpha_dash:ascii', 'unique:users,username'],
            'password'     => ['required', 'string', 'min:8', 'max:100'],
            'role'         => ['required', Rule::in($this->allowedRoles($scope))],
            'warehouse_id' => ['nullable', $this->warehouseRequired($request), 'exists:warehouses,id'],
        ], [
            'username.unique'       => 'Username sudah dipakai.',
            'username.alpha_dash'   => 'Username hanya boleh huruf, angka, strip, dan underscore.',
            'password.min'          => 'Password minimal 8 karakter.',
            'role.in'               => 'Peran tersebut tidak diizinkan untuk akun Anda.',
            'warehouse_id.required' => 'Admin gudang dan mekanik harus ditetapkan ke satu gudang.',
        ]);

        User::create([
            'name'         => $data['name'],
            'username'     => $data['username'],
            'email'        => $data['username'] . '@parthub.local',
            'password'     => $data['password'],
            'role'         => $data['role'],
            'is_active'    => true,
            'warehouse_id' => $data['role'] === User::ROLE_ADMIN ? null : $data['warehouse_id'],
        ]);

        return response()->json(['message' => 'Pengguna baru berhasil dibuat.'] + $this->payload($request), 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $actor = $request->user();
        $scope = $this->scopeWarehouse($actor);
        $user  = User::findOrFail($id);

        if ($scope !== null) {
            abort_unless(
                $user->warehouse_id === $scope && $user->role !== User::ROLE_ADMIN,
                403,
                'Anda hanya dapat mengelola pengguna di gudang Anda.'
            );
            $request->merge(['warehouse_id' => $scope]);
        }

        $data = $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'password'     => ['nullable', 'string', 'min:8', 'max:100'],
            'role'         => ['required', Rule::in($this->allowedRoles($scope))],
            'is_active'    => ['required', 'boolean'],
            'warehouse_id' => ['nullable', $this->warehouseRequired($request), 'exists:warehouses,id'],
        ], [
            'password.min'          => 'Password minimal 8 karakter.',
            'role.in'               => 'Peran tersebut tidak diizinkan untuk akun Anda.',
            'warehouse_id.required' => 'Admin gudang dan mekanik harus ditetapkan ke satu gudang.',
        ]);

        // Tidak boleh mengunci diri sendiri.
        if ($user->id === $actor->id && ($data['role'] !== $user->role || ! $data['is_active'])) {
            abort(422, 'Anda tidak bisa mengubah peran atau menonaktifkan akun Anda sendiri.');
        }

        $user->fill([
            'name'         => $data['name'],
            'role'         => $data['role'],
            'is_active'    => $data['is_active'],
            'warehouse_id' => $data['role'] === User::ROLE_ADMIN ? null : $data['warehouse_id'],
        ]);

        if (filled($data['password'] ?? null)) {
            $user->password = $data['password'];
        }

        $user->save();

        return response()->json(['message' => 'Data pengguna berhasil diperbarui.'] + $this->payload($request));
    }

    private function payload(Request $request): array
    {
        $scope = $this->scopeWarehouse($request->user());

        $query = User::with('warehouse:id,name');
        if ($scope !== null) {
            $query->where('warehouse_id', $scope)->where('role', '!=', User::ROLE_ADMIN);
        }

        $users = $query->orderBy('role')->orderBy('name')->get()
            ->map(fn (User $u) => [
                'id'          => $u->id,
                'name'        => $u->name,
                'username'    => $u->username,
                'role'        => $u->role,
                'isActive'    => $u->is_active,
                'warehouseId' => $u->warehouse_id,
                'warehouse'   => $u->warehouse?->name,
            ])->values();

        return ['users' => $users, 'meId' => $request->user()->id];
    }
}
