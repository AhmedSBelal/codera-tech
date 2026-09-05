<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission; 
use Spatie\Permission\Models\Role;      

class AddBackupPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // ═══════ 1. مسح كاش الـ permissions ═══════
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ═══════ 2. تعريف الـ permissions ═══════
        $permissions = [
            [
                'name'        => Str::slug('View Backups'),
                'module'      => 'backups',
                'label'       => 'View Backups',
                'description' => 'Allows viewing backup records',
                'is_active'   => true,
                'guard_name'  => 'web',
            ],
            [
                'name'        => Str::slug('Create Backups'),
                'module'      => 'backups',
                'label'       => 'Create Backups',
                'description' => 'Allows creating backup records',
                'is_active'   => true,
                'guard_name'  => 'web',
            ],
            [
                'name'        => Str::slug('Delete Backups'),
                'module'      => 'backups',
                'label'       => 'Delete Backups',
                'description' => 'Allows deleting backup records',
                'is_active'   => true,
                'guard_name'  => 'web',
            ],
            [
                'name'        => Str::slug('Download Backups'),
                'module'      => 'backups',
                'label'       => 'Download Backups',
                'description' => 'Allows downloading backup records',
                'is_active'   => true,
                'guard_name'  => 'web',
            ],
            [
                'name'        => Str::slug('Restore Backups'),
                'module'      => 'backups',
                'label'       => 'Restore Backups',
                'description' => 'Allows restoring backup records',
                'is_active'   => true,
                'guard_name'  => 'web',
            ],
            [
                'name'        => Str::slug('Recover Backups'),
                'module'      => 'backups',
                'label'       => 'Recover Backups',
                'description' => 'Allows recovering backup records',
                'is_active'   => true,
                'guard_name'  => 'web',
            ],
        ];

        // ═══════ 3. إنشاء الـ permissions في جدول Spatie ═══════
        $createdPermissions = collect();
        foreach ($permissions as $perm) {
            $created = Permission::firstOrCreate(
                ['name' => $perm['name'], 'guard_name' => $perm['guard_name']],
                $perm
            );
            $createdPermissions->push($created);
        }

        // ═══════ 4. ربطهم بالـ Super Administrator Role ═══════
        $superAdminRole = Role::where('name', Str::slug('Super Administrator'))
                             ->where('guard_name', 'web')
                             ->first();

        if ($superAdminRole) {
            // ✅ نمرر Collection من Permission objects (مش array من strings)
            $superAdminRole->givePermissionTo($createdPermissions);
        } else {
            $this->command->warn('⚠️  Super Administrator role not found!');
        }

        // ═══════ 5. ربطهم بالـ Administrator Role كمان ═══════
        $adminRole = Role::where('name', Str::slug('Administrator'))
                        ->where('guard_name', 'web')
                        ->first();

        if ($adminRole) {
            $adminRole->givePermissionTo($createdPermissions);
        }

        $this->command->info('✅ Backup permissions added successfully!');
        $this->command->info('📊 Added permissions: ' . $createdPermissions->pluck('name')->implode(', '));
    }
}