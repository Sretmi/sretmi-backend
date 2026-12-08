<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Project;
use App\Settings\SiteSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function site(Request $request, SiteSettings $settings): JsonResponse
    {
        $locale = $this->resolveLocale($request);

        $experiences = Experience::published()
            ->get()
            ->map(fn (Experience $exp): array => [
                'id' => $exp->id,
                'type' => $exp->type,
                'organization' => $exp->organization,
                'location' => $exp->location,
                'role' => $exp->getTranslation('role', $locale),
                'description' => $exp->getTranslation('description', $locale),
                'start_date' => $exp->start_date?->format('Y-m-d'),
                'end_date' => $exp->end_date?->format('Y-m-d'),
            ])
            ->values();

        $featuredProjects = Project::featured()
            ->get()
            ->map(fn (Project $project): array => $this->serializeProjectCard($project, $locale))
            ->values();

        $certificates = Certificate::published()
            ->get()
            ->map(fn (Certificate $cert): array => [
                'id' => $cert->id,
                'slug' => $cert->slug,
                'title' => $cert->getTranslation('title', $locale),
                'issuer' => $cert->issuer,
                'issue_date' => $cert->issue_date?->format('Y-m-d'),
                'credential_id' => $cert->credential_id,
                'credential_url' => $cert->credential_url,
                'image_url' => $this->publicUrl($cert->image_path),
                'is_featured' => $cert->is_featured,
            ])
            ->values();

        return response()->json([
            'locale' => $locale,
            'site' => [
                'full_name' => $settings->full_name,
                'headline' => SiteSettings::translated($settings->headline, $locale),
                'hero_subtitle' => SiteSettings::translated($settings->hero_subtitle, $locale),
                'about_bio' => SiteSettings::translated($settings->about_bio, $locale),
                'skills' => $settings->skills,
                'seo_title' => SiteSettings::translated($settings->seo_title, $locale),
                'seo_description' => SiteSettings::translated($settings->seo_description, $locale),
                'email' => $settings->email,
                'location' => $settings->location,
                'github_url' => $settings->github_url,
                'linkedin_url' => $settings->linkedin_url,
                'cv_url' => $this->publicUrl($settings->cv_path),
                'cv_updated_at' => $settings->cv_updated_at,
                'og_image_url' => $this->publicUrl($settings->og_image_path),
            ],
            'experiences' => $experiences,
            'featured_projects' => $featuredProjects,
            'certificates' => $certificates,
        ]);
    }

    public function projects(Request $request): JsonResponse
    {
        $locale = $this->resolveLocale($request);

        $projects = Project::published()
            ->get()
            ->map(fn (Project $project): array => $this->serializeProjectCard($project, $locale))
            ->values();

        return response()->json([
            'locale' => $locale,
            'data' => $projects,
        ]);
    }

    public function showProject(Request $request, string $slug): JsonResponse
    {
        $locale = $this->resolveLocale($request);

        $project = Project::published()
            ->where('slug', $slug)
            ->first();

        if (! $project) {
            return response()->json(['message' => 'Project not found.'], 404);
        }

        return response()->json([
            'locale' => $locale,
            'data' => [
                ...$this->serializeProjectCard($project, $locale),
                'content' => $project->getTranslation('content', $locale),
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeProjectCard(Project $project, string $locale): array
    {
        $coverPath = $locale === 'tr' && filled($project->cover_image_tr)
            ? $project->cover_image_tr
            : $project->cover_image;

        return [
            'slug' => $project->slug,
            'title' => $project->getTranslation('title', $locale),
            'summary' => $project->getTranslation('summary', $locale),
            'tech_stack' => $project->tech_stack ?? [],
            'cover_image_url' => $this->publicUrl($coverPath),
            'live_url' => $project->live_url,
            'repo_url' => $project->repo_url,
            'is_featured' => $project->is_featured,
        ];
    }

    private function resolveLocale(Request $request): string
    {
        $lang = strtolower((string) $request->query('lang', ''));

        if (in_array($lang, ['en', 'tr'], true)) {
            return $lang;
        }

        return 'en';
    }

    private function publicUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Storage::disk('public')->url($path);
    }
}
