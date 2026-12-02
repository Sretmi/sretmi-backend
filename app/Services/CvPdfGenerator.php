<?php

namespace App\Services;

use App\Models\Experience;
use App\Models\Project;
use App\Settings\SiteSettings;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CvPdfGenerator
{
    public function __construct(
        private readonly SiteSettings $settings,
    ) {}

    public function generateAndPublish(string $locale = 'en'): string
    {
        $locale = in_array($locale, ['en', 'tr'], true) ? $locale : 'en';
        $output = $this->renderPdfBytes($locale, $this->settings);

        $path = "cv/sretmi-cv-{$locale}.pdf";

        Storage::disk('public')->put($path, $output);

        $this->settings->cv_path = $path;
        $this->settings->cv_updated_at = now()->toIso8601String();
        $this->settings->save();

        return $path;
    }

    /**
     * Renders a job-tailored ATS PDF in memory without mutating SiteSettings or the public CV.
     *
     * @param  array<int, string>  $skills
     */
    public function renderTailoredPdf(string $locale, string $summary, array $skills): string
    {
        $locale = in_array($locale, ['en', 'tr'], true) ? $locale : 'en';

        $draftSettings = clone $this->settings;
        $draftSettings->cv_summary = array_merge($draftSettings->cv_summary, [
            $locale => $summary,
        ]);
        $draftSettings->skills = array_values($skills);

        return $this->renderPdfBytes($locale, $draftSettings);
    }

    private function renderPdfBytes(string $locale, SiteSettings $settings): string
    {
        $experiences = Experience::published()->get();
        $workExperiences = $experiences->where('type', 'work')->values();
        $educations = $experiences->where('type', 'education')->values();
        $projects = Project::published()->limit(5)->get();

        $pdf = Pdf::loadView('pdf.cv', [
            'locale' => $locale,
            'settings' => $settings,
            'workExperiences' => $workExperiences,
            'educations' => $educations,
            'projects' => $projects,
        ])->setPaper('a4', 'portrait');

        return $pdf->output();
    }
}
