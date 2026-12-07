<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * «Мастер сложных коммуникаций» идёт первым в списке программ:
 * и в выпадающем меню, и на странице категорий.
 *
 * Прежняя первая программа была с sorting = 10, поэтому новой ставим 5,
 * а не пересчитываем весь список — остальные сохраняют свой порядок.
 */
return new class extends Migration
{
    private const SLUG = 'master-slozhnyh-kommunikatsij';

    private const SORTING = 5;

    public function up(): void
    {
        DB::table('training_categories')
            ->where('slug', self::SLUG)
            ->update(['sorting' => self::SORTING, 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('training_categories')
            ->where('slug', self::SLUG)
            ->update(['sorting' => 15, 'updated_at' => now()]);
    }
};
