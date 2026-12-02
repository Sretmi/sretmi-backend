<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AnalyticsEvent extends Model
{
    public $timestamps = false;

    /** @var array<int, string> */
    protected $fillable = [
        'event_type',
        'path',
        'locale',
        'referrer',
        'visitor_hash',
        'is_bot',
        'created_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_bot' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<AnalyticsEvent>  $query
     * @return Builder<AnalyticsEvent>
     */
    public function scopeHuman(Builder $query): Builder
    {
        return $query->where('is_bot', false);
    }
}
