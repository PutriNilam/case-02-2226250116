<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['announcement_date', 'message'];

    protected function casts(): array
    {
        return [
            'announcement_date' => 'date',
        ];
    }
}
