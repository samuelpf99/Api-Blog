<?php

namespace Database\Seeders;

use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Enums\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $reader = Role::firstOrCreate(['name' =>  UserRole::Reader]);
        $author = Role::firstOrCreate(['name' =>  UserRole::Author]);
        $admin = Role::firstOrCreate(['name' => UserRole::Admin]);

        foreach (UserPermission::arrayNames() as $value) {
            Permission::firstOrCreate(['name' => $value]);
        }

        $reader->syncPermissions(UserPermission::reader());
        $author->syncPermissions(UserPermission::author());
        $admin->syncPermissions(UserPermission::admin());
    }
}
