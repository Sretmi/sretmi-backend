<?php

namespace App\Filament\Widgets;

use App\Models\AnalyticsEvent;
use App\Models\ContactMessage;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PortfolioStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalHumanVisits = AnalyticsEvent::human()->where('event_type', 'page_view')->count();
        $last7DaysVisits = AnalyticsEvent::human()
            ->where('event_type', 'page_view')
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        $uniqueVisitors = AnalyticsEvent::human()
            ->where('event_type', 'page_view')
            ->distinct('visitor_hash')
            ->count('visitor_hash');

        $botHits = AnalyticsEvent::where('is_bot', true)->count();

        $cvDownloads = AnalyticsEvent::human()->where('event_type', 'cv_download')->count();
        $cvViews = AnalyticsEvent::human()->where('event_type', 'cv_view')->count();

        $contactMessages = ContactMessage::count();

        return [
            Stat::make('Human Page Views', number_format($totalHumanVisits))
                ->description("{$last7DaysVisits} in last 7 days")
                ->color('primary'),

            Stat::make('Unique Visitors (Daily)', number_format($uniqueVisitors))
                ->description("{$botHits} bot requests filtered")
                ->color('success'),

            Stat::make('CV Downloads', number_format($cvDownloads))
                ->description("{$cvViews} CV previews")
                ->color('warning'),

            Stat::make('Contact Messages', number_format($contactMessages))
                ->description('Saved in SQLite')
                ->color('gray'),
        ];
    }
}
