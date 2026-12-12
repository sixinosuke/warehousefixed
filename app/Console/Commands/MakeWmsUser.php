<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeWmsUser extends Command
{
    protected $signature = 'wms:make-user
                            {username : Username untuk login}
                            {name : Nama lengkap}
                            {--role=admin : admin (pusat), admin_gudang, atau mekanik}
                            {--warehouse= : ID gudang (wajib untuk admin_gudang & mekanik, contoh WH-BR1)}';

    protected $description = 'Buat akun pengguna PartHub (admin gudang atau mekanik)';

    public function handle(): int
    {
        $username = Str::lower(trim($this->argument('username')));
        $role     = $this->option('role');
        $whId     = $this->option('warehouse') ?: null;

        if (! preg_match('/^[a-z0-9_-]{3,40}$/', $username)) {
            $this->error('Username 3-40 karakter: huruf kecil, angka, strip, atau underscore.');
            return self::FAILURE;
        }
        if (! in_array($role, [User::ROLE_ADMIN, User::ROLE_ADMIN_GUDANG, User::ROLE_MEKANIK], true)) {
            $this->error('Role harus "admin", "admin_gudang", atau "mekanik".');
            return self::FAILURE;
        }
        if ($role !== User::ROLE_ADMIN && (! $whId || ! Warehouse::whereKey($whId)->exists())) {
            $this->error('Admin gudang dan mekanik wajib punya gudang yang valid, contoh: --warehouse=WH-BR1 (pastikan WarehouseSeeder sudah dijalankan).');
            return self::FAILURE;
        }
        if (User::where('username', $username)->exists()) {
            $this->error("Username \"{$username}\" sudah dipakai.");
            return self::FAILURE;
        }

        $password = (string) $this->secret('Password (minimal 8 karakter)');
        if (strlen($password) < 8) {
            $this->error('Password minimal 8 karakter.');
            return self::FAILURE;
        }
        if ($password !== (string) $this->secret('Ulangi password')) {
            $this->error('Password tidak sama.');
            return self::FAILURE;
        }

        User::create([
            'name'         => $this->argument('name'),
            'username'     => $username,
            'email'        => $username . '@parthub.local',
            'password'     => $password,
            'role'         => $role,
            'is_active'    => true,
            'warehouse_id' => $role === User::ROLE_ADMIN ? null : $whId,
        ]);

        $this->info("Akun {$role} \"{$username}\" berhasil dibuat.");
        return self::SUCCESS;
    }
}
