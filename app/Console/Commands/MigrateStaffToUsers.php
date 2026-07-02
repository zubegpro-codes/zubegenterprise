<?php

namespace App\Console\Commands;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MigrateStaffToUsers extends Command
{
    protected $signature = 'staff:migrate-to-users 
                            {--dry-run : Show what would happen without actually doing it}
                            {--default-password=password123 : Default password for migrated staff}';

    protected $description = 'Migrate existing staff records to the users table';

    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        $defaultPassword = $this->option('default-password');

        $this->info('🚀 Starting staff → users migration...');
        $this->newLine();

        if ($isDryRun) {
            $this->warn('⚠️  DRY RUN MODE — No changes will be made');
            $this->newLine();
        }

        // Get all staff records
        $allStaff = Staff::all();

        if ($allStaff->isEmpty()) {
            $this->info('✅ No staff records found. Nothing to migrate.');
            return Command::SUCCESS;
        }

        $this->info("Found {$allStaff->count()} staff record(s) to process:");
        $this->newLine();

        $migrated = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($allStaff as $staff) {
            $this->line("Processing: <fg=cyan>{$staff->name}</> ({$staff->email})");

            // Check if user with same email already exists
            $existingUser = User::where('email', $staff->email)->first();

            if ($existingUser) {
                $this->warn("  ⏭️  Skipped — User with email '{$staff->email}' already exists");
                $skipped++;
                continue;
            }

            if ($isDryRun) {
                $this->info("  ✓ Would create user with role: {$staff->role}");
                $migrated++;
                continue;
            }

            try {
                // Map staff role to appropriate user role
                $userRole = $this->mapStaffRole($staff->role);

                // Create the user
                User::create([
                    'name'              => $staff->name,
                    'email'             => $staff->email,
                    'phone'             => $staff->phone ?? null,
                    'password'          => Hash::make($defaultPassword),
                    'role'              => $userRole,
                    'status'            => $staff->status ?? 'active',
                    'email_verified_at' => now(),
                ]);

                $this->info("  ✅ Migrated as user (role: {$userRole})");
                $migrated++;

            } catch (\Exception $e) {
                $this->error("  ❌ Failed: {$e->getMessage()}");
                $errors++;
            }
        }

        $this->newLine();
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info("📊 Migration Summary:");
        $this->info("   Migrated: {$migrated}");
        $this->warn("   Skipped:  {$skipped}");
        $this->error("   Errors:   {$errors}");
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

        if (!$isDryRun && $migrated > 0) {
            $this->newLine();
            $this->warn("⚠️  IMPORTANT: All migrated users have password: <fg=yellow>{$defaultPassword}</>");
            $this->warn("   Ask them to change their passwords on first login!");
        }

        if ($isDryRun) {
            $this->newLine();
            $this->info("💡 Run without --dry-run to perform the actual migration.");
        }

        return Command::SUCCESS;
    }

    /**
     * Map staff role to user role.
     */
    private function mapStaffRole(?string $staffRole): string
    {
        $mapping = [
            'admin'   => User::ROLE_ADMIN,
            'manager' => User::ROLE_MANAGER,
            'sales'   => User::ROLE_SALES,
            'support' => User::ROLE_SUPPORT,
            'staff'   => User::ROLE_STAFF,
        ];

        return $mapping[strtolower($staffRole ?? '')] ?? User::ROLE_STAFF;
    }
}