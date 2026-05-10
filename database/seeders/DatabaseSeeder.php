<?php

namespace Database\Seeders;

use App\Models\User;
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

        $adminUser = User::factory()->create(['name' => 'admin', 'email' => 'admin@example.com', 'password' => 'admin123']);
        $readerUser =  User::factory()->create(['name' => 'reader', 'email' => 'reader@example.com', 'password' => 'reader123']);
        $authorUser = User::factory()->create(['name' => 'author', 'email' => 'author@example.com', 'password' => 'author123']);

        $adminUser->assignRole($admin->name);
        $readerUser->assignRole($reader->name);
        $authorUser->assignRole($author->name);
    }
}
