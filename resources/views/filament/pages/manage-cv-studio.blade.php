<x-filament-panels::page>
    @php($cvUrl = $this->getActiveCvUrl())
    @php($updatedAt = $this->getCvUpdatedAt())

    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-xs dark:border-white/10 dark:bg-gray-900">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-sm font-semibold text-gray-900 dark:text-white">Active Public CV</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    @if($cvUrl)
                        Published &middot; Last updated: {{ $updatedAt ?? 'Unknown' }}
                    @else
                        No CV published yet. Upload a PDF or click "Generate ATS PDF (EN/TR)" above.
                    @endif
                </p>
            </div>
            @if($cvUrl)
                <div class="flex items-center gap-2">
                    <a
                        href="{{ $cvUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-white/15 dark:text-gray-200 dark:hover:bg-white/5"
                    >
                        View PDF
                    </a>
                    <a
                        href="{{ $cvUrl }}"
                        download
                        class="inline-flex items-center rounded-lg bg-[#D64527] px-3 py-1.5 text-xs font-medium text-white hover:opacity-90"
                    >
                        Download PDF
                    </a>
                </div>
            @endif
        </div>
    </div>

    <form wire:submit="saveCvSettings" class="space-y-6">
        {{ $this->form }}
    </form>

    @if($atsResult)
        <div class="space-y-4 rounded-xl border border-gray-200 bg-white p-6 shadow-xs dark:border-white/10 dark:bg-gray-900">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Gemini ATS Report</h3>
                <span class="rounded-full bg-[#D64527] px-3 py-1 text-sm font-bold text-white">
                    Score: {{ $atsResult['ats_score'] }} / 100
                </span>
            </div>

            @if(!empty($atsResult['summary']))
                <p class="text-sm text-gray-700 dark:text-gray-300">{{ $atsResult['summary'] }}</p>
            @endif

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Matching Keywords</h4>
                    <p class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                        {{ !empty($atsResult['matching_keywords']) ? implode(', ', $atsResult['matching_keywords']) : 'None' }}
                    </p>
                </div>
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-rose-700 dark:text-rose-400">Missing Keywords</h4>
                    <p class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                        {{ !empty($atsResult['missing_keywords']) ? implode(', ', $atsResult['missing_keywords']) : 'None' }}
                    </p>
                </div>
            </div>

            @if(!empty($atsResult['formatting_notes']))
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-gray-500">ATS Formatting Notes</h4>
                    <ul class="mt-1 list-disc space-y-1 pl-5 text-sm text-gray-700 dark:text-gray-300">
                        @foreach($atsResult['formatting_notes'] as $note)
                            <li>{{ $note }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(!empty($atsResult['recommendations']))
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Actionable Recommendations</h4>
                    <ul class="mt-1 list-disc space-y-1 pl-5 text-sm text-gray-700 dark:text-gray-300">
                        @foreach($atsResult['recommendations'] as $rec)
                            <li>{{ $rec }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif
</x-filament-panels::page>
