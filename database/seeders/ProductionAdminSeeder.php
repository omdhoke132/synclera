<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class ProductionAdminSeeder extends Seeder
{
    /**
     * Create the first production administrator only when explicitly configured.
     *
     * ADMIN_EMAIL and ADMIN_PASSWORD must be supplied through the deployment
     * environment. Existing account passwords are never overwritten here.
     */
    public function run(): void
    {
        $email = mb_strtolower(trim((string) env('ADMIN_EMAIL', '')));
        $password = (string) env('ADMIN_PASSWORD', '');
        $name = trim((string) env('ADMIN_NAME', 'Synclera Administrator'));

        if ($email === '' || $password === '') {
            $this->command?->warn(
                'Production admin bootstrap skipped: set ADMIN_EMAIL and ADMIN_PASSWORD in the service environment.'
            );

            return;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('ADMIN_EMAIL must be a valid email address.');
        }

        if (mb_strlen($password) < 16) {
            throw new RuntimeException('ADMIN_PASSWORD must be at least 16 characters long.');
        }

        $existing = User::query()->where('email', $email)->first();

        if ($existing) {
            if ($existing->role !== 'admin') {
                throw new RuntimeException(
                    'ADMIN_EMAIL already belongs to a non-admin account. Choose a different ADMIN_EMAIL.'
                );
            }

            $this->command?->info(
                'Production administrator already exists; its password was left unchanged.'
            );

            return;
        }

        $admin = new User();
        $admin->name = $name !== '' ? $name : 'Synclera Administrator';
        $admin->email = $email;
        $admin->password = Hash::make($password);
        $admin->role = 'admin';
        $admin->is_active = true;
        $admin->save();

        $this->command?->info('Production administrator account created.');
    }
}
