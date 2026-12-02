<?php

namespace App\Filament\Widgets;

use App\Models\AnalyticsEvent;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentAnalyticsEventsWidget extends TableWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Recent Visits & CV Events';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(AnalyticsEvent::query()->latest('created_at'))
            ->defaultPaginationPageOption(10)
            ->columns([
                TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
                TextColumn::make('event_type')
                    ->label('Event')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'cv_download' => 'success',
                        'cv_view' => 'warning',
                        default => 'primary',
                    }),
                TextColumn::make('path')
                    ->searchable(),
                TextColumn::make('locale')
                    ->badge()
                    ->color('gray')
                    ->placeholder('-'),
                TextColumn::make('referrer')
                    ->placeholder('Direct'),
                IconColumn::make('is_bot')
                    ->label('Bot')
                    ->boolean()
                    ->trueColor('danger')
                    ->falseColor('success'),
            ]);
    }
}
