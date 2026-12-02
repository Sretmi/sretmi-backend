<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SiteSettings extends Settings
{
    public string $full_name;

    /** @var array<string, string> */
    public array $headline;

    /** @var array<string, string> */
    public array $hero_subtitle;

    /** @var array<string, string> */
    public array $about_bio;

    /** @var array<string, string> */
    public array $cv_summary;

    /** @var array<int, string> */
    public array $skills;

    /** @var array<string, string> */
    public array $seo_title;

    /** @var array<string, string> */
    public array $seo_description;

    public string $email;

    public ?string $phone;

    public ?string $location;

    public ?string $github_url;

    public ?string $linkedin_url;

    public ?string $cv_path;

    public ?string $cv_updated_at;

    public ?string $og_image_path;

    public static function group(): string
    {
        return 'site';
    }

    /**
     * @param  array<string, string>  $values
     */
    public static function translated(array $values, string $locale = 'en'): string
    {
        return $values[$locale] ?? $values['en'] ?? $values['tr'] ?? '';
    }
}
