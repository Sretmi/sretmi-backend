<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('site.full_name', 'Güven AKINCI (Sretmi)');
        $this->migrator->add('site.headline', [
            'en' => 'Software Engineer',
            'tr' => 'Yazılım Mühendisi',
        ]);
        $this->migrator->add('site.hero_subtitle', [
            'en' => 'Building reliable, minimalist web systems and cloud infrastructure.',
            'tr' => 'Güvenilir, sade web sistemleri ve bulut altyapıları geliştiriyorum.',
        ]);
        $this->migrator->add('site.about_bio', [
            'en' => 'Full-stack software engineer focused on Laravel, React, Linux, Docker, and AWS cloud architecture.',
            'tr' => 'Laravel, React, Linux, Docker ve AWS bulut mimarisi odaklı full-stack yazılım mühendisi.',
        ]);
        $this->migrator->add('site.cv_summary', [
            'en' => 'Software engineer experienced in modern PHP/Laravel APIs, React/TypeScript SPAs, Docker, and AWS cloud infrastructure.',
            'tr' => 'Modern PHP/Laravel API, React/TypeScript SPA, Docker ve AWS bulut altyapısı konusunda deneyimli yazılım mühendisi.',
        ]);
        $this->migrator->add('site.skills', [
            'Laravel',
            'PHP 8.5',
            'React',
            'TypeScript',
            'Tailwind CSS',
            'Docker',
            'Linux',
            'AWS',
            'SQLite',
            'CI/CD',
        ]);
        $this->migrator->add('site.seo_title', [
            'en' => 'SRETMI — Software Engineer',
            'tr' => 'SRETMI — Yazılım Mühendisi',
        ]);
        $this->migrator->add('site.seo_description', [
            'en' => 'Personal engineering portfolio, projects, experience, and CV.',
            'tr' => 'Kişisel yazılım mühendisliği portföyü, projeler, deneyim ve CV.',
        ]);
        $this->migrator->add('site.email', 'contact@sretmi.com');
        $this->migrator->add('site.phone', null);
        $this->migrator->add('site.location', 'Turkey');
        $this->migrator->add('site.github_url', 'https://github.com/Sretmi');
        $this->migrator->add('site.linkedin_url', null);
        $this->migrator->add('site.cv_path', null);
        $this->migrator->add('site.cv_updated_at', null);
        $this->migrator->add('site.og_image_path', null);
    }

    public function down(): void
    {
        $keys = [
            'site.full_name',
            'site.headline',
            'site.hero_subtitle',
            'site.about_bio',
            'site.cv_summary',
            'site.skills',
            'site.seo_title',
            'site.seo_description',
            'site.email',
            'site.phone',
            'site.location',
            'site.github_url',
            'site.linkedin_url',
            'site.cv_path',
            'site.cv_updated_at',
            'site.og_image_path',
        ];

        foreach ($keys as $key) {
            if ($this->migrator->exists($key)) {
                $this->migrator->delete($key);
            }
        }
    }
};
