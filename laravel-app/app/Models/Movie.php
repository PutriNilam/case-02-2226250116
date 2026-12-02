<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'genre',
        'bahasa',
        'duration_minutes',
        'rating',
        'age_rating',
        'release_label',
        'release_date',
        'price',
        'status',
        'synopsis',
        'poster_path',
        'trailer_url',
        'color_primary',
        'color_secondary',
    ];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'price' => 'integer',
            'release_date' => 'date',
        ];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(MovieSchedule::class);
    }
}
