<?php

namespace App\Filament\Widgets;

use App\Models\AnalyticsEvent;
use Filament\Widgets\ChartWidget;

class HourlyVisitsChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Hourly Human Visits (Last 24 Hours)';

    protected ?string $description = 'Bots are excluded automatically.';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $now = now()->startOfHour();
        $start = $now->copy()->subHours(23);

        $events = AnalyticsEvent::human()
            ->where('event_type', 'page_view')
            ->where('created_at', '>=', $start)
            ->get(['created_at']);

        $buckets = [];
        for ($i = 0; $i < 24; $i++) {
            $hour = $start->copy()->addHours($i);
            $buckets[$hour->format('Y-m-d H')] = [
                'label' => $hour->format('H:00'),
                'count' => 0,
            ];
        }

        foreach ($events as $event) {
            $key = $event->created_at->format('Y-m-d H');
            if (isset($buckets[$key])) {
                $buckets[$key]['count']++;
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Human Page Views',
                    'data' => array_column($buckets, 'count'),
                    'backgroundColor' => 'rgba(214, 69, 39, 0.85)',
                    'borderColor' => '#D64527',
                    'borderRadius' => 4,
                ],
            ],
            'labels' => array_column($buckets, 'label'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
