<?php

namespace App\Support;

use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;
use Laravel\Nova\Events\ServingNova;
use Laravel\Nova\Nova;

class NovaBranding
{
    /**
     * Register dynamic branding values with Nova.
     */
    public static function register(): void
    {
        Nova::serving(static function (ServingNova $event) {
            Nova::provideToScript([
                'logo' => fn (Request $request) => self::logo($request),
            ]);
        });
    }

    /**
     * Resolve the logo SVG Nova should render for the current page.
     */
    public static function logo(Request $request): ?string
    {
        $logo = $request->routeIs('nova.pages.login')
            ? self::firstSettingValue(['login_page_logo', 'site_logo_light', 'site_logo_dark', 'site_icon'])
            : self::firstSettingValue(['site_logo_light', 'site_logo_dark', 'site_icon', 'login_page_logo']);

        return $logo ? self::svgImageLogo($logo) : null;
    }

    /**
     * Resolve the first populated app setting value.
     *
     * @param  array<int, string>  $keys
     */
    private static function firstSettingValue(array $keys): ?string
    {
        $settings = AppSetting::query()
            ->whereIn('key', $keys)
            ->pluck('value', 'key');

        foreach ($keys as $key) {
            $value = trim((string) $settings->get($key, ''));

            if ($value !== '') {
                return $value;
            }
        }

        return null;
    }

    /**
     * Wrap an uploaded raster logo in an SVG because Nova's logo renderer expects SVG markup.
     */
    private static function svgImageLogo(string $url): string
    {
        $url = e($url);
        $appName = e(config('nova.name', config('app.name')));

        return (string) new HtmlString(<<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 204 37" role="img" aria-label="{$appName}" preserveAspectRatio="xMidYMid meet">
  <image href="{$url}" width="204" height="37" preserveAspectRatio="xMidYMid meet" />
</svg>
SVG);
    }
}
