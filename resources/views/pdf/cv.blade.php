<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <title>{{ $settings->full_name }} — CV</title>
    <style>
        @page {
            margin: 16mm 18mm;
        }
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9.5pt;
            line-height: 1.45;
            color: #111827;
            margin: 0;
            padding: 0;
        }
        .header {
            border-bottom: 2px solid #D64527;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }
        .name {
            font-size: 20pt;
            font-weight: bold;
            color: #0F172A;
            margin: 0;
        }
        .headline {
            font-size: 11pt;
            color: #D64527;
            font-weight: bold;
            margin: 2px 0 6px 0;
        }
        .contact {
            font-size: 8.5pt;
            color: #475569;
            margin: 0;
        }
        h2 {
            font-size: 10.5pt;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #D64527;
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 3px;
            margin: 14px 0 8px 0;
        }
        p {
            margin: 0 0 6px 0;
        }
        .item {
            margin-bottom: 10px;
        }
        .item-header {
            margin-bottom: 2px;
        }
        .item-title {
            font-weight: bold;
            color: #0F172A;
        }
        .item-meta {
            font-size: 8.5pt;
            color: #475569;
        }
        .skills {
            font-size: 9pt;
            color: #1F2937;
        }
        .desc {
            white-space: pre-line;
            font-size: 9pt;
            color: #1F2937;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="name">{{ $settings->full_name }}</p>
        <p class="headline">{{ \App\Settings\SiteSettings::translated($settings->headline, $locale) }}</p>
        <p class="contact">
            {{ collect([
                $settings->location,
                $settings->email,
                $settings->phone,
                $settings->github_url,
                $settings->linkedin_url,
            ])->filter()->implode('  |  ') }}
        </p>
    </div>

    @php($summary = \App\Settings\SiteSettings::translated($settings->cv_summary, $locale))
    @if($summary !== '')
        <h2>{{ $locale === 'tr' ? 'Özet' : 'Summary' }}</h2>
        <p>{{ $summary }}</p>
    @endif

    @if(!empty($settings->skills))
        <h2>{{ $locale === 'tr' ? 'Teknik Yetkinlikler' : 'Technical Skills' }}</h2>
        <p class="skills">{{ implode(' · ', $settings->skills) }}</p>
    @endif

    @if($workExperiences->isNotEmpty())
        <h2>{{ $locale === 'tr' ? 'İş Deneyimi' : 'Work Experience' }}</h2>
        @foreach($workExperiences as $exp)
            <div class="item">
                <div class="item-header">
                    <span class="item-title">{{ $exp->getTranslation('role', $locale) }}</span>
                    — {{ $exp->organization }}
                    @if($exp->location)
                        ({{ $exp->location }})
                    @endif
                </div>
                <div class="item-meta">
                    {{ $exp->start_date?->format('M Y') }} – {{ $exp->end_date ? $exp->end_date->format('M Y') : ($locale === 'tr' ? 'Devam Ediyor' : 'Present') }}
                </div>
                <div class="desc">{{ $exp->getTranslation('description', $locale) }}</div>
            </div>
        @endforeach
    @endif

    @if($projects->isNotEmpty())
        <h2>{{ $locale === 'tr' ? 'Seçili Projeler' : 'Selected Projects' }}</h2>
        @foreach($projects as $project)
            <div class="item">
                <div class="item-header">
                    <span class="item-title">{{ $project->getTranslation('title', $locale) }}</span>
                    @if(!empty($project->tech_stack))
                        <span class="item-meta"> — {{ implode(', ', $project->tech_stack) }}</span>
                    @endif
                </div>
                <p>{{ $project->getTranslation('summary', $locale) }}</p>
                @if($project->live_url || $project->repo_url)
                    <div class="item-meta">
                        {{ collect([$project->live_url, $project->repo_url])->filter()->implode('  |  ') }}
                    </div>
                @endif
            </div>
        @endforeach
    @endif

    @if($educations->isNotEmpty())
        <h2>{{ $locale === 'tr' ? 'Eğitim' : 'Education' }}</h2>
        @foreach($educations as $edu)
            <div class="item">
                <div class="item-header">
                    <span class="item-title">{{ $edu->getTranslation('role', $locale) }}</span>
                    — {{ $edu->organization }}
                </div>
                <div class="item-meta">
                    {{ $edu->start_date?->format('M Y') }} – {{ $edu->end_date ? $edu->end_date->format('M Y') : ($locale === 'tr' ? 'Devam Ediyor' : 'Present') }}
                </div>
                @if($edu->getTranslation('description', $locale))
                    <div class="desc">{{ $edu->getTranslation('description', $locale) }}</div>
                @endif
            </div>
        @endforeach
    @endif
</body>
</html>
