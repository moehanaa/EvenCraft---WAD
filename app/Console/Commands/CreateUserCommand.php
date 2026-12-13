<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create {name?} {email?} {password?} {role=admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membuat akun pengguna baru (Admin atau Staff)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name') ?? $this->ask('Masukkan Nama Lengkap');
        $email = $this->argument('email') ?? $this->ask('Masukkan Alamat Email');
        $password = $this->argument('password') ?? $this->secret('Masukkan Password');
        $role = strtolower($this->argument('role') ?? $this->choice('Pilih Role', ['admin', 'staff'], 0));

        if (!in_array($role, ['admin', 'staff'])) {
            $this->error("Role tidak valid! Harus 'admin' atau 'staff'.");
            return 1;
        }

        if (User::where('email', $email)->exists()) {
            // Update akun jika sudah ada
            $user = User::where('email', $email)->first();
            $user->name = $name;
            $user->password = Hash::make($password);
            $user->role = $role;
            $user->save();

            $this->info("Berhasil! Akun {$email} berhasil diperbarui dengan Role [{$role}].");
            return 0;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
            'email_verified_at' => now(),
        ]);

        $this->info("Berhasil! Akun baru '{$user->name}' ({$user->email}) dengan Role [{$user->role}] telah berhasil dibuat.");
        return 0;
    }
}
