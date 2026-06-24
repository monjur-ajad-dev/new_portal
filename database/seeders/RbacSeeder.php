<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use App\Models\Module;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Core Module
        $news = Module::create(['name' => 'News System', 'slug' => 'news']);
        $admin = Module::create(['name' => 'Administration', 'slug' => 'admin']);

        // 2. Create Permissions
        $p_create = Permission::create(['module_id' => $news->id, 'name' => 'Create News', 'slug' => 'news.create']);
        $p_submit = Permission::create(['module_id' => $news->id, 'name' => 'Submit for Review', 'slug' => 'news.submit']);
        $p_approve = Permission::create(['module_id' => $news->id, 'name' => 'Approve/Publish News', 'slug' => 'news.approve']);
        $p_moderate = Permission::create(['module_id' => $news->id, 'name' => 'Moderate Comments', 'slug' => 'comments.moderate']);
        
        $p_manage_rbac = Permission::create(['module_id' => $admin->id, 'name' => 'Manage Roles/Permissions', 'slug' => 'rbac.manage']);
        $p_home_builder = Permission::create(['module_id' => $admin->id, 'name' => 'Homepage Builder', 'slug' => 'homepage.builder']);
        $p_ads_manage = Permission::create(['module_id' => $admin->id, 'name' => 'Manage Advertisements', 'slug' => 'ads.manage']);
        $p_media_upload = Permission::create(['module_id' => $news->id, 'name' => 'Upload Media', 'slug' => 'media.upload']);

        // 3. Create Roles
        $role_admin = Role::create(['name' => 'Super Admin', 'slug' => 'admin']);
        $role_editor = Role::create(['name' => 'Chief Editor', 'slug' => 'editor']);
        $role_writer = Role::create(['name' => 'News Writer', 'slug' => 'writer']);

        // 4. Assign Permission to Roles
        $role_admin->permissions()->attach([$p_create->id, $p_submit->id, $p_approve->id, $p_moderate->id, $p_manage_rbac->id, $p_home_builder->id, $p_ads_manage->id, $p_media_upload->id]);
        $role_editor->permissions()->attach([$p_create->id, $p_submit->id, $p_approve->id, $p_moderate->id, $p_media_upload->id]);
        $role_writer->permissions()->attach([$p_create->id, $p_submit->id, $p_media_upload->id]);

        // 5. Create Default Super Admin
        $user_admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@newsportal.com',
            'password' => Hash::make('password123'),
        ]);

        $user_admin->roles()->attach($role_admin->id);
    }
}
