<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Правки по согласованию с заказчиком (переписка 08.12.2026):
 *
 * 1. У четырёх тренингов курса место проведения — Санкт-Петербург
 *    (на боевом стояло «выезд по России»), формат — очный.
 * 2. Новые цены поединков и турнира, одинаковые для юрлиц и физлиц.
 */
return new class extends Migration
{
    /** Тренинги курса: проходят очно в Санкт-Петербурге */
    private const COURSE = [
        'osnovy-delovyh-kommunikatsiy',
        'peregovory-v-biznese-professionalnyy-podhod',
        'stili-vedeniya-peregovorov',
        'zhestkie-peregovory',
    ];

    /** slug => цена, одна для юрлиц и физлиц */
    private const PRICES = [
        'peregovornye-poedinki'    => 70000,
        'turnir-peregovorschikov'  => 100000,
    ];

    public function up(): void
    {
        DB::table('trainings')->whereIn('slug', self::COURSE)->update([
            'ev_location' => 'Санкт-Петербург',
            'ev_format'   => 'Offline',
            'updated_at'  => now(),
        ]);

        foreach (self::PRICES as $slug => $price) {
            DB::table('trainings')->where('slug', $slug)->update([
                'ev_price_legal'      => $price,
                'ev_price_individual' => $price,
                'updated_at'          => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('trainings')->where('slug', 'peregovornye-poedinki')->update([
            'ev_price_legal'      => 4000,
            'ev_price_individual' => 3000,
        ]);

        DB::table('trainings')->where('slug', 'turnir-peregovorschikov')->update([
            'ev_price_legal'      => 30000,
            'ev_price_individual' => 25000,
        ]);
    }
};
