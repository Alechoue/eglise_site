<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class SiteSettings
{
    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return Cache::rememberForever(Setting::CACHE_KEY, function (): array {
            $storedSettings = Setting::query()
                ->get(['setting_key', 'value'])
                ->mapWithKeys(fn (Setting $setting): array => [$setting->setting_key => $setting->value])
                ->all();

            return $this->mergeSettings(config('church'), $storedSettings);
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return data_get($this->all(), $key, $default);
    }

    public function renderMarkdown(?string $markdown): HtmlString
    {
        $html = Str::markdown(
            $markdown ?? '',
            [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ],
        );

        return new HtmlString(Str::sanitizeHtml($html));
    }

    /**
     * @param  array<string, mixed>  $defaults
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function mergeSettings(array $defaults, array $overrides): array
    {
        foreach ($overrides as $key => $value) {
            if (
                is_array($value)
                && isset($defaults[$key])
                && is_array($defaults[$key])
                && ! array_is_list($value)
                && ! array_is_list($defaults[$key])
            ) {
                $defaults[$key] = $this->mergeSettings($defaults[$key], $value);

                continue;
            }

            $defaults[$key] = $value;
        }

        return $defaults;
    }
}
