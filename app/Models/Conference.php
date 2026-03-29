<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Conference extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'speakers',
        'conference_date',
        'conference_time',
        'address',
        'city',
        'capacity',
    ];

    protected function casts(): array
    {
        return [
            'conference_date' => 'date',
        ];
    }

    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'users_conferences')->withTimestamps();
    }

    public function scopePlanned(Builder $query): Builder
    {
        return $query->whereDate('conference_date', '>=', now()->toDateString());
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('conference_date')->orderBy('conference_time');
    }

    public function getIsPastAttribute(): bool
    {
        return $this->conference_date->isPast();
    }
}
