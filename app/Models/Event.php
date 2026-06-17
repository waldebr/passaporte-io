<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'date_time',
        'location',
        'capacity',
        'category_id',
        'banner_path',
    ];

    protected function casts(): array
    {
        return [
            'date_time' => 'datetime',
        ];
    }

    public function organizer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot(['ticket_code', 'status'])
            ->withTimestamps();
    }

    public function confirmedSubscriptionsCount(): int
    {
        return $this->participants()->count();
    }

    public function remainingVacancies(): int
    {
        return max(0, $this->capacity - $this->participants()->count());
    }

    public function isFull(): bool
    {
        return $this->participants()->count() >= $this->capacity;
    }
}
