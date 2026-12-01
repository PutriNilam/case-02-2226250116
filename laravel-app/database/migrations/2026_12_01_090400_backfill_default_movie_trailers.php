<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (config('movies.hero_trailers', []) as $slug => $trailerUrl) {
            DB::table('movies')
                ->where('slug', $slug)
                ->whereNull('trailer_url')
                ->update(['trailer_url' => $trailerUrl]);
        }
    }

    public function down(): void
    {
        foreach (config('movies.hero_trailers', []) as $slug => $trailerUrl) {
            DB::table('movies')
                ->where('slug', $slug)
                ->where('trailer_url', $trailerUrl)
                ->update(['trailer_url' => null]);
        }
    }
};
