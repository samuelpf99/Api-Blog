<?php

namespace Database\Seeders;

use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Enums\UserRole;
use App\Modules\User\Models\User;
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
        $guest = Role::firstOrCreate(['name' =>  UserRole::GUEST]);
        $member = Role::firstOrCreate(['name' =>  UserRole::MEMBER]);
        $author = Role::firstOrCreate(['name' =>  UserRole::AUTHOR]);
        $admin = Role::firstOrCreate(['name' => UserRole::ADMIN]);

        foreach (UserPermission::arrayNames() as $value) {
            Permission::firstOrCreate(['name' => $value]);
        }

        $guest->syncPermissions(UserPermission::guest());
        $member->syncPermissions(UserPermission::member());
        $author->syncPermissions(UserPermission::author());
        $admin->syncPermissions(UserPermission::admin());

        $guestUser = User::factory()->create(['name' => 'guest', 'email' => 'guest@example.com', 'password' => 'guest123']);
        $memberUser =  User::factory()->create(['name' => 'member', 'email' => 'member@example.com', 'password' => 'member123']);
        $authorUser = User::factory()->create(['name' => 'author', 'email' => 'author@example.com', 'password' => 'author123']);
        $adminUser = User::factory()->create(['name' => 'admin', 'email' => 'admin@example.com', 'password' => 'admin123']);

        $adminUser->assignRole($admin->name);
        $memberUser->assignRole($member->name);
        $guestUser->assignRole($guest->name);
        $authorUser->assignRole($author->name);
    }
}
