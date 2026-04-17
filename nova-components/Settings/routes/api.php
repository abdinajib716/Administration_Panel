<?php

use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Tool API Routes
|--------------------------------------------------------------------------
|
| Here is where you may register API routes for your tool. These routes
| are loaded by the ServiceProvider of your tool. They are protected
| by your tool's "Authorize" middleware by default. Now, go build!
|
*/

$generalKeys = [
    'site_name',
    'site_icon',
    'site_favicon',
    'site_logo_light',
    'site_logo_dark',
    'login_page_logo',
];

$imageKeys = [
    'site_icon',
    'site_favicon',
    'site_logo_light',
    'site_logo_dark',
    'login_page_logo',
];

$emailKeys = [
    'mail_mailer',
    'mail_host',
    'mail_port',
    'mail_username',
    'mail_password',
    'mail_encryption',
    'mail_from_address',
    'mail_from_name',
];

$authorize = static function (Request $request, string $ability): void {
    abort_unless(
        $request->user()?->hasRole('Super Admin') || $request->user()?->can("settings.{$ability}"),
        403
    );
};

$settingPayload = static function (array $keys) {
    return AppSetting::query()
        ->whereIn('key', $keys)
        ->orderBy('sort_order')
        ->get()
        ->keyBy('key')
        ->map(fn (AppSetting $setting) => [
            'key' => $setting->key,
            'label' => $setting->label,
            'type' => $setting->type,
            'value' => $setting->value,
            'description' => $setting->description,
        ])
        ->all();
};

Route::get('/settings', function (Request $request) use ($authorize, $generalKeys, $emailKeys, $settingPayload) {
    $authorize($request, 'view');

    return [
        'general' => $settingPayload($generalKeys),
        'email' => $settingPayload($emailKeys),
    ];
});

Route::put('/settings', function (Request $request) use ($authorize, $generalKeys, $imageKeys, $emailKeys) {
    $authorize($request, 'update');

    $keys = array_values(array_diff(array_merge($generalKeys, $emailKeys), $imageKeys));

    $validated = $request->validate([
        'settings' => ['required', 'array'],
        'settings.*' => ['nullable', 'string', 'max:2000'],
    ]);

    foreach ($validated['settings'] as $key => $value) {
        if (! in_array($key, $keys, true)) {
            continue;
        }

        AppSetting::where('key', $key)->update(['value' => $value]);
    }

    return ['message' => 'Settings saved.'];
});

Route::post('/settings/images/{key}', function (Request $request, string $key) use ($authorize, $imageKeys) {
    $authorize($request, 'update');

    $request->validate([
        'image' => ['required', 'image', 'max:4096'],
    ]);

    abort_unless(in_array($key, $imageKeys, true), 404);

    $setting = AppSetting::where('key', $key)->firstOrFail();

    if ($setting->value && str_starts_with($setting->value, '/storage/')) {
        Storage::disk('public')->delete(str($setting->value)->after('/storage/')->toString());
    }

    $path = $request->file('image')->store('settings', 'public');
    $setting->update(['value' => Storage::disk('public')->url($path)]);

    return [
        'message' => 'Image uploaded.',
        'value' => $setting->value,
    ];
});

Route::delete('/settings/images/{key}', function (Request $request, string $key) use ($authorize, $imageKeys) {
    $authorize($request, 'update');

    abort_unless(in_array($key, $imageKeys, true), 404);

    $setting = AppSetting::where('key', $key)->firstOrFail();

    if ($setting->value && str_starts_with($setting->value, '/storage/')) {
        Storage::disk('public')->delete(str($setting->value)->after('/storage/')->toString());
    }

    $setting->update(['value' => null]);

    return ['message' => 'Image removed.'];
});
