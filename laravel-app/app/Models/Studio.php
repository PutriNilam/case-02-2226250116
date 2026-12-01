<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Studio extends Model
{
    protected $fillable = ['name', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function seats(): HasMany
    {
        return $this->hasMany(StudioSeat::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(MovieSchedule::class);
    }
}
