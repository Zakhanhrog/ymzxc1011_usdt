<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Admin;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SetupSellOrderPermissions extends Command
{
    protected $signature = 'setup:sell-order-permissions';
    protected $description = 'Setup permissions for sell order management';

    public function handle()
    {
        try {
            // Tạo hoặc cập nhật permission
            $permission = Permission::updateOrCreate(
                ['name' => 'manage-sell-order', 'guard_name' => 'admin'],
                ['name' => 'manage-sell-order', 'guard_name' => 'admin']
            );

            // Gán quyền cho tất cả admin có role Admin
            $adminRole = Role::where('name', 'Admin')->where('guard_name', 'admin')->first();
            if ($adminRole) {
                $adminRole->givePermissionTo($permission);
                $this->info('Permission granted to Admin role');
            }

            // Gán quyền trực tiếp cho tất cả admin
            $admins = Admin::all();
            foreach ($admins as $admin) {
                $admin->givePermissionTo($permission);
                $this->info("Permission granted to admin: {$admin->name}");
            }

            $this->info('Sell order permissions setup completed successfully!');
            
        } catch (\Exception $e) {
            $this->error('Error setting up permissions: ' . $e->getMessage());
        }
    }
}
