<?php
// database/seeders/RolePermissionSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Create Permissions
        $permissions = [
            // Armada permissions
            'view-armada',
            'create-armada',
            'edit-armada',
            'delete-armada',

            // Pemesanan permissions
            'view-pemesanan',
            'create-pemesanan',
            'edit-pemesanan',
            'delete-pemesanan',
            'konfirmasi-pemesanan',

            // Pembayaran permissions
            'view-pembayaran',
            'konfirmasi-pembayaran',
            'tolak-pembayaran',

            // Laporan permissions
            'view-laporan',
            'export-laporan',

            // User management
            'view-users',
            'edit-users',
            'delete-users',

            // Dashboard access
            'admin-dashboard',
            'owner-dashboard',
            'user-dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create Roles
        $adminRole = Role::create(['name' => 'admin']);
        $ownerRole = Role::create(['name' => 'owner']);
        $userRole = Role::create(['name' => 'user']);

        // Assign permissions to roles

        // Admin gets all permissions
        $adminRole->givePermissionTo(Permission::all());

        // Owner gets limited permissions
        $ownerRole->givePermissionTo([
            'view-armada',
            'view-pemesanan',
            'view-pembayaran',
            'view-laporan',
            'export-laporan',
            'owner-dashboard'
        ]);

        // User gets basic permissions
        $userRole->givePermissionTo([
            'create-pemesanan',
            'view-pemesanan',
            'user-dashboard'
        ]);
    }
}
