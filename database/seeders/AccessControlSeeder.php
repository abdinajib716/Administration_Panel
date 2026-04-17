<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\Language;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class AccessControlSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            ['name' => 'dashboard.view', 'group' => 'dashboard', 'description' => 'View the main dashboard.'],
            ['name' => 'settings.view', 'group' => 'settings', 'description' => 'View system settings.'],
            ['name' => 'settings.create', 'group' => 'settings', 'description' => 'Create system settings.'],
            ['name' => 'settings.update', 'group' => 'settings', 'description' => 'Update system settings.'],
            ['name' => 'settings.delete', 'group' => 'settings', 'description' => 'Delete system settings.'],
            ['name' => 'users.view', 'group' => 'users', 'description' => 'View users.'],
            ['name' => 'users.create', 'group' => 'users', 'description' => 'Create users.'],
            ['name' => 'users.update', 'group' => 'users', 'description' => 'Update users.'],
            ['name' => 'users.delete', 'group' => 'users', 'description' => 'Delete users.'],
            ['name' => 'roles.view', 'group' => 'roles', 'description' => 'View roles.'],
            ['name' => 'roles.create', 'group' => 'roles', 'description' => 'Create roles.'],
            ['name' => 'roles.update', 'group' => 'roles', 'description' => 'Update roles.'],
            ['name' => 'roles.delete', 'group' => 'roles', 'description' => 'Delete roles.'],
            ['name' => 'permissions.view', 'group' => 'permissions', 'description' => 'View permissions.'],
            ['name' => 'permissions.create', 'group' => 'permissions', 'description' => 'Create permissions.'],
            ['name' => 'permissions.update', 'group' => 'permissions', 'description' => 'Update permissions.'],
            ['name' => 'permissions.delete', 'group' => 'permissions', 'description' => 'Delete permissions.'],
            ['name' => 'languages.view', 'group' => 'languages', 'description' => 'View languages.'],
            ['name' => 'languages.create', 'group' => 'languages', 'description' => 'Create languages.'],
            ['name' => 'languages.update', 'group' => 'languages', 'description' => 'Update languages.'],
            ['name' => 'languages.delete', 'group' => 'languages', 'description' => 'Delete languages.'],
            ['name' => 'activity-logs.view', 'group' => 'activity-logs', 'description' => 'View activity logs.'],
            ['name' => 'activity-logs.create', 'group' => 'activity-logs', 'description' => 'Create activity logs.'],
            ['name' => 'activity-logs.update', 'group' => 'activity-logs', 'description' => 'Update activity logs.'],
            ['name' => 'activity-logs.delete', 'group' => 'activity-logs', 'description' => 'Delete activity logs.'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name'], 'guard_name' => 'web'],
                ['group' => $permission['group'], 'description' => $permission['description']]
            );
        }

        $allPermissionNames = collect($permissions)->pluck('name')->all();

        $superAdmin = Role::updateOrCreate(
            ['name' => 'Super Admin', 'guard_name' => 'web'],
            ['description' => 'Full platform administrator access.']
        );
        $superAdmin->syncPermissions($allPermissionNames);

        $manager = Role::updateOrCreate(
            ['name' => 'Manager', 'guard_name' => 'web'],
            ['description' => 'Manage users, roles, languages, and settings.']
        );
        $manager->syncPermissions([
            'dashboard.view',
            'settings.view',
            'settings.update',
            'users.view',
            'users.create',
            'users.update',
            'roles.view',
            'permissions.view',
            'languages.view',
            'languages.create',
            'languages.update',
            'activity-logs.view',
        ]);

        $receptionist = Role::updateOrCreate(
            ['name' => 'Receptionist', 'guard_name' => 'web'],
            ['description' => 'Front desk access with limited administrative visibility.']
        );
        $receptionist->syncPermissions([
            'dashboard.view',
            'users.view',
            'languages.view',
            'activity-logs.view',
        ]);

        $settings = [
            ['group' => 'general', 'key' => 'site_name', 'label' => 'Site Name', 'type' => 'text', 'value' => 'Cajiib Creative', 'sort_order' => 10],
            ['group' => 'general', 'key' => 'site_icon', 'label' => 'Site Icon', 'type' => 'image', 'value' => null, 'sort_order' => 20],
            ['group' => 'general', 'key' => 'site_favicon', 'label' => 'Site Favicon', 'type' => 'image', 'value' => null, 'sort_order' => 30],
            ['group' => 'general', 'key' => 'site_logo_light', 'label' => 'Site Logo Light', 'type' => 'image', 'value' => null, 'sort_order' => 40],
            ['group' => 'general', 'key' => 'site_logo_dark', 'label' => 'Site Logo Dark', 'type' => 'image', 'value' => null, 'sort_order' => 50],
            ['group' => 'general', 'key' => 'login_page_logo', 'label' => 'Login Page Logo', 'type' => 'image', 'value' => null, 'sort_order' => 60],
            ['group' => 'email', 'key' => 'mail_mailer', 'label' => 'Mail Mailer', 'type' => 'text', 'value' => env('MAIL_MAILER', 'smtp'), 'sort_order' => 70],
            ['group' => 'email', 'key' => 'mail_host', 'label' => 'Mail Host', 'type' => 'text', 'value' => env('MAIL_HOST'), 'sort_order' => 80],
            ['group' => 'email', 'key' => 'mail_port', 'label' => 'Mail Port', 'type' => 'text', 'value' => env('MAIL_PORT'), 'sort_order' => 90],
            ['group' => 'email', 'key' => 'mail_username', 'label' => 'Mail Username', 'type' => 'text', 'value' => env('MAIL_USERNAME'), 'sort_order' => 100],
            ['group' => 'email', 'key' => 'mail_password', 'label' => 'Mail Password', 'type' => 'password', 'value' => env('MAIL_PASSWORD'), 'sort_order' => 110],
            ['group' => 'email', 'key' => 'mail_encryption', 'label' => 'Mail Encryption', 'type' => 'text', 'value' => env('MAIL_ENCRYPTION'), 'sort_order' => 120],
            ['group' => 'email', 'key' => 'mail_from_address', 'label' => 'Mail From Address', 'type' => 'email', 'value' => env('MAIL_FROM_ADDRESS'), 'sort_order' => 130],
            ['group' => 'email', 'key' => 'mail_from_name', 'label' => 'Mail From Name', 'type' => 'text', 'value' => env('MAIL_FROM_NAME', config('app.name')), 'sort_order' => 140],
        ];

        foreach ($settings as $setting) {
            AppSetting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'group' => $setting['group'],
                    'label' => $setting['label'],
                    'type' => $setting['type'],
                    'value' => $setting['value'],
                    'sort_order' => $setting['sort_order'],
                ]
            );
        }

        Language::updateOrCreate(
            ['code' => 'en'],
            [
                'name' => 'English',
                'native_name' => 'English',
                'flag' => 'GB',
                'direction' => 'ltr',
                'is_default' => true,
                'is_active' => true,
                'translations' => [],
            ]
        );

        Language::updateOrCreate(
            ['code' => 'so'],
            [
                'name' => 'Somali',
                'native_name' => 'Af-Soomaali',
                'flag' => 'SO',
                'direction' => 'ltr',
                'is_default' => false,
                'is_active' => true,
                'translations' => [],
            ]
        );

        User::where('email', 'admin@administration-panel.mrk.so')->first()?->assignRole($superAdmin);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
