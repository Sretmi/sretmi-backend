<?php

namespace App\Filament\Pages;

use App\Services\CvPdfGenerator;
use App\Services\GeminiAtsAnalyzer;
use App\Settings\SiteSettings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageCvStudio extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'CV & ATS Studio';

    protected static ?string $title = 'CV & ATS Studio';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.manage-cv-studio';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    /** @var array<string, mixed>|null */
    public ?array $atsResult = null;

    public function mount(): void
    {
        $settings = app(SiteSettings::class);

        $this->form->fill([
            'cv_path' => $settings->cv_path,
            'cv_summary_en' => $settings->cv_summary['en'] ?? '',
            'cv_summary_tr' => $settings->cv_summary['tr'] ?? '',
            'skills' => $settings->skills,
            'job_description' => '',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Mode 1: Public Portfolio CV (Live on sretmi.com)')
                    ->description('Upload your general portfolio PDF CV here and click "Save Public CV".')
                    ->schema([
                        FileUpload::make('cv_path')
                            ->label('Active Public PDF CV')
                            ->disk('public')
                            ->directory('cv')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(5120)
                            ->downloadable()
                            ->openable(),
                    ]),

                Section::make('Mode 2: Job-Tailored CV Draft (Does NOT modify sretmi.com)')
                    ->description('Use "Fill Draft from PDF (Gemini)" to prefill from your active PDF, tailor for a specific role, then download without changing your public portfolio.')
                    ->columns(2)
                    ->schema([
                        Textarea::make('cv_summary_en')
                            ->label('Tailored Summary (EN)')
                            ->rows(4),
                        Textarea::make('cv_summary_tr')
                            ->label('Tailored Summary (TR)')
                            ->rows(4),
                        TagsInput::make('skills')
                            ->label('Tailored Technical Skills')
                            ->columnSpanFull(),
                    ]),

                Section::make('Gemini ATS Analyzer (Admin Only)')
                    ->description('Paste a target job description below and click "Analyze with Gemini ATS" to score your active PDF CV.')
                    ->schema([
                        Textarea::make('job_description')
                            ->label('Target Job Description')
                            ->rows(6)
                            ->placeholder('Paste the job posting requirements here...'),
                    ]),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('saveCvSettings')
                ->label('Save Public CV')
                ->color('primary')
                ->action('saveCvSettings'),

            Action::make('fillDraftFromPdf')
                ->label('Fill Draft from PDF (Gemini)')
                ->color('info')
                ->action('fillDraftFromPdf'),

            Action::make('downloadEnPdf')
                ->label('Download Tailored PDF (EN)')
                ->color('gray')
                ->action(fn (): StreamedResponse => $this->downloadTailoredPdf('en')),

            Action::make('downloadTrPdf')
                ->label('Download Tailored PDF (TR)')
                ->color('gray')
                ->action(fn (): StreamedResponse => $this->downloadTailoredPdf('tr')),

            Action::make('analyzeAts')
                ->label('Analyze with Gemini ATS')
                ->color('success')
                ->action('analyzeAts'),
        ];
    }

    public function saveCvSettings(): void
    {
        $state = $this->form->getState();
        $settings = app(SiteSettings::class);

        $newCvPath = is_string($state['cv_path'] ?? null) ? $state['cv_path'] : null;

        if ($newCvPath !== $settings->cv_path) {
            $settings->cv_path = $newCvPath;
            $settings->cv_updated_at = $newCvPath ? now()->toIso8601String() : null;
            $settings->save();
        }

        Notification::make()
            ->title('Public CV saved')
            ->success()
            ->send();
    }

    public function fillDraftFromPdf(): void
    {
        $settings = app(SiteSettings::class);

        if (! $settings->cv_path) {
            Notification::make()
                ->title('No active PDF CV found')
                ->body('Upload and save a PDF in Mode 1 first.')
                ->warning()
                ->send();

            return;
        }

        try {
            $draft = app(GeminiAtsAnalyzer::class)->extractCvDraft($settings->cv_path);

            $state = $this->form->getState();
            $state['cv_summary_en'] = $draft['summary_en'];
            $state['cv_summary_tr'] = $draft['summary_tr'];
            $state['skills'] = $draft['skills'];
            $this->form->fill($state);

            Notification::make()
                ->title('Mode 2 draft filled from PDF ('.$draft['model_used'].')')
                ->success()
                ->send();
        } catch (Throwable $e) {
            Notification::make()
                ->title('PDF Extraction Failed')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function downloadTailoredPdf(string $locale): StreamedResponse
    {
        $state = $this->form->getState();
        $summary = $locale === 'tr'
            ? (string) ($state['cv_summary_tr'] ?? '')
            : (string) ($state['cv_summary_en'] ?? '');
        $skills = array_values((array) ($state['skills'] ?? []));

        $bytes = app(CvPdfGenerator::class)->renderTailoredPdf($locale, $summary, $skills);
        $filename = "sretmi-tailored-cv-{$locale}.pdf";

        return response()->streamDownload(static function () use ($bytes): void {
            echo $bytes;
        }, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function analyzeAts(): void
    {
        $state = $this->form->getState();
        $jobDescription = trim((string) ($state['job_description'] ?? ''));
        $settings = app(SiteSettings::class);

        if (! $settings->cv_path) {
            Notification::make()
                ->title('No active PDF CV found')
                ->body('Upload and save a PDF in Mode 1 first.')
                ->warning()
                ->send();

            return;
        }

        if ($jobDescription === '') {
            Notification::make()
                ->title('Job description is required')
                ->body('Paste a job posting before running ATS analysis.')
                ->warning()
                ->send();

            return;
        }

        try {
            $this->atsResult = app(GeminiAtsAnalyzer::class)->analyze($settings->cv_path, $jobDescription);

            Notification::make()
                ->title('ATS Analysis Complete: '.$this->atsResult['ats_score'].'/100 ('.$this->atsResult['model_used'].')')
                ->success()
                ->send();
        } catch (Throwable $e) {
            Notification::make()
                ->title('ATS Analysis Failed')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function getActiveCvUrl(): ?string
    {
        $cvPath = app(SiteSettings::class)->cv_path;

        if (! $cvPath || ! Storage::disk('public')->exists($cvPath)) {
            return null;
        }

        return Storage::disk('public')->url($cvPath);
    }

    public function getCvUpdatedAt(): ?string
    {
        return app(SiteSettings::class)->cv_updated_at;
    }
}
